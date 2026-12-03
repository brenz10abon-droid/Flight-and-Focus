<?php
require_once 'config.php';

if (!$user) {
    header('Location: index.php');
    exit;
}


/* =========================
   BOOK APPOINTMENT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === 'appointment') {

        $service = trim($_POST['service'] ?? '');
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $location = trim($_POST['location'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $notes = trim($_POST['notes'] ?? '');


        /* =========================
           VALIDATION
        ========================= */

        if (
            $service === '' ||
            $date === '' ||
            $time === '' ||
            $location === '' ||
            $contact === ''
        ) {

            $message = 'Please complete all required appointment fields.';
            $messageType = 'error';

        } elseif ($date < date('Y-m-d')) {

            $message = 'Please choose today or a future date.';
            $messageType = 'error';

        } else {


            /* =========================
               SAVE TO DATABASE
            ========================= */

            $stmt = $pdo->prepare(
                "INSERT INTO appointments
                (
                    user_id,
                    service,
                    event_date,
                    event_time,
                    location,
                    contact,
                    notes
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );


            $stmt->execute([
                $user['id'],
                $service,
                $date,
                $time,
                $location,
                $contact,
                $notes
            ]);


            /* =========================
               SUCCESS
            ========================= */

            header(
                'Location: my-bookings.php?success=1'
            );

            exit;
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
        Flight & Focus | Appointment
    </title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>


<header class="navbar">

    <a
        href="home.php"
        class="logo"
    >

        <span class="logo-icon">
            ✦
        </span>

        Flight & Focus

    </a>


    <nav>

        <a href="home.php">
            Home
        </a>

        <a href="home.php#services">
            Services
        </a>

        <a href="appointment.php">
            Appointment
        </a>

        <a href="my-bookings.php">
            My Bookings
        </a>

        <span class="welcome">
            Hi, <?= htmlspecialchars($user['name']) ?>
        </span>

        <a
            href="logout.php"
            class="nav-button logout-button"
        >
            Logout
        </a>

    </nav>

</header>


<?php if (!empty($message)): ?>

<div class="alert <?= $messageType ?>">

    <?= htmlspecialchars($message) ?>

    <button
        onclick="this.parentElement.remove()"
    >
        ×
    </button>

</div>

<?php endif; ?>


<main>


<section class="booking-section">


    <!-- =========================
         LEFT SIDE
    ========================= -->

    <div class="booking-info">

        <p class="eyebrow">
            READY WHEN YOU ARE
        </p>


        <h2>
            Let's plan your <span>event.</span>
        </h2>


        <p>
            Fill out the appointment form and tell us what
            you need. Your request will be saved to your
            account so you can check it later.
        </p>


        <div class="booking-note">

            <span>✓</span>

            <p>
                We will contact you to confirm your appointment.
            </p>

        </div>

    </div>



    <!-- =========================
         APPOINTMENT FORM
    ========================= -->

    <div class="booking-card">


        <form method="POST">


            <input
                type="hidden"
                name="action"
                value="appointment"
            >


            <!-- SERVICE -->

            <label for="service">
                Service
            </label>


            <select
                name="service"
                id="service"
                required
            >

                <option value="">
                    Choose a service
                </option>

                <option value="Photobooth">
                    Photography
                </option>

                <option value="Droneshots">
                    Droneshots
                </option>

                <option value="Combo Package">
                    Combo Package
                </option>

            </select>



            <!-- DATE AND TIME -->

            <div class="form-row">


                <!-- DATE -->

                <div>

                    <label for="date">
                        Event Date
                    </label>


                    <input
                        type="date"
                        name="date"
                        id="date"
                        min="<?= date('Y-m-d') ?>"
                        required
                    >

                </div>



                <!-- TIME -->

                <div>

                    <label for="time">
                        Preferred Time
                    </label>


                    <input
                        type="time"
                        name="time"
                        id="time"
                        required
                    >

                </div>


            </div>



            <!-- LOCATION -->

            <label for="location">
                Event Location
            </label>


            <input
                type="text"
                name="location"
                id="location"
                placeholder="e.g. Asingan, Pangasinan"
                required
            >



            <!-- CONTACT -->

            <label for="contact">
                Contact Information
            </label>


            <input
                type="text"
                name="contact"
                id="contact"
                placeholder="Phone number or email address"
                required
            >


            <small class="field-hint">

                Enter a phone number or email where we can
                contact you.

            </small>



            <!-- NOTES -->

            <label for="notes">
                Additional Notes
            </label>


            <textarea
                name="notes"
                id="notes"
                rows="4"
                placeholder="Tell us about your event..."
            ></textarea>



            <!-- SUBMIT -->

            <button
                type="submit"
                class="primary-button full-button"
            >
                Submit Appointment →
            </button>


        </form>


    </div>


</section>


</main>


<script>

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