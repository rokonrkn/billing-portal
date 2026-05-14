<?php
include 'db.php';

$id = $_GET['id'];

$bill = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT bills.*, patients.mrn, patients.patient_name
FROM bills
LEFT JOIN patients ON patients.id = bills.patient_id
WHERE bills.id='$id'
"));

$items = mysqli_query($conn, "SELECT * FROM bill_items WHERE bill_id='$id'");
?>

<!DOCTYPE html>

            <h2 class="text-center">Hospital Manual Bill</h2>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
            <hr>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Bill No:</strong>
                    <?= $bill['bill_no']; ?>
                </div>

                <div class="col-md-6 text-end">
                    <strong>Date:</strong>
                    <?= $bill['created_at']; ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>MRN:</strong>
                    <?= $bill['mrn']; ?>
                </div>

                <div class="col-md-6">
                    <strong>Patient:</strong>
                    <?= $bill['patient_name']; ?>
                </div>
            </div>

            <table class="table table-bordered">
                <tr>
                    <th>Service</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>

                <?php while($item = mysqli_fetch_assoc($items)) { ?>

                <tr>
                    <td><?= $item['item_name']; ?></td>
                    <td><?= $item['qty']; ?></td>
                    <td><?= $item['price']; ?></td>
                    <td><?= $item['total']; ?></td>
                </tr>

                <?php } ?>

            </table>


             <div class="row">
                <div class="col-md-4 offset-md-8">

                    <table class="table table-bordered">
                        <tr>
                            <th>Grand Total</th>
                            <td><?= $bill['grand_total']; ?></td>
                        </tr>

                        <tr>
                            <th>Paid</th>
                            <td><?= $bill['paid_amount']; ?></td>
                        </tr>

                        <tr>
                            <th>Due</th>
                            <td><?= $bill['due_amount']; ?></td>
                        </tr>
                    </table>

                </div>
            </div>

            <a href="bill_pdf.php?id=<?= $bill['id']; ?>"
   target="_blank"
   class="btn btn-danger">

    PDF Print

</a>

        </div>

    </div>

</div>

</body>
</html>