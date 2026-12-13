<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

if (!isset($_GET['id'])) {
    header("Location: patients.php");
    exit();
}

$id = intval($_GET['id']);

/* GET PATIENT */
$stmt = $conn->prepare("SELECT * FROM patients WHERE patient_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$patient = $result->fetch_assoc();

$stmt->close();

if (!$patient) {
    header("Location: patients.php");
    exit();
}


/* UPDATE PATIENT */
if (isset($_POST['update_patient'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $stmt = $conn->prepare(
        "UPDATE patients
         SET name = ?, age = ?, gender = ?, phone = ?, email = ?, address = ?
         WHERE patient_id = ?"
    );

    $stmt->bind_param(
        "sissssi",
        $name,
        $age,
        $gender,
        $phone,
        $email,
        $address,
        $id
    );

    if ($stmt->execute()) {
        $stmt->close();

        header("Location: patients.php");
        exit();
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Patient | HealthCare+</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f5f7fb;
    color: #333;
}

/* SIDEBAR */

.sidebar {
    position: fixed;
    left: 0;
    top: 0;

    width: 250px;
    height: 100vh;

    background: linear-gradient(180deg, #6a5acd, #4b3bbd);

    color: white;

    padding: 25px 18px;
}

.logo {
    text-align: center;
    margin-bottom: 35px;
}

.logo i {
    font-size: 32px;
}

.logo h2 {
    margin-top: 8px;
    font-size: 22px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 15px;

    color: white;
    text-decoration: none;

    padding: 14px 16px;
    margin: 7px 0;

    border-radius: 12px;

    transition: 0.3s;
}

.menu a:hover,
.menu a.active {
    background: rgba(255,255,255,0.18);
}

.menu i {
    width: 22px;
}

/* MAIN */

.main {
    margin-left: 250px;
    padding: 30px;
}

/* TOPBAR */

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 30px;
}

.topbar h1 {
    font-size: 28px;
}

.topbar p {
    color: #777;
    margin-top: 5px;
}

.user {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 42px;
    height: 42px;

    border-radius: 50%;

    background: #6a5acd;
    color: white;

    display: flex;
    align-items: center;
    justify-content: center;

    font-weight: bold;
}

/* FORM */

.form-container {
    max-width: 800px;
    margin: 30px auto;

    background: white;

    padding: 35px;

    border-radius: 20px;

    box-shadow: 0 8px 30px rgba(0,0,0,0.07);
}

.form-header {
    display: flex;
    align-items: center;
    gap: 15px;

    margin-bottom: 30px;
}

.form-icon {
    width: 55px;
    height: 55px;

    border-radius: 15px;

    background: #eeeaff;
    color: #6a5acd;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 24px;
}

.form-header h2 {
    font-size: 22px;
}

.form-header p {
    color: #888;
    font-size: 13px;
    margin-top: 4px;
}

.form-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 20px;
}

.input-group {
    margin-bottom: 5px;
}

.input-group.full {
    grid-column: 1 / 3;
}

.input-group label {
    display: block;

    margin-bottom: 8px;

    font-weight: bold;

    font-size: 14px;
}

.input-group input,
.input-group select,
.input-group textarea {

    width: 100%;

    padding: 12px 14px;

    border: 1px solid #ddd;

    border-radius: 10px;

    outline: none;

    font-size: 14px;
}

.input-group textarea {
    height: 100px;
    resize: none;
}

.input-group input:focus,
.input-group select:focus,
.input-group textarea:focus {
    border-color: #6a5acd;
}

/* BUTTONS */

.buttons {
    display: flex;
    gap: 12px;

    margin-top: 30px;
}

.update-btn,
.cancel-btn {

    flex: 1;

    padding: 13px;

    border-radius: 10px;

    text-align: center;

    font-weight: bold;

    text-decoration: none;

    cursor: pointer;

    border: none;

    font-size: 15px;
}

.update-btn {
    background: linear-gradient(135deg, #6a5acd, #4b3bbd);
    color: white;
}

.cancel-btn {
    background: #f1f1f1;
    color: #555;
}

.update-btn:hover {
    opacity: 0.9;
}

.cancel-btn:hover {
    background: #e7e7e7;
}

/* RESPONSIVE */

@media(max-width: 800px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

    .input-group.full {
        grid-column: auto;
    }

}

@media(max-width: 700px) {

    .sidebar {
        width: 70px;
        padding: 20px 10px;
    }

    .logo h2,
    .menu span {
        display: none;
    }

    .menu a {
        justify-content: center;
    }

    .main {
        margin-left: 70px;
        padding: 20px;
    }

}

</style>

</head>

<body>


<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">

        <i class="fa-solid fa-hospital"></i>

        <h2>HealthCare+</h2>

    </div>


    <div class="menu">

        <a href="dashboard.php">

            <i class="fa-solid fa-chart-line"></i>

            <span>Dashboard</span>

        </a>


        <a href="doctors.php">

            <i class="fa-solid fa-user-doctor"></i>

            <span>Doctors</span>

        </a>


        <a href="patients.php" class="active">

            <i class="fa-solid fa-hospital-user"></i>

            <span>Patients</span>

        </a>


        <a href="appointments.php">

            <i class="fa-solid fa-calendar-check"></i>

            <span>Appointments</span>

        </a>


        <a href="medicines.php">

            <i class="fa-solid fa-pills"></i>

            <span>Medicines</span>

        </a>


        <a href="bills.php">

            <i class="fa-solid fa-file-invoice-dollar"></i>

            <span>Billing</span>

        </a>


        <a href="logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </div>

</div>


<!-- MAIN -->

<div class="main">


    <div class="topbar">

        <div>

            <h1>Edit Patient</h1>

            <p>Update patient information</p>

        </div>


        <div class="user">

            <strong>
                <?php echo htmlspecialchars($_SESSION['username']); ?>
            </strong>

            <div class="avatar">

                <?php
                echo strtoupper(
                    substr($_SESSION['username'], 0, 1)
                );
                ?>

            </div>

        </div>

    </div>


    <!-- FORM -->

    <div class="form-container">

        <div class="form-header">

            <div class="form-icon">

                <i class="fa-solid fa-user-pen"></i>

            </div>

            <div>

                <h2>
                    Edit Patient #<?php echo $patient['patient_id']; ?>
                </h2>

                <p>
                    Modify the patient's details below
                </p>

            </div>

        </div>


        <form method="POST">

            <div class="form-grid">


                <!-- NAME -->

                <div class="input-group">

                    <label>Patient Name</label>

                    <input
                        type="text"
                        name="name"
                        value="<?php echo htmlspecialchars($patient['name']); ?>"
                        required
                    >

                </div>


                <!-- AGE -->

                <div class="input-group">

                    <label>Age</label>

                    <input
                        type="number"
                        name="age"
                        min="1"
                        max="120"
                        value="<?php echo $patient['age']; ?>"
                        required
                    >

                </div>


                <!-- GENDER -->

                <div class="input-group">

                    <label>Gender</label>

                    <select name="gender" required>

                        <option value="Male"
                        <?php
                        if ($patient['gender'] == 'Male')
                            echo 'selected';
                        ?>>
                            Male
                        </option>

                        <option value="Female"
                        <?php
                        if ($patient['gender'] == 'Female')
                            echo 'selected';
                        ?>>
                            Female
                        </option>

                        <option value="Other"
                        <?php
                        if ($patient['gender'] == 'Other')
                            echo 'selected';
                        ?>>
                            Other
                        </option>

                    </select>

                </div>


                <!-- PHONE -->

                <div class="input-group">

                    <label>Phone</label>

                    <input
                        type="text"
                        name="phone"
                        value="<?php echo htmlspecialchars($patient['phone']); ?>"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="input-group">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($patient['email']); ?>"
                    >

                </div>


                <!-- ADDRESS -->

                <div class="input-group full">

                    <label>Address</label>

                    <textarea
                        name="address"
                    ><?php echo htmlspecialchars($patient['address']); ?></textarea>

                </div>

            </div>


            <!-- BUTTONS -->

            <div class="buttons">

                <a
                    href="patients.php"
                    class="cancel-btn"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Cancel
                </a>

                <button
                    type="submit"
                    name="update_patient"
                    class="update-btn"
                >
                    <i class="fa-solid fa-check"></i>
                    Update Patient
                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>