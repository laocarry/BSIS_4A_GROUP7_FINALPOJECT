<?php
session_start();
include 'db.php';

if (empty($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];
$stmt = $conn->prepare("SELECT InstructorID, Firstname, Lastname FROM instructor WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$instructor = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$instructor) die("Invalid session.");

$requestedBy = $instructor['InstructorID'];

$sectionID = $_GET['sectionID'] ?? $_POST['SectionID'] ?? null;
if (!$sectionID) die("No section selected");

$sec = $conn->query("SELECT * FROM sections WHERE SectionID = " . intval($sectionID))->fetch_assoc();
if (!$sec) die("Invalid section");

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {

    $curriculumID = $_POST['CurriculumID'] ?? null;
    $classType    = $_POST['ClassType'] ?? null;
    $isOnline     = isset($_POST['IsOnline']) ? 1 : 0;
    $roomID       = $_POST['RoomID'] ?: null;
    $day          = $_POST['DayOfWeek'] ?? null;
    $start        = $_POST['StartTime'] ?? null;
    $end          = $_POST['EndTime'] ?? null;
    $makeupDate   = $_POST['MakeupDate'] ?? null;

    if (!$curriculumID || !$classType || !$day || !$start || !$end || !$makeupDate) {
        $message = "Please complete all required fields.";
    }

    if ($classType !== 'Lecture' && !$roomID) {
        $message = "Room is required.";
    }

    if (!$message) {
        $stmt = $conn->prepare("
            INSERT INTO makeup_requests
            (SectionID, CurriculumID, ClassType, IsOnline,
             InstructorID, RoomID, DayOfWeek,
             StartTime, EndTime, MakeupDate, RequestedBy)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(W
            "iisiisssssi",
            $sectionID,
            $curriculumID,
            $classType,
            $isOnline,
            $requestedBy,
            $roomID,
            $day,
            $start,
            $end,
            $makeupDate,
            $requestedBy
        );

        if ($stmt->execute()) {
            echo "<script>alert('Request submitted!');location.href='makeup_request.php?sectionID=$sectionID';</script>";
            exit;
        } else {
            $message = $stmt->error;
        }
    }
}

function renderTimeOptions($start, $end) {
    $out = "";
    for ($t = strtotime($start); $t <= strtotime($end); $t += 1800) {
        $val = date("H:i", $t);
        $lbl = date("h:i A", $t);
        $out .= "<option value='$val'>$lbl</option>";
    }
    return $out;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Make-up Class Request</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>
<?php include 'Tsidebar.php'; ?>
<div class="main-content">
<?php include 'STopbar.php'; ?>

<div class="container-fluid">
<div class="card shadow-sm">
<div class="card-header bg-primary text-white">
    <h5 class="mb-0"><i class="bi bi-calendar-plus"></i> Make-up Class Request</h5>
</div>
<div class="card-body">

<?php if ($message): ?>
<div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" id="makeupForm">
<input type="hidden" name="SectionID" value="<?= htmlspecialchars($sectionID) ?>">

<div class="row g-3">

<!-- DATE -->
<div class="col-md-6">
    <label class="form-label">Date</label>
    <input type="text" name="MakeupDate" id="MakeupDate"
           class="form-control" required autocomplete="off"
           placeholder="--Select Date--">
</div>

<div class="col-md-6">
    <label class="form-label">Day</label>
    <select name="DayOfWeek" id="DayOfWeek" class="form-select" required disabled>
        <option>Monday</option><option>Tuesday</option><option>Wednesday</option>
        <option>Thursday</option><option>Friday</option><option>Saturday</option>
    </select>
</div>

<!-- SUBJECT -->
<div class="col-md-12">
    <label class="form-label">Subject</label>
    <select name="CurriculumID" class="form-select" required>
        <option value="">-- Select Subject --</option>
        <?php
        $subjects = $conn->query("
            SELECT c.CurriculumID, s.SubjectCode, s.SubjectName
            FROM curriculum c
            JOIN subjects s ON c.SubjectID = s.SubjectID
            WHERE c.CourseID = {$sec['CourseID']}
              AND c.YearLevelID = {$sec['YearLevelID']}
              AND c.SemesterID = {$sec['SemesterID']}
        ");
        while ($row = $subjects->fetch_assoc()):
        ?>
        <option value="<?= htmlspecialchars($row['CurriculumID']) ?>">
            <?= htmlspecialchars($row['SubjectCode'].' - '.$row['SubjectName']) ?>
        </option>
        <?php endwhile; ?>
    </select>
</div>

<!-- TIME -->
<div class="col-md-6">
    <label class="form-label">Start Time</label>
    <select name="StartTime" id="StartTime" class="form-select" required>
        <option value="">-- Select --</option>
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">End Time</label>
    <select name="EndTime" id="EndTime" class="form-select" required>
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

    <div id="onlineBox" class="form-check mt-2" style="display:none;">
        <input class="form-check-input" type="checkbox" name="IsOnline" id="IsOnline">
        <label class="form-check-label" for="IsOnline">
            Online Lecture (No Room)
        </label>
    </div>
</div>

<!-- ROOM -->
<div class="col-md-6">
    <label class="form-label">Room</label>
    <select name="RoomID" id="RoomID" class="form-select" required>
        <option value="">-- Select Room --</option>
    </select>
</div>

</div>

<div class="text-end mt-4">
<button class="btn btn-primary px-4" name="submit_request"> 
    <i class="bi bi-send"></i> Submit Request
</button>
</div>

</form>
</div>
</div>
</div>
</div>

<script>
const classType = document.getElementById('ClassType');
const onlineBox = document.getElementById('onlineBox');
const room = document.getElementById('RoomID');
const dateInput = document.getElementById('MakeupDate');
const daySelect = document.getElementById('DayOfWeek');
const startTimeSelect = document.getElementById('StartTime');
const endTimeSelect = document.getElementById('EndTime');
const isOnlineCheckbox = document.getElementById('IsOnline');
const sectionID = <?= json_encode(intval($sectionID)) ?>;

function formatTime(t) {
    return new Date(`1970-01-01T${t}:00`).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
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

classType.addEventListener('change', () => {
    if (classType.value === 'Lecture') {
        onlineBox.style.display = 'block';
        if (isOnlineCheckbox.checked) {
            room.disabled = true;
            room.innerHTML = '<option value="">-- Select Room --</option>';
        } else {
            room.disabled = false;
            fetchAvailableRooms(daySelect.value, startTimeSelect.value, endTimeSelect.value);
        }
    } else {
        onlineBox.style.display = 'none';
        room.disabled = false;
        fetchAvailableRooms(daySelect.value, startTimeSelect.value, endTimeSelect.value);
    }
});

isOnlineCheckbox?.addEventListener('change', e => {
    if (e.target.checked) {
        room.disabled = true;
        room.innerHTML = '<option value="">-- Select Room --</option>';
    } else {
        room.disabled = false;
        fetchAvailableRooms(daySelect.value, startTimeSelect.value, endTimeSelect.value);
    }
});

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
    if (classType.value === 'Lecture' && !isOnlineCheckbox.checked) {
        fetchAvailableRooms(daySelect.value, startTimeSelect.value, endTimeSelect.value);
    }
});

document.getElementById('makeupForm').addEventListener('submit', () => {
    daySelect.disabled = false;
});

flatpickr("#MakeupDate", {
    minDate: "today",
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
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
