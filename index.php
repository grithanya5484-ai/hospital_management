<?php

session_start();

include "db.php";

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == "" || $password == "") {

        $error = "Please enter username and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT user_id, username, password
             FROM users
             WHERE username = ?"
        );

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if (
                password_verify(
                    $password,
                    $user['password']
                )
            ) {

                $_SESSION['user_id'] =
                    $user['user_id'];

                $_SESSION['username'] =
                    $user['username'];

                header("Location: dashboard.php");

                exit();

            } else {

                $error = "Incorrect password.";

            }

        } else {

            $error = "Account not found.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>HealthCare+ | Login</title>

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {

    min-height: 100vh;

    font-family: 'Inter', sans-serif;

    background:
    radial-gradient(
        circle at 10% 20%,
        rgba(133, 95, 255, 0.35),
        transparent 30%
    ),

    radial-gradient(
        circle at 90% 80%,
        rgba(70, 190, 255, 0.25),
        transparent 30%
    ),

    linear-gradient(
        135deg,
        #15132e,
        #272052,
        #17152f
    );

    color: white;

    overflow: hidden;

}


/* BACKGROUND CIRCLES */

.bg-circle {

    position: fixed;

    border-radius: 50%;

    filter: blur(2px);

    opacity: 0.35;

    pointer-events: none;

}

.circle-one {

    width: 280px;
    height: 280px;

    background: #7c5cff;

    top: -100px;
    left: -80px;

    animation: floatOne 7s infinite ease-in-out;

}

.circle-two {

    width: 220px;
    height: 220px;

    background: #42d9ff;

    right: -60px;
    bottom: -60px;

    animation: floatTwo 8s infinite ease-in-out;

}


@keyframes floatOne {

    0%,100% {
        transform: translate(0,0);
    }

    50% {
        transform: translate(30px,40px);
    }

}

@keyframes floatTwo {

    0%,100% {
        transform: translate(0,0);
    }

    50% {
        transform: translate(-30px,-30px);
    }

}


/* MAIN */

.container {

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 25px;

}


/* LOGIN WRAPPER */

.login-wrapper {

    width: 100%;

    max-width: 1050px;

    min-height: 650px;

    display: grid;

    grid-template-columns: 1.1fr 0.9fr;

    border: 1px solid rgba(255,255,255,0.15);

    border-radius: 30px;

    overflow: hidden;

    background:
    rgba(255,255,255,0.08);

    backdrop-filter: blur(25px);

    -webkit-backdrop-filter: blur(25px);

    box-shadow:
    0 30px 80px rgba(0,0,0,0.35);

}


/* LEFT SIDE */

.left {

    position: relative;

    padding: 55px;

    display: flex;

    flex-direction: column;

    justify-content: center;

    overflow: hidden;

    background:
    linear-gradient(
        145deg,
        rgba(108,82,220,0.75),
        rgba(60,48,145,0.45)
    );

}


/* LOGO */

.logo {

    position: absolute;

    top: 35px;
    left: 45px;

    display: flex;

    align-items: center;

    gap: 12px;

}

.logo-icon {

    width: 48px;
    height: 48px;

    border-radius: 15px;

    background: white;

    color: #5d4bc7;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 22px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.15);

}

.logo h2 {

    font-size: 20px;

    letter-spacing: 0.5px;

}


/* LEFT CONTENT */

.left-content {

    max-width: 500px;

}

.badge {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 8px 13px;

    border-radius: 30px;

    background:
    rgba(255,255,255,0.12);

    border:
    1px solid rgba(255,255,255,0.2);

    font-size: 12px;

    margin-bottom: 22px;

}

.badge i {

    color: #7dffcc;

}


.left h1 {

    font-size: 46px;

    line-height: 1.12;

    letter-spacing: -1.5px;

    margin-bottom: 20px;

}

.left h1 span {

    color: #a9f4ff;

}

.left p {

    color: rgba(255,255,255,0.75);

    line-height: 1.7;

    font-size: 15px;

    max-width: 430px;

}


/* FEATURES */

.features {

    margin-top: 35px;

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 13px;

}

.feature {

    display: flex;

    align-items: center;

    gap: 10px;

    font-size: 13px;

    color: rgba(255,255,255,0.85);

}

.feature i {

    width: 30px;
    height: 30px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 9px;

    background:
    rgba(255,255,255,0.12);

    color: #b9f7ff;

}


/* FLOATING MEDICAL ICONS */

.med-icon {

    position: absolute;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 18px;

    background:
    rgba(255,255,255,0.08);

    border:
    1px solid rgba(255,255,255,0.12);

    backdrop-filter: blur(10px);

    color: rgba(255,255,255,0.45);

    animation: iconFloat 5s infinite ease-in-out;

}

.icon-one {

    width: 75px;
    height: 75px;

    right: 55px;
    top: 100px;

    font-size: 28px;

}

.icon-two {

    width: 60px;
    height: 60px;

    right: 125px;
    bottom: 90px;

    font-size: 22px;

    animation-delay: 1s;

}

.icon-three {

    width: 50px;
    height: 50px;

    right: 30px;
    bottom: 170px;

    font-size: 18px;

    animation-delay: 2s;

}

@keyframes iconFloat {

    0%,100% {
        transform: translateY(0) rotate(0deg);
    }

    50% {
        transform: translateY(-15px) rotate(4deg);
    }

}


/* RIGHT SIDE */

.right {

    background:
    rgba(255,255,255,0.96);

    color: #222;

    padding: 55px 50px;

    display: flex;

    align-items: center;

    justify-content: center;

}


.login-box {

    width: 100%;

    max-width: 360px;

}


/* LOGIN HEADER */

.login-header {

    margin-bottom: 30px;

}

.login-header .mini-icon {

    width: 55px;
    height: 55px;

    border-radius: 16px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
    linear-gradient(
        135deg,
        #7461dc,
        #4d3bb5
    );

    color: white;

    font-size: 23px;

    margin-bottom: 20px;

    box-shadow:
    0 10px 25px rgba(91,72,190,0.25);

}

.login-header h2 {

    font-size: 29px;

    margin-bottom: 7px;

}

.login-header p {

    color: #888;

    font-size: 14px;

}


/* ERROR */

.error {

    background: #fff0f0;

    color: #d83c3c;

    border-left: 4px solid #e14b4b;

    padding: 11px 13px;

    border-radius: 8px;

    margin-bottom: 18px;

    font-size: 13px;

}


/* INPUT */

.input-group {

    margin-bottom: 18px;

}

.input-group label {

    display: block;

    font-size: 13px;

    font-weight: 600;

    color: #444;

    margin-bottom: 8px;

}

.input-wrapper {

    position: relative;

}

.input-wrapper > i {

    position: absolute;

    left: 15px;

    top: 50%;

    transform: translateY(-50%);

    color: #999;

    font-size: 14px;

}

.input-wrapper input {

    width: 100%;

    height: 52px;

    padding:
    0 45px;

    border: 1px solid #e1e1e7;

    border-radius: 12px;

    outline: none;

    font-size: 14px;

    color: #333;

    transition: 0.25s;

    background: #fafafd;

}

.input-wrapper input:focus {

    border-color: #6a58d0;

    background: white;

    box-shadow:
    0 0 0 4px rgba(106,88,208,0.09);

}

.password-toggle {

    position: absolute;

    right: 15px;

    top: 50%;

    transform: translateY(-50%);

    color: #999;

    cursor: pointer;

    font-size: 14px;

}


/* LOGIN BUTTON */

.login-btn {

    width: 100%;

    height: 53px;

    border: none;

    border-radius: 12px;

    background:
    linear-gradient(
        135deg,
        #7461dc,
        #4d3bb5
    );

    color: white;

    font-size: 15px;

    font-weight: 700;

    cursor: pointer;

    margin-top: 8px;

    box-shadow:
    0 10px 25px rgba(91,72,190,0.25);

    transition: 0.25s;

}

.login-btn:hover {

    transform: translateY(-2px);

    box-shadow:
    0 15px 30px rgba(91,72,190,0.32);

}


/* REGISTER */

.register {

    text-align: center;

    margin-top: 25px;

    color: #888;

    font-size: 13px;

}

.register a {

    color: #5d4bc7;

    font-weight: 700;

    text-decoration: none;

}

.register a:hover {

    text-decoration: underline;

}


/* SECURITY */

.security {

    display: flex;

    justify-content: center;

    align-items: center;

    gap: 6px;

    margin-top: 30px;

    color: #999;

    font-size: 11px;

}

.security i {

    color: #5bb98c;

}


/* MOBILE */

@media(max-width:850px) {

    body {
        overflow: auto;
    }

    .login-wrapper {

        grid-template-columns: 1fr;

        max-width: 500px;

    }

    .left {

        min-height: 350px;

        padding: 100px 35px 40px;

    }

    .left h1 {

        font-size: 34px;

    }

    .logo {

        left: 30px;

    }

    .features {

        display: none;

    }

    .med-icon {

        display: none;

    }

    .right {

        padding: 40px 30px;

    }

}

</style>

</head>


<body>


<div class="bg-circle circle-one"></div>

<div class="bg-circle circle-two"></div>


<div class="container">


<div class="login-wrapper">


<!-- LEFT -->

<section class="left">


<div class="logo">

    <div class="logo-icon">

        <i class="fa-solid fa-heart-pulse"></i>

    </div>

    <h2>HealthCare+</h2>

</div>


<div class="left-content">


<div class="badge">

    <i class="fa-solid fa-circle-check"></i>

    Smart Hospital Management

</div>


<h1>

    Healthcare that is

    <span>simple.</span>

    <br>

    Care that matters.

</h1>


<p>

    A modern hospital management platform
    designed to connect doctors, patients,
    appointments, medicines and billing
    in one secure place.

</p>


<div class="features">


<div class="feature">

    <i class="fa-solid fa-user-doctor"></i>

    Doctor Management

</div>


<div class="feature">

    <i class="fa-solid fa-hospital-user"></i>

    Patient Records

</div>


<div class="feature">

    <i class="fa-solid fa-calendar-check"></i>

    Appointments

</div>


<div class="feature">

    <i class="fa-solid fa-file-invoice-dollar"></i>

    Smart Billing

</div>

</div>


</div>


<!-- FLOATING ICONS -->

<div class="med-icon icon-one">

    <i class="fa-solid fa-stethoscope"></i>

</div>


<div class="med-icon icon-two">

    <i class="fa-solid fa-pills"></i>

</div>


<div class="med-icon icon-three">

    <i class="fa-solid fa-heart-pulse"></i>

</div>


</section>



<!-- RIGHT -->

<section class="right">


<div class="login-box">


<div class="login-header">


<div class="mini-icon">

    <i class="fa-solid fa-right-to-bracket"></i>

</div>


<h2>Welcome back</h2>

<p>
Sign in to access your hospital dashboard.
</p>


</div>


<?php if ($error != ""): ?>

<div class="error">

    <i class="fa-solid fa-circle-exclamation"></i>

    <?php echo htmlspecialchars($error); ?>

</div>

<?php endif; ?>


<form method="POST">


<!-- USERNAME -->

<div class="input-group">

<label>
    Username
</label>


<div class="input-wrapper">

    <i class="fa-solid fa-user"></i>

    <input
        type="text"
        name="username"
        placeholder="Enter your username"
        autocomplete="username"
        required
    >

</div>

</div>



<!-- PASSWORD -->

<div class="input-group">

<label>
    Password
</label>


<div class="input-wrapper">

    <i class="fa-solid fa-lock"></i>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Enter your password"
        autocomplete="current-password"
        required
    >


    <i
        class="fa-solid fa-eye password-toggle"
        id="togglePassword"
        onclick="togglePassword()"
    ></i>

</div>

</div>



<button
    type="submit"
    name="login"
    class="login-btn"
>

    Sign In

    <i class="fa-solid fa-arrow-right"></i>

</button>


</form>


<div class="register">

    Don't have an account?

    <a href="register.php">

        Create Account

    </a>

</div>


<div class="security">

    <i class="fa-solid fa-shield-halved"></i>

    Secure hospital management system

</div>


</div>

</section>


</div>

</div>


<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const icon =
        document.getElementById("togglePassword");


    if (password.type === "password") {

        password.type = "text";

        icon.classList.remove(
            "fa-eye"
        );

        icon.classList.add(
            "fa-eye-slash"
        );

    } else {

        password.type = "password";

        icon.classList.remove(
            "fa-eye-slash"
        );

        icon.classList.add(
            "fa-eye"
        );

    }

}

</script>


</body>

</html>