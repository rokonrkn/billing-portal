<?php
include 'db.php';

$mrn = $_POST['mrn'];
$patient_name = $_POST['patient_name'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$address = $_POST['address'];

$stmt = $conn->prepare("INSERT INTO patients(mrn, patient_name, phone, gender, age, address)
VALUES(?,?,?,?,?,?)");

$stmt->bind_param("ssssss", $mrn, $patient_name, $phone, $gender, $age, $address);

if($stmt->execute()) {
    header("Location: patient_list.php");
} else {
    echo "Error";
}
?>