<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>All Bills</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            Bill History
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th>Bill No</th>
                    <th>MRN</th>
                    <th>Patient</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Due</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                 <?php
                $q = mysqli_query($conn, "
                SELECT bills.*, patients.mrn, patients.patient_name
                FROM bills
                LEFT JOIN patients ON patients.id = bills.patient_id
                ORDER BY bills.id DESC
                ");

                while($row = mysqli_fetch_assoc($q)) {
                ?>

                <tr>
                    <td><?= $row['bill_no']; ?></td>
                    <td><?= $row['mrn']; ?></td>
                    <td><?= $row['patient_name']; ?></td>
                    <td><?= $row['grand_total']; ?></td>
                    <td><?= $row['paid_amount']; ?></td>
                    <td><?= $row['due_amount']; ?></td>
                    <td><?= $row['payment_status']; ?></td>
                    <td>
                        <a href="bill_view.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">
                            View
                        </a>
                    </td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>