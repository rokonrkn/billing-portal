<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h5 class="mb-0">Patient List</h5>
                </div>

                <div class="col-md-6">

                    <form method="GET">

                        <div class="input-group">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search by MRN or Patient Name"
                                value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>"
                            >

                            <button class="btn btn-primary">
                                Search
                            </button>

                            <a href="patient_list.php" class="btn btn-warning">
                                Reset
                            </a>

                        </div>

                    </form>

                </div>

            </div>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>
                        <th>ID</th>
                        <th>MRN</th>
                        <th>Patient Name</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th width="150">Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                $search = '';

                if(isset($_GET['search'])) {
                    $search = trim($_GET['search']);
                }

                if($search != '') {

                    $stmt = $conn->prepare("
                        SELECT * FROM patients
                        WHERE mrn LIKE ?
                        OR patient_name LIKE ?
                        ORDER BY id DESC
                    ");

                    $searchValue = "%$search%";

                    $stmt->bind_param("ss", $searchValue, $searchValue);

                    $stmt->execute();

                    $result = $stmt->get_result();

                } else {

                    $result = mysqli_query($conn, "
                        SELECT * FROM patients
                        ORDER BY id DESC
                    ");
                }

                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)) {

                ?>

                    <tr>

                        <td><?= $row['id']; ?></td>

                        <td>
                            <span class="badge bg-primary">
                                <?= $row['mrn']; ?>
                            </span>
                        </td>

                        <td><?= $row['patient_name']; ?></td>

                        <td><?= $row['phone']; ?></td>

                        <td><?= $row['gender']; ?></td>

                        <td><?= $row['age']; ?></td>

                        <td>

                            <a href="bill_create.php?patient_id=<?= $row['id']; ?>"
                               class="btn btn-success btn-sm">
                                Create Bill
                            </a>

                        </td>

                    </tr>

                <?php

                    }

                } else {

                ?>

                    <tr>
                        <td colspan="7" class="text-center text-danger">
                            No Patient Found
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>