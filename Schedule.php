<?php
session_start();
include 'db.php';
include 'session_timeout.php';

if (!$conn) die("Database connection failed: " . mysqli_connect_error());

date_default_timezone_set('Asia/Manila');
$now = date('Y-m-d H:i:s');
$conn->query("DELETE FROM classschedules WHERE IsMakeup = 1 AND ExpireAt < '$now'"); 

// Check if user is logged in and is an admin
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ==================== Activity Log Function ====================
function logActivity($conn, $action) {
    $userEmail = $_SESSION['email'] ?? 'system'; // replace with session email
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_email, action) VALUES (?, ?)");
    $stmt->bind_param("ss", $userEmail, $action);
    $stmt->execute();
    $stmt->close();
}

// ==================== Helpers ====================
function getOptions($conn, $sql, $idField, $nameField, $selected = null) {
    $html = "";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $sel = ($selected == $row[$idField]) ? "selected" : "";
            $html .= "<option value='{$row[$idField]}' $sel>" . htmlspecialchars($row[$nameField]) . "</option>";
        }
    }
    return $html;
}

function timeToMinutes($time) {
    list($h, $m) = explode(':', $time);
    return $h * 60 + $m;
}

// ==================== Get Section Info ====================
$sectionID = $_GET['sectionID'] ?? $_POST['SectionID'] ?? null;
if (!$sectionID) {
    die("<script>alert('No section selected.');</script>");
}

$secQuery = $conn->query("
    SELECT s.*, c.CourseName, c.CourseID, y.YearName, y.YearLevelID, sem.SemesterName, sem.SemesterID
    FROM sections s
    JOIN courses c ON s.CourseID = c.CourseID
    JOIN yearlevels y ON s.YearLevelID = y.YearLevelID
    JOIN semesters sem ON s.SemesterID = sem.SemesterID
    WHERE s.SectionID = $sectionID
");
if (!$secQuery || $secQuery->num_rows === 0) {
    die("<script>alert('Invalid section selected.');</script>");
}
$section = $secQuery->fetch_assoc();

$courseID     = $section['CourseID'];
$yearID       = $section['YearLevelID'];
$semID        = $section['SemesterID'];
$schoolYearID = $section['SchoolYearID'];
$curriculumID = $_GET['CurriculumID'] ?? $_POST['CurriculumID'] ?? null;

$message = "";

// ==================== DELETE Schedule ====================
if (isset($_GET['deleteID'])) {
    $deleteID = intval($_GET['deleteID']);
    // Get schedule info for logging
    $schRow = $conn->query("SELECT ScheduleID, SectionID, CurriculumID FROM classschedules WHERE ScheduleID=$deleteID")->fetch_assoc();
    $del = $conn->prepare("DELETE FROM classschedules WHERE ScheduleID = ?");
    $del->bind_param("i", $deleteID);
    if ($del->execute()) {
        $_SESSION['message'] = "Schedule deleted successfully.";
        
       // ===== LOG DELETE SCHEDULE =====
$schInfo = $conn->query("
    SELECT s.SectionName, sub.SubjectName, CONCAT(i.Firstname,' ',i.Lastname) AS InstructorName, r.RoomName, cs.DayOfWeek, cs.StartTime, cs.EndTime
    FROM classschedules cs
    JOIN curriculum c ON cs.CurriculumID=c.CurriculumID
    JOIN subjects sub ON c.SubjectID=sub.SubjectID
    JOIN sections s ON cs.SectionID=s.SectionID
    JOIN instructor i ON cs.InstructorID=i.instructorID
    JOIN rooms r ON cs.RoomID=r.RoomID
    WHERE cs.ScheduleID=$deleteID
")->fetch_assoc();

if ($schInfo) {
    logActivity($conn, "Deleted schedule for {$schInfo['SubjectName']}, {$schInfo['SectionName']}, Day {$schInfo['DayOfWeek']}, {$schInfo['StartTime']}-{$schInfo['EndTime']}, {$schInfo['InstructorName']}, Room {$schInfo['RoomName']}");
}

    } else {
        $_SESSION['message'] = "Error deleting schedule.";
    }
    header("Location: ?sectionID=$sectionID");
    exit;
}

// ==================== SAVE Schedule ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $curriculumID = $_POST['CurriculumID'] ?? null;
    $instructorID = $_POST['InstructorID'] ?? null;
    $roomID       = $_POST['RoomID'] ?? null;
    $day          = $_POST['DayOfWeek'] ?? null;
    $start        = $_POST['StartTime'] ?? null;
    $end          = $_POST['EndTime'] ?? null;

    if (!$curriculumID || !$instructorID || !$roomID || !$day || !$start || !$end) {
        $_SESSION['message'] = "Please complete all fields.";
    } else {

        // Prevent duplicate subject
        $checkDup = $conn->prepare("
            SELECT COUNT(*) AS cnt 
            FROM classschedules 
            WHERE SectionID = ? AND CurriculumID = ?
        ");
        $checkDup->bind_param("ii", $sectionID, $curriculumID);
        $checkDup->execute();
        $dup = $checkDup->get_result()->fetch_assoc();
        

        // Limit schedule hours to subject units
        $getUnits = $conn->prepare("
            SELECT s.Units 
            FROM curriculum c 
            JOIN subjects s ON c.SubjectID = s.SubjectID 
            WHERE c.CurriculumID = ?
        ");
        $getUnits->bind_param("i", $curriculumID);
        $getUnits->execute();
        $subjectUnits = $getUnits->get_result()->fetch_assoc()['Units'] ?? 0;

        $startM = timeToMinutes($start);
        $endM = timeToMinutes($end);
        $newDurationHours = ($endM - $startM) / 60;

        $totalQ = $conn->prepare("
            SELECT SUM(TIMESTAMPDIFF(MINUTE, StartTime, EndTime))/60 AS totalHours
            FROM classschedules 
            WHERE SectionID = ? AND CurriculumID = ?
        ");
        $totalQ->bind_param("ii", $sectionID, $curriculumID);
        $totalQ->execute();
        $totalHours = $totalQ->get_result()->fetch_assoc()['totalHours'] ?? 0;

        if (($totalHours + $newDurationHours) > $subjectUnits) {
            echo "<script>alert('Total scheduled hours exceed subject units ({$subjectUnits} hours max).'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
            exit;
        }

        // Existing conflict check
        $sql = "SELECT COUNT(*) AS Cnt
FROM classschedules cs
JOIN sections s ON cs.SectionID = s.SectionID
WHERE cs.DayOfWeek = ?
AND s.SemesterID = ?
AND s.SchoolYearID = ?
AND (cs.InstructorID = ? OR cs.RoomID = ? OR cs.SectionID = ?)
AND (cs.StartTime < ? AND cs.EndTime > ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiiiiss", $day, $semID, $schoolYearID, $instructorID, $roomID, $sectionID, $end, $start);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result['Cnt'] > 0) {
            echo "<script>alert('Conflict detected: Instructor, Room, or Section already .'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
            exit;
        } else {

        
    // ================= GAP CHECK (ILAGAY DITO) =================
$gapCheck = $conn->prepare("
    SELECT 
        MIN(StartTime) AS minStart,
        MAX(EndTime) AS maxEnd
    FROM classschedules cs
    JOIN sections s ON cs.SectionID = s.SectionID
    WHERE cs.InstructorID = ?
    AND cs.DayOfWeek = ?
    AND s.SemesterID = ?
    AND s.SchoolYearID = ?
");
$gapCheck->bind_param("isii", $instructorID, $day, $semID, $schoolYearID);
$gapCheck->execute();
$gapData = $gapCheck->get_result()->fetch_assoc();

if ($gapData['minStart'] && $gapData['maxEnd']) {

    $minStart = timeToMinutes($gapData['minStart']);
    $maxEnd   = timeToMinutes($gapData['maxEnd']);
    $newStart = timeToMinutes($start);
    $newEnd   = timeToMinutes($end);

    $threshold = 180; // 2 hours in minutes

    // Check gap before existing schedule
    $gapBefore = $minStart - $newEnd; 
    // Check gap after existing schedule
    $gapAfter  = $newStart - $maxEnd;

    if ($gapBefore >= $threshold || $gapAfter >= $threshold) {
        echo "<script>
            alert('Cannot save: Teacher would have a long vacant time (3 hours or more) before or after this schedule.');
            window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';
        </script>";
        exit;
    }
}

            $insert = "INSERT INTO classschedules (SectionID, CurriculumID, InstructorID, RoomID, DayOfWeek, StartTime, EndTime)
                       VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt2 = $conn->prepare($insert);
            $stmt2->bind_param("iiiisss", $sectionID, $curriculumID, $instructorID, $roomID, $day, $start, $end);
            if ($stmt2->execute()) {
                // ===== LOG ADD SCHEDULE =====
               // ===== LOG ADD SCHEDULE =====
// Get human-readable names
$subjectName = $conn->query("SELECT s.SubjectName FROM curriculum c JOIN subjects s ON c.SubjectID=s.SubjectID WHERE c.CurriculumID=$curriculumID")->fetch_assoc()['SubjectName'];
$instructorName = $conn->query("SELECT CONCAT(Firstname,' ',Lastname) AS name FROM instructor WHERE instructorID=$instructorID")->fetch_assoc()['name'];
$roomName = $conn->query("SELECT RoomName FROM rooms WHERE RoomID=$roomID")->fetch_assoc()['RoomName'];
$sectionName = $section['SectionName'];

logActivity($conn, "Added schedule for $subjectName, $sectionName, Day $day, $start-$end, $instructorName, Room $roomName");


                echo "<script>alert('Schedule saved successfully.'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
                exit;
            } else {
                echo "<script>alert('Error saving schedule.'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
                exit;
            }
        }
    }
}

// ==================== Fetch Timetable ====================
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
$startHour = 7;
$endHour   = 21;
$interval  = 30;
$timeSlots = [];
for ($h=$startHour; $h<$endHour; $h++) {
    for ($m=0; $m<60; $m+=$interval) {
        $timeSlots[] = sprintf('%02d:%02d:00', $h, $m);
    }
}

$schedule = [];
$sql = "SELECT s.ScheduleID, s.DayOfWeek, s.StartTime, s.EndTime,
               sub.SubjectCode, sub.SubjectName, sub.ColorCode,
               CONCAT(i.Lastname, ', ', i.Firstname) AS InstructorName,
               r.RoomName
        FROM classschedules s
        JOIN curriculum c ON s.CurriculumID = c.CurriculumID
        JOIN subjects sub ON c.SubjectID = sub.SubjectID
        JOIN instructor i ON s.InstructorID = i.instructorID
        JOIN rooms r ON s.RoomID = r.RoomID
        WHERE s.SectionID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $sectionID);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $start = date('H:i:s', strtotime($row['StartTime']));
    $end   = date('H:i:s', strtotime($row['EndTime']));
    $day   = $row['DayOfWeek'];
    $schedule[$day][$start] = [
        'id'         => $row['ScheduleID'],
        'subject'    => $row['SubjectCode'],
        'color'      => $row['ColorCode'] ?: '#3498db',
        'instructor' => $row['InstructorName'],
        'room'       => $row['RoomName'],
        'end'        => $end
    ];
}

// ==================== Time Options ====================
function renderTimeOptions($start = "07:00", $end = "21:00", $selected = null) {
    $options = "";
    $current = strtotime($start);
    $endTime = strtotime($end);
    while ($current <= $endTime) {
        $value = date("H:i", $current);
        $label = date("h:i A", $current);
        $sel   = ($selected === $value) ? "selected" : "";
        $options .= "<option value='$value' $sel>$label</option>";
        $current = strtotime("+30 minutes", $current);
    }
    return $options;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Class Scheduling - <?= htmlspecialchars($section['SectionName']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
   
    <style>
        /* (your same CSS, unchanged) */
        .container {display: flex;gap: 20px;align-items: flex-start;}
        .form-box {background: #ffffffff;padding: 10px; border-radius: 8px;font-size: 13px;}
        .timetable {flex: 2;}
        label {font-weight: bold;display: block;margin-top: 6px;font-size: 12px;}
        select, input[type=time] {width: 100%;padding: 4px 6px;margin-top: 3px;font-size: 12px;border: 1px solid #ccc;border-radius: 4px;}
        button {margin-top: 10px;padding: 8px 10px;background: #04310a;color: #fff;border: none;border-radius: 5px;cursor: pointer;font-size: 13px;width: 100%;}
        button:hover {background: #27852fff;}
        table {border-collapse: collapse;width: 100%;margin-top: 15px;font-size: 12px;table-layout: fixed;}
        th, td {border: 1px solid #ccc;padding: 1px 4px;text-align: center;word-wrap: break-word;}
        th {background: #fff;color: #000;}
        td.time-col, th:first-child {background: #fff;font-weight: bold;width: 80px;color: #000;}
        th:not(:first-child), td:not(.time-col) {width: calc((100% - 80px) / 6);}
        td.occupied {color: #000;font-weight: bold;border-radius: 1px;position: relative;cursor: pointer;}
        td.occupied small {display: block;font-weight: normal;font-size: 11px;}
        .delete-btn {position: absolute;top: 4px;right: 5px;background: white;color: #e74c3c;border: 2px solid #e74c3c;border-radius: 50%;width: 18px;height: 18px;font-size: 11px;font-weight: bold;line-height: 12px;cursor: pointer;display: flex;align-items: center;justify-content: center;transition: 0.2s ease;opacity: 0;}
        td.occupied:hover .delete-btn {opacity: 1;}
        .delete-btn:hover {background: #e74c3c;color: white;}
        h5 {margin: 0 0 5px 0;font-size: 20px;color: #ffffffff; background-color: #04310a; padding: 5px 10px; border-radius: 5px;}
        body {
    font-family: "Segoe UI", Tahoma, Arial, sans-serif;
    background-color: #f4f6f9;
}

.container {
    display: flex;
    gap: 24px;
    align-items: flex-start;
}

/* ===== Form Box ===== */
.form-box {
    background: #ffffff;
    padding: 16px;
    border-radius: 10px;
    font-size: 13px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    min-width: 280px;
}

.form-box label {
    font-weight: 600;
    margin-top: 10px;
    font-size: 12px;
    color: #333;
}

.form-box select {
    width: 100%;
    padding: 6px 8px;
    margin-top: 4px;
    font-size: 12px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    background-color: #fff;
}

.form-box select:focus {
    outline: none;
    border-color: #04310a;
    box-shadow: 0 0 0 2px rgba(4,49,10,0.15);
}

.form-box button {
    margin-top: 14px;
    padding: 10px;
    background: #04310a;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.form-box button:hover {
    background: #0a5a14;
}

/* ===== Timetable ===== */
.timetable {
    flex: 2;
    background: #ffffff;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

h5 {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff;
    background-color: #04310a;
    padding: 8px 12px;
    border-radius: 6px;
    margin-bottom: 10px;
}

/* ===== Table ===== */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
    table-layout: fixed;
}

th {
    background: #f1f3f5;
    color: #333;
    font-weight: 600;
    border: 1px solid #dee2e6;
    padding: 6px;
}

td {
    border: 1px solid #dee2e6;
    padding: 3px;
    text-align: center;
}

td.time-col {
    background: #f8f9fa;
    font-weight: 600;
    width: 80px;
}

/* ===== Occupied Cells ===== */
td.occupied {
    color: #000;
    font-weight: 600;
    position: relative;
    border-radius: 4px;
    cursor: pointer;
}

td.occupied small {
    display: block;
    font-size: 11px;
    font-weight: normal;
}

/* ===== Delete Button ===== */
.delete-btn {
    position: absolute;
    top: 4px;
    right: 5px;
    background: #ffffff;
    color: #dc3545;
    border: 1px solid #dc3545;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: 0.2s ease;
}

td.occupied:hover .delete-btn {
    opacity: 1;
}

.delete-btn:hover {
    background: #dc3545;
    color: #ffffff;
}
/* ===== Layout ===== */
.container {
    width: 100%;
    max-width: 100%;
    padding: 0 16px;
    margin: 0;
    display: flex;
    gap: 24px;
    align-items: flex-start;
}

/* ===== Responsive Behavior ===== */
@media (max-width: 992px) {
    .container {
        flex-direction: column;
    }

    .form-box,
    .timetable {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .form-box {
        padding: 14px;
    }

    table {
        font-size: 11px;
    }

    h5 {
        font-size: 14px;
        padding: 6px 10px;
    }
}


    </style>

    <script>
const schedule = <?= json_encode($schedule) ?>; // This is all scheduled classes per day
const allTimeSlots = [];
for (let h = 7; h <= 20; h++) { // from 7:00 to 20:30
    for (let m = 0; m < 60; m += 30) {
        let hh = h.toString().padStart(2,'0');
        let mm = m.toString().padStart(2,'0');
        allTimeSlots.push(`${hh}:${mm}`);
    }
}
</script>

</head>
<body class="bg-white ">
    
    <?php include 'sidebar.php'; ?>
    <?php include 'topbar.php'; ?>
    <div class="main-content ">
        
        <div class="content">
           

<?php if ($message): ?>
<script>alert("<?= htmlspecialchars($message) ?>");</script>
<?php endif; ?>

<div class="container mt-5 ">
    <div class="form-box ">
        <form method="POST" onsubmit="return confirmSave()">
            <input type="hidden" name="SectionID" value="<?= $sectionID ?>">

           <label>Subject:</label>
<select name="CurriculumID" onchange="location='?sectionID=<?= $sectionID ?>&CurriculumID='+this.value">
    <option value="">-- Select Subject --</option>
    <?php
    // ✅ Exclude subjects already scheduled for this section
   $sql = "
    SELECT c.CurriculumID, s.SubjectName
    FROM curriculum c
    JOIN subjects s ON c.SubjectID = s.SubjectID

    LEFT JOIN (
        SELECT CurriculumID, 
               SUM(TIMESTAMPDIFF(MINUTE, StartTime, EndTime))/60 AS totalHours
        FROM classschedules
        WHERE SectionID = $sectionID
        GROUP BY CurriculumID
    ) cs ON c.CurriculumID = cs.CurriculumID

    WHERE c.CourseID = $courseID 
      AND c.YearLevelID = $yearID 
      AND c.SemesterID = $semID

      -- 🔥 IMPORTANT LOGIC
      AND (cs.totalHours IS NULL OR cs.totalHours < s.Units)
";
    echo getOptions($conn, $sql, "CurriculumID", "SubjectName", $curriculumID);
    ?>
</select>

            <label>Day of Week:</label>
            <select name="DayOfWeek">
                <?php foreach ($days as $d): ?>
                    <option value="<?= $d ?>"><?= $d ?></option>
                <?php endforeach; ?>
            </select>


                        <label>Start Time:</label>
            <select name="StartTime" required>
                <option value="">-- Select --</option>
                <?= renderTimeOptions("07:00", "20:00") ?>
            </select>

            <label>End Time:</label>
            <select name="EndTime" required>
                <option value="">-- Select --</option>
                <?= renderTimeOptions("07:30", "21:00") ?>
            </select>

            <label>Instructor:</label>
            <select id="InstructorID" name="InstructorID">
    <option value="">-- Select Instructor --</option>
</select>

<label>Room:</label>
<select id="RoomID" name="RoomID">
    <option value="">-- Select Room --</option>
</select>

            



            <button type="submit" name="save"> Submit</button>
        </form>
    </div>


        <div class="timetable">
<div class="mb-2">
    <a href="Section.php?courseID=<?= $courseID ?>&schoolyear=<?= $schoolYearID ?>" 
      class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
        



        <h5>
    <img src="images/bpclogo.png" alt="Logo" width="30" height="30">
    Schedule for (<?= htmlspecialchars($section['SectionName']) ?>)
</h5>
        <table>
            <thead> 
                <tr>
                    <th style="width:70px;">Time</th>
                    <?php foreach ($days as $day): ?><th><?= $day ?></th><?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php
            $occupied = [];
            foreach ($days as $d) $occupied[$d] = array_fill(0, count($timeSlots), false);

            for ($i=0; $i<count($timeSlots); $i++):
                $current = $timeSlots[$i]; ?>
                <tr>
                    <td class="time-col"><?= date("h:i A", strtotime($current)) ?></td> 
                    <?php foreach ($days as $day):
                        if ($occupied[$day][$i]) continue;

                        if (isset($schedule[$day][$current])) {
                            $entry = $schedule[$day][$current];
                            $startM = timeToMinutes($current);
                            $endM   = timeToMinutes($entry['end']);
                            $span   = ($endM - $startM) / 30;
                            for ($s=1;$s<$span;$s++) $occupied[$day][$i+$s]=true;
                            $color = htmlspecialchars($entry['color']);
                            echo "<td class='occupied' rowspan='$span' style='background:{$color};'>
                                    <button class='delete-btn' onclick=\"confirmDelete({$entry['id']})\">X</button>
                                    " . htmlspecialchars($entry['subject']) . "
                                    <br><small>".htmlspecialchars($entry['instructor'])."</small>
                                    <br><small>Rm: ".htmlspecialchars($entry['room'])."</small>
                                  </td>";
                        } else {
                            echo "<td></td>";
                        }
                    endforeach; ?>
                </tr>
            <?php endfor; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function fetchAvailable(){
    const day = document.querySelector('select[name="DayOfWeek"]').value;
    const start = document.querySelector('select[name="StartTime"]').value;
    const end = document.querySelector('select[name="EndTime"]').value;
    const curriculumID = document.querySelector('select[name="CurriculumID"]').value;

    if(!day || !start || !end || !curriculumID) return;

const semester = <?= $semID ?>;

fetch(`get_available.php?sectionID=<?= $sectionID ?>&day=${day}&start=${start}&end=${end}&curriculumID=${curriculumID}&semester=${semester}`)
    .then(res => res.json())
    .then(data => {
        if(data.status !== 'success') return;

        // Populate Teachers
        const teacherSelect = document.getElementById('InstructorID');
        teacherSelect.innerHTML = '<option value="">-- Select Instructor --</option>';
        data.teachers.forEach(t => {
            teacherSelect.innerHTML += `<option value="${t.instructorID}">${t.FullName}</option>`;
        });

        // Populate Rooms
        const roomSelect = document.getElementById('RoomID');
        roomSelect.innerHTML = '<option value="">-- Select Room --</option>';
        data.rooms.forEach(r => {
            roomSelect.innerHTML += `<option value="${r.RoomID}">${r.RoomName}</option>`;
        });
    })
    .catch(err => console.error(err));
}

// Trigger when day/time changes
document.querySelector('select[name="DayOfWeek"]').addEventListener('change', fetchAvailable);
document.querySelector('select[name="StartTime"]').addEventListener('change', fetchAvailable);
document.querySelector('select[name="EndTime"]').addEventListener('change', fetchAvailable);
document.querySelector('select[name="CurriculumID"]').addEventListener('change', fetchAvailable);



function confirmDelete(id) {
    if (confirm("Are you sure you want to delete this schedule?")) {
        window.location.href = "?sectionID=<?= $sectionID ?>&deleteID=" + id;
    }
    return false;
}
function confirmSave() {
    return confirm("Save this schedule?");
}

</script>

<script>
function updateTimeOptions() {
    const daySelect = document.querySelector('select[name="DayOfWeek"]');
    const startSelect = document.querySelector('select[name="StartTime"]');
    const endSelect = document.querySelector('select[name="EndTime"]');
    const selectedDay = daySelect.value;

    startSelect.innerHTML = '<option value="">-- Select --</option>';
    endSelect.innerHTML   = '<option value="">-- Select --</option>';

    const occupiedTimes = schedule[selectedDay] || {};

    allTimeSlots.forEach(time => {

        let startOccupied = false;
        let endOccupied = false;

        for (const schedTime in occupiedTimes) {
            const start = timeToMinutesJS(schedTime);
            const end = timeToMinutesJS(occupiedTimes[schedTime].end);
            const t = timeToMinutesJS(time);

            // StartTime check (10 bawal)
            if (t >= start && t < end) {
                startOccupied = true;
            }

            // EndTime check (allow boundary)
            if (t > start && t < end) {
                endOccupied = true;
            }
        }

        const label = new Date('1970-01-01T'+time+':00')
            .toLocaleTimeString([], {hour:'2-digit', minute:'2-digit', hour12:true});

        if (!startOccupied) {
            startSelect.innerHTML += `<option value="${time}">${label}</option>`;
        }

        if (!endOccupied) {
            endSelect.innerHTML += `<option value="${time}">${label}</option>`;
        }

    });
}

// Converts "HH:MM" to minutes
function timeToMinutesJS(time) {
    const [h,m] = time.split(':').map(Number);  
    return h*60 + m;
}

// Filter end times based on selected start time
document.querySelector('select[name="StartTime"]').addEventListener('change', function() {
    const startVal = this.value;
    const endSelect = document.querySelector('select[name="EndTime"]');
    for (let option of endSelect.options) {
        option.disabled = option.value <= startVal; // End time must be after start
    }
});

document.querySelector('select[name="DayOfWeek"]').addEventListener('change', updateTimeOptions);

// Initialize on page load
updateTimeOptions();
</script>



 <!-- Bootstrap JS (enables dropdowns, modals, tooltips, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>