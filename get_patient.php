<?php

include 'db.php';

if(isset($_GET['mrn'])){

    $mrn = $_GET['mrn'];

    $stmt = $conn->prepare("
        SELECT * FROM patients
        WHERE mrn = ?
    ");

    $stmt->bind_param("s", $mrn);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        echo json_encode([
            'status' => 1,
            'data' => $row
        ]);

    } else {

        echo json_encode([
            'status' => 0
        ]);
    }
}
?>