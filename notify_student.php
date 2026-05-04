<?php
session_start();
include 'db.php';

if(empty($_SESSION['user']) || $_SESSION['role'] !== 'instructor'){
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD']=="POST"){
    $requestID = $_POST['requestID'];
    $status = $_POST['status']; // Approved or Rejected

    // Fetch the makeup request details
    $stmt = $conn->prepare("SELECT SectionID, CurriculumID, ClassType, MakeupDate, StartTime, EndTime FROM makeup_requests WHERE RequestID=?");
    $stmt->bind_param("i", $requestID);
    $stmt->execute();
    $request = $stmt->get_result()->fetch_assoc();

    // Update student_notifications
    $update = $conn->prepare("
        UPDATE student_notifications
        SET Response=?  -- or add a new column NotificationStatus if preferred
        WHERE SectionID=? AND CurriculumID=? AND ClassType=? AND MakeupDate=? AND StartTime=? AND EndTime=?
    ");
    $update->bind_param(
        "siissss",
        $status,
        $request['SectionID'],
        $request['CurriculumID'],
        $request['ClassType'],
        $request['MakeupDate'],
        $request['StartTime'],
        $request['EndTime']
    );

    if($update->execute()){
        header("Location: ".$_SERVER['HTTP_REFERER']); // go back to previous page
        exit();
    } else {
        die("Error sending notification: ".$update->error);
    }
}