<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

if (!isset($_GET["id"])) {
    header("Location: doctors.php");
    exit();
}

$doctor_id = (int) $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: doctors.php");
    exit();
}

$doctor = $result->fetch_assoc();
$stmt->close();

$message = "";

if (isset($_POST["update_doctor"])) {

    $name = trim($_POST["name"]);
    $specialization = trim($_POST["specialization"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $experience = (int) $_POST["experience"];

    $stmt = $conn->prepare("
        UPDATE doctors
        SET name = ?,
            specialization = ?,
            phone = ?,
            email = ?,
            experience = ?
        WHERE doctor_id = ?
    ");

    $stmt->bind_param(
        "ssssii",
        $name,
        $specialization,
        $phone,
        $email,
        $experience,
        $doctor_id
    );

    if ($stmt->execute()) {
        header("Location: doctors.php");
        exit();
    } else {
        $message = "Unable to update doctor.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Doctor | Hospital Management</title>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #f5f7fb;
    color: #222;
}

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 250px;
    height: 100vh;
    padding: 25px 18px;
    background: linear-gradient(180deg, #32127a, #6a11cb);
    color: white;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 21px;
    font-weight: bold;
    margin-bottom: 40px;
}

.brand-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: white;
    color: #6a11cb;
    display: flex;
    align-items: center;
    justify-content: center;
}

.menu-title {
    font-size: 11px;
    opacity: .6;
    margin: 20px 12px 10px;
    text-transform: uppercase;
}

.menu a,
.logout a {
    display: flex;
    align-items: center;
    gap: 14px;
    color: white;
    text-decoration: none;
    padding: 13px 14px;
    margin-bottom: 7px;
    border-radius: 12px;
    transition: .3s;
}

.menu a:hover,
.menu a.active,
.logout a:hover {
    background: rgba(255,255,255,.16);
}

.menu i,
.logout i {
    width: 20px;
}

.logout {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
}

.main {
    margin-left: 250px;
    padding: 35px;
}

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
    background: white;
    padding: 9px 15px;
    border-radius: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,.05);
}

.avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg,#6a11cb,#2575fc);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.edit-container {
    max-width: 750px;
    margin: 30px auto;
    background: white;
    border-radius: 22px;
    padding: 35px;
    box-shadow: 0 15px 40px rgba(0,0,0,.08);
}

.edit-header {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 30px;
}

.edit-icon {
    width: 65px;
    height: 65px;
    border-radius: 18px;
    background: #eee5ff;
    color: #6a11cb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.edit-header h2 {
    margin-bottom: 5px;
}

.edit-header p {
    color: #888;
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
    grid-column: 1 / -1;
}

.input-group label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    color: #555;
    margin-bottom: 8px;
}

.input-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 14px;
}

.input-group input:focus {
    outline: none;
    border-color: #6a11cb;
    box-shadow: 0 0 0 3px rgba(106,17,203,.08);
}

.error {
    background: #ffebee;
    color: #c62828;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.buttons {
    display: flex;
    gap: 12px;
    margin-top: 28px;
}

.update-btn,
.cancel-btn {
    flex: 1;
    padding: 13px;
    border-radius: 10px;
    text-align: center;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
}

.update-btn {
    border: none;
    color: white;
    background: linear-gradient(135deg,#6a11cb,#2575fc);
}

.cancel-btn {
    background: #f1f1f1;
    color: #555;
}

@media(max-width:800px) {

    .sidebar {
        width: 70px;
        padding: 20px 10px;
    }

    .brand span,
    .menu a span,
    .logout span,
    .menu-title {
        display: none;
    }

    .menu a,
    .logout a {
        justify-content: center;
    }

    .main {
        margin-left: 70px;
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .input-group.full {
        grid-column: auto;
    }

}

</style>

</head>

<body>

<aside class="sidebar">

    <div class="brand">

        <div class="brand-icon">
            <i class="fa-solid fa-hospital"></i>
        </div>

        <span>HealthCare+</span>

    </div>

    <div class="menu-title">Main Menu</div>

    <nav class="menu">

        <a href="dashboard.php">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="doctors.php" class="active">
            <i class="fa-solid fa-user-doctor"></i>
            <span>Doctors</span>
        </a>

        <a href="patients.php">
            <i class="fa-solid fa-users"></i>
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

    </nav>

    <div class="logout">

        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>

    </div>

</aside>


<main class="main">

    <div class="topbar">

        <div>
            <h1>Edit Doctor</h1>
            <p>Update doctor information</p>
        </div>

        <div class="user">

            <div class="avatar">
                <?php
                echo strtoupper(
                    substr($_SESSION["username"], 0, 1)
                );
                ?>
            </div>

            <span>
                <?php
                echo htmlspecialchars($_SESSION["username"]);
                ?>
            </span>

        </div>

    </div>


    <div class="edit-container">

        <div class="edit-header">

            <div class="edit-icon">
                <i class="fa-solid fa-user-doctor"></i>
            </div>

            <div>

                <h2>Doctor Information</h2>

                <p>
                    Make changes to the doctor's profile below.
                </p>

            </div>

        </div>


        <?php if ($message != ""): ?>

            <div class="error">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <div class="form-grid">

                <div class="input-group">

                    <label>Doctor Name</label>

                    <input
                        type="text"
                        name="name"
                        value="<?php echo htmlspecialchars($doctor["name"]); ?>"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Specialization</label>

                    <input
                        type="text"
                        name="specialization"
                        value="<?php echo htmlspecialchars($doctor["specialization"]); ?>"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Phone</label>

                    <input
                        type="text"
                        name="phone"
                        value="<?php echo htmlspecialchars($doctor["phone"]); ?>"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($doctor["email"]); ?>"
                    >

                </div>


                <div class="input-group full">

                    <label>Experience (Years)</label>

                    <input
                        type="number"
                        name="experience"
                        min="0"
                        value="<?php echo htmlspecialchars($doctor["experience"]); ?>"
                    >

                </div>

            </div>


            <div class="buttons">

                <a
                    href="doctors.php"
                    class="cancel-btn"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Cancel
                </a>

                <button
                    type="submit"
                    name="update_doctor"
                    class="update-btn"
                >
                    <i class="fa-solid fa-check"></i>
                    Update Doctor
                </button>

            </div>

        </form>

    </div>

</main>

</body>

</html>