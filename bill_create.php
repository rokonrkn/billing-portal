<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>

    <title>Create Bill</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<?php

include 'db.php';

$patient = null;

if(isset($_GET['patient_id'])){

    $patient_id = $_GET['patient_id'];

    $stmt = $conn->prepare("
        SELECT * FROM patients
        WHERE id = ?
    ");

    $stmt->bind_param("i", $patient_id);

    $stmt->execute();

    $result = $stmt->get_result();

    $patient = $result->fetch_assoc();
}
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Create Manual Bill</h5>
        </div>

        <div class="card-body">

            <form method="POST" action="bill_save.php">

                <!-- <input type="hidden" name="patient_id" id="patient_id"> -->
                 <input
                        type="hidden"
                        name="patient_id"
                        id="patient_id"
                        value="<?= $patient['id'] ?? ''; ?>"
                    >

                <!-- Patient Information -->

                <div class="row">

                    <div class="col-md-3 mb-3">

                        <label class="form-label">MRN No</label>

                        <input
                            type="text"
                            name="mrn"
                            id="mrn"
                            class="form-control"
                            placeholder="Enter MRN"
                            value="<?= $patient['mrn'] ?? ''; ?>"
                            required
                        >

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">Patient Name</label>

                        <input
                            type="text"
                            id="patient_name"
                            class="form-control"
                            value="<?= $patient['patient_name'] ?? ''; ?>"
                            readonly
                        >

                    </div>

                    <div class="col-md-2 mb-3">

                        <label class="form-label">Phone</label>

                        <input
                            type="text"
                            id="phone"
                            class="form-control"
                            value="<?= $patient['phone'] ?? ''; ?>"
                            readonly
                        >

                    </div>

                    <div class="col-md-2 mb-3">

                        <label class="form-label">Gender</label>

                        <input
                            type="text"
                            id="gender"
                            class="form-control"
                            value="<?= $patient['gender'] ?? ''; ?>"
                            readonly
                        >

                    </div>

                    <div class="col-md-2 mb-3">

                        <label class="form-label">Age</label>

                        <input
                            type="text"
                            id="age"
                            class="form-control"
                            value="<?= $patient['age'] ?? ''; ?>"
                            readonly
                        >

                    </div>

                </div>

                <!-- Bill Table -->

                <table class="table table-bordered" id="billTable">

                    <thead class="table-primary">

                        <tr>
                            <th>Service Name</th>
                            <th width="120">Qty</th>
                            <th width="150">Price</th>
                            <th width="150">Total</th>
                            <th width="80">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                <input type="text" name="item_name[]" class="form-control" required>
                            </td>

                            <td>
                                <input type="number" name="qty[]" class="form-control qty" value="1">
                            </td>

                            <td>
                                <input type="number" step="0.01" name="price[]" class="form-control price">
                            </td>

                            <td>
                                <input type="number" step="0.01" name="total[]" class="form-control total" readonly>
                            </td>

                            <td>
                                <button type="button" class="btn btn-danger removeRow">
                                    X
                                </button>
                            </td>

                        </tr>

                    </tbody>

                </table>

                <button type="button" id="addRow" class="btn btn-info mb-3">
                    Add More
                </button>

                <!-- Calculation -->

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label>Grand Total</label>

                        <input
                            type="number"
                            step="0.01"
                            name="grand_total"
                            id="grand_total"
                            class="form-control"
                            readonly
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Paid Amount</label>

                        <input
                            type="number"
                            step="0.01"
                            name="paid_amount"
                            id="paid_amount"
                            class="form-control"
                            value="0"
                        >

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Due Amount</label>

                        <input
                            type="number"
                            step="0.01"
                            name="due_amount"
                            id="due_amount"
                            class="form-control"
                            readonly
                        >

                    </div>

                </div>

                <button class="btn btn-success">
                    Save Bill
                </button>

            </form>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$('#mrn').keyup(function(){

    let mrn = $(this).val();

    if(mrn != ''){

        $.ajax({

            url: 'get_patient.php',
            type: 'GET',
            data: {mrn: mrn},

            success: function(response){

                let data = JSON.parse(response);

                if(data.status == 1){

                    $('#patient_id').val(data.data.id);
                    $('#patient_name').val(data.data.patient_name);
                    $('#phone').val(data.data.phone);
                    $('#gender').val(data.data.gender);
                    $('#age').val(data.data.age);

                } else {

                    $('#patient_id').val('');
                    $('#patient_name').val('');
                    $('#phone').val('');
                    $('#gender').val('');
                    $('#age').val('');
                }
            }
        });
    }

});

$('#addRow').click(function(){

    $('#billTable tbody').append(`

        <tr>

            <td>
                <input type="text" name="item_name[]" class="form-control" required>
            </td>

            <td>
                <input type="number" name="qty[]" class="form-control qty" value="1">
            </td>

            <td>
                <input type="number" step="0.01" name="price[]" class="form-control price">
            </td>

            <td>
                <input type="number" step="0.01" name="total[]" class="form-control total" readonly>
            </td>

            <td>
                <button type="button" class="btn btn-danger removeRow">
                    X
                </button>
            </td>

        </tr>

    `);

});

$(document).on('keyup change', '.qty, .price', function(){

    let row = $(this).closest('tr');

    let qty = parseFloat(row.find('.qty').val()) || 0;

    let price = parseFloat(row.find('.price').val()) || 0;

    let total = qty * price;

    row.find('.total').val(total.toFixed(2));

    calculateGrandTotal();

});

function calculateGrandTotal(){

    let grandTotal = 0;

    $('.total').each(function(){

        grandTotal += parseFloat($(this).val()) || 0;

    });

    $('#grand_total').val(grandTotal.toFixed(2));

    let paid = parseFloat($('#paid_amount').val()) || 0;

    $('#due_amount').val((grandTotal - paid).toFixed(2));

}

$('#paid_amount').keyup(function(){

    calculateGrandTotal();

});

$(document).on('click', '.removeRow', function(){

    $(this).closest('tr').remove();

    calculateGrandTotal();

});

</script>

</body>
</html>