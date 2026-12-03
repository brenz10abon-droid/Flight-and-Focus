<?php
require_once 'config.php';

if (!$user) {
    header('Location: index.php');
    exit;
}


/* =========================
   REMOVE APPOINTMENT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === 'remove_appointment') {

        $appointmentId = $_POST['appointment_id'] ?? '';


        /*
         * Delete only the appointment that belongs
         * to the currently logged-in user.
         */

        $stmt = $pdo->prepare(
            "DELETE FROM appointments
             WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([
            $appointmentId,
            $user['id']
        ]);


        if ($stmt->rowCount() > 0) {

            header(
                'Location: my-bookings.php?removed=1'
            );

            exit;

        } else {

            header(
                'Location: my-bookings.php?removed=0'
            );

            exit;
        }
    }
}


/* =========================
   GET USER BOOKINGS
========================= */

$stmt = $pdo->prepare(
    "SELECT
        id,
        service,
        event_date,
        event_time,
        location,
        contact,
        notes,
        created_at
     FROM appointments
     WHERE user_id = ?
     ORDER BY event_date ASC, event_time ASC"
);

$stmt->execute([
    $user['id']
]);

$userAppointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        Flight & Focus | My Bookings
    </title>

    <link rel="stylesheet" href="style.css">

</head>


<body>


<header class="navbar">


    <a href="home.php" class="logo">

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



<!-- =========================
     SUCCESS MESSAGE
========================= -->

<?php if (isset($_GET['success'])): ?>


<div class="alert success">


    Appointment submitted successfully!


    <button onclick="this.parentElement.remove()">
        ×
    </button>


</div>


<?php endif; ?>



<!-- =========================
     REMOVE MESSAGE
========================= -->

<?php if (isset($_GET['removed'])): ?>


<div
    class="alert <?= $_GET['removed'] === '1' ? 'success' : 'error' ?>"
>


    <?php if ($_GET['removed'] === '1'): ?>


        Appointment removed successfully.


    <?php else: ?>


        Appointment could not be found.


    <?php endif; ?>


    <button onclick="this.parentElement.remove()">
        ×
    </button>


</div>


<?php endif; ?>



<main>


<section
    class="section bookings"
    id="my-appointments"
>


    <div class="section-heading">


        <p class="eyebrow">
            YOUR EVENTS
        </p>


        <h2>

            My <span>appointments.</span>

        </h2>


        <p>

            View and manage your upcoming
            Flight & Focus appointments.

        </p>


    </div>



    <?php if (count($userAppointments) > 0): ?>


        <div class="appointment-list">


            <?php foreach ($userAppointments as $appointment): ?>


                <article class="appointment-card">


                    <div>


                        <!-- SERVICE -->

                        <span class="appointment-label">

                            <?= htmlspecialchars(
                                $appointment['service']
                            ) ?>

                        </span>



                        <!-- LOCATION -->

                        <h3>

                            <?= htmlspecialchars(
                                $appointment['location']
                            ) ?>

                        </h3>



                        <!-- DATE AND TIME -->

                        <p>

                            <?= date(
                                'F j, Y',
                                strtotime($appointment['event_date'])
                            ) ?>

                            at

                            <?= date(
                                'g:i A',
                                strtotime($appointment['event_time'])
                            ) ?>

                        </p>



                        <!-- CONTACT -->

                        <?php if (!empty($appointment['contact'])): ?>


                            <p class="booking-contact">

                                <strong>
                                    Contact:
                                </strong>

                                <?= htmlspecialchars(
                                    $appointment['contact']
                                ) ?>

                            </p>


                        <?php endif; ?>



                        <!-- NOTES -->

                        <?php if (!empty($appointment['notes'])): ?>


                            <small>

                                <?= htmlspecialchars(
                                    $appointment['notes']
                                ) ?>

                            </small>


                        <?php endif; ?>


                    </div>



                    <!-- =========================
                         BOOKING ACTIONS
                    ========================= -->

                    <div class="appointment-actions">


                        <div class="appointment-id">


                            <span>
                                BOOKING ID
                            </span>


                            <strong>

                                <?= htmlspecialchars(
                                    $appointment['id']
                                ) ?>

                            </strong>


                        </div>



                        <!-- REMOVE BUTTON -->

                        <form
                            method="POST"
                            class="remove-form"
                            onsubmit="return confirm('Are you sure you want to remove this appointment?');"
                        >


                            <input
                                type="hidden"
                                name="action"
                                value="remove_appointment"
                            >


                            <input
                                type="hidden"
                                name="appointment_id"
                                value="<?= htmlspecialchars(
                                    $appointment['id']
                                ) ?>"
                            >


                            <button
                                type="submit"
                                class="remove-button"
                            >

                                Remove Appointment

                            </button>


                        </form>


                    </div>


                </article>


            <?php endforeach; ?>


        </div>


    <?php else: ?>


        <div class="empty-bookings">


            <p>

                You don't have any appointments yet.

            </p>


            <a
                href="appointment.php"
                class="primary-button"
            >

                Book Your First Event

            </a>


        </div>


    <?php endif; ?>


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