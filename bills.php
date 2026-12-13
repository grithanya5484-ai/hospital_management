<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* ADD BILL */

if (isset($_POST['add_bill'])) {

    $patient_id = $_POST['patient_id'];
    $amount = $_POST['amount'];
    $payment_status = $_POST['payment_status'];
    $bill_date = $_POST['bill_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare(
        "INSERT INTO bills
        (patient_id, amount, payment_status, bill_date, description)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "idsss",
        $patient_id,
        $amount,
        $payment_status,
        $bill_date,
        $description
    );

    $stmt->execute();
    $stmt->close();

    header("Location: bills.php");
    exit();
}


/* DELETE BILL */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $stmt = $conn->prepare(
        "DELETE FROM bills WHERE bill_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: bills.php");
    exit();
}


/* GET PATIENTS */

$patients = $conn->query(
    "SELECT patient_id, name
     FROM patients
     ORDER BY name ASC"
);


/* GET BILLS */

$bills = $conn->query(
    "SELECT
        b.bill_id,
        b.amount,
        b.payment_status,
        b.bill_date,
        b.description,
        p.name AS patient_name,
        p.phone AS patient_phone
     FROM bills b
     INNER JOIN patients p
        ON b.patient_id = p.patient_id
     ORDER BY b.bill_date DESC,
              b.bill_id DESC"
);


/* BILL STATISTICS */

$total_result = $conn->query(
    "SELECT COALESCE(SUM(amount), 0) AS total
     FROM bills"
);

$total_data = $total_result->fetch_assoc();

$total_amount = $total_data['total'];


$paid_result = $conn->query(
    "SELECT COALESCE(SUM(amount), 0) AS paid
     FROM bills
     WHERE payment_status = 'Paid'"
);

$paid_data = $paid_result->fetch_assoc();

$paid_amount = $paid_data['paid'];


$pending_result = $conn->query(
    "SELECT COALESCE(SUM(amount), 0) AS pending
     FROM bills
     WHERE payment_status = 'Pending'"
);

$pending_data = $pending_result->fetch_assoc();

$pending_amount = $pending_data['pending'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Billing | HealthCare+</title>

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


/* STATISTICS */

.stats {
    display: grid;

    grid-template-columns:
    repeat(3, 1fr);

    gap: 18px;

    margin-bottom: 25px;
}

.stat-card {
    background: white;

    padding: 20px;

    border-radius: 18px;

    display: flex;

    align-items: center;

    gap: 15px;

    box-shadow:
    0 8px 25px rgba(0,0,0,0.06);
}

.stat-icon {
    width: 52px;
    height: 52px;

    border-radius: 14px;

    background: #eeeaff;

    color: #6a5acd;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 22px;
}

.stat-card h3 {
    font-size: 23px;
}

.stat-card p {
    color: #777;

    margin-top: 4px;

    font-size: 13px;
}


/* CONTENT */

.content {
    display: grid;

    grid-template-columns: 330px 1fr;

    gap: 25px;
}


/* FORM */

.form-card,
.bills-card {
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


/* ADD BUTTON */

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


/* BILLS */

.bill-list {
    display: flex;

    flex-direction: column;

    gap: 15px;
}


/* BILL CARD */

.bill-card {

    border: 1px solid #eee;

    border-radius: 15px;

    padding: 18px;

    transition: 0.3s;
}

.bill-card:hover {

    transform: translateY(-2px);

    box-shadow:
    0 8px 20px rgba(0,0,0,0.08);
}

.bill-top {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 15px;
}

.patient {

    display: flex;

    align-items: center;

    gap: 12px;
}

.patient-icon {

    width: 45px;
    height: 45px;

    border-radius: 12px;

    background: #eeeaff;

    color: #6a5acd;

    display: flex;

    align-items: center;

    justify-content: center;
}

.patient h3 {

    font-size: 17px;
}

.patient span {

    color: #888;

    font-size: 12px;
}

.amount {

    font-size: 20px;

    font-weight: bold;

    color: #4b3bbd;
}


/* BILL INFO */

.bill-info {

    display: grid;

    grid-template-columns:
    repeat(3, 1fr);

    gap: 10px;

    font-size: 13px;

    color: #666;

    margin-bottom: 12px;
}

.bill-info i {

    color: #6a5acd;

    margin-right: 5px;
}


/* STATUS */

.status {

    display: inline-block;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}

.status-paid {

    background: #e5f8ed;

    color: #219653;
}

.status-pending {

    background: #fff2dc;

    color: #d88900;
}


/* DESCRIPTION */

.description {

    margin-top: 10px;

    padding: 10px;

    background: #f7f7fb;

    border-radius: 9px;

    color: #666;

    font-size: 13px;
}


/* ACTIONS */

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

    .stats {
        grid-template-columns: 1fr;
    }

    .bill-info {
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


        <a href="appointments.php">

            <i class="fa-solid fa-calendar-check"></i>

            <span>Appointments</span>

        </a>


        <a href="medicines.php">

            <i class="fa-solid fa-pills"></i>

            <span>Medicines</span>

        </a>


        <a href="bills.php" class="active">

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

            <h1>Billing Management</h1>

            <p>
                Manage patient bills and payment status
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


    <!-- STATISTICS -->

    <div class="stats">


        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-file-invoice-dollar"></i>

            </div>

            <div>

                <h3>
                    ₹<?php
                    echo number_format(
                        $total_amount,
                        2
                    );
                    ?>
                </h3>

                <p>Total Billing</p>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-circle-check"></i>

            </div>

            <div>

                <h3>
                    ₹<?php
                    echo number_format(
                        $paid_amount,
                        2
                    );
                    ?>
                </h3>

                <p>Paid Amount</p>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-clock"></i>

            </div>

            <div>

                <h3>
                    ₹<?php
                    echo number_format(
                        $pending_amount,
                        2
                    );
                    ?>
                </h3>

                <p>Pending Amount</p>

            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <!-- ADD BILL -->

        <div class="form-card">

            <div class="card-title">

                <i class="fa-solid fa-receipt"></i>

                Create New Bill

            </div>


            <form method="POST">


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


                <!-- AMOUNT -->

                <div class="input-group">

                    <label>Amount</label>

                    <input
                        type="number"
                        name="amount"
                        min="0"
                        step="0.01"
                        placeholder="Enter bill amount"
                        required
                    >

                </div>


                <!-- STATUS -->

                <div class="input-group">

                    <label>Payment Status</label>

                    <select
                        name="payment_status"
                        required
                    >

                        <option value="Pending">
                            Pending
                        </option>

                        <option value="Paid">
                            Paid
                        </option>

                    </select>

                </div>


                <!-- DATE -->

                <div class="input-group">

                    <label>Bill Date</label>

                    <input
                        type="date"
                        name="bill_date"
                        value="<?php
                        echo date('Y-m-d');
                        ?>"
                        required
                    >

                </div>


                <!-- DESCRIPTION -->

                <div class="input-group">

                    <label>Description</label>

                    <textarea
                        name="description"
                        placeholder="e.g. Consultation, medicines, room charges..."
                    ></textarea>

                </div>


                <button
                    type="submit"
                    name="add_bill"
                    class="add-btn"
                >

                    <i class="fa-solid fa-plus"></i>

                    Create Bill

                </button>

            </form>

        </div>


        <!-- BILL LIST -->

        <div class="bills-card">

            <div class="card-title">

                <i class="fa-solid fa-file-invoice"></i>

                Patient Bills

            </div>


            <?php

            if ($bills->num_rows > 0):

            ?>

            <div class="bill-list">

            <?php

            while (
                $bill =
                $bills->fetch_assoc()
            ):

                $status_class =
                    strtolower(
                        $bill['payment_status']
                    );

            ?>

                <div class="bill-card">


                    <div class="bill-top">


                        <div class="patient">

                            <div class="patient-icon">

                                <i class="fa-solid fa-user"></i>

                            </div>


                            <div>

                                <h3>

                                    <?php

                                    echo htmlspecialchars(
                                        $bill['patient_name']
                                    );

                                    ?>

                                </h3>

                                <span>

                                    Bill ID:
                                    #<?php
                                    echo $bill['bill_id'];
                                    ?>

                                </span>

                            </div>

                        </div>


                        <div class="amount">

                            ₹<?php

                            echo number_format(
                                $bill['amount'],
                                2
                            );

                            ?>

                        </div>

                    </div>


                    <!-- BILL INFO -->

                    <div class="bill-info">


                        <div>

                            <i class="fa-solid fa-calendar"></i>

                            <?php

                            echo date(
                                "d M Y",
                                strtotime(
                                    $bill['bill_date']
                                )
                            );

                            ?>

                        </div>


                        <div>

                            <i class="fa-solid fa-phone"></i>

                            <?php

                            echo htmlspecialchars(
                                $bill['patient_phone']
                            );

                            ?>

                        </div>


                        <div>

                            <i class="fa-solid fa-money-bill"></i>

                            Payment

                        </div>

                    </div>


                    <!-- STATUS -->

                    <span
                        class="status status-<?php
                        echo $status_class;
                        ?>"
                    >

                        <?php

                        echo htmlspecialchars(
                            $bill['payment_status']
                        );

                        ?>

                    </span>


                    <!-- DESCRIPTION -->

                    <?php

                    if (
                        !empty(
                            $bill['description']
                        )
                    ):

                    ?>

                    <div class="description">

                        <strong>Description:</strong>

                        <?php

                        echo htmlspecialchars(
                            $bill['description']
                        );

                        ?>

                    </div>

                    <?php endif; ?>


                    <!-- DELETE -->

                    <div class="actions">

                        <a
                            href="bills.php?delete=<?php
                            echo $bill['bill_id'];
                            ?>"
                            class="delete-btn"

                            onclick="
                            return confirm(
                                'Are you sure you want to delete this bill?'
                            );
                            "
                        >

                            <i class="fa-solid fa-trash"></i>

                            Delete Bill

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
                        class="fa-solid fa-file-circle-xmark"
                        style="
                        font-size:40px;
                        margin-bottom:15px;
                        "
                    ></i>

                    <p>
                        No bills created yet.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>

</html>