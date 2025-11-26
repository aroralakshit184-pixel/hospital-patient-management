<?php
// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "Lalitsolanki");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// -----------------------------------------
// INSERT PATIENT
// -----------------------------------------
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $ailment = $_POST['ailment'];
    $contact = $_POST['contact'];
    $conn->query("INSERT INTO patients(name,age,gender,ailment,contact) VALUES('$name','$age','$gender','$ailment','$contact')");
    echo "<script>alert('Patient Added');</script>";
}

// -----------------------------------------
// DELETE PATIENT
// -----------------------------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM patients WHERE id=$id");
    echo "<script>alert('Patient Deleted');</script>";
}

// -----------------------------------------
// UPDATE PATIENT
// -----------------------------------------
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $ailment = $_POST['ailment'];
    $contact = $_POST['contact'];
    $conn->query("UPDATE patients SET name='$name', age='$age', gender='$gender', ailment='$ailment', contact='$contact' WHERE id=$id");
    echo "<script>alert('Patient Updated');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hospital Patient Management</title>

    <!-- BOOTSTRAP CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fa;
        }
        .container-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .operation-box {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="container-box">

        <h2><span style="color:#007bff;">Hospital</span> — Patient Management</h2>

        <!-- MENU -->
        <form method="get" class="mb-4">
            <label class="form-label fw-bold">Select Operation:</label>
            <select name="action" class="form-select" onchange="this.form.submit()">
                <option value="">-- Choose --</option>
                <option value="insert">Add Patient</option>
                <option value="view">View All Patients</option>
                <option value="update">Update Patient</option>
                <option value="delete">Delete Patient</option>
            </select>
        </form>

        <hr>

        <?php
        // --------------------- INSERT FORM ---------------------
        if (isset($_GET['action']) && $_GET['action'] == "insert") {
        ?>
            <h3 class="text-primary">Register New Patient</h3>
            <form method="post" class="mt-3">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" type="text" name="name" required>
                </div>

                <div class="row">
                  <div class="mb-3 col-md-3">
                      <label class="form-label">Age</label>
                      <input class="form-control" type="number" name="age" min="0">
                  </div>
                  <div class="mb-3 col-md-3">
                      <label class="form-label">Gender</label>
                      <select class="form-select" name="gender">
                          <option value="Male">Male</option>
                          <option value="Female">Female</option>
                          <option value="Other">Other</option>
                      </select>
                  </div>
                  <div class="mb-3 col-md-6">
                      <label class="form-label">Contact Number</label>
                      <input class="form-control" type="text" name="contact">
                  </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ailment / Diagnosis</label>
                    <input class="form-control" type="text" name="ailment">
                </div>

                <button type="submit" name="add" class="btn btn-success">Add Patient</button>
            </form>
        <?php
        }

        // --------------------- VIEW PATIENTS ---------------------
        if (isset($_GET['action']) && $_GET['action'] == "view") {
            $result = $conn->query("SELECT * FROM patients ORDER BY id DESC");

            echo "<h3 class='text-primary mb-3'>All Patients</h3>";
            echo "<table class='table table-bordered table-striped table-hover'>
                    <thead class='table-dark'>
                        <tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Ailment</th><th>Contact</th></tr>
                    </thead><tbody>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['ailment']}</td>
                        <td>{$row['contact']}</td>
                     </tr>";
            }
            echo "</tbody></table>";
        }

        // --------------------- UPDATE LIST ---------------------
        if (isset($_GET['action']) && $_GET['action'] == "update" && !isset($_GET['edit'])) {
            $result = $conn->query("SELECT * FROM patients ORDER BY id");

            echo "<h3 class='text-primary'>Select Patient to Update</h3><ul class='list-group mt-3'>";
            while ($row = $result->fetch_assoc()) {
                echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                        {$row['id']} - {$row['name']}
                        <a class='btn btn-warning btn-sm' href='Hospital_CRUD.php?action=update&edit={$row['id']}'>Edit</a>
                      </li>";
            }
            echo "</ul>";
        }

        // --------------------- UPDATE FORM ---------------------
        if (isset($_GET['edit'])) {
            $id = $_GET['edit'];
            $res = $conn->query("SELECT * FROM patients WHERE id=$id");
            $data = $res->fetch_assoc();
        ?>
            <h3 class="text-primary">Edit Patient</h3>
            <form method="post" class="mt-3">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" type="text" name="name" value="<?= $data['name'] ?>" required>
                </div>

                <div class="row">
                  <div class="mb-3 col-md-3">
                      <label class="form-label">Age</label>
                      <input class="form-control" type="number" name="age" value="<?= $data['age'] ?>">
                  </div>
                  <div class="mb-3 col-md-3">
                      <label class="form-label">Gender</label>
                      <select class="form-select" name="gender">
                          <option value="Male" <?= $data['gender']=='Male'?'selected':'' ?>>Male</option>
                          <option value="Female" <?= $data['gender']=='Female'?'selected':'' ?>>Female</option>
                          <option value="Other" <?= $data['gender']=='Other'?'selected':'' ?>>Other</option>
                      </select>
                  </div>
                  <div class="mb-3 col-md-6">
                      <label class="form-label">Contact Number</label>
                      <input class="form-control" type="text" name="contact" value="<?= $data['contact'] ?>">
                  </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ailment / Diagnosis</label>
                    <input class="form-control" type="text" name="ailment" value="<?= $data['ailment'] ?>">
                </div>

                <button type="submit" name="update" class="btn btn-primary">Update Patient</button>
            </form>
        <?php
        }

        // --------------------- DELETE LIST ---------------------
        if (isset($_GET['action']) && $_GET['action'] == "delete") {
            $result = $conn->query("SELECT * FROM patients ORDER BY id");

            echo "<h3 class='text-danger'>Select Patient to Delete</h3><ul class='list-group mt-3'>";
            while ($row = $result->fetch_assoc()) {
                echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                        {$row['id']} - {$row['name']}
                        <a class='btn btn-danger btn-sm' href='Hospital_CRUD.php?delete={$row['id']}'>Delete</a>
                      </li>";
            }
            echo "</ul>";
        }
        ?>
    </div>
</div>

</body>
</html>
