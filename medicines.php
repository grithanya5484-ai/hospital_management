<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* ADD MEDICINE */

if (isset($_POST['add_medicine'])) {

    $medicine_name = $_POST['medicine_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry_date = $_POST['expiry_date'];

    $stmt = $conn->prepare(
        "INSERT INTO medicines
        (medicine_name, category, quantity, price, expiry_date)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssids",
        $medicine_name,
        $category,
        $quantity,
        $price,
        $expiry_date
    );

    $stmt->execute();
    $stmt->close();

    header("Location: medicines.php");
    exit();
}


/* DELETE MEDICINE */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $stmt = $conn->prepare(
        "DELETE FROM medicines WHERE medicine_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: medicines.php");
    exit();
}


/* GET MEDICINES */

$medicines = $conn->query(
    "SELECT * FROM medicines
     ORDER BY medicine_id DESC"
);


/* STATISTICS */

$total_result = $conn->query(
    "SELECT COUNT(*) AS total FROM medicines"
);

$total_data = $total_result->fetch_assoc();

$total_medicines = $total_data['total'];


$stock_result = $conn->query(
    "SELECT COALESCE(SUM(quantity),0) AS total_stock
     FROM medicines"
);

$stock_data = $stock_result->fetch_assoc();

$total_stock = $stock_data['total_stock'];


$low_result = $conn->query(
    "SELECT COUNT(*) AS low_stock
     FROM medicines
     WHERE quantity <= 10"
);

$low_data = $low_result->fetch_assoc();

$low_stock = $low_data['low_stock'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Medicines | HealthCare+</title>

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
    font-size: 24px;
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
.medicines-card {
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
.input-group select {

    width: 100%;

    padding: 11px 13px;

    border: 1px solid #ddd;

    border-radius: 9px;

    outline: none;

    font-size: 14px;
}

.input-group input:focus,
.input-group select:focus {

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


/* MEDICINE GRID */

.medicine-grid {

    display: grid;

    grid-template-columns:
    repeat(2,1fr);

    gap: 18px;
}


/* MEDICINE CARD */

.medicine-card {

    border: 1px solid #eee;

    border-radius: 15px;

    padding: 18px;

    transition: 0.3s;
}

.medicine-card:hover {

    transform: translateY(-3px);

    box-shadow:
    0 8px 20px rgba(0,0,0,0.08);
}

.medicine-header {

    display: flex;

    align-items: center;

    gap: 13px;

    margin-bottom: 15px;
}

.medicine-icon {

    width: 48px;
    height: 48px;

    border-radius: 13px;

    background: #eeeaff;

    color: #6a5acd;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 20px;
}

.medicine-header h3 {

    font-size: 17px;
}

.category {

    color: #888;

    font-size: 12px;

    margin-top: 4px;
}


/* INFO */

.medicine-info {

    font-size: 13px;

    color: #666;

    line-height: 1.9;
}

.medicine-info i {

    width: 20px;

    color: #6a5acd;
}


/* STOCK */

.stock {

    display: inline-block;

    margin-top: 12px;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}

.stock-good {

    background: #e5f8ed;

    color: #219653;
}

.stock-low {

    background: #fff2dc;

    color: #d88900;
}

.stock-empty {

    background: #ffe8e8;

    color: #e04444;
}


/* ACTIONS */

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

    .medicine-grid {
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


        <a href="medicines.php" class="active">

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

            <h1>Medicine Management</h1>

            <p>
                Manage medicines, stock and expiry information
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

                <i class="fa-solid fa-pills"></i>

            </div>

            <div>

                <h3>
                    <?php echo $total_medicines; ?>
                </h3>

                <p>Total Medicines</p>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-boxes-stacked"></i>

            </div>

            <div>

                <h3>
                    <?php echo $total_stock; ?>
                </h3>

                <p>Total Stock</p>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="fa-solid fa-triangle-exclamation"></i>

            </div>

            <div>

                <h3>
                    <?php echo $low_stock; ?>
                </h3>

                <p>Low Stock</p>

            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <!-- ADD MEDICINE -->

        <div class="form-card">

            <div class="card-title">

                <i class="fa-solid fa-prescription-bottle-medical"></i>

                Add Medicine

            </div>


            <form method="POST">


                <div class="input-group">

                    <label>Medicine Name</label>

                    <input
                        type="text"
                        name="medicine_name"
                        placeholder="Enter medicine name"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Category</label>

                    <input
                        type="text"
                        name="category"
                        placeholder="e.g. Antibiotic"
                    >

                </div>


                <div class="input-group">

                    <label>Quantity</label>

                    <input
                        type="number"
                        name="quantity"
                        min="0"
                        placeholder="Enter quantity"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Price</label>

                    <input
                        type="number"
                        name="price"
                        min="0"
                        step="0.01"
                        placeholder="Enter price"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Expiry Date</label>

                    <input
                        type="date"
                        name="expiry_date"
                    >

                </div>


                <button
                    type="submit"
                    name="add_medicine"
                    class="add-btn"
                >

                    <i class="fa-solid fa-plus"></i>

                    Add Medicine

                </button>

            </form>

        </div>


        <!-- MEDICINES -->

        <div class="medicines-card">

            <div class="card-title">

                <i class="fa-solid fa-capsules"></i>

                Medicine Inventory

            </div>


            <?php

            if ($medicines->num_rows > 0):

            ?>

            <div class="medicine-grid">

            <?php

            while (
                $medicine =
                $medicines->fetch_assoc()
            ):

                $quantity =
                    (int)$medicine['quantity'];

                if ($quantity == 0) {

                    $stock_class =
                        "stock-empty";

                    $stock_text =
                        "Out of Stock";

                } elseif ($quantity <= 10) {

                    $stock_class =
                        "stock-low";

                    $stock_text =
                        "Low Stock";

                } else {

                    $stock_class =
                        "stock-good";

                    $stock_text =
                        "In Stock";

                }

            ?>

                <div class="medicine-card">


                    <div class="medicine-header">

                        <div class="medicine-icon">

                            <i class="fa-solid fa-pills"></i>

                        </div>

                        <div>

                            <h3>

                                <?php
                                echo htmlspecialchars(
                                    $medicine[
                                        'medicine_name'
                                    ]
                                );
                                ?>

                            </h3>

                            <div class="category">

                                <?php

                                echo !empty(
                                    $medicine['category']
                                )
                                ? htmlspecialchars(
                                    $medicine['category']
                                  )
                                : "General Medicine";

                                ?>

                            </div>

                        </div>

                    </div>


                    <div class="medicine-info">


                        <div>

                            <i class="fa-solid fa-box"></i>

                            Quantity:
                            <?php
                            echo $quantity;
                            ?>

                        </div>


                        <div>

                            <i class="fa-solid fa-indian-rupee-sign"></i>

                            Price:
                            ₹<?php
                            echo number_format(
                                $medicine['price'],
                                2
                            );
                            ?>

                        </div>


                        <div>

                            <i class="fa-solid fa-calendar-xmark"></i>

                            Expiry:

                            <?php

                            if (
                                !empty(
                                    $medicine[
                                        'expiry_date'
                                    ]
                                )
                            ) {

                                echo date(
                                    "d M Y",
                                    strtotime(
                                        $medicine[
                                            'expiry_date'
                                        ]
                                    )
                                );

                            } else {

                                echo "Not specified";

                            }

                            ?>

                        </div>

                    </div>


                    <span
                        class="stock <?php
                        echo $stock_class;
                        ?>"
                    >

                        <?php
                        echo $stock_text;
                        ?>

                    </span>


                    <div class="actions">

                        <a
                            href="edit_medicine.php?id=<?php
                            echo $medicine[
                                'medicine_id'
                            ];
                            ?>"
                            class="edit-btn"
                        >

                            <i class="fa-solid fa-pen"></i>

                            Edit

                        </a>


                        <a
                            href="medicines.php?delete=<?php
                            echo $medicine[
                                'medicine_id'
                            ];
                            ?>"
                            class="delete-btn"

                            onclick="
                            return confirm(
                                'Are you sure you want to delete this medicine?'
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
                        class="fa-solid fa-pills"
                        style="
                        font-size:40px;
                        margin-bottom:15px;
                        "
                    ></i>

                    <p>
                        No medicines added yet.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>

</html>