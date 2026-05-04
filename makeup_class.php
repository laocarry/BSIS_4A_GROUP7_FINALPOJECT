<?php
session_start();
include 'db.php';
if (!$conn) die("Database connection failed: " . mysqli_connect_error());

date_default_timezone_set('Asia/Manila');
$now = date('Y-m-d H:i:s');
$conn->query("DELETE FROM classschedules WHERE IsMakeup = 1 AND ExpireAt < '$now'");

// Check if user is logged in and is an admin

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
$curriculumID = $_GET['CurriculumID'] ?? $_POST['CurriculumID'] ?? null;

$message = "";

// ==================== DELETE Schedule ====================
if (isset($_GET['deleteID'])) {
    $deleteID = intval($_GET['deleteID']);
    $del = $conn->prepare("DELETE FROM classschedules WHERE ScheduleID = ?");
    $del->bind_param("i", $deleteID);
    if ($del->execute()) {
        $_SESSION['message'] = "Schedule deleted successfully.";
    } else {
        $_SESSION['message'] = "Error deleting schedule.";
    }
    header("Location: ?sectionID=$sectionID");
    exit;
}

// ==================== SAVE Make-up Schedule ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $curriculumID = $_POST['CurriculumID'] ?? null;
    $instructorID = $_POST['InstructorID'] ?? null;
    $roomID       = $_POST['RoomID'] ?? null;
    $day          = $_POST['DayOfWeek'] ?? null;
    $start        = $_POST['StartTime'] ?? null;
    $end          = $_POST['EndTime'] ?? null;
    $makeupDate   = $_POST['MakeupDate'] ?? null;

    if (!$curriculumID || !$instructorID || !$roomID || !$day || !$start || !$end || !$makeupDate) {
        $_SESSION['message'] = "Please complete all fields for the make-up class.";
    } else {
        $expireAt = date('Y-m-d H:i:s', strtotime("$makeupDate $end"));

        // Prevent duplicate make-up class for same curriculum
        $checkDup = $conn->prepare("
            SELECT COUNT(*) AS cnt 
            FROM classschedules 
            WHERE SectionID = ? AND CurriculumID = ? AND IsMakeup = 1
        ");
        $checkDup->bind_param("ii", $sectionID, $curriculumID);
        $checkDup->execute();
        $dup = $checkDup->get_result()->fetch_assoc();
        if ($dup['cnt'] > 0) {
            echo "<script>alert('This subject already has a make-up class scheduled.'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
            exit;
        }

        // Existing conflict check
        $sql = "SELECT COUNT(*) AS Cnt FROM classschedules
                WHERE DayOfWeek = ? 
                AND (InstructorID = ? OR RoomID = ? OR SectionID = ?)
                AND (StartTime < ? AND EndTime > ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiiss", $day, $instructorID, $roomID, $sectionID, $end, $start);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result['Cnt'] > 0) {
            echo "<script>alert('Conflict detected: Instructor, Room, or Section already booked.'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
            exit;
        } else {
            $insert = "INSERT INTO classschedules 
                       (SectionID, CurriculumID, InstructorID, RoomID, DayOfWeek, StartTime, EndTime, IsMakeup, ExpireAt)
                       VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?)";
            $stmt2 = $conn->prepare($insert);
            $stmt2->bind_param("iiiissss", $sectionID, $curriculumID, $instructorID, $roomID, $day, $start, $end, $expireAt);
            if ($stmt2->execute()) {
                echo "<script>alert('Make-up class saved successfully.'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
                exit;
            } else {
                echo "<script>alert('Error saving make-up class.'); window.location='?sectionID=$sectionID&CurriculumID=$curriculumID';</script>";
                exit;
            }
        }
    }
}

// ==================== Fetch Timetable (Original + Make-up) ====================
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
               r.RoomName, s.IsMakeup, s.ExpireAt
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
        'end'        => $end,
        'isMakeup'   => $row['IsMakeup'],
        'expireAt'   => $row['ExpireAt']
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
    <title>Make-up Class Scheduling - <?= htmlspecialchars($section['SectionName']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
    <style>
        .container {display: flex;gap: 20px;align-items: flex-start;}
        .form-box {background: #ffffffff;padding: 10px; border-radius: 8px;font-size: 13px;}
        .timetable {flex: 2;}
        label {font-weight: bold;display: block;margin-top: 6px;font-size: 12px;}
        select, input[type=time], input[type=date] {width: 100%;padding: 4px 6px;margin-top: 3px;font-size: 12px;border: 1px solid #ccc;border-radius: 4px;}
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
    </style>
</head>
<body class="bg-white">
<?php include 'STopbar.php'; ?>
<div class="main-content">
    <div class="content">
        <?php if ($message): ?>
            <script>alert("<?= htmlspecialchars($message) ?>");</script>
        <?php endif; ?>

        <div class="container mt-5">
            <div class="form-box">
                <form method="POST" onsubmit="return confirmSave()">
                    <input type="hidden" name="SectionID" value="<?= $sectionID ?>">
                    <label>Subject:</label>
                    <select name="CurriculumID" onchange="location='?sectionID=<?= $sectionID ?>&CurriculumID='+this.value">
                        <option value="">-- Select Subject --</option>
                        <?php
                        $sql = "
                            SELECT c.CurriculumID, s.SubjectName
                            FROM curriculum c
                            JOIN subjects s ON c.SubjectID = s.SubjectID
                            WHERE c.CourseID = $courseID 
                              AND c.YearLevelID = $yearID 
                              AND c.SemesterID = $semID
                        ";
                        echo getOptions($conn, $sql, "CurriculumID", "SubjectName", $curriculumID);
                        ?>
                    </select>

                    <label>Make-up Date:</label>
                    <input type="date" name="MakeupDate" id="MakeupDate" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>">

                    <label>Instructor:</label>
                    <select name="InstructorID">
                        <option value="">-- Select Instructor --</option>
                        <?php
                        if ($curriculumID) {
                            $subQ = mysqli_query($conn, "SELECT SubjectID FROM curriculum WHERE CurriculumID = $curriculumID");
                            $subjectRow = mysqli_fetch_assoc($subQ);
                            $subjectID = $subjectRow['SubjectID'] ?? null;
                            if ($subjectID) {
                                $sql = "
                                    SELECT DISTINCT i.instructorID, CONCAT(i.Lastname, ', ', i.Firstname) AS FullName
                                    FROM teachersubjects ts
                                    INNER JOIN instructor i ON ts.instructorID = i.instructorID
                                    WHERE ts.SubjectID = $subjectID
                                    ORDER BY i.Lastname, i.Firstname
                                ";
                                $res = mysqli_query($conn, $sql);
                                if ($res && mysqli_num_rows($res) > 0) {
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<option value='{$row['instructorID']}'>" . htmlspecialchars($row['FullName']) . "</option>";
                                    }
                                } else echo "<option disabled>No instructor assigned</option>";
                            }
                        }
                        ?>
                    </select>

                    <label>Room:</label>
                    <select name="RoomID">
                        <option value="">-- Select Room --</option>
                        <?php
                        if ($curriculumID) {
                            $sql = "SELECT r.RoomID, r.RoomName
                                    FROM curriculum c
                                    JOIN subjects s ON c.SubjectID = s.SubjectID
                                    JOIN rooms r ON r.RoomTypeID = s.RoomTypeID
                                    WHERE c.CurriculumID = $curriculumID";
                            echo getOptions($conn, $sql, "RoomID", "RoomName");
                        }
                        ?>
                    </select>

                    <label>Day of Week:</label>
                    <select name="DayOfWeek" id="DayOfWeek">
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

                    <button type="submit" name="save"> Submit</button>
                </form>
            </div>

            <div class="timetable">
                <h5>
                    <img src="images/bpclogo.png" alt="Logo" width="30" height="30">
                    Schedule for <?= htmlspecialchars($section['SectionName']) ?>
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

                                        $label = htmlspecialchars($entry['subject']);
                                        if ($entry['isMakeup']) {
                                            $label .= "<br><small style='font-weight:bold;'>MAKE-UP (" . date('M d', strtotime($entry['expireAt'])) . ")</small>";
                                        }

                                        echo "<td class='occupied' rowspan='$span' style='background:{$entry['color']};'>";

                                        // Only show delete button for make-up classes
                                        if ($entry['isMakeup']) {
                                            echo "<button class='delete-btn' onclick=\"confirmDelete({$entry['id']})\">X</button>";
                                        }

                                        echo "$label
                                              <small>".htmlspecialchars($entry['instructor'])."</small>
                                              <small>Rm: ".htmlspecialchars($entry['room'])."</small>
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
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm("Are you sure you want to delete this class?")) {
        window.location.href = "?sectionID=<?= $sectionID ?>&deleteID=" + id;
    }
    return false;
}
function confirmSave() {
    return confirm("Save this make-up class?");
}

// ================= Auto-update Day of Week =================
const dateInput = document.getElementById('MakeupDate');
const daySelect = document.getElementById('DayOfWeek');
const weekdays = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

dateInput.addEventListener('change', () => {
    const selectedDate = new Date(dateInput.value);
    const dayName = weekdays[selectedDate.getDay()];
    for (let i = 0; i < daySelect.options.length; i++) {
        if (daySelect.options[i].value === dayName) {
            daySelect.selectedIndex = i;
            break;
        }
    }
});

// Trigger once on load
dateInput.dispatchEvent(new Event('change'));
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
