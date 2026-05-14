<!DOCTYPE html>
<?php include 'navbar.php'; ?>
<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Add Patient
        </div>
        <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <div class="card-body">

            <form method="POST" action="patient_save.php">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>MRN</label>
                        <input type="text" name="mrn" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Patient Name</label>
                        <input type="text" name="patient_name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option>Male</option>
                            <option>Female</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Age</label>
                        <input type="number" name="age" class="form-control">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control"></textarea>
                    </div>

                    <div class="col-md-12">
                        <button class="btn btn-success">Save Patient</button>
                    </div>

                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>