<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$type = $_GET['type'] ?? '';

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

switch($type){

/* ================= ADMIN ================= */
case "admin":

$headers = [
    'admID',
    'Firstname',
    'Lastname',
    'Middlename',
    'Suffix',
    'Email'
];

$sample = [
    'Required',
    'Required',
    'Required',
    'Optional',
    'Optional',
    'Required'
];

break;


/* ================= INSTRUCTOR ================= */
case "instructor":

$headers = [
    'insID',
    'Firstname',
    'Lastname',
    'Middlename',
    'Suffix',
    'Email'
];

$sample = [
    'Required',
    'Required',
    'Required',
    'Optional',
    'Optional',
    'Required'
];

break;


/* ================= STUDENT ================= */
case "student":

$headers = [
    'maID','Firstname','Lastname','Middlename','Suffix',
    'Email','Course','Section','Year_lvl'
];

$sample = [
    'Required','Required','Required','Optional','Optional',
    'Required','Required','Required','Required'
];

break;


/* ================= ROOM TYPES ================= */
case "roomtype":

$headers = ['RoomTypeName'];
$sample = ['Required'];

break;


/* ================= ROOMS ================= */
case "room":

$headers = [
'RoomName','RoomTypeName'
];

$sample = [
'Required','Required'
];

break;


/* ================= COURSES ================= */
case "course":

$headers = [
'CourseCode','CourseName','NoOfYears','NoOfSemesters'
];

$sample = [
'Required','Required','Maximum 4','Maximum 2'
];

break;


/* ================= CURRICULUM ================= */
case "curriculum":

$headers = [
'SubjectCode','SubjectName','Units','ColorCode','RoomTypeName'
];

$sample = [
'Required','Required','Maximum 3','Optional','Required'
];

break;

default:
die("Invalid template type");
}


/* WRITE HEADER */
$sheet->fromArray($headers, NULL, 'A1');

/* SAMPLE ROW */
$sheet->fromArray($sample, NULL, 'A2');


$fileName = $type . "_template.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;