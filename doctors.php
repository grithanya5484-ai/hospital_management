``php
<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$message = "";
$message_type = "";

/* ADD DOCTOR */
if (isset($_POST["add_doctor"])) {

    $name = trim($_POST["name"]);
    $specialization = trim($_POST["specialization"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $experience = (int) $_POST["experience"];

    $stmt = $conn->prepare("
        INSERT INTO doctors
        (name, specialization, phone, email, experience)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssi",
        $name,
        $specialization,
        $phone,
        $email,
        $experience
    );

    if ($stmt->execute()) {
        $message = "Doctor added successfully!";
        $message_type = "success";
    } else {
        $message = "Unable to add doctor.";
        $message_type = "error";
    }

    $stmt->close();
}


/* DELETE DOCTOR */
if (isset($_GET["delete"])) {

    $doctor_id = (int) $_GET["delete"];

    $stmt = $conn->prepare(
        "DELETE FROM doctors WHERE doctor_id = ?"
    );

    $stmt->bind_param("i", $doctor_id);

    if ($stmt->execute()) {
        $message = "Doctor deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Doctor cannot be deleted.";
        $message_type = "error";
    }

    $stmt->close();
}


/* GET DOCTORS */
$doctors = $conn->query("
    SELECT *
    FROM doctors
    ORDER BY doctor_id DESC
");

$total_doctors = $doctors ? $doctors->num_rows : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Doctors | Hospital Management</title>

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
    background: #f5f7fb;
    color: #222;
}

/* SIDEBAR */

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

/* MAIN */

.main {
    margin-left: 250px;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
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

/* HEADER CARD */

.page-header {
    background: linear-gradient(135deg,#6a11cb,#2575fc);
    color: white;
    padding: 25px;
    border-radius: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page-header h2 {
    margin-bottom: 7px;
}

.page-header p {
    opacity: .85;
}

.doctor-count {
    background: rgba(255,255,255,.15);
    padding: 15px 22px;
    border-radius: 15px;
    text-align: center;
}

.doctor-count strong {
    display: block;
    font-size: 28px;
}

/* LAYOUT */

.layout {
    display: grid;
    grid-template-columns: 350px 1fr;
    gap: 25px;
}

/* FORM */

.form-card,
.doctors-card {
    background: white;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,.05);
}

.form-card h2,
.doctors-card h2 {
    margin-bottom: 20px;
    font-size: 19px;
}

.input-group {
    margin-bottom: 15px;
}

.input-group label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 7px;
    color: #555;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 9px;
}

.input-group input:focus {
    outline: none;
    border-color: #6a11cb;
}

.add-btn {
    width: 100%;
    border: none;
    padding: 13px;
    border-radius: 10px;
    background: linear-gradient(135deg,#6a11cb,#2575fc);
    color: white;
    font-weight: bold;
    cursor: pointer;
}

/* MESSAGE */

.message {
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.success {
    background: #e8f5e9;
    color: #2e7d32;
}

.error {
    background: #ffebee;
    color: #c62828;
}

/* DOCTOR GRID */

.doctor-grid {
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 18px;
}

.doctor-card {
    border: 1px solid #eee;
    border-radius: 16px;
    padding: 18px;
    transition: .3s;
}

.doctor-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

.doctor-top {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 15px;
}

.doctor-avatar {
    width: 50px;
    height: 50px;
    border-radius: 15px;
    background: #eee5ff;
    color: #6a11cb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.doctor-name {
    font-weight: bold;
    font-size: 16px;
}

.specialization {
    color: #6a11cb;
    font-size: 13px;
    margin-top: 4px;
}

.info {
    border-top: 1px solid #eee;
    padding-top: 12px;
}

.info p {
    color: #777;
    font-size: 13px;
    margin-bottom: 8px;
}

.info i {
    width: 20px;
    color: #6a11cb;
}

.actions {
    display: flex;
    gap: 8px;
    margin-top: 15px;
}

.edit,
.delete {
    flex: 1;
    text-align: center;
    padding: 9px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.edit {
    background: #eee8ff;
    color: #6a11cb;
}

.delete {
    background: #ffebee;
    color: #d32f2f;
}

.empty {
    text-align: center;
    padding: 50px 20px;
    color: #999;
}

.empty i {
    font-size: 45px;
    margin-bottom: 15px;
}

/* RESPONSIVE */

@media(max-width:1100px) {

    .layout {
        grid-template-columns: 1fr;
    }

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

    .doctor-grid {
        grid-template-columns: 1fr;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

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


<!-- MAIN -->

<main class="main">

    <div class="topbar">

        <div>
            <h1>Doctors</h1>
            <p>Manage hospital doctors and specialists</p>
        </div>

        <div class="user">

            <div class="avatar">
                <?php
                echo strtoupper(
                    substr($_SESSION["username"],0,1)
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


    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h2>Medical Team</h2>

            <p>
                Add and manage doctors in your hospital.
            </p>

        </div>

        <div class="doctor-count">

            <strong>
                <?php echo $total_doctors; ?>
            </strong>

            Doctors

        </div>

    </div>


    <?php if ($message != ""): ?>

        <div class="message <?php echo $message_type; ?>">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php endif; ?>


    <div class="layout">


        <!-- ADD DOCTOR -->

        <div class="form-card">

            <h2>
                <i class="fa-solid fa-user-doctor"></i>
                Add New Doctor
            </h2>

            <form method="POST">

                <div class="input-group">

                    <label>Doctor Name</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter doctor name"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Specialization</label>

                    <input
                        type="text"
                        name="specialization"
                        placeholder="e.g. Cardiologist"
                        required
                    >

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
                        placeholder="doctor@example.com"
                    >

                </div>


                <div class="input-group">

                    <label>Experience (Years)</label>

                    <input
                        type="number"
                        name="experience"
                        min="0"
                        value="0"
                    >

                </div>


                <button
                    type="submit"
                    name="add_doctor"
                    class="add-btn"
                >

                    <i class="fa-solid fa-plus"></i>
                    Add Doctor

                </button>

            </form>

        </div>


        <!-- DOCTORS -->

        <div class="doctors-card">

            <h2>
                <i class="fa-solid fa-users"></i>
                Our Doctors
            </h2>


            <?php if ($doctors && $doctors->num_rows > 0): ?>

                <div class="doctor-grid">

                    <?php while ($doctor = $doctors->fetch_assoc()): ?>

                        <div class="doctor-card">

                            <div class="doctor-top">

                                <div class="doctor-avatar">

                                    <i class="fa-solid fa-user-doctor"></i>

                                </div>

                                <div>

                                    <div class="doctor-name">

                                        Dr.
                                        <?php
                                        echo htmlspecialchars(
                                            $doctor["name"]
                                        );
                                        ?>

                                    </div>

                                    <div class="specialization">

                                        <?php
                                        echo htmlspecialchars(
                                            $doctor["specialization"]
                                        );
                                        ?>

                                    </div>

                                </div>

                            </div>


                            <div class="info">

                                <p>

                                    <i class="fa-solid fa-phone"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $doctor["phone"]
                                    );
                                    ?>

                                </p>


                                <p>

                                    <i class="fa-solid fa-envelope"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $doctor["email"] ?: "No email"
                                    );
                                    ?>

                                </p>


                                <p>

                                    <i class="fa-solid fa-briefcase"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $doctor["experience"]
                                    );
                                    ?>

                                    years experience

                                </p>

                            </div>


                            <div class="actions">

                                <a
                                    href="edit_doctor.php?id=<?php echo $doctor["doctor_id"]; ?>"
                                    class="edit"
                                >

                                    <i class="fa-solid fa-pen"></i>
                                    Edit

                                </a>


                                <a
                                    href="doctors.php?delete=<?php echo $doctor["doctor_id"]; ?>"
                                    class="delete"
                                    onclick="return confirm('Are you sure you want to delete this doctor?');"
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

                    <i class="fa-solid fa-user-doctor"></i>

                    <h3>No doctors added yet</h3>

                    <p>Add your first doctor using the form.</p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</main>

</body>

</html>
```
###