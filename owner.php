<?php
require_once 'config.php';

if (!isset($_SESSION['owner']) || $_SESSION['owner'] !== true) {
    header('Location: owner-login.php');
    exit;
}

$message = '';
$messageType = '';

/* =========================
   CREATE APPOINTMENT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === 'create_appointment') {

        $userId = $_POST['user_id'] ?? '';
        $service = trim($_POST['service'] ?? '');
        $eventDate = $_POST['event_date'] ?? '';
        $eventTime = $_POST['event_time'] ?? '';
        $location = trim($_POST['location'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (
            $userId === '' ||
            $service === '' ||
            $eventDate === '' ||
            $eventTime === '' ||
            $location === '' ||
            $contact === ''
        ) {

            header('Location: owner.php?error=Please+complete+all+required+fields');
            exit;
        }

        if ($eventDate < date('Y-m-d')) {

            header('Location: owner.php?error=Please+choose+today+or+a+future+date');
            exit;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO appointments
            (user_id, service, event_date, event_time, location, contact, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $userId,
            $service,
            $eventDate,
            $eventTime,
            $location,
            $contact,
            $notes
        ]);

        header('Location: owner.php?created=1');
        exit;
    }


    /* =========================
       UPDATE APPOINTMENT
    ========================= */

    if ($action === 'update_appointment') {

        $appointmentId = $_POST['appointment_id'] ?? '';
        $service = trim($_POST['service'] ?? '');
        $eventDate = $_POST['event_date'] ?? '';
        $eventTime = $_POST['event_time'] ?? '';
        $location = trim($_POST['location'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (
            $appointmentId === '' ||
            $service === '' ||
            $eventDate === '' ||
            $eventTime === '' ||
            $location === '' ||
            $contact === ''
        ) {

            header('Location: owner.php?error=Please+complete+all+required+fields');
            exit;
        }

        $stmt = $pdo->prepare(
            "UPDATE appointments
             SET service = ?,
                 event_date = ?,
                 event_time = ?,
                 location = ?,
                 contact = ?,
                 notes = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $service,
            $eventDate,
            $eventTime,
            $location,
            $contact,
            $notes,
            $appointmentId
        ]);

        header('Location: owner.php?updated=1');
        exit;
    }


    /* =========================
       DELETE APPOINTMENT
    ========================= */

    if ($action === 'delete_appointment') {

        $appointmentId = $_POST['appointment_id'] ?? '';

        if ($appointmentId !== '') {

            $stmt = $pdo->prepare(
                "DELETE FROM appointments WHERE id = ?"
            );

            $stmt->execute([$appointmentId]);
        }

        header('Location: owner.php?deleted=1');
        exit;
    }
}


/* =========================
   SUCCESS / ERROR MESSAGES
========================= */

if (isset($_GET['created'])) {
    $message = 'Appointment created successfully.';
    $messageType = 'success';
}

if (isset($_GET['updated'])) {
    $message = 'Appointment updated successfully.';
    $messageType = 'success';
}

if (isset($_GET['deleted'])) {
    $message = 'Appointment deleted successfully.';
    $messageType = 'success';
}

if (isset($_GET['error'])) {
    $message = $_GET['error'];
    $messageType = 'error';
}


/* =========================
   GET CUSTOMERS
========================= */

$stmt = $pdo->query(
    "SELECT id, name, email
     FROM users
     ORDER BY name ASC"
);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================
   GET APPOINTMENT TO EDIT
========================= */

$editAppointment = null;

if (isset($_GET['edit']) && $_GET['edit'] !== '') {

    $editId = $_GET['edit'];

    $stmt = $pdo->prepare(
        "SELECT
            id,
            user_id,
            service,
            event_date,
            event_time,
            location,
            contact,
            notes
         FROM appointments
         WHERE id = ?"
    );

    $stmt->execute([$editId]);

    $editAppointment = $stmt->fetch(PDO::FETCH_ASSOC);
}


/* =========================
   READ ALL APPOINTMENTS
========================= */

$stmt = $pdo->query(
    "SELECT
        appointments.id,
        appointments.service,
        appointments.event_date,
        appointments.event_time,
        appointments.location,
        appointments.contact,
        appointments.notes,
        appointments.created_at,
        users.name,
        users.email
     FROM appointments
     INNER JOIN users
        ON appointments.user_id = users.id
     ORDER BY
        appointments.event_date ASC,
        appointments.event_time ASC"
);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Owner Dashboard | Flight & Focus</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="owner-page">

<header class="navbar">

    <a href="owner.php" class="logo">
        <span class="logo-icon">✦</span>
        Flight & Focus
    </a>

    <nav>

        <a href="owner.php">
            Dashboard
        </a>

        <a href="home.php">
            Website
        </a>

        <a
            href="owner-logout.php"
            class="nav-button logout-button"
        >
            Logout
        </a>

    </nav>

</header>


<main class="owner-main">

    <section class="owner-page-header">

        <div>

            <p class="owner-label">
                FLIGHT & FOCUS
            </p>

            <h1>
                Owner Dashboard
            </h1>

            <p>
                Manage customer appointments using
                Create, Read, Update, and Delete.
            </p>

        </div>

        <div class="appointment-total">

            <span>
                TOTAL APPOINTMENTS
            </span>

            <strong>
                <?= count($appointments) ?>
            </strong>

        </div>

    </section>


    <?php if ($message): ?>

        <div class="owner-alert <?= htmlspecialchars($messageType) ?>">

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <!-- =========================
         CREATE
    ========================== -->

    <section class="crud-form-card">

        <div class="crud-form-header">

            <div>

                <span class="crud-label">
                    CREATE
                </span>

                <h2>
                    Add Appointment
                </h2>

            </div>

            <p>
                Create a new appointment for a customer.
            </p>

        </div>


        <form method="POST">

            <input
                type="hidden"
                name="action"
                value="create_appointment"
            >

            <div class="crud-form-grid">

                <div class="crud-field">

                    <label for="user_id">
                        Customer
                    </label>

                    <select
                        name="user_id"
                        id="user_id"
                        required
                    >

                        <option value="">
                            Select customer
                        </option>

                        <?php foreach ($users as $user): ?>

                            <option value="<?= htmlspecialchars($user['id']) ?>">

                                <?= htmlspecialchars($user['name']) ?>
                                -
                                <?= htmlspecialchars($user['email']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="crud-field">

                    <label for="service">
                        Service
                    </label>

                    <select
                        name="service"
                        id="service"
                        required
                    >

                        <option value="">
                            Select service
                        </option>

                        <option value="Photography">
                            Photography
                        </option>

                        <option value="Droneshots">
                            Droneshots
                        </option>

                        <option value="Combo Package">
                            Combo Package
                        </option>

                    </select>

                </div>


                <div class="crud-field">

                    <label for="event_date">
                        Event Date
                    </label>

                    <input
                        type="date"
                        name="event_date"
                        id="event_date"
                        min="<?= date('Y-m-d') ?>"
                        required
                    >

                </div>


                <div class="crud-field">

                    <label for="event_time">
                        Preferred Time
                    </label>

                    <input
                        type="time"
                        name="event_time"
                        id="event_time"
                        required
                    >

                </div>


                <div class="crud-field">

                    <label for="location">
                        Event Location
                    </label>

                    <input
                        type="text"
                        name="location"
                        id="location"
                        placeholder="Enter event location"
                        required
                    >

                </div>


                <div class="crud-field">

                    <label for="contact">
                        Contact Information
                    </label>

                    <input
                        type="text"
                        name="contact"
                        id="contact"
                        placeholder="Phone number or email"
                        required
                    >

                </div>


                <div class="crud-field crud-full">

                    <label for="notes">
                        Additional Notes
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        rows="4"
                        placeholder="Additional information..."
                    ></textarea>

                </div>

            </div>


            <button
                type="submit"
                class="crud-primary-button"
            >
                + Create Appointment
            </button>

        </form>

    </section>


    <!-- =========================
         UPDATE
    ========================== -->

    <?php if ($editAppointment): ?>

        <section class="crud-form-card edit-crud-card">

            <div class="crud-form-header">

                <div>

                    <span class="crud-label">
                        UPDATE
                    </span>

                    <h2>
                        Edit Appointment
                    </h2>

                </div>

                <a
                    href="owner.php"
                    class="crud-cancel-button"
                >
                    Cancel
                </a>

            </div>


            <form method="POST">

                <input
                    type="hidden"
                    name="action"
                    value="update_appointment"
                >

                <input
                    type="hidden"
                    name="appointment_id"
                    value="<?= htmlspecialchars($editAppointment['id']) ?>"
                >


                <div class="crud-form-grid">

                    <div class="crud-field">

                        <label>
                            Service
                        </label>

                        <select
                            name="service"
                            required
                        >

                            <option
                                value="Photography"
                                <?= $editAppointment['service'] === 'Photography' ? 'selected' : '' ?>
                            >
                                Photography
                            </option>

                            <option
                                value="Droneshots"
                                <?= $editAppointment['service'] === 'Droneshots' ? 'selected' : '' ?>
                            >
                                Droneshots
                            </option>

                            <option
                                value="Combo Package"
                                <?= $editAppointment['service'] === 'Combo Package' ? 'selected' : '' ?>
                            >
                                Combo Package
                            </option>

                        </select>

                    </div>


                    <div class="crud-field">

                        <label>
                            Event Date
                        </label>

                        <input
                            type="date"
                            name="event_date"
                            value="<?= htmlspecialchars($editAppointment['event_date']) ?>"
                            required
                        >

                    </div>


                    <div class="crud-field">

                        <label>
                            Preferred Time
                        </label>

                        <input
                            type="time"
                            name="event_time"
                            value="<?= htmlspecialchars($editAppointment['event_time']) ?>"
                            required
                        >

                    </div>


                    <div class="crud-field">

                        <label>
                            Event Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            value="<?= htmlspecialchars($editAppointment['location']) ?>"
                            required
                        >

                    </div>


                    <div class="crud-field">

                        <label>
                            Contact Information
                        </label>

                        <input
                            type="text"
                            name="contact"
                            value="<?= htmlspecialchars($editAppointment['contact']) ?>"
                            required
                        >

                    </div>


                    <div class="crud-field crud-full">

                        <label>
                            Additional Notes
                        </label>

                        <textarea
                            name="notes"
                            rows="4"
                        ><?= htmlspecialchars($editAppointment['notes']) ?></textarea>

                    </div>

                </div>


                <button
                    type="submit"
                    class="crud-update-button"
                >
                    Save Changes
                </button>

            </form>

        </section>

    <?php endif; ?>


    <!-- =========================
         READ
    ========================== -->

    <section class="owner-appointments-section">

        <div class="crud-read-header">

            <div>

                <span class="crud-label">
                    READ
                </span>

                <h2>
                    All Appointments
                </h2>

            </div>

            <p>
                View all customer bookings.
            </p>

        </div>


        <?php if (empty($appointments)): ?>

            <div class="owner-empty">

                <div class="owner-empty-icon">
                    📋
                </div>

                <h3>
                    No appointments yet
                </h3>

                <p>
                    Customer appointments will appear here.
                </p>

            </div>

        <?php else: ?>

            <div class="owner-table-container">

                <table class="owner-table">

                    <thead>

                        <tr>

                            <th>
                                CUSTOMER
                            </th>

                            <th>
                                SERVICE
                            </th>

                            <th>
                                DATE
                            </th>

                            <th>
                                TIME
                            </th>

                            <th>
                                LOCATION
                            </th>

                            <th>
                                CONTACT
                            </th>

                            <th>
                                NOTES
                            </th>

                            <th>
                                ACTION
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($appointments as $appointment): ?>

                        <tr>

                            <td class="customer-cell">

                                <strong>
                                    <?= htmlspecialchars($appointment['name']) ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($appointment['email']) ?>
                                </small>

                            </td>


                            <td>

                                <span class="service-badge">

                                    <?php if ($appointment['service'] === 'Droneshots'): ?>

                                        🚁

                                    <?php elseif ($appointment['service'] === 'Combo Package'): ?>

                                        ✦

                                    <?php else: ?>

                                        📷

                                    <?php endif; ?>

                                    <?= htmlspecialchars($appointment['service']) ?>

                                </span>

                            </td>


                            <td class="date-cell">

                                <?= date(
                                    'M j, Y',
                                    strtotime($appointment['event_date'])
                                ) ?>

                            </td>


                            <td class="time-cell">

                                <?= date(
                                    'g:i A',
                                    strtotime($appointment['event_time'])
                                ) ?>

                            </td>


                            <td class="location-cell">

                                <?= htmlspecialchars($appointment['location']) ?>

                            </td>


                            <td class="contact-cell">

                                <?= htmlspecialchars($appointment['contact']) ?>

                            </td>


                            <td class="notes-cell">

                                <?= $appointment['notes']
                                    ? htmlspecialchars($appointment['notes'])
                                    : '—'
                                ?>

                            </td>


                            <td>

                                <div class="crud-actions">

                                    <a
                                        href="owner.php?edit=<?= urlencode($appointment['id']) ?>"
                                        class="edit-button"
                                    >
                                        Edit
                                    </a>


                                    <form
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this appointment?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete_appointment"
                                        >

                                        <input
                                            type="hidden"
                                            name="appointment_id"
                                            value="<?= htmlspecialchars($appointment['id']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="owner-remove-button"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</main>


<footer class="owner-footer">

    <strong>
        Flight & Focus
    </strong>

    <span>
        Owner Dashboard • Appointment Management
    </span>

    <a
        href="https://github.com/brenz10abon-droid/Web-System-and-Technologies-Act-1_Brenz_Abon"
        class="footer-link"
        target="_blank"
        rel="noopener noreferrer"
    >
        View source on GitHub ↗
    </a>

</footer>

</body>
</html>