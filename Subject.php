<?php
include 'db.php';
include 'session_timeout.php';
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// ================== ADD SUBJECT ==================
if (isset($_POST['addSubject'])) {

    // Prevent duplicate Subject Code or Name within the same Course
    $check = $conn->prepare("
        SELECT 1 FROM subjects 
        WHERE (SubjectCode = ? OR SubjectName = ?) 
    ");
    $check->bind_param("ss", $_POST['SubjectCode'], $_POST['SubjectName']);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Duplicate found: Subject Code or Subject Name already exists.'); 
        window.location='Subject.php';</script>";
        exit;
    }
    $check->close();

    $query = "INSERT INTO subjects (SubjectCode, SubjectName, Units, RoomTypeID, ColorCode)
              VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    if (!$stmt) die("Prepare failed (addSubject): " . $conn->error);

    $stmt->bind_param(
        "ssiss",
        $_POST['SubjectCode'],
        $_POST['SubjectName'],
        $_POST['Units'],
        $_POST['RoomTypeID'],
        $_POST['ColorCode']
    );
    if (!$stmt->execute()) die("Execute failed (addSubject): " . $stmt->error);

    header("Location: Subject.php");
    exit;
}

// ==================== IMPORT SUBJECTS ====================
if (isset($_POST['importSubject'])) {
    if (isset($_FILES['excelFile']) && $_FILES['excelFile']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['excelFile']['tmp_name'];

        try {
            $spreadsheet = IOFactory::load($tmpName);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            // Validate Header (now only 5 columns)
            $header = $rows[1];
            if (
                trim($header['A']) !== 'SubjectCode' ||
                trim($header['B']) !== 'SubjectName' ||
                trim($header['C']) !== 'Units' ||
                trim($header['D']) !== 'RoomTypeID' ||
                trim($header['E']) !== 'ColorCode'
            ) {
                echo "<script>alert('Invalid Excel format.'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
                exit;
            }

            $countImported = 0;
            $countDuplicate = 0;

            foreach ($rows as $index => $row) {
                if ($index == 1) continue; // skip header

                $subjectCode  = trim($row['A']);
                $subjectName  = trim($row['B']);
                $units        = trim($row['C']);
                $roomTypeID   = trim($row['D']);
                $colorCode    = trim($row['E']);

                if ($subjectCode == '' || $subjectName == '') continue;

                // Prevent Duplicate Code or Name
                $check = $conn->prepare("
                    SELECT 1 FROM subjects 
                    WHERE SubjectCode = ? OR SubjectName = ?
                ");
                $check->bind_param("ss", $subjectCode, $subjectName);
                $check->execute();
                $check->store_result();

                if ($check->num_rows > 0) {
                    $countDuplicate++;
                    $check->close();
                    continue;
                }
                $check->close();

                // Insert
                $stmt = $conn->prepare("INSERT INTO subjects (SubjectCode, SubjectName, Units, RoomTypeID, ColorCode)
                                        VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssiss", $subjectCode, $subjectName, $units, $roomTypeID, $colorCode);
                $stmt->execute();
                $countImported++;
            }

            $message = $countImported > 0
                ? "Imported {$countImported} subjects. Skipped {$countDuplicate} duplicates."
                : "No new subjects. {$countDuplicate} duplicates found.";

            echo "<script>alert('{$message}'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
            exit;

        } catch (Exception $e) {
            echo "<script>alert('Import error: " . addslashes($e->getMessage()) . "'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Please upload a valid Excel file.'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
}


// ================== UPDATE SUBJECT ==================
if (isset($_POST['updateSubject'])) {

    // Prevent duplicate Code or Name (except itself)
    $check = $conn->prepare("
        SELECT 1 FROM subjects 
        WHERE (SubjectCode = ? OR SubjectName = ?)
        AND SubjectID != ?
    ");
    $check->bind_param("ssi", $_POST['SubjectCode'], $_POST['SubjectName'], $_POST['SubjectID']);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Duplicate detected: Code or Name already used.'); 
        window.location='Subject.php';</script>";
        exit;
    }
    $check->close();

    $query = "UPDATE subjects 
              SET SubjectCode=?, SubjectName=?, Units=?, RoomTypeID=?, ColorCode=? 
              WHERE SubjectID=?";
    $stmt = $conn->prepare($query);
    if (!$stmt) die("Prepare failed (updateSubject): " . $conn->error);

    $stmt->bind_param(
        "ssissi",
        $_POST['SubjectCode'],
        $_POST['SubjectName'],
        $_POST['Units'],
        $_POST['RoomTypeID'],
        $_POST['ColorCode'],
        $_POST['SubjectID']
    );
    if (!$stmt->execute()) die("Execute failed (updateSubject): " . $stmt->error);

    header("Location: Subject.php");
    exit;
}

// ================== DELETE SUBJECT ==================
if (isset($_GET['delete'])) {
    $subjectID = (int)$_GET['delete'];

    // List of related tables
    $relatedTables = [
        'teachersubjects' => 'SubjectID',
        'curriculum'      => 'SubjectID',
    ];

    $isUsed = false;

    foreach ($relatedTables as $table => $column) {
        $stmt = $conn->prepare("SELECT 1 FROM $table WHERE $column = ? LIMIT 1");
        $stmt->bind_param("i", $subjectID);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $isUsed = true;
            $stmt->close();
            break;
        }
        $stmt->close();
    }

    if ($isUsed) {
        echo "<script>
            alert('Cannot delete: This subject is used in other records.');
            window.location='Subject.php';
        </script>";
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM subjects WHERE SubjectID = ?");
    $stmt->bind_param("i", $subjectID);
    if ($stmt->execute()) {
        echo "<script>alert('Subject deleted.'); window.location='Subject.php';</script>";
    } else {
        echo "<script>alert('Delete error: " . addslashes($stmt->error) . "'); window.location='Subject.php';</script>";
    }
    $stmt->close();
    exit;
}

// ================== FETCH ROOM TYPES ==================
$roomTypes = $conn->query("SELECT * FROM roomtypes ORDER BY RoomTypeName");
if (!$roomTypes) die("Query failed (fetch roomTypes): " . $conn->error);

// ================== FETCH SUBJECTS ==================
$subjects = $conn->query("
    SELECT s.*, r.RoomTypeName
    FROM subjects s
    LEFT JOIN roomtypes r ON s.RoomTypeID = r.RoomTypeID
    ORDER BY s.SubjectCode
");
if (!$subjects) die("Query failed (fetch subjects): " . $conn->error);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Subjects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
    <style>
      body {
            background-color: #fff6ea;
        }
        .content { margin: 0 60px; padding: 20px 0; box-sizing: border-box; }
        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .table-controls .form-control { max-width: 300px; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <?php include 'topbar.php'; ?>
    

    <?php include 'Cpanel.php'; ?>

    <div class="content">

     <div class="table-controls">
    <input type="text" id="searchInput" class="form-control" placeholder="Search subject...">

   



    <div class="d-flex">
        <!-- Import Button -->
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="excelFile" id="importFile" accept=".xlsx,.xls" hidden onchange="this.form.submit()">
            <button type="button" class="btn btn-dark d-flex align-items-center gap-1 px-3 me-2"
                    onclick="document.getElementById('importFile').click()"style = "background-color: #04310a;">
                <i class="bi bi-upload fs-6"></i> <span>Import</span>
            </button>
            <input type="hidden" name="importSubject" value="1">
        </form>

        <!-- Add Subject Button -->
        <button class="btn btn-dark d-flex align-items-center gap-1 px-3" data-bs-toggle="modal" data-bs-target="#addSubjectModal"style = "background-color: #04310a;"style = "background-color: #04310a;">
            <i class="bi bi-plus-circle fs-6"></i> <span>Add</span>
        </button>
    </div>
</div>



        <!-- SUBJECT TABLE -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Subject List</h5>
                <div class="table-responsive">
                    <table class="table  align-middle text-center" id="subjectTable">
                        <thead class="table-white">
                            <tr>
                                <th>ID</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Units</th>
                                <th>Room Type</th>
                                <th>Color</th>
                                <th width="100">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $subjects->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['SubjectID'] ?></td>
                                <td><?= htmlspecialchars($row['SubjectCode']) ?></td>
                                <td><?= htmlspecialchars($row['SubjectName']) ?></td>
                                <td><?= $row['Units'] ?></td>
                                <td><?= htmlspecialchars($row['RoomTypeName']) ?></td>
                                <td>
                                    <div style="width:30px; height:20px; margin:auto; background:<?= htmlspecialchars($row['ColorCode'] ?: '#000000') ?>; border:1px solid #ccc;"></div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['SubjectID'] ?>">
                                        <i class="bi bi-pencil"style="color:blue;" title="Edit"></i>
                                    </button>
                                    <a href="?delete=<?= $row['SubjectID'] ?>" class="btn btn-sm btn-white" onclick="return confirm('Delete this subject?')">
                                        <i class="bi bi-trash"style="color:red;" title="Delete"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- EDIT MODAL -->
                            <div class="modal fade" id="editModal<?= $row['SubjectID'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST">
                                            <div class="modal-header bg-white text-dark">
                                                <h5 class="modal-title">Edit Subject</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="SubjectID" value="<?= $row['SubjectID'] ?>">

                                                <div class="mb-3">
                                                    <label class="form-label">Subject Code</label>
                                                    <input type="text" name="SubjectCode" class="form-control" value="<?= htmlspecialchars($row['SubjectCode']) ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Subject Name</label>
                                                    <input type="text" name="SubjectName" class="form-control" value="<?= htmlspecialchars($row['SubjectName']) ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Units</label>
                                                    <input type="number" name="Units" class="form-control" value="<?= $row['Units'] ?>" min="0" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Room Type</label>
                                                    <select name="RoomTypeID" class="form-select" required>
                                                        <?php
                                                        $roomTypeRes = $conn->query("SELECT * FROM roomtypes ORDER BY RoomTypeName");
                                                        while ($rt = $roomTypeRes->fetch_assoc()):
                                                        ?>
                                                            <option value="<?= $rt['RoomTypeID'] ?>" <?= ($rt['RoomTypeID'] == $row['RoomTypeID']) ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($rt['RoomTypeName']) ?>
                                                            </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Color</label>
                                                    <input type="color" name="ColorCode" value="<?= htmlspecialchars($row['ColorCode'] ?: '#000000') ?>" class="form-control form-control-color">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" name="updateSubject" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ADD SUBJECT MODAL -->
<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-white text-dark">
                    <h5 class="modal-title">Add New Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="SubjectCode" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="SubjectName" class="form-control" required>
                    </div>

                    <div class="mb-3">
    <label class="form-label">Units</label>
    <input type="number" name="Units" class="form-control" min="0" max="3" value="3" required>
</div>


                    <div class="mb-3">
                        <label class="form-label">Room Type</label>
                        <select name="RoomTypeID" class="form-select" required>
                            <option value="">Select</option>
                            <?php $roomTypes->data_seek(0); while ($rt = $roomTypes->fetch_assoc()): ?>
                                <option value="<?= $rt['RoomTypeID'] ?>"><?= htmlspecialchars($rt['RoomTypeName']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
 
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <input type="color" name="ColorCode" class="form-control form-control-color" value="#000000">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="addSubject" class="btn btn-success">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SEARCH FUNCTION -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    var filter = this.value.toLowerCase();
    var rows = document.querySelectorAll("#subjectTable tbody tr");
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>