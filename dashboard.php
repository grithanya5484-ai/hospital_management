<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

/* =========================
   STATISTICS
========================= */

$doctor_count = 0;
$patient_count = 0;
$appointment_count = 0;
$medicine_count = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM doctors");
if ($result) {
    $doctor_count = $result->fetch_assoc()["total"];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM patients");
if ($result) {
    $patient_count = $result->fetch_assoc()["total"];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM appointments");
if ($result) {
    $appointment_count = $result->fetch_assoc()["total"];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM medicines");
if ($result) {
    $medicine_count = $result->fetch_assoc()["total"];
}

/* =========================
   RECENT APPOINTMENTS
========================= */

$appointments = $conn->query("
    SELECT 
        appointments.appointment_id,
        appointments.appointment_date,
        appointments.appointment_time,
        appointments.status,
        doctors.name AS doctor_name,
        patients.name AS patient_name
    FROM appointments
    INNER JOIN doctors
        ON appointments.doctor_id = doctors.doctor_id
    INNER JOIN patients
        ON appointments.patient_id = patients.patient_id
    ORDER BY appointments.appointment_id DESC
    LIMIT 5
");

/* =========================
   TODAY'S APPOINTMENTS
========================= */

$today = date("Y-m-d");

$today_result = $conn->query("
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE appointment_date = '$today'
");

$today_appointments = 0;

if ($today_result) {
    $today_appointments = $today_result->fetch_assoc()["total"];
}

/* =========================
   USER
========================= */

$username = htmlspecialchars($_SESSION["username"]);
$avatar = strtoupper(substr($_SESSION["username"], 0, 1));

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>HealthCare+ | Dashboard</title>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6fb;
    color:#202124;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:255px;
    height:100vh;
    background:linear-gradient(180deg,#24104f,#5520a5,#6d35c9);
    padding:24px 16px;
    color:white;
    z-index:100;
    overflow:hidden;
}

.sidebar::before{
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    border-radius:50%;
    background:rgba(255,255,255,.05);
    top:-80px;
    right:-100px;
}

.sidebar::after{
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;
    background:rgba(255,255,255,.04);
    bottom:-60px;
    left:-90px;
}

/* BRAND */

.brand{
    display:flex;
    align-items:center;
    gap:12px;
    padding:5px 10px;
    margin-bottom:42px;
    position:relative;
    z-index:2;
}

.brand-icon{
    width:44px;
    height:44px;
    border-radius:14px;
    background:white;
    color:#6d35c9;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:21px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.brand span{
    font-size:20px;
    font-weight:bold;
    letter-spacing:.3px;
}

/* MENU */

.menu-title{
    color:rgba(255,255,255,.55);
    font-size:10px;
    letter-spacing:1.5px;
    margin:20px 12px 12px;
    text-transform:uppercase;
}

.menu{
    position:relative;
    z-index:2;
}

.menu a{
    display:flex;
    align-items:center;
    gap:14px;
    color:rgba(255,255,255,.82);
    text-decoration:none;
    padding:14px 15px;
    margin-bottom:7px;
    border-radius:14px;
    transition:.3s;
    font-size:14px;
}

.menu a i{
    width:21px;
    text-align:center;
    font-size:16px;
}

.menu a:hover{
    background:rgba(255,255,255,.12);
    color:white;
    transform:translateX(4px);
}

.menu a.active{
    background:white;
    color:#5b27ad;
    box-shadow:0 8px 22px rgba(0,0,0,.16);
    font-weight:bold;
}

/* LOGOUT */

.logout{
    position:absolute;
    bottom:24px;
    left:16px;
    right:16px;
    z-index:2;
}

.logout a{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 15px;
    color:#fff;
    text-decoration:none;
    border-radius:14px;
    background:rgba(255,255,255,.08);
    transition:.3s;
}

.logout a:hover{
    background:rgba(255,255,255,.18);
}

/* =========================
   MAIN
========================= */

.main{
    margin-left:255px;
    padding:28px 32px;
    min-height:100vh;
}

/* =========================
   TOPBAR
========================= */

.topbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:25px;
}

.heading small{
    color:#8b8d98;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:1.2px;
}

.heading h1{
    font-size:30px;
    margin-top:5px;
    color:#24202e;
}

.heading p{
    color:#888;
    margin-top:6px;
    font-size:13px;
}

/* USER */

.user{
    display:flex;
    align-items:center;
    gap:11px;
    background:white;
    padding:7px 14px 7px 8px;
    border-radius:40px;
    box-shadow:0 8px 25px rgba(30,20,60,.06);
}

.avatar{
    width:40px;
    height:40px;
    border-radius:50%;
    background:linear-gradient(135deg,#6d35c9,#3977f6);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:bold;
}

.user-info strong{
    display:block;
    font-size:13px;
}

.user-info span{
    color:#999;
    font-size:10px;
}

/* =========================
   HERO
========================= */

.hero{
    position:relative;
    overflow:hidden;
    background:
        linear-gradient(120deg,#4d1e99,#733bd0 55%,#3c83ef);
    border-radius:24px;
    padding:32px;
    color:white;
    margin-bottom:25px;
    box-shadow:0 15px 35px rgba(91,39,173,.22);
}

.hero::before{
    content:"";
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(255,255,255,.06);
    right:-80px;
    top:-130px;
}

.hero::after{
    content:"";
    position:absolute;
    width:200px;
    height:200px;
    border-radius:50%;
    background:rgba(255,255,255,.04);
    right:150px;
    bottom:-120px;
}

.hero-content{
    position:relative;
    z-index:2;
}

.hero-label{
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:6px 11px;
    border-radius:30px;
    background:rgba(255,255,255,.13);
    font-size:10px;
    letter-spacing:.7px;
    text-transform:uppercase;
    margin-bottom:14px;
}

.live-dot{
    width:7px;
    height:7px;
    border-radius:50%;
    background:#70f2a4;
    box-shadow:0 0 0 4px rgba(112,242,164,.15);
}

.hero h2{
    font-size:27px;
    margin-bottom:8px;
}

.hero p{
    color:rgba(255,255,255,.8);
    max-width:620px;
    line-height:1.6;
    font-size:13px;
}

.hero-icon{
    position:absolute;
    right:45px;
    bottom:15px;
    font-size:120px;
    color:rgba(255,255,255,.08);
    transform:rotate(-8deg);
}

/* =========================
   STATISTICS
========================= */

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:17px;
    margin-bottom:25px;
}

.stat-card{
    position:relative;
    overflow:hidden;
    background:white;
    border-radius:20px;
    padding:21px;
    box-shadow:0 8px 28px rgba(35,25,65,.06);
    transition:.3s;
    border:1px solid rgba(0,0,0,.025);
}

.stat-card:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(35,25,65,.1);
}

.stat-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.stat-icon{
    width:48px;
    height:48px;
    border-radius:15px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:19px;
}

.stat-arrow{
    width:27px;
    height:27px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:10px;
}

.doctor-icon{
    background:#eee7ff;
    color:#6b32c5;
}

.doctor-arrow{
    background:#f1ebff;
    color:#6b32c5;
}

.patient-icon{
    background:#e6f0ff;
    color:#3478e8;
}

.patient-arrow{
    background:#edf4ff;
    color:#3478e8;
}

.appointment-icon{
    background:#e4f9ef;
    color:#159c5a;
}

.appointment-arrow{
    background:#eafaf2;
    color:#159c5a;
}

.medicine-icon{
    background:#fff0e4;
    color:#ed7830;
}

.medicine-arrow{
    background:#fff5ed;
    color:#ed7830;
}

.stat-card h3{
    font-size:27px;
    color:#28232f;
    margin-bottom:4px;
}

.stat-card p{
    color:#90909a;
    font-size:12px;
}

.stat-line{
    position:absolute;
    bottom:0;
    left:0;
    width:100%;
    height:3px;
}

.line-purple{
    background:#6b32c5;
}

.line-blue{
    background:#3478e8;
}

.line-green{
    background:#159c5a;
}

.line-orange{
    background:#ed7830;
}

/* =========================
   LOWER CONTENT
========================= */

.content{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:22px;
}

/* PANELS */

.panel{
    background:white;
    border-radius:21px;
    padding:23px;
    box-shadow:0 8px 28px rgba(35,25,65,.055);
}

.panel-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:18px;
}

.panel-title{
    display:flex;
    align-items:center;
    gap:10px;
}

.panel-title-icon{
    width:35px;
    height:35px;
    border-radius:10px;
    background:#f0eaff;
    color:#6b32c5;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
}

.panel-header h2{
    font-size:17px;
    color:#29232f;
}

.panel-header p{
    font-size:11px;
    color:#999;
    margin-top:3px;
}

.view{
    text-decoration:none;
    color:#6b32c5;
    font-size:11px;
    font-weight:bold;
    padding:8px 11px;
    border-radius:9px;
    background:#f5f0ff;
    transition:.3s;
}

.view:hover{
    background:#eadfff;
}

/* =========================
   APPOINTMENT ROW
========================= */

.appointment-row{
    display:flex;
    align-items:center;
    gap:13px;
    padding:13px 0;
    border-bottom:1px solid #f0f0f3;
}

.appointment-row:last-child{
    border-bottom:none;
}

.person-icon{
    width:43px;
    height:43px;
    border-radius:13px;
    background:linear-gradient(135deg,#f0e8ff,#e5dcff);
    color:#6b32c5;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.appointment-info{
    flex:1;
}

.appointment-info strong{
    display:block;
    font-size:13px;
    color:#29232f;
    margin-bottom:5px;
}

.appointment-info small{
    color:#999;
    font-size:10px;
}

.time{
    font-size:10px;
    color:#777;
    margin-right:5px;
}

.status{
    padding:6px 10px;
    border-radius:20px;
    background:#e8f8ef;
    color:#21864c;
    font-size:9px;
    font-weight:bold;
    text-transform:uppercase;
}

/* =========================
   QUICK ACTIONS
========================= */

.quick-actions{
    display:grid;
    gap:10px;
}

.action{
    display:flex;
    align-items:center;
    gap:12px;
    padding:13px;
    text-decoration:none;
    color:#343039;
    background:#faf9fd;
    border:1px solid #f0edf5;
    border-radius:13px;
    transition:.3s;
}

.action:hover{
    background:#f3edff;
    border-color:#e4d9ff;
    transform:translateX(5px);
}

.action-icon{
    width:36px;
    height:36px;
    border-radius:10px;
    background:#eee7ff;
    color:#6b32c5;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:13px;
}

.action span{
    flex:1;
    font-size:12px;
    font-weight:bold;
}

.action .arrow{
    color:#aaa;
    font-size:10px;
}

/* =========================
   TODAY BOX
========================= */

.today-box{
    margin-top:15px;
    padding:17px;
    border-radius:15px;
    background:linear-gradient(135deg,#f5f0ff,#eef5ff);
    display:flex;
    align-items:center;
    gap:13px;
}

.today-icon{
    width:42px;
    height:42px;
    border-radius:12px;
    background:white;
    color:#6b32c5;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 5px 15px rgba(50,30,100,.07);
}

.today-box strong{
    display:block;
    font-size:13px;
}

.today-box span{
    font-size:10px;
    color:#8d8d97;
}

/* =========================
   EMPTY
========================= */

.empty{
    text-align:center;
    padding:35px 10px;
    color:#aaa;
}

.empty i{
    font-size:30px;
    margin-bottom:10px;
    color:#d5cde4;
}

.empty p{
    font-size:12px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:1100px){

    .stats{
        grid-template-columns:repeat(2,1fr);
    }

    .content{
        grid-template-columns:1fr;
    }

}

@media(max-width:750px){

    .sidebar{
        width:72px;
        padding:20px 9px;
    }

    .brand{
        justify-content:center;
        padding:0;
    }

    .brand span,
    .menu-title,
    .menu a span,
    .logout span{
        display:none;
    }

    .brand-icon{
        width:43px;
        height:43px;
    }

    .menu a{
        justify-content:center;
        padding:14px 8px;
    }

    .logout{
        left:9px;
        right:9px;
    }

    .logout a{
        justify-content:center;
    }

    .main{
        margin-left:72px;
        padding:20px 15px;
    }

    .topbar{
        align-items:flex-start;
    }

    .heading h1{
        font-size:23px;
    }

    .user-info{
        display:none;
    }

    .user{
        padding:5px;
    }

    .hero{
        padding:24px;
    }

    .hero h2{
        font-size:21px;
    }

    .hero-icon{
        font-size:80px;
        right:15px;
    }

}

@media(max-width:500px){

    .stats{
        grid-template-columns:1fr;
    }

    .topbar{
        gap:10px;
    }

    .hero{
        border-radius:18px;
    }

    .panel{
        padding:18px;
    }

    .appointment-row{
        align-items:flex-start;
    }

    .status{
        display:none;
    }

}

</style>

</head>

<body>

<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">

    <div class="brand">

        <div class="brand-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <span>HealthCare+</span>

    </div>

    <div class="menu-title">
        Main Menu
    </div>

    <nav class="menu">

        <a href="dashboard.php" class="active">
            <i class="fa-solid fa-grid-2"></i>
            <span>Dashboard</span>
        </a>

        <a href="doctors.php">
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


<!-- =========================
     MAIN
========================= -->

<main class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="heading">

            <small>Hospital Management System</small>

            <h1>Dashboard</h1>

            <p>Your hospital command center</p>

        </div>

        <div class="user">

            <div class="avatar">
                <?php echo $avatar; ?>
            </div>

            <div class="user-info">

                <strong>
                    <?php echo $username; ?>
                </strong>

                <span>Administrator</span>

            </div>

        </div>

    </div>


    <!-- HERO -->

    <section class="hero">

        <div class="hero-content">

            <div class="hero-label">

                <span class="live-dot"></span>

                System Online

            </div>

            <h2>
                Welcome back, <?php echo $username; ?> 👋
            </h2>

            <p>
                Monitor your hospital operations, manage patients,
                coordinate appointments and keep everything running smoothly.
            </p>

        </div>

        <div class="hero-icon">

            <i class="fa-solid fa-hospital"></i>

        </div>

    </section>


    <!-- STATISTICS -->

    <section class="stats">

        <!-- DOCTORS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon doctor-icon">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>

                <div class="stat-arrow doctor-arrow">
                    <i class="fa-solid fa-arrow-up"></i>
                </div>

            </div>

            <h3>
                <?php echo $doctor_count; ?>
            </h3>

            <p>Total Doctors</p>

            <div class="stat-line line-purple"></div>

        </div>


        <!-- PATIENTS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon patient-icon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="stat-arrow patient-arrow">
                    <i class="fa-solid fa-arrow-up"></i>
                </div>

            </div>

            <h3>
                <?php echo $patient_count; ?>
            </h3>

            <p>Total Patients</p>

            <div class="stat-line line-blue"></div>

        </div>


        <!-- APPOINTMENTS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon appointment-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <div class="stat-arrow appointment-arrow">
                    <i class="fa-solid fa-arrow-up"></i>
                </div>

            </div>

            <h3>
                <?php echo $appointment_count; ?>
            </h3>

            <p>Total Appointments</p>

            <div class="stat-line line-green"></div>

        </div>


        <!-- MEDICINES -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon medicine-icon">
                    <i class="fa-solid fa-pills"></i>
                </div>

                <div class="stat-arrow medicine-arrow">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>

            </div>

            <h3>
                <?php echo $medicine_count; ?>
            </h3>

            <p>Total Medicines</p>

            <div class="stat-line line-orange"></div>

        </div>

    </section>


    <!-- LOWER CONTENT -->

    <section class="content">


        <!-- RECENT APPOINTMENTS -->

        <div class="panel">

            <div class="panel-header">

                <div class="panel-title">

                    <div class="panel-title-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <div>

                        <h2>Recent Appointments</h2>

                        <p>Latest hospital appointments</p>

                    </div>

                </div>

                <a href="appointments.php" class="view">
                    View All
                </a>

            </div>


            <?php if ($appointments && $appointments->num_rows > 0): ?>

                <?php while ($row = $appointments->fetch_assoc()): ?>

                    <div class="appointment-row">

                        <div class="person-icon">

                            <i class="fa-solid fa-user"></i>

                        </div>


                        <div class="appointment-info">

                            <strong>
                                <?php echo htmlspecialchars($row["patient_name"]); ?>
                            </strong>

                            <small>

                                <i class="fa-solid fa-user-doctor"></i>

                                Dr.
                                <?php echo htmlspecialchars($row["doctor_name"]); ?>

                                &nbsp; • &nbsp;

                                <i class="fa-regular fa-calendar"></i>

                                <?php echo htmlspecialchars($row["appointment_date"]); ?>

                                &nbsp; • &nbsp;

                                <span class="time">

                                    <i class="fa-regular fa-clock"></i>

                                    <?php echo htmlspecialchars($row["appointment_time"]); ?>

                                </span>

                            </small>

                        </div>


                        <span class="status">

                            <?php echo htmlspecialchars($row["status"]); ?>

                        </span>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty">

                    <i class="fa-solid fa-calendar-xmark"></i>

                    <p>No appointments available</p>

                </div>

            <?php endif; ?>

        </div>


        <!-- RIGHT PANEL -->

        <div class="panel">

            <div class="panel-header">

                <div class="panel-title">

                    <div class="panel-title-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>

                    <div>

                        <h2>Quick Actions</h2>

                        <p>Common tasks</p>

                    </div>

                </div>

            </div>


            <div class="quick-actions">


                <a href="doctors.php" class="action">

                    <div class="action-icon">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>

                    <span>Add Doctor</span>

                    <i class="fa-solid fa-chevron-right arrow"></i>

                </a>


                <a href="patients.php" class="action">

                    <div class="action-icon">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>

                    <span>Add Patient</span>

                    <i class="fa-solid fa-chevron-right arrow"></i>

                </a>


                <a href="appointments.php" class="action">

                    <div class="action-icon">
                        <i class="fa-solid fa-calendar-plus"></i>
                    </div>

                    <span>Book Appointment</span>

                    <i class="fa-solid fa-chevron-right arrow"></i>

                </a>


                <a href="medicines.php" class="action">

                    <div class="action-icon">
                        <i class="fa-solid fa-pills"></i>
                    </div>

                    <span>Manage Medicines</span>

                    <i class="fa-solid fa-chevron-right arrow"></i>

                </a>


                <a href="bills.php" class="action">

                    <div class="action-icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>

                    <span>Create Bill</span>

                    <i class="fa-solid fa-chevron-right arrow"></i>

                </a>

            </div>


            <!-- TODAY -->

            <div class="today-box">

                <div class="today-icon">

                    <i class="fa-solid fa-calendar-day"></i>

                </div>

                <div>

                    <strong>
                        <?php echo $today_appointments; ?>
                        appointments today
                    </strong>

                    <span>
                        Keep track of today's schedule
                    </span>

                </div>

            </div>

        </div>

    </section>

</main>

</body>

</html>