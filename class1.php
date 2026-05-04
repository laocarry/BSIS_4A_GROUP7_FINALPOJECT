<?php
// ==================== DB Connection (MySQL) ====================
include 'db.php';
if (!$conn) die("Database connection failed: " . mysqli_connect_error());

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
    list($h, $m, $s) = explode(':', $time);
    return $h * 60 + $m;
}

// ==================== Form State ====================
$courseID     = $_POST['CourseID']     ?? null;
$yearID       = $_POST['YearLevelID']  ?? null;
$semID        = $_POST['SemesterID']   ?? null;
$sectionID    = $_POST['SectionID']    ?? null;
$curriculumID = $_POST['CurriculumID'] ?? null;
$message = "";

// ==================== Save Schedule ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $teacherID = $_POST['TeacherID'];
    $roomID    = $_POST['RoomID'];
    $day       = $_POST['DayOfWeek'];
    $start     = $_POST['StartTime'];
    $end       = $_POST['EndTime'];

    // Conflict check
    $sql = "SELECT COUNT(*) AS Cnt FROM ClassSchedules
            WHERE DayOfWeek = ?
            AND (TeacherID = ? OR RoomID = ? OR SectionID = ?)
            AND (StartTime < ? AND EndTime > ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiiss", $day, $teacherID, $roomID, $sectionID, $end, $start);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result['Cnt'] > 0) {
        $message = "❌ Conflict detected: Teacher, Room, or Section already booked.";
    } else {
        $insert = "INSERT INTO ClassSchedules (SectionID, CurriculumID, TeacherID, RoomID, DayOfWeek, StartTime, EndTime)
                   VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt2 = $conn->prepare($insert);
        $stmt2->bind_param("iiiisss", $sectionID, $curriculumID, $teacherID, $roomID, $day, $start, $end);
        if ($stmt2->execute()) {
            $message = "✅ Schedule saved successfully!";
        } else {
            $message = "❌ Error saving schedule: " . $stmt2->error;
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
if ($sectionID) {
    $sql = "SELECT s.DayOfWeek, s.StartTime, s.EndTime,
                   sub.SubjectName,
                   CONCAT(t.LastName, ', ', t.FirstName) AS TeacherName,
                   r.RoomName
            FROM ClassSchedules s
            JOIN Curriculum c ON s.CurriculumID = c.CurriculumID
            JOIN Subjects sub ON c.SubjectID = sub.SubjectID
            JOIN Teachers t ON s.TeacherID = t.TeacherID
            JOIN Rooms r ON s.RoomID = r.RoomID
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
            'subject' => $row['SubjectName'],
            'teacher' => $row['TeacherName'],
            'room'    => $row['RoomName'],
            'end'     => $end
        ];
    }
}

// Generate 30-minute time options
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
    <title>Class Scheduling</title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; background:#f9f9f9;}
        h2 { color:#2c3e50;}
        .container { display:flex; gap:20px; align-items:flex-start;}
        .form-box { flex:1; background:#fff; padding:20px; border-radius:8px;}
        .timetable { flex:2; }
        label { font-weight:bold; display:block; margin-top:10px;}
        select, input[type=time] { width:100%; padding:6px; margin-top:5px;}
        button { margin-top:15px; padding:10px; background:#3498db; color:#fff; border:none; border-radius:5px; cursor:pointer;}
        .msg { margin:10px 0; font-weight:bold;}
        .error { color:#c0392b;}
        .success { color:#27ae60;}
        table { border-collapse:collapse; width:100%; margin-top:20px;}
        th,td { border:1px solid #ccc; padding:6px; text-align:center; font-size:12px;}
        th { background:#34495e; color:#fff;}
        td.time-col { background:#ecf0f1; font-weight:bold;}
        td.occupied { background:#3498db; color:#fff; font-weight:bold;}
        td.occupied small { display:block; font-weight:normal;}
    </style>
</head>
<body>

<h2>📚 Class Scheduling</h2>

<?php if ($message): ?>
    <div class="msg <?= strpos($message,'❌')===0 ? 'error':'success' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="container">
    <!-- LEFT: Form -->
    <div class="form-box">
        <form method="POST">
            <label>Course:</label>
            <select name="CourseID" onchange="this.form.submit()">
                <option value="">-- Select Course --</option>
                <?= getOptions($conn, "SELECT CourseID, CourseName FROM Courses ORDER BY CourseName", "CourseID", "CourseName", $courseID) ?>
            </select>

            <label>Year Level:</label>
            <select name="YearLevelID" onchange="this.form.submit()">
                <option value="">-- Select Year --</option>
                <?= getOptions($conn, "SELECT YearLevelID, YearName FROM YearLevels ORDER BY YearLevelID", "YearLevelID", "YearName", $yearID) ?>
            </select>

            <label>Semester:</label>
            <select name="SemesterID" onchange="this.form.submit()">
                <option value="">-- Select Semester --</option>
                <?= getOptions($conn, "SELECT SemesterID, SemesterName FROM Semesters ORDER BY SemesterID", "SemesterID", "SemesterName", $semID) ?>
            </select>

            <label>Section:</label>
            <select name="SectionID" onchange="this.form.submit()">
                <option value="">-- Select Section --</option>
                <?php
                if ($courseID && $yearID) {
                    echo getOptions($conn,
                        "SELECT SectionID, SectionName FROM Sections WHERE CourseID=$courseID AND YearLevelID=$yearID ORDER BY SectionName",
                        "SectionID", "SectionName", $sectionID);
                }
                ?>
            </select>

            <label>Subject:</label>
            <select name="CurriculumID" onchange="this.form.submit()">
                <option value="">-- Select Subject --</option>
                <?php
                if ($courseID && $yearID && $semID) {
                    $sql = "SELECT c.CurriculumID, s.SubjectName
                            FROM Curriculum c
                            JOIN Subjects s ON c.SubjectID = s.SubjectID
                            WHERE c.CourseID=$courseID AND c.YearLevelID=$yearID AND c.SemesterID=$semID";
                    echo getOptions($conn, $sql, "CurriculumID", "SubjectName", $curriculumID);
                }
                ?>
            </select>

            <label>Teacher:</label>
            <select name="TeacherID">
                <option value="">-- Select Teacher --</option>
                <?php
                if ($curriculumID) {
                    $sql = "SELECT t.TeacherID, CONCAT(t.LastName, ', ', t.FirstName) AS FullName
                            FROM teachersubjects ts
                            JOIN Teachers t ON ts.TeacherID = t.TeacherID
                            JOIN Curriculum c ON ts.SubjectID = c.SubjectID
                            WHERE c.CurriculumID = $curriculumID";
                    echo getOptions($conn, $sql, "TeacherID", "FullName");
                }
                ?>
            </select>

            <label>Room:</label>
            <select name="RoomID">
                <option value="">-- Select Room --</option>
                <?php
                if ($curriculumID) {
                    $sql = "SELECT r.RoomID, r.RoomName
                            FROM Curriculum c
                            JOIN Subjects s ON c.SubjectID = s.SubjectID
                            JOIN Rooms r ON r.RoomTypeID = s.RoomTypeID
                            WHERE c.CurriculumID = $curriculumID";
                    echo getOptions($conn, $sql, "RoomID", "RoomName");
                }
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

            <button type="submit" name="save">💾 Save Schedule</button>
        </form>
    </div>

    <!-- RIGHT: Timetable -->
    <div class="timetable">
        <?php if ($sectionID): ?>
            <h5>📅 Weekly Timetable (Section)</h5>
            <table class="table table-bordered table-sm text-center align-middle" style="font-size: 0.8rem; table-layout: fixed; width: 100%;">
                <thead class="table-dark">
                    <tr>
                        <th style="width:70px;">Time</th>
                        <?php foreach ($days as $day): ?><th><?= $day ?></th><?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                $occupied = [];
                foreach ($days as $d) {
                    $occupied[$d] = array_fill(0, count($timeSlots), false);
                }

                for ($i=0; $i<count($timeSlots); $i++):
                    $current = $timeSlots[$i]; ?>
                    <tr>
                        <td class="time-col" style="padding:2px;"><?= date("h:i A", strtotime($current)) ?></td>
                        <?php foreach ($days as $day):
                            if ($occupied[$day][$i]) continue;

                            if (isset($schedule[$day][$current])) {
                                $entry = $schedule[$day][$current];
                                $startM = timeToMinutes($current);
                                $endM   = timeToMinutes($entry['end']);
                                $span   = ($endM - $startM) / 30;
                                for ($s=1;$s<$span;$s++) $occupied[$day][$i+$s]=true;

                                echo "<td class='occupied bg-light' rowspan='$span' style='padding:4px; font-size:0.75rem;'>"
                                   . htmlspecialchars($entry['subject'])
                                   . "<br><small>".htmlspecialchars($entry['teacher'])."</small>"
                                   . "<br><small>Rm: ".htmlspecialchars($entry['room'])."</small>"
                                   . "</td>";
                            } else {
                                echo "<td style='padding:3px;'></td>";
                            }
                        endforeach; ?>
                    </tr>
                <?php endfor; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>👉 Select a section to see its timetable here.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
