<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* ADD APPOINTMENT */

if (isset($_POST['add_appointment'])) {

    $doctor_id = $_POST['doctor_id'];
    $patient_id = $_POST['patient_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $reason = $_POST['reason'];
    $status = $_POST['status'];

    $stmt = $conn->prepare(
        "INSERT INTO appointments
        (doctor_id, patient_id, appointment_date, appointment_time, reason, status)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iissss",
        $doctor_id,
        $patient_id,
        $appointment_date,
        $appointment_time,
        $reason,
        $status
    );

    $stmt->execute();
    $stmt->close();

    header("Location: appointments.php");
    exit();
}


/* DELETE APPOINTMENT */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $stmt = $conn->prepare(
        "DELETE FROM appointments WHERE appointment_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: appointments.php");
    exit();
}


/* GET DOCTORS */

$doctors = $conn->query(
    "SELECT doctor_id, name, specialization
     FROM doctors
     ORDER BY name ASC"
);


/* GET PATIENTS */

$patients = $conn->query(
    "SELECT patient_id, name
     FROM patients
     ORDER BY name ASC"
);


/* GET APPOINTMENTS */

$appointments = $conn->query(
    "SELECT
        a.appointment_id,
        a.appointment_date,
        a.appointment_time,
        a.reason,
        a.status,
        d.name AS doctor_name,
        d.specialization,
        p.name AS patient_name,
        p.phone AS patient_phone
     FROM appointments a
     INNER JOIN doctors d
        ON a.doctor_id = d.doctor_id
     INNER JOIN patients p
        ON a.patient_id = p.patient_id
     ORDER BY a.appointment_date DESC,
              a.appointment_time DESC"
);


/* TOTAL APPOINTMENTS */

$count_result = $conn->query(
    "SELECT COUNT(*) AS total FROM appointments"
);

$count_data = $count_result->fetch_assoc();

$total_appointments = $count_data['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Appointments | HealthCare+</title>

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

    width: 260px;

    padding: 22px;

    border-radius: 18px;

    display: flex;

    align-items: center;

    gap: 18px;

    box-shadow:
    0 8px 25px rgba(0,0,0,0.06);

    margin-bottom: 25px;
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
.appointments-card {
    background: white;

    border-radius: 18px;

    padding: 25px;

    box-shadow:
    0 8px 25px rgba(0,0,0,0.06);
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

    height: 70px;
}

.input-group input:focus,
.input-group select:focus,
.input-group textarea:focus {

    border-color: #6a5acd;
}


/* BUTTON */

.add-btn {

    width: 100%;

    border: none;

    background:
    linear-gradient(135deg,#6a5acd,#4b3bbd);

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


/* APPOINTMENT GRID */

.appointment-grid {

    display: grid;

    grid-template-columns:
    repeat(2,1fr);

    gap: 18px;
}


/* APPOINTMENT CARD */

.appointment-card {

    border: 1px solid #eee;

    border-radius: 15px;

    padding: 18px;

    transition: 0.3s;
}

.appointment-card:hover {

    transform: translateY(-3px);

    box-shadow:
    0 8px 20px rgba(0,0,0,0.08);
}


/* DATE */

.date-box {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 15px;
}

.date {

    color: #6a5acd;

    font-weight: bold;
}

.time {

    background: #eeeaff;

    color: #5a4acb;

    padding: 6px 10px;

    border-radius: 8px;

    font-size: 12px;

    font-weight: bold;
}


/* PATIENT */

.patient-name {

    font-size: 18px;

    font-weight: bold;

    margin-bottom: 8px;
}

.doctor {

    color: #555;

    font-size: 14px;

    line-height: 1.7;
}

.doctor i {

    color: #6a5acd;

    width: 20px;
}


/* REASON */

.reason {

    margin-top: 12px;

    padding: 10px;

    background: #f7f7fb;

    border-radius: 9px;

    font-size: 13px;

    color: #666;
}


/* STATUS */

.status {

    display: inline-block;

    margin-top: 12px;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}

.status-scheduled {

    background: #e8f0ff;

    color: #4267c5;
}

.status-completed {

    background: #e5f8ed;

    color: #219653;
}

.status-cancelled {

    background: #ffe8e8;

    color: #e04444;
}


/* DELETE */

.actions {

    margin-top: 15px;

    text-align: right;
}

.delete-btn {

    display: inline-block;

    padding: 8px 12px;

    border-radius: 8px;

    background: #ffe8e8;

    color: #e04444;

    text-decoration: none;

    font-size: 13px;
}

.delete-btn:hover {
    background: #ffd6d6;
}


/* EMPTY */

.empty {

    text-align: center;

    padding: 50px;

    color: #999;
}


/* RESPONSIVE */

@media(max-width:1100px) {

    .content {

        grid-template-columns: 1fr;
    }

}

@media(max-width:900px) {

    .appointment-grid {

        grid-template-columns: 1fr;
    }

}

@media(max-width:700px) {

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


        <a href="patients.php">

            <i class="fa-solid fa-hospital-user"></i>

            <span>Patients</span>

        </a>


        <a href="appointments.php"
           class="active">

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


    <!-- TOPBAR -->

    <div class="topbar">

        <div>

            <h1>Appointment Management</h1>

            <p>
                Schedule and manage patient appointments
            </p>

        </div>


        <div class="user">

            <strong>
                <?php
                echo htmlspecialchars(
                    $_SESSION['username']
                );
                ?>
            </strong>

            <div class="avatar">

                <?php
                echo strtoupper(
                    substr(
                        $_SESSION['username'],
                        0,
                        1
                    )
                );
                ?>

            </div>

        </div>

    </div>


    <!-- STAT -->

    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-calendar-check"></i>

        </div>

        <div>

            <h3>
                <?php echo $total_appointments; ?>
            </h3>

            <p>
                Total Appointments
            </p>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <!-- ADD APPOINTMENT -->

        <div class="form-card">

            <div class="card-title">

                <i class="fa-solid fa-calendar-plus"></i>

                New Appointment

            </div>


            <form method="POST">


                <!-- DOCTOR -->

                <div class="input-group">

                    <label>Doctor</label>

                    <select
                        name="doctor_id"
                        required
                    >

                        <option value="">
                            Select Doctor
                        </option>

                        <?php

                        if ($doctors->num_rows > 0) {

                            while (
                                $doctor =
                                $doctors->fetch_assoc()
                            ) {

                        ?>

                        <option
                            value="<?php
                            echo $doctor['doctor_id'];
                            ?>"
                        >

                            <?php
                            echo htmlspecialchars(
                                $doctor['name']
                            );
                            ?>

                            -
                            <?php
                            echo htmlspecialchars(
                                $doctor['specialization']
                            );
                            ?>

                        </option>

                        <?php

                            }

                        }

                        ?>

                    </select>

                </div>


                <!-- PATIENT -->

                <div class="input-group">

                    <label>Patient</label>

                    <select
                        name="patient_id"
                        required
                    >

                        <option value="">
                            Select Patient
                        </option>

                        <?php

                        if ($patients->num_rows > 0) {

                            while (
                                $patient =
                                $patients->fetch_assoc()
                            ) {

                        ?>

                        <option
                            value="<?php
                            echo $patient['patient_id'];
                            ?>"
                        >

                            <?php
                            echo htmlspecialchars(
                                $patient['name']
                            );
                            ?>

                        </option>

                        <?php

                            }

                        }

                        ?>

                    </select>

                </div>


                <!-- DATE -->

                <div class="input-group">

                    <label>Appointment Date</label>

                    <input
                        type="date"
                        name="appointment_date"
                        required
                    >

                </div>


                <!-- TIME -->

                <div class="input-group">

                    <label>Appointment Time</label>

                    <input
                        type="time"
                        name="appointment_time"
                        required
                    >

                </div>


                <!-- REASON -->

                <div class="input-group">

                    <label>Reason</label>

                    <textarea
                        name="reason"
                        placeholder="Enter reason for appointment"
                    ></textarea>

                </div>


                <!-- STATUS -->

                <div class="input-group">

                    <label>Status</label>

                    <select
                        name="status"
                        required
                    >

                        <option value="Scheduled">
                            Scheduled
                        </option>

                        <option value="Completed">
                            Completed
                        </option>

                        <option value="Cancelled">
                            Cancelled
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    name="add_appointment"
                    class="add-btn"
                >

                    <i class="fa-solid fa-plus"></i>

                    Schedule Appointment

                </button>

            </form>

        </div>


        <!-- APPOINTMENTS -->

        <div class="appointments-card">

            <div class="card-title">

                <i class="fa-solid fa-calendar-days"></i>

                Appointments

            </div>


            <?php

            if (
                $appointments->num_rows > 0
            ):

            ?>

            <div class="appointment-grid">

            <?php

            while (
                $appointment =
                $appointments->fetch_assoc()
            ):

                $status_class =
                    strtolower(
                        $appointment['status']
                    );

            ?>

                <div class="appointment-card">


                    <!-- DATE / TIME -->

                    <div class="date-box">

                        <div class="date">

                            <i class="fa-solid fa-calendar"></i>

                            <?php
                            echo date(
                                "d M Y",
                                strtotime(
                                    $appointment[
                                        'appointment_date'
                                    ]
                                )
                            );
                            ?>

                        </div>


                        <div class="time">

                            <i class="fa-solid fa-clock"></i>

                            <?php
                            echo date(
                                "h:i A",
                                strtotime(
                                    $appointment[
                                        'appointment_time'
                                    ]
                                )
                            );
                            ?>

                        </div>

                    </div>


                    <!-- PATIENT -->

                    <div class="patient-name">

                        <i class="fa-solid fa-user"></i>

                        <?php
                        echo htmlspecialchars(
                            $appointment[
                                'patient_name'
                            ]
                        );
                        ?>

                    </div>


                    <!-- DOCTOR -->

                    <div class="doctor">

                        <div>

                            <i class="fa-solid fa-user-doctor"></i>

                            Dr.
                            <?php
                            echo htmlspecialchars(
                                $appointment[
                                    'doctor_name'
                                ]
                            );
                            ?>

                        </div>


                        <div>

                            <i class="fa-solid fa-stethoscope"></i>

                            <?php
                            echo htmlspecialchars(
                                $appointment[
                                    'specialization'
                                ]
                            );
                            ?>

                        </div>


                        <div>

                            <i class="fa-solid fa-phone"></i>

                            <?php
                            echo htmlspecialchars(
                                $appointment[
                                    'patient_phone'
                                ]
                            );
                            ?>

                        </div>

                    </div>


                    <!-- REASON -->

                    <?php

                    if (
                        !empty(
                            $appointment['reason']
                        )
                    ):

                    ?>

                    <div class="reason">

                        <strong>Reason:</strong>

                        <?php
                        echo htmlspecialchars(
                            $appointment['reason']
                        );
                        ?>

                    </div>

                    <?php endif; ?>


                    <!-- STATUS -->

                    <span
                        class="status status-<?php
                        echo $status_class;
                        ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $appointment['status']
                        );
                        ?>

                    </span>


                    <!-- DELETE -->

                    <div class="actions">

                        <a
                            href="appointments.php?delete=<?php
                            echo $appointment[
                                'appointment_id'
                            ];
                            ?>"
                            class="delete-btn"

                            onclick="
                            return confirm(
                                'Are you sure you want to delete this appointment?'
                            );
                            "
                        >

                            <i class="fa-solid fa-trash"></i>

                            Delete

                        </a>

                    </div>

                </div>

            <?php

            endwhile;

            ?>

            </div>

            <?php else: ?>

                <div class="empty">

                    <i
                        class="fa-solid fa-calendar-xmark"
                        style="
                        font-size:40px;
                        margin-bottom:15px;
                        "
                    ></i>

                    <p>
                        No appointments scheduled yet.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>

</html>