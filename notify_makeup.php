<?php
session_start();
include 'db.php';


/* ==================== CHECK LOGIN ==================== */
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

$instructorID = $_SESSION['instructorID'];
$sectionID = (int)($_GET['sectionID'] ?? $_POST['sectionID'] ?? 0);
$courseID = $_GET['courseID'] ?? $_POST['courseID'] ?? '';
$schoolYearID = $_GET['schoolyear'] ?? $_POST['schoolyear'] ?? '';

if (!$sectionID) die("Invalid section.");

$message = "";

/* ==================== GET SECTION INFO ==================== */
$secRow = $conn->query("SELECT SectionName, CourseID, YearLevelID, SemesterID 
                        FROM sections 
                        WHERE SectionID = $sectionID")->fetch_assoc();
if (!$secRow) die("Section not found.");
$fullSection = $secRow['SectionName'];

/* ==================== HANDLE FORM SUBMIT ==================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = $_POST['makeup_date'] ?? '';
    $start = $_POST['start_time'] ?? '';
    $end = $_POST['end_time'] ?? '';
    $dayOfWeek = $_POST['day_of_week'] ?? '';
    $note = trim($_POST['note'] ?? '');
    $curriculumID = $_POST['CurriculumID'] ?? '';
    $classType = $_POST['ClassType'] ?? '';
   $isOnline = 0; // always offline
$roomID = !empty($_POST['RoomID']) ? intval($_POST['RoomID']) : null;

if (!$date || !$start || !$end || !$dayOfWeek || !$curriculumID || !$classType || !$roomID) {
    $message = "Please complete all required fields. Room is required.";
}



if (!$message) {

    /* ==================== CHECK EXISTING MAKEUP REQUEST ==================== */
    $checkConflict = $conn->prepare("
        SELECT COUNT(*) as total
        FROM student_notifications
        WHERE SectionID = ?
        AND MakeupDate = ?
        AND (
            (StartTime < ? AND EndTime > ?)
        )
    ");

    $checkConflict->bind_param("isss", $sectionID, $date, $end, $start);
    $checkConflict->execute();
    $conflictResult = $checkConflict->get_result()->fetch_assoc();

    if ($conflictResult['total'] > 0) {
        $message = "A make-up class request already exists for this schedule.";
    }

    $checkConflict->close();
}


    if (!$message) {

        /* ==================== INSTRUCTOR NAME ==================== */
        $instRow = $conn->query("SELECT Firstname, Lastname 
                                 FROM instructor 
                                 WHERE InstructorID = $instructorID")->fetch_assoc();
        $instructorName = $instRow 
            ? $instRow['Firstname'] . ' ' . $instRow['Lastname'] 
            : "Instructor";

        /* ==================== SUBJECT INFO ==================== */
        $subRow = $conn->query("
            SELECT s.SubjectCode, s.SubjectName
            FROM curriculum c
            JOIN subjects s ON c.SubjectID = s.SubjectID
            WHERE c.CurriculumID = " . intval($curriculumID)
        )->fetch_assoc();

        $subjectName = $subRow 
            ? $subRow['SubjectCode']." - ".$subRow['SubjectName'] 
            : "";

        /* ==================== ROOM INFO ==================== */
        $roomName = $isOnline ? "Online" : "N/A";
        if (!$isOnline && $roomID) {
            $roomRow = $conn->query("SELECT RoomName FROM rooms WHERE RoomID = $roomID")->fetch_assoc();
            $roomName = $roomRow ? $roomRow['RoomName'] : "N/A";
        }

        /* ==================== NOTIFICATION MESSAGE ==================== */
        $notifMessage = "📢 Make-up Class Proposal by $instructorName\n\n"
             . "📚 Subject: $subjectName\n"
             . "📅 Date: $date\n"
             . "📆 Day: $dayOfWeek\n"
             . "⏰ Time: $start – $end\n"
             . "🏫 Room: $roomName\n"
             . "📖 Class Type: $classType\n"
             . ($note ? "\n📝 Note: $note\n" : "")
             . "\nPlease respond if you agree or disagree.";

        /* ==================== GET STUDENTS ==================== */
        $stmt = $conn->prepare("
            SELECT StudentID 
            FROM student 
            WHERE LOWER(CONCAT(Course,' ',Year_lvl,'-',Section)) = ?
        ");
        $secLower = strtolower(trim($fullSection));
        $stmt->bind_param("s", $secLower);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($student = $res->fetch_assoc()) {

            $stmtInsert = $conn->prepare("
                INSERT INTO student_notifications 
                    (StudentID, InstructorID, SectionID, CurriculumID, 
                     RoomID, ClassType, IsOnline, Message, 
                     StartTime, EndTime, DayOfWeek, MakeupDate, 
                     IsRead, CreatedAt)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW())
            ");

            $roomIDForBind = $roomID ?? 0;

            $stmtInsert->bind_param(
                "iiiississsss",
                $student['StudentID'],
                $instructorID,
                $sectionID,
                $curriculumID,
                $roomIDForBind,
                $classType,
                $isOnline,
                $notifMessage,
                $start,
                $end,
                $dayOfWeek,
                $date
            );

            $stmtInsert->execute();
            $stmtInsert->close();
        }

        $stmt->close();

        header("Location: Sectionview.php?courseID=$courseID&schoolyear=$schoolYearID");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Propose Make-up Class</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
</head>


<body>
    <?php include 'Tsidebar.php'; ?>
<?php include 'STopbar.php'; ?>
<div class="main-content">

<div class="container mt-5">
<div class="card shadow-sm">
<div class="card-body">

<div class="mb-3">
    <a href="Sectionview.php?courseID=<?= htmlspecialchars($courseID) ?>&schoolyear=<?= htmlspecialchars($schoolYearID) ?>" 
       class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <h4 class="mb-3 text-success">Propose Make-up Class</h4>
</div>

<?php if ($message): ?>
<div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" id="makeupForm"
onsubmit="return confirm(
'Do you want to continue?'
);">
    
<input type="hidden" name="sectionID" value="<?= $sectionID ?>">
<input type="hidden" name="courseID" value="<?= htmlspecialchars($courseID) ?>">
<input type="hidden" name="schoolyear" value="<?= htmlspecialchars($schoolYearID) ?>">

<div class="row g-3">

<!-- SUBJECT -->
<div class="col-12">
<label class="form-label">Subject</label>
<select name="CurriculumID" class="form-select" required>
<option value="">-- Select Subject --</option>
<?php
$subjects = $conn->query("
    SELECT DISTINCT c.CurriculumID, s.SubjectCode, s.SubjectName
    FROM classschedules cs
    JOIN curriculum c ON cs.CurriculumID = c.CurriculumID
    JOIN subjects s ON c.SubjectID = s.SubjectID
    WHERE cs.InstructorID = $instructorID
      AND cs.SectionID = $sectionID
");
while ($row = $subjects->fetch_assoc()):
?>
<option value="<?= $row['CurriculumID'] ?>">
<?= $row['SubjectCode']." - ".$row['SubjectName'] ?>
</option>
<?php endwhile; ?>
</select>
</div>

<!-- DATE -->
<div class="col-md-6">
<label class="form-label">Make-up Date</label>
<input type="text" name="makeup_date" id="MakeupDate" class="form-control" required autocomplete="off">
</div>

<!-- DAY -->
<div class="col-md-6">
<label class="form-label">Day</label>
<select name="day_of_week" id="DayOfWeek" class="form-select" required disabled>
<option>Monday</option>
<option>Tuesday</option>
<option>Wednesday</option>
<option>Thursday</option>
<option>Friday</option>
<option>Saturday</option>
</select>
</div>

<!-- TIME -->
<div class="col-md-6">
<label class="form-label">Start Time</label>
<select name="start_time" id="StartTime" class="form-select" required>
<option value="">-- Select --</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">End Time</label>
<select name="end_time" id="EndTime" class="form-select" required>
<option value="">-- Select --</option>
</select>
</div>

<!-- CLASS TYPE -->
<div class="col-md-6">
<label class="form-label">Class Type</label>
<select name="ClassType" id="ClassType" class="form-select" required>
<option value="">-- Select --</option>
<option>Lecture</option>
<option>Activity</option>
<option>Quiz</option>
</select>

</div>

<!-- ROOM -->
<div class="col-md-6">
<label class="form-label">Room</label>
<select name="RoomID" id="RoomID" class="form-select" required>
<option value="">-- Select Room --</option>
<?php
$rooms = $conn->query("SELECT RoomID, RoomName FROM rooms");
while ($r = $rooms->fetch_assoc()):
?>
<option value="<?= $r['RoomID'] ?>"><?= $r['RoomName'] ?></option>
<?php endwhile; ?>
</select>
</div>

<!-- NOTE -->
<div class="col-12">
<label class="form-label">Optional Note</label>
<textarea name="note" class="form-control" rows="3"></textarea>
</div>

</div>

<div class="d-flex justify-content-end gap-2 mt-3">
<a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
<button type="submit" class="btn btn-success">Send Notification</button>
</div>

</form>
</div>
</div>
</div>



<script>
    
    
const classType = document.getElementById('ClassType');

const room = document.getElementById('RoomID');
const dateInput = document.getElementById('MakeupDate');
const daySelect = document.getElementById('DayOfWeek');
const startTimeSelect = document.getElementById('StartTime');
const endTimeSelect = document.getElementById('EndTime');

const sectionID = <?= json_encode(intval($sectionID)) ?>;

function formatTime(t) {
    // Convert 24-hour string (HH:MM) to 12-hour format with AM/PM
    const dt = new Date(`1970-01-01T${t}:00`);
    return dt.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12: true });
}

function fetchAvailableStartTimes(day) {
    if (!day) return;
    fetch(`check_times.php?day=${encodeURIComponent(day)}&sectionID=${sectionID}&action=start`)
        .then(res => res.json())
        .then(times => {
            startTimeSelect.innerHTML = '<option value="">-- Select --</option>';
            for (const t of times) {
                startTimeSelect.innerHTML += `<option value="${t}">${formatTime(t)}</option>`;
            }
            endTimeSelect.innerHTML = '<option value="">-- Select --</option>';
            room.innerHTML = '<option value="">-- Select Room --</option>';
        });
}

function fetchAvailableEndTimes(day, start) {
    if (!day || !start) return;
    fetch(`check_times.php?day=${encodeURIComponent(day)}&sectionID=${sectionID}&action=end&start=${start}`)
        .then(res => res.json())
        .then(times => {
            endTimeSelect.innerHTML = '<option value="">-- Select --</option>';
            for (const t of times) {
                endTimeSelect.innerHTML += `<option value="${t}">${formatTime(t)}</option>`;
            }
            room.innerHTML = '<option value="">-- Select Room --</option>';
        });
}

function fetchAvailableRooms(day, start, end) {
    if (!day || !start || !end) {
        room.innerHTML = '<option value="">-- Select Room --</option>';
        return;
    }
    fetch(`check_rooms.php?day=${encodeURIComponent(day)}&start=${start}&end=${end}`)
        .then(res => res.json())
        .then(rooms => {
            room.innerHTML = '<option value="">-- Select Room --</option>';
            for (const r of rooms) {
                room.innerHTML += `<option value="${r.RoomID}">${r.RoomName}</option>`;
            }
        });
}

// Room always enabled
room.disabled = false;

dateInput.addEventListener('change', () => {
    const days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
    const selectedDay = days[new Date(dateInput.value).getDay()];
    daySelect.value = selectedDay;
    fetchAvailableStartTimes(selectedDay);
});

startTimeSelect.addEventListener('change', () => {
    fetchAvailableEndTimes(daySelect.value, startTimeSelect.value);
});

endTimeSelect.addEventListener('change', () => {
    fetchAvailableRooms(daySelect.value, startTimeSelect.value, endTimeSelect.value);
});

document.getElementById('makeupForm').addEventListener('submit', () => {
    daySelect.disabled = false;
});

flatpickr("#MakeupDate", {
    minDate: new Date().fp_incr(1), // bukas pa lang pwede
    disable: [
        function(date) {
            return date.getDay() === 0; // Disable Sunday
        }
    ],
    dateFormat: "Y-m-d",
    onChange: function(selectedDates, dateStr) {
        if (!dateStr) return;

        const days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
        const selectedDay = days[selectedDates[0].getDay()];

        daySelect.value = selectedDay;
        fetchAvailableStartTimes(selectedDay);
    }
});

document.getElementById('makeupForm').addEventListener('submit', function(e) {
    const start = startTimeSelect.value;
    const end = endTimeSelect.value;

    if (!start || !end) return; // let required fields handle this

    const startTime = new Date(`1970-01-01T${start}:00`);
    const endTime = new Date(`1970-01-01T${end}:00`);
    const diffHours = (endTime - startTime) / (1000 * 60 * 60);

    if (diffHours > 3) {
        alert("The make-up class duration cannot exceed 3 hours.");
        e.preventDefault(); // prevent form submission
        return false;
    }

  
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>