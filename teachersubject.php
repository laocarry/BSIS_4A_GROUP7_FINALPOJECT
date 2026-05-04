<?php
include 'db.php';
include 'session_timeout.php';

/* ================= ACTIVITY LOG FUNCTION ================= */
function logActivity($conn, $action) {
    $user_email = $_SESSION['email'] ?? 'Unknown';
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_email, action) VALUES (?, ?)");
    $stmt->bind_param("ss", $user_email, $action);
    $stmt->execute();
    $stmt->close();
}

/* ================= AJAX: FETCH COURSES ================= */
if (isset($_POST['ajax']) && $_POST['ajax'] === 'getCourses') {

    $stmt = $conn->prepare("
        SELECT CourseID, CourseName
        FROM courses
        ORDER BY CourseName
    ");
    $stmt->execute();
    $res = $stmt->get_result();

    echo '<option value="">-- Select Course --</option>';
    while ($row = $res->fetch_assoc()) {
        echo '<option value="'.$row['CourseID'].'">'.htmlspecialchars($row['CourseName']).'</option>';
    }
    exit;
}

/* ================= AJAX: FETCH SUBJECTS (CURRICULUM) ================= */
if (isset($_POST['ajax']) && $_POST['ajax'] === 'getSubjects') {

    $courseID     = intval($_POST['CourseID']);
    $instructorID = intval($_POST['InstructorID']);

    $stmt = $conn->prepare("
    SELECT s.SubjectID, s.SubjectName,
    CASE 
        WHEN ts.SubjectID IS NOT NULL THEN 1 
        ELSE 0 
    END AS assigned
    FROM curriculum c
    JOIN subjects s ON s.SubjectID = c.SubjectID
    LEFT JOIN teachersubjects ts 
        ON ts.SubjectID = s.SubjectID
        AND ts.instructorID = ?
    WHERE c.CourseID = ?
    ORDER BY s.SubjectName
");

    $stmt->bind_param("ii", $instructorID, $courseID);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        echo '
        <div class="col-md-6">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox"
                       name="Subjects[]"
                       value="'.$row['SubjectID'].'"
                       '.($row['assigned'] ? 'checked' : '').'>
                <label class="form-check-label">
                    '.htmlspecialchars($row['SubjectName']).'
                </label>
            </div>
        </div>';
    }
    exit;
}

/* ================= FETCH INSTRUCTORS ================= */
$instructors = $conn->query("
    SELECT instructorID, CONCAT(Lastname, ', ', Firstname) AS FullName 
    FROM instructor 
    ORDER BY Lastname, Firstname
");

/* ================= HANDLE SAVE ================= */
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveAssignments'])) {

    $instructorID = intval($_POST['InstructorID']);
    $checkedIDs   = array_map('intval', $_POST['Subjects'] ?? []);

    // Get instructor name for logging
    $instructorName = $conn->query("
        SELECT CONCAT(Lastname, ', ', Firstname) AS FullName 
        FROM instructor 
        WHERE instructorID = $instructorID
    ")->fetch_assoc()['FullName'];

    // Get current assignments
    $currentIDs = [];
    $stmtCur = $conn->prepare("
        SELECT SubjectID 
        FROM teachersubjects 
        WHERE instructorID = ?
    ");
    $stmtCur->bind_param("i", $instructorID);
    $stmtCur->execute();
    $resCur = $stmtCur->get_result();

    while ($row = $resCur->fetch_assoc()) {
        $currentIDs[] = (int)$row['SubjectID'];
    }

    // differences
    $toDelete = array_diff($currentIDs, $checkedIDs);
    $toInsert = array_diff($checkedIDs, $currentIDs);

    // DELETE
    if (!empty($toDelete)) {
        $placeholders = implode(',', array_fill(0, count($toDelete), '?'));
        $types = 'i' . str_repeat('i', count($toDelete));

        $sql = "DELETE FROM teachersubjects 
                WHERE instructorID = ? 
                AND SubjectID IN ($placeholders)";

        $stmtDel = $conn->prepare($sql);

        $params = array_merge([$types, $instructorID], $toDelete);
        $tmp = [];
        foreach ($params as $key => $value) {
            $tmp[$key] = &$params[$key];
        }
        call_user_func_array([$stmtDel, 'bind_param'], $tmp);

        $stmtDel->execute();
    }

    // INSERT
    if (!empty($toInsert)) {
        $stmtIns = $conn->prepare("
            INSERT INTO teachersubjects (instructorID, SubjectID) 
            VALUES (?, ?)
        ");

        foreach ($toInsert as $sid) {
            $stmtIns->bind_param("ii", $instructorID, $sid);
            $stmtIns->execute();
        }
    }

    // LOG
    if (!empty($checkedIDs)) {
        $ids = implode(',', $checkedIDs);
        $subjectNames = [];

        $resSub = $conn->query("
            SELECT SubjectName 
            FROM subjects 
            WHERE SubjectID IN ($ids)
            ORDER BY SubjectName
        ");

        while ($row = $resSub->fetch_assoc()) {
            $subjectNames[] = $row['SubjectName'];
        }

        $subjectList = implode(', ', $subjectNames);
        logActivity($conn, "Updated Assignments: $instructorName - $subjectList");
    } else {
        logActivity($conn, "Updated Assignments: $instructorName - None");
    }

    $message = "✅ Assignments saved successfully.";

    logActivity($conn, "Updated Assignments: $instructorName");
}

/* ================= DEFAULT ================= */
$selectedSchoolYear = null;
if (isset($_POST['openModal'], $_POST['InstructorID'])) {

    $instructorID = intval($_POST['InstructorID']);

    $instructorName = $conn->query("
        SELECT CONCAT(Lastname, ', ', Firstname) AS FullName 
        FROM instructor 
        WHERE instructorID = $instructorID
    ")->fetch_assoc()['FullName'];

    logActivity($conn, "Opened Assignment Modal: $instructorName");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Instructor Subject Assignment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background:#fff6ea }
.content { margin:0 60px; padding:20px 0 }
</style>
</head>

<body class='bg-White'>
<?php include 'sidebar.php'; ?>

<div class="main-content">
<?php include 'topbar.php'; ?>
<?php include 'Cpanel.php'; ?>

<div class="content">

<div class="mb-3">
    <a href="schoolyear.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<?php if ($message): ?>
<div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<table class="table table-bordered text-center">
<thead>
<tr><th>Instructor</th><th>Action</th></tr>
</thead>
<tbody>
<?php while ($row = $instructors->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['FullName']) ?></td>
    <td>
        <form method="post" style="margin:0;">
            <input type="hidden" name="InstructorID" value="<?= $row['instructorID'] ?>">
            <button name="openModal" class="btn btn-success btn-sm">Assign</button>

            <a href="teacher_schedule_view.php?teacher=<?= $row['instructorID'] ?>" 
               class="btn btn-primary btn-sm">
               View Schedule
            </a>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>

<?php if (isset($_POST['openModal'])): ?>
<div class="modal fade show" style="display:block;background:rgba(0,0,0,.5)">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<form method="post">

<div class="modal-body">

<input type="hidden" id="modalInstructorID" name="InstructorID" value="<?= intval($_POST['InstructorID']) ?>">

<label><strong>Course</strong></label>
<select id="CourseID" class="form-select mb-3" disabled></select>

<hr>

<div class="row d-none" id="subjectContainer"></div>

</div>

<div class="modal-footer">
<button name="saveAssignments" class="btn btn-success">Save</button>
<a href="teachersubject.php" class="btn btn-secondary">Close</a>
</div>

</form>

</div>
</div>
</div>
<?php endif; ?>

<script>
const course = document.getElementById('CourseID');
const subjects = document.getElementById('subjectContainer');
const instructor = document.getElementById('modalInstructorID');

function loadCourses() {
    course.disabled = true;

    fetch('', {
        method:'POST',
        body:new URLSearchParams({ ajax:'getCourses' })
    })
    .then(r => r.text())
    .then(d => {
        course.innerHTML = d;
        course.disabled = false;
    });
}

course?.addEventListener('change', () => {
    subjects.innerHTML = '';
    if (!course.value) return;

    fetch('', {
        method:'POST',
        body:new URLSearchParams({
            ajax:'getSubjects',
            CourseID: course.value,
            InstructorID: instructor.value,
            t: Date.now()
        })
    })
    .then(r => r.text())
    .then(d => {
        subjects.innerHTML = d;
        subjects.classList.remove('d-none');
    });
});

document.addEventListener("DOMContentLoaded", () => {
    loadCourses();
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>