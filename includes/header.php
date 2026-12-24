<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hospital Management System</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="text-gray-800 bg-cover bg-center bg-fixed"
      style="background-image: url('<?php echo isset($_SESSION["admin_id"]) ? "/assets/images/reception.jpeg" : "/assets/images/hospital-hero.png"; ?>');">

<!-- Navigation Bar -->
<nav class="bg-gradient-to-r from-blue-700 to-cyan-600 text-white shadow-lg fixed top-0 left-0 w-full z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <a href="/index.php"
            class="text-xl font-bold flex items-center gap-2">
            <span class="text-2xl">🏥</span>
            <span>Hospital Management System</span>
        </a>

        <div class="flex gap-2 flex-wrap justify-end">

    <!-- Public links -->

    <?php if (!isset($_SESSION["admin_id"])) { ?>
        <a href="/index.php" class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Home
        </a>
    <?php } ?>

    <a href="/index.php#doctors"
        class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Doctors
    </a>

    <a href="/index.php#availability"
   class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
    Availability
</a>



    <a href="/index.php#my-treatment"
         class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            My Treatment
    </a>

    <?php if (!isset($_SESSION["admin_id"])) { ?>

    <a href="/appointments/book.php"
       class="px-3 py-2 rounded-lg bg-red-500 hover:bg-red-600 transition font-semibold">
        Book Appointment
    </a>

    <?php } ?>


    <?php if (isset($_SESSION["admin_id"])) { ?>

        <!-- Admin-only links -->

        <a href="/departments/"
           class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Departments
        </a>

        <a href="/doctors/"
           class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Manage Doctors
        </a>

        <a href="/patients/"
           class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Patients
        </a>

        <a href="/appointments/"
           class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Appointments
        </a>



        <a href="/treatments/"
           class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Treatments
        </a>

        <a href="/medicines/"
           class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Medicines
        </a>

        <a href="/bills/"
           class="px-3 py-2 rounded-lg hover:bg-white/20 transition">
            Bills
        </a>


        <a href="/appointments/book.php" 
            class="px-4 py-2 rounded-lg bg-red-500 
            hover:bg-red-600 transition font-semibold"> 
                Book Appointment 
        </a>
        

        <a href="/admin/logout.php"
           class="px-3 py-2 rounded-lg bg-red-500
                  hover:bg-red-600 transition">
            Logout
        </a>

    <?php } ?>

</div>

    </div>
</nav>

<main class="max-w-7xl mx-auto px-6 py-8 pt-28">