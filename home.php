<?php
require_once 'config.php';

if (!$user) {
    header('Location: index.php');
    exit;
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
        Flight & Focus | Home
    </title>

    <link rel="stylesheet" href="style.css">

</head>

<body>


<!-- NAVBAR -->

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

<main>

<!-- HERO -->

<section class="hero" id="home">

    <div class="hero-content">

        <p class="eyebrow">
            CAPTURE THE MOMENT • FROM THE GROUND TO THE SKY
        </p>


        <h1>
            Your moments.<br>
            <span>Our perspective.</span>
        </h1>


        <p class="hero-text">
            Book professional photographer and aerial droneshot
            services for birthdays, weddings, parties, school
            events, and special occasions.
        </p>


        <div class="hero-buttons">

          <a href="appointment.php" class="primary-button">
    Book an Appointment
</a>

<a href="my-bookings.php" class="secondary-button">
    View My Bookings
</a>

        </div>

    </div>


    <div class="hero-card">

        <div class="camera-shape">
            ◉
        </div>

        <p>
            PHOTOGRAPHY
        </p>

        <span>
            Fun • Candid • Memorable
        </span>


        <div class="drone-line"></div>


        <div class="drone-shape">
            ✦
        </div>

        <p>
            DRONESHOTS
        </p>

        <span>
            Aerial • Cinematic • Unique
        </span>

    </div>

</section>


<!-- SERVICES -->

<section class="section" id="services">

    <div class="section-heading">

        <p class="eyebrow">
            WHAT WE OFFER
        </p>

        <h2>
            Services made for <span>memories.</span>
        </h2>

        <p>
            Choose the experience you want for your next event.
        </p>

    </div>


    <div class="service-grid">


        <!-- PHOTOGRAPHY -->

        <article class="service-card">

            <div class="service-icon">
                📸
            </div>

            <h3>
                Photography
            </h3>

            <p>
                Make your event more fun with instant photos,
                creative poses, and memorable snapshots with
                your guests.
            </p>

            <strong>
                Perfect for birthdays & parties
            </strong>

        </article>


        <!-- DRONESHOTS -->

        <article class="service-card featured">

            <div class="service-icon">
                🚁
            </div>

            <h3>
                Droneshots
            </h3>

            <p>
                Get a different perspective with aerial photos
                and cinematic shots for events, properties,
                and outdoor occasions.
            </p>

            <strong>
                Perfect for weddings & outdoor events
            </strong>

        </article>


        <!-- COMBO -->

        <article class="service-card">

            <div class="service-icon">
                ✨
            </div>

            <h3>
                Combo Package
            </h3>

            <p>
                Get both photobooth and droneshot services
                for one event and capture your memories
                from every angle.
            </p>

            <strong>
                Best for bigger celebrations
            </strong>

        </article>


    </div>

</section>


<!-- FOOTER -->

<footer>

    <strong>
     Flight & Focus
    </strong>

    — Photography & Droneshot Services

    <a
        href="https://github.com/brenz10abon-droid/Web-System-and-Technologies-Act-1_Brenz_Abon"
        class="footer-link"
        target="_blank"
        rel="noopener noreferrer"
    >
        View source on GitHub ↗
    </a>


</footer>


</main>

</body>
</html>