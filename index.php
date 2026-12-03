<?php
require_once 'config.php';


/* =========================
   LOGIN / SIGN UP
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';


    /* =========================
       SIGN UP
    ========================= */

    if ($action === 'signup') {

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';


        if (
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 6
        ) {

            $message = 'Please enter a valid name, email, and password with at least 6 characters.';
            $messageType = 'error';

        } else {

            /* Check if email already exists */

            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $message = 'That email is already registered. Please log in.';
                $messageType = 'error';

            } else {

                /* Hash password */

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                /* Insert user into database */

                $stmt = $pdo->prepare(
                    "INSERT INTO users (name, email, password)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword
                ]);


                /* Get newly created user ID */

                $userId = $pdo->lastInsertId();


                /* Create login session */

                $_SESSION['user'] = [
                    'id' => $userId,
                    'name' => $name,
                    'email' => $email
                ];


                /* Go to home page */

                header('Location: home.php');
                exit;
            }
        }
    }


    /* =========================
       LOGIN
    ========================= */

    if ($action === 'login') {

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';


        /* Find user in database */

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $account = $stmt->fetch();


        if (
            $account &&
            password_verify(
                $password,
                $account['password']
            )
        ) {

            /* Create login session */

            $_SESSION['user'] = [
                'id' => $account['id'],
                'name' => $account['name'],
                'email' => $account['email']
            ];


            header('Location: home.php');
            exit;

        } else {

            $message = 'Incorrect email or password.';
            $messageType = 'error';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Flight & Focus | Personal Webpage
    </title>

    <link rel="stylesheet" href="style.css">

</head>


<body>


<header class="navbar">

    <a href="index.php" class="logo">

        <span class="logo-icon">
            ✦
        </span>

        Flight & Focus

    </a>


    <nav>

        <button
            class="nav-button"
            onclick="openModal('loginModal')"
        >
            Log In
        </button>


        <button
            class="nav-button signup-button"
            onclick="openModal('signupModal')"
        >
            Sign Up
        </button>

    </nav>

</header>


<?php if ($message): ?>

    <div class="alert <?= htmlspecialchars($messageType) ?>">

        <?= htmlspecialchars($message) ?>

        <button onclick="this.parentElement.remove()">
            ×
        </button>

    </div>

<?php endif; ?>


<main>


<section
    class="personal-home"
    id="personal-home"
>


    <div class="personal-intro">


        <p class="personal-small-text">

        </p>


        <h1>

            YOUR MOMENTS<br>

            <span>
                OUR PERSPECTIVE.
            </span>

        </h1>


        <p class="personal-role">

            Student | Tech Enthusiast | Freelancer

        </p>


        <p class="personal-bio">

            Hi! I'm Brenz Abon. I'm a student interested in technology,
            web development, and learning new things. Currently, I'm
            pursuing my studies in Bachelor of Science in Information
            Technology at Pangasinan State University - Asingan Campus.
            I enjoy exploring new technologies and applying them to
            real-world projects. I'm always eager to learn and grow
            in the field of technology.

        </p>


        <!-- APPOINTMENT INTRO -->

        <div class="appointment-intro">


            <h3>

                Want to book an appointment?

            </h3>


            <p>

                Planning an event or looking for a fun way to capture
                special moments? You can apply for a Flight & Focus appointment
                for our <strong>Photography</strong> and
                <strong>Droneshots</strong> services.
                Simply create an account or log in, choose your preferred
                service, select a date and time, and provide the location
                of your event.

            </p>


        </div>


        <!-- BUTTONS -->

        <div class="personal-buttons">


            <button
                class="personal-login-button"
                onclick="openModal('loginModal')"
            >

                Log In

            </button>


            <button
                class="personal-signup-button"
                onclick="openModal('signupModal')"
            >

                Sign Up

            </button>


        </div>


    </div>


    <!-- PROFILE CARD -->

    <div class="personal-details">


        <div class="profile-box">


            <div class="profile-circle">


                <img
                    src="picture.jpg"
                    alt="Brenz G. Abon"
                >


            </div>


        </div>


        <div class="info-list">


            <div class="info-item">

                <span>
                    FULL NAME
                </span>

                <strong>
                    Brenz G. Abon
                </strong>

            </div>


            <div class="info-item">

                <span>
                    COURSE
                </span>

                <strong>
                    Bachelor of Science in Information Technology
                </strong>

            </div>


            <div class="info-item">

                <span>
                    YEAR LEVEL
                </span>

                <strong>
                    Third Year
                </strong>

            </div>


            <div class="info-item">

                <span>
                    SCHOOL
                </span>

                <strong>
                    Pangasinan State University - Asingan Campus
                </strong>

            </div>


            <div class="info-item">

                <span>
                    LOCATION
                </span>

                <strong>
                    Guzon, Tayug, Pangasinan, Philippines
                </strong>

            </div>


            <div class="info-item">

                <span>
                    EMAIL
                </span>

                <strong>
                    brenzzzzz10@gmail.com
                </strong>

            </div>


        </div>


    </div>


</section>


<footer class="personal-footer">


    <strong>

        Brenz G. Abon

    </strong>


    <span>

        Personal Webpage • Student • Tech Enthusiast

    </span>


</footer>


</main>



<!-- =========================
     LOGIN MODAL
========================= -->

<div
    class="modal"
    id="loginModal"
>


    <div class="modal-box">


        <button
            class="close"
            onclick="closeModal('loginModal')"
        >

            ×

        </button>


        <p class="eyebrow">

            WELCOME BACK

        </p>


        <h2>

            Log <span>in.</span>

        </h2>


        <p class="modal-subtitle">

            Access your appointments and book your next event.

        </p>


        <form method="POST">


            <input
                type="hidden"
                name="action"
                value="login"
            >


            <label>
                Email
            </label>


            <input
                type="email"
                name="email"
                placeholder="you@example.com"
                required
            >


            <label>
                Password
            </label>


            <input
                type="password"
                name="password"
                placeholder="Your password"
                required
            >


            <button
                type="submit"
                class="primary-button full-button"
            >

                Log In

            </button>


        </form>


        <p class="switch-text">

            Don't have an account?


            <button
                type="button"
                onclick="switchModal('loginModal', 'signupModal')"
            >

                Sign up

            </button>


        </p>


    </div>


</div>



<!-- =========================
     SIGN UP MODAL
========================= -->

<div
    class="modal"
    id="signupModal"
>


    <div class="modal-box">


        <button
            class="close"
            onclick="closeModal('signupModal')"
        >

            ×

        </button>


        <p class="eyebrow">

            JOIN FLIGHT & FOCUS

        </p>


        <h2>

            Create an <span>account.</span>

        </h2>


        <p class="modal-subtitle">

            Sign up to start booking your event.

        </p>


        <form method="POST">


            <input
                type="hidden"
                name="action"
                value="signup"
            >


            <label>
                Full Name
            </label>


            <input
                type="text"
                name="name"
                placeholder="Your full name"
                required
            >


            <label>
                Email
            </label>


            <input
                type="email"
                name="email"
                placeholder="you@example.com"
                required
            >


            <label>
                Password
            </label>


            <input
                type="password"
                name="password"
                placeholder="At least 6 characters"
                minlength="6"
                required
            >


            <button
                type="submit"
                class="primary-button full-button"
            >

                Create Account

            </button>


        </form>


        <p class="switch-text">

            Already have an account?


            <button
                type="button"
                onclick="switchModal('signupModal', 'loginModal')"
            >

                Log in

            </button>


        </p>


    </div>


</div>



<script>


/* =========================
   OPEN MODAL
========================= */

function openModal(id) {

    document
        .getElementById(id)
        .classList.add('show');

    document.body.classList.add('modal-open');

}


/* =========================
   CLOSE MODAL
========================= */

function closeModal(id) {

    document
        .getElementById(id)
        .classList.remove('show');

    document.body.classList.remove('modal-open');

}


/* =========================
   SWITCH MODAL
========================= */

function switchModal(current, next) {

    closeModal(current);

    openModal(next);

}


/* =========================
   CLICK OUTSIDE MODAL
========================= */

document
    .querySelectorAll('.modal')
    .forEach(modal => {

        modal.addEventListener(
            'click',
            function(e) {

                if (e.target === modal) {

                    closeModal(modal.id);

                }

            }
        );

    });


/* =========================
   AUTO REMOVE ALERT
========================= */

setTimeout(() => {

    const alert =
        document.querySelector('.alert');

    if (alert) {

        alert.remove();

    }

}, 5000);

</script>


</body>

</html>