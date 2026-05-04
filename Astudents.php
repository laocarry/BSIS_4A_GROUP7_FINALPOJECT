<?php
session_start();
include 'session_timeout.php';

require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ================= MYSQL CONNECTION ================= */
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "class6";

$jsNotification = null;
$students = [];

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* ================= FUNCTIONS ================= */
function sendAccountEmail($toEmail, $firstname, $maID, $password) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'joseph.lao@bpc.edu.ph';
        $mail->Password = 'osgr vsvd yfnr tuup';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Fix SSL issue (optional but useful)
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        $mail->setFrom('joseph.lao@bpc.edu.ph', 'BPC Class Scheduling');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Student Account Created';

        $mail->Body = "
        <p>Hello $firstname,</p>

        <p>Your account has been created.</p>

        <p>
        <strong>Student ID:</strong> $maID<br>
        <strong>Password:</strong> $password
        </p>

        <p>
        <a href='https://bpcschedule.site'>Login to your account</a>
        </p>
        ";

        $mail->send();

    } catch (Exception $e) {
        // optional: log error
    }
}

function logActivity($conn, $userEmail, $action) {
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_email, action) VALUES (?, ?)");
    $stmt->bind_param("ss", $userEmail, $action);
    $stmt->execute();
    $stmt->close();
}

/* ================= HANDLE POST ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ================= EXCEL IMPORT ================= */
    if (isset($_FILES['excelFile']) && $_FILES['excelFile']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['excelFile']['tmp_name'];

        try {
            $spreadsheet = IOFactory::load($tmpName);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            if (count($rows) < 2) throw new Exception("Excel file is empty or missing data rows.");

           $expectedHeaders = ['maID','Firstname','Lastname','Middlename','Suffix','Email','Course','Section','Year_lvl'];
            $headers = array_map('trim', $rows[0]);
            if (array_map('strtolower', $headers) !== array_map('strtolower', $expectedHeaders)) {
                throw new Exception(
                    "Excel headers do not match expected format.<br>
                    Expected: " . implode(", ", $expectedHeaders) . "<br>
                    Got: " . implode(", ", $headers)
                );
            }

            $errorRows = [];
            $imported = 0;

            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                if (count($row) !== count($expectedHeaders)) {
                    $errorRows[] = "Row $i has incorrect number of fields.";
                    continue;
                }

$maID       = $row[0];
$firstname  = $row[1];
$lastname   = $row[2];
$middlename = $row[3];
$suffix     = $row[4];
$email      = $row[5];
$course     = $row[6];
$section    = $row[7];
$yearlvl    = $row[8];

                                /* EMAIL FORMAT VALIDATION */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errorRows[] = "Row $i: Invalid email format ($email)";
    continue;
}

/* CHECK IF DOMAIN HAS MAIL SERVER */
$domain = substr(strrchr($email, "@"), 1);

if (!checkdnsrr($domain, "MX")) {
    $errorRows[] = "Row $i: Email domain cannot receive mail ($email)";
    continue;
}
              if (!$maID || !$firstname || !$lastname || !$email || !$course || !$section || !$yearlvl) {
    $errorRows[] = "Row $i: Missing required fields.";
    continue;
}

                try {
                    $stmt = $conn->prepare("
                        
                        INSERT INTO student
(maID, Firstname, Lastname, Middlename, Suffix, Email, Course, Section, Year_lvl, Password, Photo)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '')
                    ");
                    $defaultPassword = "@Student01";
                    $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
                  $stmt->bind_param("ssssssssss",
    $maID,
    $firstname,
    $lastname,
    $middlename,
    $suffix,
    $email,
    $course,
    $section,
    $yearlvl,
    $hashedPassword
);
                    $stmt->execute();
                    $stmt->close();

                    logActivity($conn, $_SESSION['email'] ?? 'system', "Imported student: $firstname $lastname");
                    sendAccountEmail($email, $firstname, $maID, $defaultPassword);
                    $imported++;

                } catch (mysqli_sql_exception $e) {
                    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                        $errorRows[] = "Row $i: Email already exists ($email)";
                    } else {
                        $errorRows[] = "Row $i import error: " . $e->getMessage();
                    }
                }
            }

            $jsNotification = empty($errorRows)
                ? ['type' => 'success', 'message' => "$imported student(s) imported successfully!"]
                : ['type' => 'error', 'message' => implode("<br>", $errorRows)];

        } catch (Exception $e) {
            $jsNotification = ['type' => 'error', 'message' => $e->getMessage()];
        }

        $_SESSION['flash'] = $jsNotification;
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }

    /* ================= CRUD HANDLER ================= */
    elseif (isset($_POST['action'])) {

        /* ---------- CREATE ---------- */
        if ($_POST['action'] === 'create') {



    $email = $_POST['email'];

    /* EMAIL FORMAT VALIDATION */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['flash'] = ['type'=>'error','message'=>'Invalid email format'];
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }

    /* CHECK IF EMAIL DOMAIN CAN RECEIVE MAIL */
    $domain = substr(strrchr($email, "@"), 1);

    if (!checkdnsrr($domain, "MX")) {
        $_SESSION['flash'] = ['type'=>'error','message'=>'Email domain does not exist or cannot receive mail'];
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
            try {
                $stmt = $conn->prepare("
                    INSERT INTO student
                    (maID, Firstname, Lastname, Middlename, Suffix, Email, Course, Section, Year_lvl, Password, Photo)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '')
                ");
              $defaultPassword = "@Student01";
                $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
                $stmt->bind_param("ssssssssss",
                    $_POST['maID'],
                    $_POST['firstname'],
                     $_POST['lastname'],
                      $_POST['middlename'],
                       $_POST['suffix'],
                    $email,
                      $_POST['course'],
                       $_POST['section'],
                        $_POST['yearlvl'],
                         $hashedPassword
                );
                $stmt->execute();
                $stmt->close();


                logActivity($conn, $_SESSION['email'] ?? 'system', "Added student: {$_POST['firstname']} {$_POST['lastname']}");
               sendAccountEmail($_POST['email'], $_POST['firstname'], $_POST['maID'], $defaultPassword);
                $jsNotification = ['type'=>'success','message'=>'Student added successfully!'];

            } catch (mysqli_sql_exception $e) {
                $jsNotification = ['type'=>'error','message'=>'Email already exists'];
            }
        }

        /* ---------- UPDATE ---------- */
        if ($_POST['action'] === 'update') {
            $stmt = $conn->prepare("
                UPDATE student SET
                Firstname=?, Lastname=?, Middlename=?, Suffix=?, Email=?, Course=?, Section=?, Year_lvl=?
                WHERE studentID=?
            ");
            $stmt->bind_param(
              "ssssssssi",
$_POST['firstname'],
$_POST['lastname'],
$_POST['middlename'],
$_POST['suffix'],
$_POST['email'],
$_POST['course'],
$_POST['section'],
$_POST['yearlvl'],
$_POST['id']
            );
            $stmt->execute();
            $stmt->close();

            logActivity($conn, $_SESSION['email'] ?? 'system', "Updated student: {$_POST['firstname']} {$_POST['lastname']}");
            $jsNotification = ['type'=>'success','message'=>'Student updated successfully!'];
        }

        /* ---------- DELETE ---------- */
       if ($_POST['action'] === 'delete') {

    $studentID = $_POST['id'];

    $get = $conn->prepare("SELECT Firstname, Lastname FROM student WHERE studentID=?");
    $get->bind_param("i", $studentID);
    $get->execute();
    $student = $get->get_result()->fetch_assoc();
    $get->close();

    /* DELETE STUDENT NOTIFICATIONS FIRST */
    $delNotif = $conn->prepare("DELETE FROM student_notifications WHERE StudentID=?");
    $delNotif->bind_param("i", $studentID);
    $delNotif->execute();
    $delNotif->close();

    /* NOW DELETE STUDENT */
    $stmt = $conn->prepare("DELETE FROM student WHERE studentID=?");
    $stmt->bind_param("i", $studentID);
    $stmt->execute();
    $stmt->close();

    logActivity($conn, $_SESSION['email'] ?? 'system',
        "Deleted student: {$student['Firstname']} {$student['Lastname']}"
    );

    $jsNotification = ['type'=>'success','message'=>'Student deleted successfully!'];
}
    }
}
      

/* ================= LOAD STUDENTS ================= */
$result = $conn->query("SELECT * FROM student ORDER BY studentID ASC");
while ($row = $result->fetch_assoc()) $students[] = $row;

if (isset($_SESSION['flash'])) {
    $jsNotification = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
$conn->close();
?>






<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
<style>
   body {
            background-color: #fff6ea;
        }
.content {
  margin: 0 60px;
  padding: 20px 0;
  box-sizing: border-box;
}



</style>
</head>

<body class='bg-White'>
    <?php include 'sidebar.php'; ?>

<div class="main-content">
    <?php include 'topbar.php'; ?>

<?php include 'userpanel.php'; ?>
<div class="content">
<div class="dashboard-container">

    <!-- Search + Import + Add -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div style="max-width:350px; flex:1;">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by name or email">
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-dark"
data-bs-toggle="modal"
data-bs-target="#importModal"
style="background-color:#04310a;">

<i class="bi bi-upload"></i> Import

</button>
            
    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addModal" 
            style="background-color: #04310a; height: 38px; padding: 0 12px;">
        <i class="bi bi-plus-circle"></i> Add 
    </button>
           
        </div>
    </div>

    <!-- Student Table -->
    <div class="card p-3">
        <table class="table table-hover align-middle" id="studentTable">
            <thead class="table-white">
                <tr>
                    <th>ID</th><th>Firstname</th><th>Lastname</th><th>Email</th><th>Course</th><th>Section</th><th>Year</th><th width="100">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                <tr>

                    <td><?= htmlspecialchars($student['maID']) ?></td>
                    <td><?= htmlspecialchars($student['Firstname']) ?></td>
                    <td><?= htmlspecialchars($student['Lastname']) ?></td>
                    <td><?= htmlspecialchars($student['Email']) ?></td>
                    <td><?= htmlspecialchars($student['Course']) ?></td>
                    <td><?= htmlspecialchars($student['Section']) ?></td>
                    <td><?= htmlspecialchars($student['Year_lvl']) ?></td>
                    <td>
                        <button class="btn btn-white btn-sm" onclick='editStudent(<?= json_encode($student) ?>)'>
                            <i class="bi bi-pencil"style="color:blue;" title="Edit"></i>
                        </button>

                        <form method="post" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this student?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $student['studentID'] ?>">
                            <button class="btn btn-white btn-sm"><i class="bi bi-trash"style="color:red;" title="Delete"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- ADD STUDENT MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
<form method="post" class="p-3" onsubmit="return checkPhoneLength(this)">

        <input type="hidden" name="action" value="create">
        <h6 class="mb-2 text-center">Add Student</h6>
        <div class="row g-2">
            <input type="text" name="maID" class="form-control" placeholder="Student ID" required>
          <div class="col-12"><input type="text" class="form-control" name="firstname" placeholder="Firstname" required></div>
          <div class="col-12"><input type="text" class="form-control" name="lastname" placeholder="Lastname" required></div>
          <div class="col-12"><input type="text" class="form-control" name="middlename" placeholder="Middlename"></div>
          <div class="col-12"><input type="text" class="form-control" name="suffix" placeholder="Suffix"></div>
          <div class="col-12"><input type="email" class="form-control" name="email" placeholder="Email" required></div>
        

          <div class="col-12"><input type="text" class="form-control" name="course" placeholder="Course"></div>
          <div class="col-12"><input type="text" class="form-control" name="section" placeholder="Section"></div>
          <div class="col-12"><input type="text" class="form-control" name="yearlvl" placeholder="Year Level"></div>
          <div class="col-12 position-relative">
      <div class="alert alert-info p-2">
Default password: <b>@Student01</b>
</div>
            <span class="position-absolute top-50 end-0 translate-middle-y me-2" style="cursor:pointer;" onclick="togglePassword()">
         
            </span>
          </div>
        </div>
        <div class="text-end mt-3">
          <button class="btn btn-success btn-sm">Add</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- EDIT STUDENT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
<form method="post" class="p-3" onsubmit="return checkPhoneLength(this)">

        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" id="edit-id">
        <h6 class="mb-2 text-center">Edit Student</h6>
        <div class="row g-2">
          <div class="col-12"><label>Firstname</label><input type="text" class="form-control" name="firstname" id="edit-firstname" required></div>
          <div class="col-12"><label>Lastname</label><input type="text" class="form-control" name="lastname" id="edit-lastname" required></div>
          <div class="col-12"><label>Middlename</label><input type="text" class="form-control" name="middlename" id="edit-middlename"></div>
          <div class="col-12"><label>Suffix</label><input type="text" class="form-control" name="suffix" id="edit-suffix"></div>
          <div class="col-12"><label>Email</label><input type="email" class="form-control" name="email" id="edit-email" required></div>
     

          <div class="col-12"><label>Course</label><input type="text" class="form-control" name="course" id="edit-course"></div>
          <div class="col-12"><label>Section</label><input type="text" class="form-control" name="section" id="edit-section"></div>
          <div class="col-12"><label>Year Level</label><input type="text" class="form-control" name="yearlvl" id="edit-yearlvl"></div>
        </div>
        <div class="text-end mt-3">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary btn-sm">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="importModal" tabindex="-1">

<div class="modal-dialog modal-sm modal-dialog-centered">
<div class="modal-content">

<form method="post" enctype="multipart/form-data" class="p-3">

<h6 class="text-center mb-3">Import Student File</h6>

<div class="text-center mb-3">

<a href="download_template.php?type=student" class="btn btn-success btn-sm">

<i class="bi bi-download"></i> Download Format

</a>

</div>

<div class="mb-3">

<label class="form-label">Choose Excel File</label>

<input type="file"
name="excelFile"
class="form-control"
accept=".xlsx,.xls"
required>

</div>

<div class="text-end">

<button type="button"
class="btn btn-secondary btn-sm"
data-bs-dismiss="modal">
Cancel
</button>

<button type="submit"
class="btn btn-dark btn-sm"
style="background:#04310a;">
Import
</button>

</div>

</form>

</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const notification = <?php echo json_encode($jsNotification); ?>;
if (notification) alert(notification.message);

function editStudent(student) {
    document.getElementById('edit-id').value = student.studentID;
    document.getElementById('edit-firstname').value = student.Firstname || '';
    document.getElementById('edit-lastname').value = student.Lastname || '';
    document.getElementById('edit-middlename').value = student.Middlename || '';
    document.getElementById('edit-suffix').value = student.Suffix || '';
    document.getElementById('edit-email').value = student.Email || '';
    document.getElementById('edit-course').value = student.Course || '';
    document.getElementById('edit-section').value = student.Section || '';
    document.getElementById('edit-yearlvl').value = student.Year_lvl || '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function togglePassword() {
  const passwordField = document.getElementById('password');
  const toggleIcon = document.getElementById('toggleIcon');
  if (passwordField.type === 'password') {
    passwordField.type = 'text';
    toggleIcon.className = 'bi bi-eye';
  } else {
    passwordField.type = 'password';
    toggleIcon.className = 'bi bi-eye-slash';
  }
}

// Live Search
document.getElementById('searchInput').addEventListener('keyup', function() {
  const filter = this.value.toLowerCase();
  document.querySelectorAll('#studentTable tbody tr').forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
  });
});

function validatePhone(input) {
    // Remove non-numeric characters
    input.value = input.value.replace(/[^0-9]/g, '');

    // Block more than 11 digits
    if (input.value.length > 11) {
        input.value = input.value.slice(0, 11);
    }
}

function checkPhoneLength(form) {
    const phone = form.querySelector('input[name="phone"]').value;

    if (phone.length !== 11) {
        alert("Phone number must be exactly 11 digits.");
        return false; // stop submit
    }
    return true;
}

</script>
</body>
</html>