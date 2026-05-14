<?php include 'db.php'; ?>
<body>
<!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php include 'navbar.php'; ?>

<div class="container mt-5">

    <div class="row">

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h2>
                    <?php
                    $q = mysqli_query($conn, "SELECT COUNT(*) total FROM patients");
                    $d = mysqli_fetch_assoc($q);
                    echo $d['total'];
                    ?>
                    </h2>
                    <h5>Total Patients</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h2>
                    <?php
                    $q = mysqli_query($conn, "SELECT COUNT(*) total FROM bills");
                    $d = mysqli_fetch_assoc($q);
                    echo $d['total'];
                    ?>
                    </h2>
                    <h5>Total Bills</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h2>
                    <?php
                    $q = mysqli_query($conn, "SELECT SUM(grand_total) total FROM bills");
                    $d = mysqli_fetch_assoc($q);
                    echo number_format($d['total'],2);
                    ?>
                    </h2>
                    <h5>Total Amount</h5>
                </div>
            </div>
        </div>
        

         <div class="col-md-4 mt-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h2>
                    <?php
                    $q = mysqli_query($conn, "SELECT SUM(paid_amount) total FROM bills");
                    $d = mysqli_fetch_assoc($q);
                    echo number_format($d['total'],2);
                    ?>
                    </h2>
                    <h5>Paid Amount</h5>
                </div>
            </div>
        </div>

         <div class="col-md-4 mt-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h2>
                    <?php
                    $q = mysqli_query($conn, "SELECT SUM(due_amount) total FROM bills");
                    $d = mysqli_fetch_assoc($q);
                    echo number_format($d['total'],2);
                    ?>
                    </h2>
                    <h5>Due Amount</h5>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>