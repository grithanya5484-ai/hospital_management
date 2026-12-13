<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

/* ADD PATIENT */
if (isset($_POST['add_patient'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $stmt = $conn->prepare(
        "INSERT INTO patients (name, age, gender, phone, email, address)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sissss",
        $name,
        $age,
        $gender,
        $phone,
        $email,
        $address
    );

    $stmt->execute();
    $stmt->close();

    header("Location: patients.php");
    exit();
}

/* DELETE PATIENT */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $stmt = $conn->prepare(
        "DELETE FROM patients WHERE patient_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: patients.php");
    exit();
}

/* GET PATIENTS */
$result = $conn->query(
    "SELECT * FROM patients ORDER BY patient_id DESC"
);

/* PATIENT COUNT */
$count_result = $conn->query(
    "SELECT COUNT(*) AS total FROM patients"
);

$count_data = $count_result->fetch_assoc();
$total_patients = $count_data['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patients | HealthCare+</title>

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

/* TOP BAR */

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 25px;
}

.topbar h1 {
    font-size: 28px;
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

/* STAT */

.stat-card {
    background: white;

    padding: 22px;

    border-radius: 18px;

    display: flex;
    align-items: center;
    gap: 18px;

    box-shadow: 0 8px 25px rgba(0,0,0,0.06);

    margin-bottom: 25px;

    width: 260px;
}

.stat-icon {
    width: 55px;
    height: 55px;

    border-radius: 15px;

    background: #eeeaff;
    color: #6a5acd;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 23px;
}

.stat-card h3 {
    font-size: 25px;
}

.stat-card p {
    color: #777;
    margin-top: 4px;
}

/* CONTENT */

.content {
    display: grid;
    grid-template-columns: 330px 1fr;
    gap: 25px;
}

/* FORM */

.form-card,
.patients-card {
    background: white;

    border-radius: 18px;

    padding: 25px;

    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}

.card-title {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
}

.input-group {
    margin-bottom: 15px;
}

.input-group label {
    display: block;
    margin-bottom: 7px;
    font-size: 14px;
    font-weight: bold;
}

.input-group input,
.input-group select,
.input-group textarea {
    width: 100%;

    padding: 11px 13px;

    border: 1px solid #ddd;

    border-radius: 9px;

    outline: none;

    font-size: 14px;
}

.input-group textarea {
    resize: none;
    height: 75px;
}

.input-group input:focus,
.input-group select:focus,
.input-group textarea:focus {
    border-color: #6a5acd;
}

.add-btn {
    width: 100%;

    border: none;

    background: linear-gradient(135deg, #6a5acd, #4b3bbd);

    color: white;

    padding: 12px;

    border-radius: 9px;

    cursor: pointer;

    font-size: 15px;
    font-weight: bold;
}

.add-btn:hover {
    opacity: 0.9;
}

/* PATIENT GRID */

.patient-grid {
    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 18px;
}

.patient-card {
    border: 1px solid #eee;

    border-radius: 15px;

    padding: 18px;

    transition: 0.3s;
}

.patient-card:hover {
    transform: translateY(-3px);

    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.patient-header {
    display: flex;
    align-items: center;
    gap: 13px;

    margin-bottom: 15px;
}

.patient-avatar {
    width: 48px;
    height: 48px;

    border-radius: 50%;

    background: #eeeaff;
    color: #6a5acd;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 20px;
}

.patient-header h3 {
    font-size: 17px;
}

.patient-header span {
    color: #777;
    font-size: 12px;
}

.patient-info {
    font-size: 13px;
    color: #666;

    line-height: 1.8;
}

.patient-info i {
    width: 20px;
    color: #6a5acd;
}

.actions {
    display: flex;
    gap: 8px;

    margin-top: 15px;
}

.edit-btn,
.delete-btn {
    flex: 1;

    text-align: center;

    padding: 8px;

    border-radius: 8px;

    text-decoration: none;

    font-size: 13px;
}

.edit-btn {
    background: #eeeaff;
    color: #5a4acb;
}

.delete-btn {
    background: #ffe8e8;
    color: #e04444;
}

.empty {
    text-align: center;
    padding: 50px;
    color: #999;
}

/* RESPONSIVE */

@media(max-width: 1000px) {

    .content {
        grid-template-columns: 1fr;
    }

    .patient-grid {
        grid-template-columns: 1fr;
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

    .logo i {
        font-size: 25px;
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


    <!-- TOP BAR -->

    <div class="topbar">

        <div>
            <h1>Patient Management</h1>
            <p style="color:#777;">
                Manage hospital patients and their information
            </p>
        </div>

        <div class="user">

            <div>
                <strong>
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </strong>
            </div>

            <div class="avatar">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>

        </div>

    </div>


    <!-- STAT -->

    <div class="stat-card">

        <div class="stat-icon">
            <i class="fa-solid fa-hospital-user"></i>
        </div>

        <div>
            <h3><?php echo $total_patients; ?></h3>
            <p>Total Patients</p>
        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <!-- ADD PATIENT -->

        <div class="form-card">

            <div class="card-title">
                <i class="fa-solid fa-user-plus"></i>
                Add Patient
            </div>

            <form method="POST">

                <div class="input-group">
                    <label>Patient Name</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter patient name"
                        required
                    >
                </div>

                <div class="input-group">
                    <label>Age</label>
                    <input
                        type="number"
                        name="age"
                        min="1"
                        max="120"
                        placeholder="Enter age"
                        required
                    >
                </div>

                <div class="input-group">
                    <label>Gender</label>

                    <select name="gender" required>

                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>

                    </select>

                </div>

                <div class="input-group">
                    <label>Phone</label>
                    <input
                        type="text"
                        name="phone"
                        placeholder="Enter phone number"
                        required
                    >
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter email"
                    >
                </div>

                <div class="input-group">
                    <label>Address</label>

                    <textarea
                        name="address"
                        placeholder="Enter patient address"
                    ></textarea>

                </div>

                <button
                    type="submit"
                    name="add_patient"
                    class="add-btn"
                >
                    <i class="fa-solid fa-plus"></i>
                    Add Patient
                </button>

            </form>

        </div>


        <!-- PATIENTS -->

        <div class="patients-card">

            <div class="card-title">
                <i class="fa-solid fa-users"></i>
                Registered Patients
            </div>

            <?php if ($result->num_rows > 0): ?>

                <div class="patient-grid">

                <?php while ($patient = $result->fetch_assoc()): ?>

                    <div class="patient-card">

                        <div class="patient-header">

                            <div class="patient-avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <div>

                                <h3>
                                    <?php echo htmlspecialchars($patient['name']); ?>
                                </h3>

                                <span>
                                    Patient ID:
                                    #<?php echo $patient['patient_id']; ?>
                                </span>

                            </div>

                        </div>


                        <div class="patient-info">

                            <div>
                                <i class="fa-solid fa-cake-candles"></i>
                                Age: <?php echo $patient['age']; ?>
                            </div>

                            <div>
                                <i class="fa-solid fa-venus-mars"></i>
                                Gender: <?php echo htmlspecialchars($patient['gender']); ?>
                            </div>

                            <div>
                                <i class="fa-solid fa-phone"></i>
                                <?php echo htmlspecialchars($patient['phone']); ?>
                            </div>

                            <?php if (!empty($patient['email'])): ?>

                            <div>
                                <i class="fa-solid fa-envelope"></i>
                                <?php echo htmlspecialchars($patient['email']); ?>
                            </div>

                            <?php endif; ?>

                        </div>


                        <div class="actions">

                            <a
                                href="edit_patient.php?id=<?php echo $patient['patient_id']; ?>"
                                class="edit-btn"
                            >
                                <i class="fa-solid fa-pen"></i>
                                Edit
                            </a>

                            <a
                                href="patients.php?delete=<?php echo $patient['patient_id']; ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this patient?');"
                            >
                                <i class="fa-solid fa-trash"></i>
                                Delete
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

                </div>

            <?php else: ?>

                <div class="empty">

                    <i
                        class="fa-solid fa-user-slash"
                        style="font-size:40px;margin-bottom:15px;"
                    ></i>

                    <p>No patients registered yet.</p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>