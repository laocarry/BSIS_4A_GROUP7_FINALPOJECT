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
function sendAdminEmail($toEmail, $firstname, $admID, $password) {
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
        $mail->Subject = 'Admin Account Created';
     $mail->Body = "
<p>Hello $firstname,</p>

<p>Your account has been created.</p>

<p>
<strong>User ID:</strong> $admID<br>
<strong>Password:</strong> $password
</p>

<p>
<a href='https://bpcschedule.site'>Login to your account</a>
</p>
";

        $mail->send();

    } catch (Exception $e) {
    die("Import Error: " . $e->getMessage());
}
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

            if (count($rows) < 2) {
                throw new Exception("Excel file is empty or missing data rows.");
            }

            $expectedHeaders = ['admID', 'Firstname', 'Lastname', 'Middlename', 'Suffix', 'Email'];
            $headers = array_map('trim', $rows[0]);

            if (array_map('strtolower', $headers) !== array_map('strtolower', $expectedHeaders)) {
                throw new Exception(
                    "Excel headers do not match expected format.<br>
                    Expected: " . implode(", ", $expectedHeaders) . "<br>
                    Got: " . implode(", ", $headers)
                );
            }

            $errorRows = [];

            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                if (count($row) !== count($expectedHeaders)) {
                    $errorRows[] = "Row $i has incorrect number of fields.";
                    continue;
                }

                $admID      = $row[0];
                $firstname  = $row[1];
                $lastname   = $row[2];
                $middlename = $row[3];
                $suffix     = $row[4];
                $email      = $row[5];
                $phone      = $row[6];
                $password   = $row[7];
                $photo      = $row[8];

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

             if (!$admID || !$firstname || !$lastname || !$email){
                    $errorRows[] = "Row $i: Missing required fields.";
                    continue;
                }

                try {
    $stmt = $conn->prepare("
    INSERT INTO admin
    (admID, Firstname, Lastname, Middlename, Suffix, Email, Password, Photo)
    VALUES (?, ?, ?, ?, ?, ?, ?, '')
");

$defaultPassword = "@Admin01";
$hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);

$stmt->bind_param(
    "sssssss",
    $admID,
    $firstname,
    $lastname,
    $middlename,
    $suffix,
    $email,
    $hashedPassword
);
                    $stmt->execute();
                    $stmt->close();

                    sendAdminEmail($email, $firstname, $admID, $defaultPassword);
                    logActivity($conn, $_SESSION['user'], "Imported admin: $firstname $lastname");

                } catch (mysqli_sql_exception $e) {
                    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                        $errorRows[] = "Row $i: Email already exists ($email)";
                    } else {
                        $errorRows[] = "Row $i import error: " . $e->getMessage();
                    }
                }
            }

            $jsNotification = empty($errorRows)
                ? ['type' => 'success', 'message' => "Admins imported successfully!"]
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
           INSERT INTO admin
(admID, Firstname, Lastname, Middlename, Suffix, Email, Password, Photo)
VALUES (?, ?, ?, ?, ?, ?, ?, '')
        ");
                $defaultPassword = "@Admin01";
                   $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);

$stmt->bind_param(
    "sssssss",
    $_POST['admID'],
    $_POST['firstname'],
    $_POST['lastname'],
    $_POST['middlename'],
    $_POST['suffix'],
    $email,
    $hashedPassword
);

                $stmt->execute();
                $stmt->close();

                sendAdminEmail($_POST['email'], $_POST['firstname'], $_POST['admID'], $defaultPassword);

                logActivity(
                    $conn,
                    $_SESSION['user'],
                    "Added admin: {$_POST['firstname']} {$_POST['lastname']} - {$_POST['phone']}"
                );

                $jsNotification = ['type'=>'success','message'=>'Admin added successfully!'];

            } catch (mysqli_sql_exception $e) {
                $jsNotification = ['type'=>'error','message'=>'ID already exists'];
            }
        }

        /* ---------- UPDATE ---------- */
        if ($_POST['action'] === 'update') {
            $stmt = $conn->prepare("
                UPDATE admin SET
                admID=?, Firstname=?, Lastname=?, Middlename=?, Suffix=?, Email=?
                WHERE adminID=?
            ");

            $stmt->bind_param(
"ssssssi",
$_POST['admID'],
$_POST['firstname'],
$_POST['lastname'],
$_POST['middlename'],
$_POST['suffix'],
$_POST['email'],
$_POST['id']
);

            $stmt->execute();
            $stmt->close();

            logActivity(
                $conn,
                $_SESSION['user'],
                "Updated admin: {$_POST['firstname']} {$_POST['lastname']} - {$_POST['phone']}"
            );

            $jsNotification = ['type'=>'success','message'=>'Admin updated successfully!'];
        }

        /* ---------- DELETE ---------- */
   if ($_POST['action'] === 'delete') {

    $get = $conn->prepare(
        "SELECT Firstname, Lastname FROM admin WHERE adminID=?"
    );
    $get->bind_param("i", $_POST['id']);
    $get->execute();
    $admin = $get->get_result()->fetch_assoc();
    $get->close();

    $stmt = $conn->prepare("DELETE FROM admin WHERE adminID=?");
    $stmt->bind_param("i", $_POST['id']);
    $stmt->execute();
    $stmt->close();

    logActivity(
        $conn,
        $_SESSION['user'],
        "Deleted admin: {$admin['Firstname']} {$admin['Lastname']}"
    );

    $jsNotification = ['type'=>'success','message'=>'Admin deleted successfully!'];
}

        $_SESSION['flash'] = $jsNotification;
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

/* ================= LOAD ADMINS ================= */
$result = $conn->query("SELECT * FROM admin ORDER BY adminID ASC");
while ($row = $result->fetch_assoc()) {
    $admins[] = $row;
}

if (isset($_SESSION['flash'])) {
    $jsNotification = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
$conn->close();
?>






<!DOCTYPE html>

<head>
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
            <input type="text" id="searchInput" class="form-control" placeholder=" Search by name or email">
        </div>

        <div class="d-flex gap-2">
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#importModal" style="background-color:#04310a;">
        <i class="bi bi-upload"></i> Import
        </button>

           <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addModal" 
            style="background-color: #04310a; height: 38px; padding: 0 12px;">
        <i class="bi bi-plus-circle"></i> Add 
    </button>
        </div>
    </div>

    <!-- Admin Table -->
    <div class="card p-3">
        <table class="table table-hover align-middle" id="adminTable">
            <thead class="table-white">
                <tr>
                    <th>ID</th><th>Firstname</th><th>Lastname</th><th>Email</th><th width="100">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?= htmlspecialchars($admin['admID']) ?></td>
                    <td><?= htmlspecialchars($admin['Firstname']) ?></td>
                    <td><?= htmlspecialchars($admin['Lastname']) ?></td>
                    <td><?= htmlspecialchars($admin['Email']) ?></td>
                    
                    <td>
                        <button class="btn btn-white btn-sm" onclick="editAdmin(<?= htmlspecialchars(json_encode($admin)) ?>)">
                            <i class="bi bi-pencil"style="color:blue;" title="Edit"></i>
                        </button>

                        <form method="post" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this admin?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $admin['adminID'] ?>">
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

<!-- ADD ADMIN MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
<form method="post" class="p-3" onsubmit="return checkPhoneLength(this)">


        <input type="hidden" name="action" value="create">
        <h6 class="mb-2 text-center">Add Admin</h6>
        <div class="row g-2">
            <div class="col-12">
<input type="text" class="form-control" name="admID" placeholder="Admin ID" required>
</div>
          <div class="col-12"><input type="text" class="form-control" name="firstname" placeholder="Firstname" required></div>
          <div class="col-12"><input type="text" class="form-control" name="lastname" placeholder="Lastname" required></div>
          <div class="col-12"><input type="text" class="form-control" name="middlename" placeholder="Middlename"></div>
          <div class="col-12"><input type="text" class="form-control" name="suffix" placeholder="Suffix"></div>
          <div class="col-12"><input type="email" class="form-control" name="email" placeholder="Email" required></div>
<div class="col-12">
    
         

</div>


          <div class="col-12 position-relative">
                    <div class="alert alert-info p-2">
Default password: <b>@Admin01</b>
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

<!-- EDIT ADMIN MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
<form method="post" class="p-3" onsubmit="return checkPhoneLength(this)">

        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" id="edit-id">
        <h6 class="mb-2 text-center">Edit Admin</h6>
        <div class="row g-2">
            <div class="col-12">
<label>Admin ID</label>
<input type="text" class="form-control" name="admID" id="edit-admID" required>
</div>
          <div class="col-12"><label>Firstname</label><input type="text" class="form-control" name="firstname" id="edit-firstname" required></div>
          <div class="col-12"><label>Lastname</label><input type="text" class="form-control" name="lastname" id="edit-lastname" required></div>
          <div class="col-12"><label>Middlename</label><input type="text" class="form-control" name="middlename" id="edit-middlename"></div>
          <div class="col-12"><label>Suffix</label><input type="text" class="form-control" name="suffix" id="edit-suffix"></div>
          <div class="col-12"><label>Email</label><input type="email" class="form-control" name="email" id="edit-email" required></div>
          <div class="col-12">


          </div>
        </div>
        <div class="text-end mt-3">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const notification = <?php echo json_encode($jsNotification); ?>;
if (notification) alert(notification.message);

function editAdmin(admin) {
    document.getElementById('edit-id').value = admin.adminID;
    document.getElementById('edit-admID').value = admin.admID || '';
    document.getElementById('edit-firstname').value = admin.Firstname || '';
    document.getElementById('edit-lastname').value = admin.Lastname || '';
    document.getElementById('edit-middlename').value = admin.Middlename || '';
    document.getElementById('edit-suffix').value = admin.Suffix || '';
    document.getElementById('edit-email').value = admin.Email || '';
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
  document.querySelectorAll('#adminTable tbody tr').forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
  });
});

function validatePhone(input) {
    // Numbers only
    input.value = input.value.replace(/[^0-9]/g, '');

    // Limit to 11 digits
    if (input.value.length > 11) {
        input.value = input.value.slice(0, 11);
    }

    // Determine which error label to show
    let error = (input.id === "edit-phone") 
        ? document.getElementById("edit-phone-error") 
        : document.getElementById("phone-error");

    // Show error if 1–10 digits
    if (input.value.length > 0 && input.value.length < 11) {
        error.classList.remove("d-none");
    } 
    else {
        error.classList.add("d-none");
    }
}




function checkPhoneLength(form) {
    const phone = form.querySelector('input[name="phone"]').value;

    if (phone.length !== 11) {
        alert("Phone number must be exactly 11 digits.");
        return false;
    }
    return true;
}





</script>
<!-- IMPORT EXCEL MODAL -->
<div class="modal fade" id="importModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">

      <form method="post" enctype="multipart/form-data" class="p-3">

        <h6 class="text-center mb-3">Import Admin Excel</h6>

        <div class="mb-3 text-center">
            <a href="download_template.php?type=admin" class="btn btn-success btn-sm">
                <i class="bi bi-download"></i> Download Format
            </a>
        </div>

        <div class="mb-3">
            <input type="file" name="excelFile" class="form-control" accept=".xlsx,.xls" required>
        </div>

        <div class="text-end">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-dark btn-sm" style="background-color:#04310a;">
                Import
            </button>
        </div>

      </form>

    </div>
  </div>
</div>
</body>
</html>