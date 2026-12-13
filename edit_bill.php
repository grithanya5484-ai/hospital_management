<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

if (!isset($_GET['id'])) {
    header("Location: bills.php");
    exit();
}

$id = intval($_GET['id']);


/* GET BILL */

$stmt = $conn->prepare(
    "SELECT * FROM bills WHERE bill_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: bills.php");
    exit();
}

$bill = $result->fetch_assoc();

$stmt->close();


/* UPDATE BILL */

if (isset($_POST['update_bill'])) {

    $patient_id = $_POST['patient_id'];
    $amount = $_POST['amount'];
    $payment_status = $_POST['payment_status'];
    $bill_date = $_POST['bill_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare(
        "UPDATE bills
         SET patient_id = ?,
             amount = ?,
             payment_status = ?,
             bill_date = ?,
             description = ?
         WHERE bill_id = ?"
    );

    $stmt->bind_param(
        "idsssi",
        $patient_id,
        $amount,
        $payment_status,
        $bill_date,
        $description,
        $id
    );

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

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Bill | HealthCare+</title>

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
    padding: 35px;
}


/* HEADER */

.header {
    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 25px;
}

.header h1 {
    font-size: 28px;
}

.header p {
    color: #777;
    margin-top: 6px;
}


/* BACK BUTTON */

.back-btn {
    text-decoration: none;

    color: #6a5acd;

    background: white;

    padding: 11px 16px;

    border-radius: 10px;

    box-shadow:
    0 5px 15px rgba(0,0,0,0.06);

    font-weight: bold;
}


/* FORM CARD */

.form-card {

    max-width: 700px;

    margin: 20px auto;

    background: white;

    padding: 35px;

    border-radius: 20px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.07);
}

.bill-icon {

    width: 65px;
    height: 65px;

    margin: 0 auto 15px;

    border-radius: 18px;

    background: #eeeaff;

    color: #6a5acd;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 28px;
}

.form-title {

    text-align: center;

    margin-bottom: 30px;
}

.form-title h2 {

    font-size: 23px;

    margin-bottom: 5px;
}

.form-title p {

    color: #888;

    font-size: 14px;
}


/* FORM */

.form-row {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 18px;
}

.input-group {

    margin-bottom: 18px;
}

.input-group label {

    display: block;

    font-weight: bold;

    font-size: 14px;

    margin-bottom: 7px;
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

    box-shadow:
    0 0 0 3px rgba(106,90,205,0.08);
}


/* BUTTONS */

.buttons {

    display: flex;

    gap: 12px;

    margin-top: 10px;
}

.update-btn {

    flex: 1;

    border: none;

    background:
    linear-gradient(135deg,#6a5acd,#4b3bbd);

    color: white;

    padding: 13px;

    border-radius: 10px;

    cursor: pointer;

    font-size: 15px;

    font-weight: bold;
}

.cancel-btn {

    flex: 1;

    text-align: center;

    text-decoration: none;

    background: #f0f0f5;

    color: #555;

    padding: 13px;

    border-radius: 10px;

    font-weight: bold;
}


/* RESPONSIVE */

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

    .form-row {

        grid-template-columns: 1fr;
    }

    .header {

        align-items: flex-start;

        gap: 15px;

        flex-direction: column;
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


    <div class="header">

        <div>

            <h1>Edit Bill</h1>

            <p>
                Update patient billing information
            </p>

        </div>


        <a
            href="bills.php"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Billing

        </a>

    </div>


    <!-- FORM -->

    <div class="form-card">


        <div class="bill-icon">

            <i class="fa-solid fa-file-invoice-dollar"></i>

        </div>


        <div class="form-title">

            <h2>
                Edit Bill #<?php echo $bill['bill_id']; ?>
            </h2>

            <p>
                Modify the billing details below
            </p>

        </div>


        <form method="POST">


            <!-- PATIENT + AMOUNT -->

            <div class="form-row">


                <div class="input-group">

                    <label>

                        <i class="fa-solid fa-user"></i>

                        Patient

                    </label>

                    <select
                        name="patient_id"
                        required
                    >

                        <?php

                        while (
                            $patient =
                            $patients->fetch_assoc()
                        ):

                        ?>

                        <option
                            value="<?php
                            echo $patient['patient_id'];
                            ?>"

                            <?php

                            if (
                                $patient['patient_id']
                                ==
                                $bill['patient_id']
                            ) {

                                echo "selected";

                            }

                            ?>
                        >

                            <?php

                            echo htmlspecialchars(
                                $patient['name']
                            );

                            ?>

                        </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <div class="input-group">

                    <label>

                        <i class="fa-solid fa-indian-rupee-sign"></i>

                        Amount

                    </label>

                    <input
                        type="number"
                        name="amount"
                        min="0"
                        step="0.01"
                        value="<?php
                        echo htmlspecialchars(
                            $bill['amount']
                        );
                        ?>"
                        required
                    >

                </div>

            </div>


            <!-- STATUS + DATE -->

            <div class="form-row">


                <div class="input-group">

                    <label>

                        <i class="fa-solid fa-credit-card"></i>

                        Payment Status

                    </label>

                    <select
                        name="payment_status"
                        required
                    >

                        <option
                            value="Pending"
                            <?php

                            if (
                                $bill['payment_status']
                                ==
                                'Pending'
                            ) {

                                echo "selected";

                            }

                            ?>
                        >
                            Pending
                        </option>


                        <option
                            value="Paid"
                            <?php

                            if (
                                $bill['payment_status']
                                ==
                                'Paid'
                            ) {

                                echo "selected";

                            }

                            ?>
                        >
                            Paid
                        </option>


                    </select>

                </div>


                <div class="input-group">

                    <label>

                        <i class="fa-solid fa-calendar"></i>

                        Bill Date

                    </label>

                    <input
                        type="date"
                        name="bill_date"
                        value="<?php
                        echo htmlspecialchars(
                            $bill['bill_date']
                        );
                        ?>"
                        required
                    >

                </div>

            </div>


            <!-- DESCRIPTION -->

            <div class="input-group">

                <label>

                    <i class="fa-solid fa-align-left"></i>

                    Description

                </label>

                <textarea
                    name="description"
                    placeholder="Enter bill description..."
                ><?php

                echo htmlspecialchars(
                    $bill['description']
                );

                ?></textarea>

            </div>


            <!-- BUTTONS -->

            <div class="buttons">


                <a
                    href="bills.php"
                    class="cancel-btn"
                >

                    Cancel

                </a>


                <button
                    type="submit"
                    name="update_bill"
                    class="update-btn"
                >

                    <i class="fa-solid fa-save"></i>

                    Update Bill

                </button>

            </div>


        </form>

    </div>

</div>

</body>

</html>