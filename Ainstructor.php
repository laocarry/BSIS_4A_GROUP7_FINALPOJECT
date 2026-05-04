<?php 
session_start();
include 'session_timeout.php';

require __DIR__ . '/vendor/autoload.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ================= DB CONNECTION ================= */
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "class6";

$conn = new mysqli($servername, $username, $password, $dbname);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$jsNotification = null;
$admins = [];

/* ================= ACTIVITY LOGGER ================= */

function logActivity($conn, $email, $action) {
    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (user_email, action) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $email, $action);
    $stmt->execute();
    $stmt->close();
}

/* ================= EMAIL FUNCTION ================= */
function sendInstructorEmail($toEmail, $firstname, $insID, $password) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'joseph.lao@bpc.edu.ph';
        $mail->Password = 'osgr vsvd yfnr tuup';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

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
        $mail->Subject = 'Instructor Account Created';

        $mail->Body = "
        <div style='font-family: Arial, sans-serif; font-size:14px; color:#333;'>

            <p>Hello $firstname,</p>

            <p>Your instructor account has been created successfully.</p>

            <p>
                <b>Instructor ID:</b> $insID<br>
                <b>Password:</b> $password
            </p>

            <p>
                <a href='https://bpcschedule.site' 
                   style='color:#0d6efd; text-decoration:none;'>
                   Click here to login
                </a>
            </p>

            <br>
            <p>Regards,<br>BPC Class Scheduling System</p>

        </div>
        ";

        // Plain text fallback (important)
        $mail->AltBody = "Hello $firstname,

Your instructor account has been created.

Instructor ID: $insID
Password: $password

Login: https://bpcschedule.site";

        $mail->send();

    } catch (Exception $e) {
        // optional: log error instead of silent
    }
}




    /* ================= EXCEL IMPORT ================= */
    if (isset($_FILES['excelFile']) && $_FILES['excelFile']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['excelFile']['tmp_name'];

        try {
            $spreadsheet = IOFactory::load($tmpName);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            if (count($rows) < 2) {
                throw new Exception("Excel file is empty or missing data rows.");
            }

           $expectedHeaders = ['insID','Firstname','Lastname','Middlename','Suffix','Email'];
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
$insid      = $row[0];
$firstname  = $row[1];
$lastname   = $row[2];
$middlename = $row[3];
$suffix     = $row[4];
$email      = $row[5];

if (!preg_match('/^\d{2}-\d{4}$/', $insid)) {
    $errorRows[] = "Row $i: Invalid insID format ($insid). Use format 00-0000";
    continue;
}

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

                if (!$insid || !$firstname || !$lastname || !$email) {
    $errorRows[] = "Row $i: Missing required fields.";
    continue;
}

                try {
                    $stmt = $conn->prepare("
    INSERT INTO instructor
    (insID, Firstname, Lastname, Middlename, Suffix, Email, Password, Photo)
    VALUES (?, ?, ?, ?, ?, ?, ?, '')
");

                        $defaultPassword = "@Instructor01";
                        $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);

$stmt->bind_param(
    "sssssss",
    $insid,
    $firstname,
    $lastname,
    $middlename,
    $suffix,
    $email,
    $hashedPassword
);
                    $stmt->execute();
                    $stmt->close();
                  sendInstructorEmail($email, $firstname, $insid, $defaultPassword);

                    logActivity($conn, $_SESSION['user'], "Imported instructor: $firstname $lastname");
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
                ? ['type' => 'success', 'message' => "$imported instructor(s) imported successfully!"]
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

    if (!preg_match('/^\d{2}-\d{4}$/', $_POST['insID'])) {
    $_SESSION['flash'] = [
        'type'=>'error',
        'message'=>'Instructor ID must be in format 00-0000'
    ];
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
            try {
               $stmt = $conn->prepare("
INSERT INTO instructor
(insID, Firstname, Lastname, Middlename, Suffix, Email, Password, Photo)
VALUES (?, ?, ?, ?, ?, ?, ?, '')
");

                $defaultPassword = "@Instructor01";
            $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
            $email = $_POST['email'];

              
$stmt->bind_param(
    "sssssss",
    $_POST['insID'],
    $_POST['firstname'],
    $_POST['lastname'],
    $_POST['middlename'],
    $_POST['suffix'],
      $_POST['email'], // FIX          
    $hashedPassword
);

                $stmt->execute();
                $stmt->close();

                sendInstructorEmail($_POST['email'], $_POST['firstname'], $_POST['insID'], $defaultPassword);

                logActivity(
                    $conn,
                    $_SESSION['user'],
                    "Added instructor: {$_POST['insID']} {$_POST['firstname']} - {$_POST['lastname']}"
                );

                $jsNotification = ['type'=>'success','message'=>'Instructor added successfully!'];

            } catch (mysqli_sql_exception $e) {
                $jsNotification = ['type'=>'error','message'=>'Email already exists'];
            }
        }

        

   




if (isset($_POST['action']) && $_POST['action'] === 'update') {

   

   

    $stmt = $conn->prepare("
        UPDATE instructor SET
        Firstname=?, Lastname=?, Middlename=?, Suffix=?, Email=?
        WHERE instructorID=?
    ");

    $stmt->bind_param(
        "sssssi",
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['middlename'],
        $_POST['suffix'],
           $_POST['email'], // FIX
        $_POST['id']
    );

    $stmt->execute();
    $stmt->close();

    logActivity(
        $conn,
        $_SESSION['user'],
        "Updated instructor: {$_POST['firstname']} {$_POST['lastname']}"
    );

    $_SESSION['flash'] = ['type'=>'success','message'=>'Instructor updated successfully!'];
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

   
}

        /* ---------- DELETE ---------- */
if (isset($_POST['action']) && $_POST['action'] === 'delete') {

    $id = $_POST['id'];

    $check = $conn->prepare("SELECT COUNT(*) as total FROM classschedules WHERE instructorID=?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();
    $check->close();

    if ($result['total'] > 0) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Cannot delete instructor because they are assigned to a class schedule.'
        ];
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }

    // get name (for logging)
    $get = $conn->prepare("
        SELECT Firstname, Lastname 
        FROM instructor 
        WHERE instructorID=?
    ");
    $get->bind_param("i", $id);
    $get->execute();
    $instructor = $get->get_result()->fetch_assoc();
    $get->close();

    // ✅ ADD THIS (actual delete)
    $stmt = $conn->prepare("DELETE FROM instructor WHERE instructorID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    logActivity(
        $conn,
        $_SESSION['user'],
        "Deleted instructor: {$instructor['Firstname']} {$instructor['Lastname']}"
    );

    $_SESSION['flash'] = ['type'=>'success','message'=>'Instructor deleted successfully!'];
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}


/* ================= LOAD INSTRUCTORS ================= */
$result = $conn->query("SELECT * FROM instructor ORDER BY instructorID ASC");
while ($row = $result->fetch_assoc()) {
    $instructors[] = $row;
}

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
<title>Instructor Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

<style>

body{
background:#fff6ea;
}

.content{
margin:0 60px;
padding:20px 0;
box-sizing:border-box;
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

<!-- SEARCH + BUTTONS -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

<div style="max-width:350px;flex:1;">
<input type="text" id="searchInput" class="form-control" placeholder="Search by name or email">
</div>

<div class="d-flex gap-2">

<button
class="btn btn-dark"
data-bs-toggle="modal"
data-bs-target="#importModal"
style="background:#04310a;">
<i class="bi bi-upload"></i> Import
</button>

<button
class="btn btn-dark"
data-bs-toggle="modal"
data-bs-target="#addModal"
style="background:#04310a;">
<i class="bi bi-plus-circle"></i> Add
</button>

</div>
</div>

<!-- TABLE -->
<div class="card p-3">

<table class="table table-hover align-middle" id="instructorTable">

<thead>
<tr>

<th>ID</th>
<th>Firstname</th>
<th>Lastname</th>
<th>Email</th>
<th width="100">Actions</th>
</tr>
</thead>

<tbody>

<?php foreach ($instructors as $instructor): ?>

<tr>

<td><?= htmlspecialchars($instructor['insID']) ?></td>
<td><?= htmlspecialchars($instructor['Firstname']) ?></td>
<td><?= htmlspecialchars($instructor['Lastname']) ?></td>
<td><?= htmlspecialchars($instructor['Email']) ?></td>


<td>

<button class="btn btn-white btn-sm"
onclick='editInstructor(<?= json_encode($instructor) ?>)'>

<i class="bi bi-pencil" style="color:blue;" title="Edit"></i>

</button>

<form method="post" style="display:inline"
onsubmit="return confirm('Delete this instructor?');">

<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?= $instructor['instructorID'] ?>">

<button class="btn btn-white btn-sm">
<i class="bi bi-trash" style="color:red;" title="Delete"></i>
</button>

</form>

</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>
</div>
</div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">

      <form method="post" class="p-3">
        <input type="hidden" name="action" value="create">

        <h6 class="text-center mb-3">Add Instructor</h6>

        <label class="form-label">Instructor ID</label>
        <input type="text" 
          name="insID" 
          class="form-control mb-2" 
          placeholder="00-0000" 
          pattern="\d{2}-\d{4}" 
          required>

        <label class="form-label">Firstname</label>
        <input type="text" name="firstname" class="form-control mb-2" required>

        <label class="form-label">Lastname</label>
        <input type="text" name="lastname" class="form-control mb-2" required>

        <label class="form-label">Middlename</label>
        <input type="text" name="middlename" class="form-control mb-2">

        <label class="form-label">Suffix</label>
        <input type="text" name="suffix" class="form-control mb-2">

        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control mb-2" required>

        <div class="alert alert-info p-2">
          Default password: <b>@Instructor01</b>
        </div>

        <div class="text-end">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-success btn-sm">Add</button>
        </div>

      </form>

    </div>
  </div>
</div> 


<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">

      <form method="post" class="p-3">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" id="edit-id">

        <h6 class="text-center mb-3">Edit Instructor</h6>

        <label class="form-label">Firstname</label>
        <input id="edit-firstname" name="firstname" class="form-control mb-2" required>

        <label class="form-label">Lastname</label>
        <input id="edit-lastname" name="lastname" class="form-control mb-2" required>

        <label class="form-label">Middlename</label>
        <input id="edit-middlename" name="middlename" class="form-control mb-2">

        <label class="form-label">Suffix</label>
        <input id="edit-suffix" name="suffix" class="form-control mb-2">

        <label class="form-label">Email</label>
        <input id="edit-email" name="email" class="form-control mb-2" required>

        <div class="text-end">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary btn-sm">Save</button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- IMPORT MODAL -->

<div class="modal fade" id="importModal">

<div class="modal-dialog modal-sm modal-dialog-centered">
<div class="modal-content">

<form method="post" enctype="multipart/form-data" class="p-3">

<h6 class="text-center mb-3">Import Instructor File</h6>

<div class="text-center mb-3">

<a href="download_template.php?type=instructor" class="btn btn-success btn-sm">

<i class="bi bi-download"></i> Download Format

</a>

</div>

<input type="file" name="excelFile" class="form-control mb-3" accept=".xlsx,.xls" required>

<div class="text-end">

<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>

<button class="btn btn-dark btn-sm" style="background:#04310a;">Import</button>

</div>

</form>

</div>
</div>
</div>


<!-- JAVASCRIPT -->

<script>
  function blockInvalidPaste(e){
    e.preventDefault();
}

const notification = <?php echo json_encode($jsNotification); ?>;

if(notification){
alert(notification.message);
}

function editInstructor(i){

document.getElementById('edit-id').value=i.instructorID;
document.getElementById('edit-firstname').value=i.Firstname;
document.getElementById('edit-lastname').value=i.Lastname;
document.getElementById('edit-middlename').value=i.Middlename;
document.getElementById('edit-suffix').value=i.Suffix;
document.getElementById('edit-email').value=i.Email;


new bootstrap.Modal(document.getElementById('editModal')).show();

}





const searchInput=document.getElementById('searchInput');

searchInput.addEventListener('keyup',function(){

const filter=this.value.toLowerCase();

document.querySelectorAll('#instructorTable tbody tr').forEach(row=>{

row.style.display=row.innerText.toLowerCase().includes(filter)?'':'none';

});

});

</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>