<?php
include 'db.php';

$patient_id  = $_POST['patient_id'];
$grand_total = $_POST['grand_total'];
$paid_amount = $_POST['paid_amount'];
$due_amount  = $_POST['due_amount'];

$status = ($due_amount > 0) ? 'Due' : 'Paid';

$bill_no = '' . time();

$stmt = $conn->prepare("INSERT INTO bills(
    bill_no,
    patient_id,
    grand_total,
    paid_amount,
    due_amount,
    payment_status,
    created_by
)
VALUES(?,?,?,?,?,?,?)");

$user = 'admin';

$stmt->bind_param(
    "sidddss",
    $bill_no,
    $patient_id,
    $grand_total,
    $paid_amount,
    $due_amount,
    $status,
    $user
);

$stmt->execute();

$bill_id = $conn->insert_id;

$item_name = $_POST['item_name'];
$qty       = $_POST['qty'];
$price     = $_POST['price'];
$total     = $_POST['total'];

for($i=0; $i<count($item_name); $i++) {

    $stmt2 = $conn->prepare("INSERT INTO bill_items(
        bill_id,
        item_name,
        qty,
        price,
        total
    ) VALUES(?,?,?,?,?)");

    $stmt2->bind_param(
        "isidd",
        $bill_id,
        $item_name[$i],
        $qty[$i],
        $price[$i],
        $total[$i]
    );

    $stmt2->execute();
}

header("Location: bill_view.php?id=$bill_id");
exit;
?>