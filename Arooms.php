<?php
include 'db.php';
include 'session_timeout.php';

require __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

/* ================= ACTIVITY LOG ================= */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function logActivity($conn, $action) {
    $email = $_SESSION['email'] ?? 'system';
    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (user_email, action) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $email, $action);
    $stmt->execute();
    $stmt->close();
}

/* ================= ADD ROOM TYPE ================= */
if (isset($_POST['addRoomType'])) {
    $roomTypeName = trim($_POST['RoomTypeName']);

    $check = $conn->prepare("SELECT 1 FROM roomtypes WHERE LOWER(TRIM(RoomTypeName)) = LOWER(TRIM(?))");
    $check->bind_param("s", $roomTypeName);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Room Type already exists!'); window.location.href='{$_SERVER['PHP_SELF']}';</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO roomtypes (RoomTypeName, IsArchived) VALUES (?, 0)");
    $stmt->bind_param("s", $roomTypeName);
    $stmt->execute();

    logActivity($conn, "Added room type: $roomTypeName");

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


/* ================= IMPORT ROOM TYPES ================= */
if (isset($_POST['importRoomType'])) {
    if ($_FILES['excelFile']['error'] === UPLOAD_ERR_OK) {
        $sheet = IOFactory::load($_FILES['excelFile']['tmp_name'])->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        if (trim($rows[1]['A']) !== 'RoomTypeName') {
            echo "<script>alert('Invalid Excel file.'); window.location.href='{$_SERVER['PHP_SELF']}';</script>";
            exit;
        }

        foreach ($rows as $i => $row) {
            if ($i == 1) continue;
            $roomTypeName = trim($row['A']);
            if ($roomTypeName === '') continue;

            $check = $conn->prepare("SELECT 1 FROM roomtypes WHERE RoomTypeName=?");
            $check->bind_param("s", $roomTypeName);
            $check->execute();
            $check->store_result();

            if ($check->num_rows === 0) {
                $stmt = $conn->prepare("INSERT INTO roomtypes (RoomTypeName, IsArchived) VALUES (?,0)");
                $stmt->bind_param("s", $roomTypeName);
                $stmt->execute();

                logActivity($conn, "Imported room type: $roomTypeName");
            }
        }
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

/* ================= UPDATE ROOM TYPE ================= */
if (isset($_POST['updateRoomType'])) {
    $roomTypeName = trim($_POST['RoomTypeName']);
    $roomTypeID   = $_POST['RoomTypeID'];

    $stmt = $conn->prepare("UPDATE roomtypes SET RoomTypeName=? WHERE RoomTypeID=?");
    $stmt->bind_param("si", $roomTypeName, $roomTypeID);
    $stmt->execute();

    logActivity($conn, "Updated room type to: $roomTypeName");

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ================= DELETE ROOM TYPE (WITH CHECKS) ================= */
if (isset($_GET['deleteType'])) {
    $id = (int) $_GET['deleteType'];

    $checkRoom = $conn->prepare("SELECT 1 FROM rooms WHERE RoomTypeID=? LIMIT 1");
    $checkRoom->bind_param("i", $id);
    $checkRoom->execute();
    $checkRoom->store_result();

    $checkSubject = $conn->prepare("SELECT 1 FROM subjects WHERE RoomTypeID=? LIMIT 1");
    $checkSubject->bind_param("i", $id);
    $checkSubject->execute();
    $checkSubject->store_result();

    if ($checkRoom->num_rows > 0 || $checkSubject->num_rows > 0) {
        echo "<script>
            alert('Cannot delete this Room Type because it is still used by existing Rooms or Subjects.');
            window.location.href='{$_SERVER['PHP_SELF']}';
        </script>";
        exit;
    }

    $get = $conn->prepare("SELECT RoomTypeName FROM roomtypes WHERE RoomTypeID=?");
    $get->bind_param("i", $id);
    $get->execute();
    $type = $get->get_result()->fetch_assoc();
    $get->close();

    $stmt = $conn->prepare("DELETE FROM roomtypes WHERE RoomTypeID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    logActivity($conn, "Deleted room type: {$type['RoomTypeName']}");

    echo "<script>alert('Room Type deleted successfully.'); window.location.href='{$_SERVER['PHP_SELF']}';</script>";
    exit;
}

/* ================= ADD ROOM ================= */
if (isset($_POST['addRoom'])) {
    $roomName = trim($_POST['RoomName']);
    $roomTypeID = (int) $_POST['RoomTypeID'];

    $check = $conn->prepare("SELECT 1 FROM rooms WHERE LOWER(RoomName)=LOWER(?) AND IsArchived=0");
    $check->bind_param("s", $roomName);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Room name already exists!');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO rooms (RoomName, RoomTypeID, IsArchived) VALUES (?, ?, 0)");
        $stmt->bind_param("si", $roomName, $roomTypeID);
        $stmt->execute();

        logActivity($conn, "Added room: $roomName");

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

/* ================= IMPORT ROOMS ================= */
if (isset($_POST['importRoom'])) {

    if ($_FILES['excelFile']['error'] === UPLOAD_ERR_OK) {

        $sheet = IOFactory::load($_FILES['excelFile']['tmp_name'])->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        if (trim($rows[1]['A']) !== 'RoomName' || trim($rows[1]['B']) !== 'RoomTypeName') {
            echo "<script>alert('Invalid Excel format.'); window.location.href='{$_SERVER['PHP_SELF']}';</script>";
            exit;
        }

        foreach ($rows as $i => $row) {

            if ($i == 1) continue;

            $roomName = trim($row['A']);
            $roomTypeName = trim($row['B']);

            if ($roomName == '' || $roomTypeName == '') continue;

            // get room type id
            $type = $conn->prepare("SELECT RoomTypeID FROM roomtypes WHERE RoomTypeName=?");
            $type->bind_param("s", $roomTypeName);
            $type->execute();
            $result = $type->get_result()->fetch_assoc();

            if (!$result) continue;

            $roomTypeID = $result['RoomTypeID'];

            // check duplicate room
            $check = $conn->prepare("SELECT 1 FROM rooms WHERE RoomName=?");
            $check->bind_param("s", $roomName);
            $check->execute();
            $check->store_result();

            if ($check->num_rows == 0) {

                $stmt = $conn->prepare("INSERT INTO rooms (RoomName, RoomTypeID, IsArchived) VALUES (?, ?, 0)");
                $stmt->bind_param("si", $roomName, $roomTypeID);
                $stmt->execute();

                logActivity($conn, "Imported room: $roomName");
            }
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

/* ================= UPDATE ROOM ================= */
if (isset($_POST['updateRoom'])) {
    $get = $conn->prepare("SELECT RoomName FROM rooms WHERE RoomID=?");
    $get->bind_param("i", $_POST['RoomID']);
    $get->execute();
    $old = $get->get_result()->fetch_assoc();

    $stmt = $conn->prepare("UPDATE rooms SET RoomName=?, RoomTypeID=? WHERE RoomID=?");
    $stmt->bind_param("sii", $_POST['RoomName'], $_POST['RoomTypeID'], $_POST['RoomID']);
    $stmt->execute();

    logActivity($conn, "Updated room: {$old['RoomName']} → {$_POST['RoomName']}");

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ================= DELETE ROOM (WITH CHECK) ================= */
if (isset($_GET['deleteRoom'])) {
    $id = (int) $_GET['deleteRoom'];

    $check = $conn->prepare("SELECT 1 FROM classschedules WHERE RoomID=? LIMIT 1");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>
            alert('Cannot delete this Room because it is still used in the Class Schedule.');
            window.location.href='{$_SERVER['PHP_SELF']}';
        </script>";
        exit;
    }

    $get = $conn->prepare("SELECT RoomName FROM rooms WHERE RoomID=?");
    $get->bind_param("i", $id);
    $get->execute();
    $room = $get->get_result()->fetch_assoc();

    $stmt = $conn->prepare("DELETE FROM rooms WHERE RoomID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    logActivity($conn, "Deleted room: {$room['RoomName']}");

    echo "<script>alert('Room deleted successfully.'); window.location.href='{$_SERVER['PHP_SELF']}';</script>";
    exit;
}






?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Room Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
</head>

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

<body class='bg-White'></body>
<?php include 'sidebar.php'; ?>

<div class="main-content">
    <?php include 'topbar.php'; ?>




<div class="content">
<div class="container py-4">
<div class="row g-4">

    <!-- ROOM TYPES -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
            <div class=" bg-white text-black  fs-4">
                <h4 class="card-title">Classroom Types</h4>
            </div>
            <div class="card-body">
                <div class="d-flex mb-3">
                        <input type="text" id="searchType" class="form-control me-2" placeholder="Search Room Type...">
               

                    <button
class="btn btn-dark d-flex align-items-center gap-1 px-3 me-2"
data-bs-toggle="modal"
data-bs-target="#importRoomTypeModal"
style="background:#04310a;">

<i class="bi bi-upload"></i>
<span>Import</span>

</button>
                 <button type="button"
        class="btn btn-dark d-flex align-items-center gap-1 px-3"
        data-bs-toggle="modal"
        data-bs-target="#addTypeModal"
        style="background-color:#04310a; height:38px;">
    <i class="bi bi-plus-circle fs-6"></i>
    <span>Add</span>
</button>
</div>
<div class="modal fade" id="importRoomTypeModal">

<div class="modal-dialog modal-sm modal-dialog-centered">
<div class="modal-content">

<form method="post" enctype="multipart/form-data" class="p-3">

<input type="hidden" name="importRoomType" value="1">

<h6 class="text-center mb-3">Import Room Types</h6>

<div class="text-center mb-3">

<a href="download_template.php?type=roomtype" class="btn btn-success btn-sm">

<i class="bi bi-download"></i> Download Format

</a>

</div>

<input type="file"
name="excelFile"
class="form-control mb-3"
accept=".xlsx,.xls"
required>

<div class="text-end">

<button type="button"
class="btn btn-secondary btn-sm"
data-bs-dismiss="modal">
Cancel
</button>

<button class="btn btn-dark btn-sm" style="background:#04310a;">
Import
</button>

</div>

</form>

</div>
</div>
</div>

        <table class="table  table-sm align-middle" id="typeTable">
                    <thead class="table-white">
                        <tr>
                            
                            <th>Classroom Type</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM roomtypes ORDER BY RoomTypeID ASC");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                              
                                <td>{$row['RoomTypeName']}</td>
                                <td>
                                    <button class='btn btn-white btn-sm' data-bs-toggle='modal' data-bs-target='#editType".$row['RoomTypeID']."'><i class='bi bi-pencil' style='color:blue;'title='Edit'></i></button>
                                    <a href='?deleteType=".$row['RoomTypeID']."' class='btn btn-white btn-sm' onclick=\"return confirm('Are you sure you want to delete this Room Type?')\"><i class='bi bi-trash'style='color:red;
                                    'title='Delete'></i></a>
                                </td>
                            </tr>";

                            echo "
                            <div class='modal fade' id='editType{$row['RoomTypeID']}' tabindex='-1'>
                                <div class='modal-dialog'>
                                    <div class='modal-content'>
                                        <form method='post'>
                                            <div class='modal-header'><h5>Edit Room Type</h5></div>
                                            <div class='modal-body'>
                                                <input type='hidden' name='RoomTypeID' value='{$row['RoomTypeID']}'>
                                                <input type='text' name='RoomTypeName' class='form-control' value='{$row['RoomTypeName']}' required>
                                            </div>
                                            <div class='modal-footer'>
                                                <button name='updateRoomType' class='btn btn-primary'>Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>

    <!-- ROOMS -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
            <div class=" bg-white text-black fs-4"> 
                 <h4 class="card-title" >Classrooms</h4>
            </div>
         
                <div class="d-flex mb-3 mt-4 ">
                    <input type="text" id="searchRoom" class="form-control me-2" placeholder="Search Room...">
                 

                  <button
class="btn btn-dark d-flex align-items-center gap-1 px-3 me-2"
data-bs-toggle="modal"
data-bs-target="#importRoomModal"
style="background:#04310a;">

<i class="bi bi-upload"></i>
<span>Import</span>

</button>
                     <button type="button"
        class="btn btn-dark d-flex align-items-center gap-1 px-3"
        data-bs-toggle="modal"
        data-bs-target="#addRoomModal"
        style="background-color:#04310a; height:38px;">
    <i class="bi bi-plus-circle fs-6"></i>
    <span>Add</span>
</button>

                </div>

                <div class="modal fade" id="importRoomModal">

<div class="modal-dialog modal-sm modal-dialog-centered">
<div class="modal-content">

<form method="post" enctype="multipart/form-data" class="p-3">

<input type="hidden" name="importRoom" value="1">

<h6 class="text-center mb-3">Import Rooms</h6>

<div class="text-center mb-3">

<a href="download_template.php?type=room" class="btn btn-success btn-sm">

<i class="bi bi-download"></i> Download Format

</a>

</div>

<input type="file"
name="excelFile"
class="form-control mb-3"
accept=".xlsx,.xls"
required>

<div class="text-end">

<button type="button"
class="btn btn-secondary btn-sm"
data-bs-dismiss="modal">
Cancel
</button>

<button class="btn btn-dark btn-sm" style="background:#04310a;">
Import
</button>

</div>

</form>

</div>
</div>
</div>

                <table class="table  table-sm align-middle" id="roomTable">
                    <thead class="table-white">
                        <tr>
                           
                            <th>Classroom</th>
                            <th>Type</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT r.RoomID, r.RoomName, t.RoomTypeName, t.RoomTypeID
                                                FROM rooms r INNER JOIN roomtypes t ON r.RoomTypeID=t.RoomTypeID ORDER BY r.RoomID ASC");
                        while ($r = $result->fetch_assoc()) {
                          echo "<tr>

<td>{$r['RoomName']}</td>
<td>{$r['RoomTypeName']}</td>

<td>
<div class='d-flex align-items-center gap-2'>

<a href='room_schedule_view.php?room=".$r['RoomID']."'
class='btn btn-white btn-sm'
title='View Schedule'>
<i class='bi bi-calendar-week' style='color:green;'></i>
</a>

<a href='?deleteRoom=".$r['RoomID']."'
class='btn btn-white btn-sm'
onclick=\"return confirm('Are you sure you want to delete this room?')\"
title='Delete'>
<i class='bi bi-trash' style='color:red;'></i>
</a>

<button class='btn btn-white btn-sm'
data-bs-toggle='modal'
data-bs-target='#editRoom".$r['RoomID']."'
title='Edit'>
<i class='bi bi-pencil' style='color:blue;'></i>
</button>

</div>
</td>

</tr>";

                            echo "
                            <div class='modal fade' id='editRoom{$r['RoomID']}' tabindex='-1'>
                                <div class='modal-dialog'>
                                    <div class='modal-content'>
                                        <form method='post'>
                                            <div class='modal-header'><h5>Edit Room</h5></div>
                                            <div class='modal-body'>
                                                <input type='hidden' name='RoomID' value='{$r['RoomID']}'>
                                                <div class='mb-2'>
                                                    <label>Room Name</label>
                                                    <input type='text' name='RoomName' class='form-control' value='{$r['RoomName']}' required>
                                                </div>
                                                <label>Room Type</label>
                                                <select name='RoomTypeID' class='form-select'>";
                                                    $types = $conn->query("SELECT * FROM roomtypes");
                                                    while ($t = $types->fetch_assoc()) {
                                                        $sel = ($t['RoomTypeID'] == $r['RoomTypeID']) ? 'selected' : '';
                                                        echo "<option value='{$t['RoomTypeID']}' $sel>{$t['RoomTypeName']}</option>";
                                                    }
                                                echo "</select>
                                            </div>
                                            <div class='modal-footer'>
                                                <button name='updateRoom' class='btn btn-primary'>Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- ADD ROOM TYPE MODAL -->
<div class="modal fade" id="addTypeModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header"><h5>Add Room Type</h5></div>
                <div class="modal-body">
                    <input type="text" name="RoomTypeName" class="form-control" placeholder="Room Type Name" required>
                </div>
                <div class="modal-footer">
                    <button name="addRoomType" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ADD ROOM MODAL -->
<div class="modal fade" id="addRoomModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header"><h5>Add Room</h5></div>
                <div class="modal-body">
                    <input type="text" name="RoomName" class="form-control mb-2" placeholder="Room Name" required>
                    <select name="RoomTypeID" class="form-select" required>
                        <option value="">-- Select Type --</option>
                        <?php
                        $types = $conn->query("SELECT * FROM roomtypes");
                        while ($t = $types->fetch_assoc()) {
                            echo "<option value='{$t['RoomTypeID']}'>{$t['RoomTypeName']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button name="addRoom" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('searchType').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    document.querySelectorAll('#typeTable tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
});
document.getElementById('searchRoom').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    document.querySelectorAll('#roomTable tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
});
</script>
   
</body>
</html>