<?php
require_once "config/database.php";

// Get hospital rating

$ratingStmt = $pdo->query("
    SELECT
        ROUND(AVG(rating), 1) AS average_rating,
        COUNT(*) AS total_ratings
    FROM RATING
");

$ratingData = $ratingStmt->fetch(PDO::FETCH_ASSOC);

$averageRating = $ratingData["average_rating"] ?? 0;
$totalRatings = $ratingData["total_ratings"] ?? 0;

require_once "includes/header.php";
?>

<!-- Welcome Section -->
<section class="relative min-h-[500px]">

    
</section>

<!-- Dashboard Statistics -->

<section class="mt-80">

    <!-- Main Hospital Overview Glass Block -->
    <div class="max-w-5xl mx-auto
                bg-white/50
                backdrop-blur-2xl
                border border-white/70
                rounded-[2rem]
                shadow-2xl
                p-8 md:p-10
                relative overflow-hidden">

        <!-- Decorative Background Glow -->
        <div class="absolute -top-24 -left-24
                    w-64 h-64
                    bg-blue-400/10
                    rounded-full
                    blur-3xl">
        </div>

        <div class="absolute -bottom-24 -right-24
                    w-64 h-64
                    bg-purple-400/10
                    rounded-full
                    blur-3xl">
        </div>


        <!-- Heading -->
        <div class="relative z-10 text-center mb-8">

            <p class="text-blue-600
                      font-semibold
                      uppercase
                      tracking-[0.2em]
                      text-sm">
                Hospital Dashboard
            </p>

            <h2 class="text-3xl md:text-4xl
                       font-bold
                       text-gray-800
                       mt-2">
                Hospital Overview
            </h2>

            <p class="text-gray-600 mt-2">
                Quick overview of hospital activities
            </p>

        </div>


        <?php 

        $departmentCount = $pdo->query( 
            "SELECT COUNT(*) FROM DEPARTMENT" 
        )->fetchColumn(); 
 
        $doctorCount = $pdo->query( 
            "SELECT COUNT(*) FROM DOCTOR" 
        )->fetchColumn(); 
 
        $patientCount = $pdo->query( 
            "SELECT COUNT(*) FROM PATIENT" 
        )->fetchColumn(); 
 
        $appointmentCount = $pdo->query( 
            "SELECT COUNT(*) FROM APPOINTMENT" 
        )->fetchColumn(); 

        ?>


        <!-- Slider Area -->

        <div class="relative z-10
                    flex items-center
                    justify-center">


            <!-- Previous Button -->

            <button
                onclick="previousOverview()"
                class="absolute left-0 z-20
                       w-12 h-12 md:w-14 md:h-14
                       rounded-full

                       bg-white/30
                       backdrop-blur-xl

                       border border-white/70

                       shadow-xl

                       text-gray-700
                       text-3xl

                       flex items-center
                       justify-center

                       hover:bg-white/60
                       hover:scale-110

                       transition-all duration-300"

                aria-label="Previous hospital overview">

                ‹

            </button>



            <!-- Cards Container -->

            <div class="w-full
                        max-w-2xl
                        px-14 md:px-16">


                <!-- ================================= -->
                <!-- DEPARTMENTS -->
                <!-- ================================= -->

                <div
                    class="overview-card

                           bg-gradient-to-br
                           from-blue-500/25
                           via-white/10
                           to-cyan-400/20

                           backdrop-blur-2xl

                           border border-white/50

                           border-l-4
                           border-l-blue-500

                           rounded-3xl

                           shadow-[0_20px_50px_rgba(0,0,0,0.18)]

                           p-8 md:p-10

                           min-h-[250px]

                           flex items-center

                           relative
                           overflow-hidden

                           hover:scale-[1.02]

                           hover:shadow-[0_25px_60px_rgba(37,99,235,0.25)]

                           transition-all duration-300"

                    data-index="0">


                    <!-- Glow -->

                    <div class="absolute
                                -top-16
                                -right-16

                                w-44 h-44

                                bg-blue-400/20

                                rounded-full

                                blur-3xl">
                    </div>


                    <!-- Content -->

                    <div class="flex
                                items-center
                                justify-between
                                w-full

                                relative z-10">


                        <div>

                            <p class="text-blue-700/80
                                      font-semibold
                                      uppercase
                                      tracking-wider
                                      text-xs md:text-sm">

                                Hospital Facilities

                            </p>


                            <h3 class="text-gray-800
                                       font-bold
                                       text-2xl
                                       mt-2">

                                Departments

                            </h3>


                            <p class="text-5xl md:text-6xl
                                      font-extrabold
                                      text-blue-700
                                      mt-4">

                                <?php echo $departmentCount; ?>

                            </p>


                            <p class="text-gray-600
                                      text-sm
                                      mt-2">

                                Hospital departments

                            </p>

                        </div>


                        <!-- Icon -->

                        <div class="w-20 h-20 md:w-24 md:h-24

                                    rounded-3xl

                                    bg-blue-500/20

                                    backdrop-blur-xl

                                    border border-blue-300/40

                                    shadow-lg

                                    flex items-center
                                    justify-center

                                    text-5xl md:text-6xl">

                            🏥

                        </div>

                    </div>

                </div>



                <!-- ================================= -->
                <!-- DOCTORS -->
                <!-- ================================= -->

                <div
                    class="overview-card hidden

                           bg-gradient-to-br
                           from-green-500/25
                           via-white/10
                           to-emerald-400/20

                           backdrop-blur-2xl

                           border border-white/50

                           border-l-4
                           border-l-green-500

                           rounded-3xl

                           shadow-[0_20px_50px_rgba(0,0,0,0.18)]

                           p-8 md:p-10

                           min-h-[250px]

                           flex items-center

                           relative
                           overflow-hidden

                           hover:scale-[1.02]

                           hover:shadow-[0_25px_60px_rgba(22,163,74,0.25)]

                           transition-all duration-300"

                    data-index="1">


                    <!-- Glow -->

                    <div class="absolute
                                -top-16
                                -right-16

                                w-44 h-44

                                bg-green-400/20

                                rounded-full

                                blur-3xl">
                    </div>


                    <div class="flex
                                items-center
                                justify-between
                                w-full
                                relative z-10">


                        <div>

                            <p class="text-green-700/80
                                      font-semibold
                                      uppercase
                                      tracking-wider
                                      text-xs md:text-sm">

                                Medical Team

                            </p>


                            <h3 class="text-gray-800
                                       font-bold
                                       text-2xl
                                       mt-2">

                                Doctors

                            </h3>


                            <p class="text-5xl md:text-6xl
                                      font-extrabold
                                      text-green-600
                                      mt-4">

                                <?php echo $doctorCount; ?>

                            </p>


                            <p class="text-gray-600
                                      text-sm
                                      mt-2">

                                Medical professionals

                            </p>

                        </div>


                        <div class="w-20 h-20 md:w-24 md:h-24

                                    rounded-3xl

                                    bg-green-500/20

                                    backdrop-blur-xl

                                    border border-green-300/40

                                    shadow-lg

                                    flex items-center
                                    justify-center

                                    text-5xl md:text-6xl">

                            👨‍⚕️

                        </div>

                    </div>

                </div>



                <!-- ================================= -->
                <!-- PATIENTS -->
                <!-- ================================= -->

                <div
                    class="overview-card hidden

                           bg-gradient-to-br
                           from-purple-500/25
                           via-white/10
                           to-violet-400/20

                           backdrop-blur-2xl

                           border border-white/50

                           border-l-4
                           border-l-purple-500

                           rounded-3xl

                           shadow-[0_20px_50px_rgba(0,0,0,0.18)]

                           p-8 md:p-10

                           min-h-[250px]

                           flex items-center

                           relative
                           overflow-hidden

                           hover:scale-[1.02]

                           hover:shadow-[0_25px_60px_rgba(147,51,234,0.25)]

                           transition-all duration-300"

                    data-index="2">


                    <!-- Glow -->

                    <div class="absolute
                                -top-16
                                -right-16

                                w-44 h-44

                                bg-purple-400/20

                                rounded-full

                                blur-3xl">
                    </div>


                    <div class="flex
                                items-center
                                justify-between
                                w-full
                                relative z-10">


                        <div>

                            <p class="text-purple-700/80
                                      font-semibold
                                      uppercase
                                      tracking-wider
                                      text-xs md:text-sm">

                                Patient Records

                            </p>


                            <h3 class="text-gray-800
                                       font-bold
                                       text-2xl
                                       mt-2">

                                Patients

                            </h3>


                            <p class="text-5xl md:text-6xl
                                      font-extrabold
                                      text-purple-600
                                      mt-4">

                                <?php echo $patientCount; ?>

                            </p>


                            <p class="text-gray-600
                                      text-sm
                                      mt-2">

                                Registered patients

                            </p>

                        </div>


                        <div class="w-20 h-20 md:w-24 md:h-24

                                    rounded-3xl

                                    bg-purple-500/20

                                    backdrop-blur-xl

                                    border border-purple-300/40

                                    shadow-lg

                                    flex items-center
                                    justify-center

                                    text-5xl md:text-6xl">

                            🧑‍🤝‍🧑

                        </div>

                    </div>

                </div>



                <!-- ================================= -->
                <!-- APPOINTMENTS -->
                <!-- ================================= -->

                <div
                    class="overview-card hidden

                           bg-gradient-to-br
                           from-orange-500/25
                           via-white/10
                           to-amber-400/20

                           backdrop-blur-2xl

                           border border-white/50

                           border-l-4
                           border-l-orange-500

                           rounded-3xl

                           shadow-[0_20px_50px_rgba(0,0,0,0.18)]

                           p-8 md:p-10

                           min-h-[250px]

                           flex items-center

                           relative
                           overflow-hidden

                           hover:scale-[1.02]

                           hover:shadow-[0_25px_60px_rgba(234,88,12,0.25)]

                           transition-all duration-300"

                    data-index="3">


                    <!-- Glow -->

                    <div class="absolute
                                -top-16
                                -right-16

                                w-44 h-44

                                bg-orange-400/20

                                rounded-full

                                blur-3xl">
                    </div>


                    <div class="flex
                                items-center
                                justify-between
                                w-full
                                relative z-10">


                        <div>

                            <p class="text-orange-700/80
                                      font-semibold
                                      uppercase
                                      tracking-wider
                                      text-xs md:text-sm">

                                Schedule

                            </p>


                            <h3 class="text-gray-800
                                       font-bold
                                       text-2xl
                                       mt-2">

                                Appointments

                            </h3>


                            <p class="text-5xl md:text-6xl
                                      font-extrabold
                                      text-orange-500
                                      mt-4">

                                <?php echo $appointmentCount; ?>

                            </p>


                            <p class="text-gray-600
                                      text-sm
                                      mt-2">

                                Scheduled appointments

                            </p>

                        </div>


                        <div class="w-20 h-20 md:w-24 md:h-24

                                    rounded-3xl

                                    bg-orange-500/20

                                    backdrop-blur-xl

                                    border border-orange-300/40

                                    shadow-lg

                                    flex items-center
                                    justify-center

                                    text-5xl md:text-6xl">

                            📅

                        </div>

                    </div>

                </div>

            </div>



            <!-- Next Button -->

            <button
                onclick="nextOverview()"

                class="absolute right-0 z-20

                       w-12 h-12 md:w-14 md:h-14

                       rounded-full

                       bg-white/30

                       backdrop-blur-xl

                       border border-white/70

                       shadow-xl

                       text-gray-700

                       text-3xl

                       flex items-center
                       justify-center

                       hover:bg-white/60
                       hover:scale-110

                       transition-all duration-300"

                aria-label="Next hospital overview">

                ›

            </button>

        </div>



        <!-- Slide Indicators -->

        <div class="relative z-10
                    flex
                    justify-center
                    gap-2
                    mt-7">


            <span
                class="overview-dot
                       w-3 h-3
                       rounded-full
                       bg-blue-600
                       shadow-md
                       transition-all duration-300">
            </span>


            <span
                class="overview-dot
                       w-3 h-3
                       rounded-full
                       bg-gray-300/70
                       transition-all duration-300">
            </span>


            <span
                class="overview-dot
                       w-3 h-3
                       rounded-full
                       bg-gray-300/70
                       transition-all duration-300">
            </span>


            <span
                class="overview-dot
                       w-3 h-3
                       rounded-full
                       bg-gray-300/70
                       transition-all duration-300">
            </span>

        </div>

    </div>

</section>



<!-- ========================================= -->
<!-- HOSPITAL OVERVIEW SLIDER JAVASCRIPT -->
<!-- ========================================= -->

<script>

let currentOverview = 0;

const overviewCards =
    document.querySelectorAll(".overview-card");

const overviewDots =
    document.querySelectorAll(".overview-dot");


function showOverview(index) {

    overviewCards.forEach((card, i) => {

        if (i === index) {

            card.classList.remove("hidden");

        } else {

            card.classList.add("hidden");

        }

    });


    overviewDots.forEach((dot, i) => {

        if (i === index) {

            dot.classList.remove("bg-gray-300/70");

            dot.classList.add(
                "bg-blue-600",
                "scale-125"
            );

        } else {

            dot.classList.remove(
                "bg-blue-600",
                "scale-125"
            );

            dot.classList.add("bg-gray-300/70");

        }

    });

}


function nextOverview() {

    currentOverview++;

    if (currentOverview >= overviewCards.length) {

        currentOverview = 0;

    }

    showOverview(currentOverview);

}


function previousOverview() {

    currentOverview--;

    if (currentOverview < 0) {

        currentOverview =
            overviewCards.length - 1;

    }

    showOverview(currentOverview);

}


/* Show first card when page loads */

showOverview(currentOverview);

</script>


<!-- Public Services Section -->

<section id="doctors" class="mt-16 scroll-mt-28">

    <!-- Section Heading -->
    <div class="text-center mb-10">

        

    </div>


    <!-- Main Help Desk -->
    <div id="availability" class="max-w-6xl mx-auto scroll-mt-28">

        <div class="bg-white/80 backdrop-blur-md
                    rounded-[2rem]
                    border border-white
                    shadow-xl
                    overflow-hidden">


            <!-- Small Reception Bar -->
            <div class="bg-gradient-to-r from-blue-400 to-cyan-600
                        px-6 md:px-10 py-4
                        text-white
                        flex flex-col md:flex-row
            md:items-center md:justify-between
            gap-4
            rounded-xl shadow-md">

                <div class="flex items-center gap-3">

                    <div class="text-xl">
                        🏥
                    </div>

                    <div>

                        <p class="text-white-600 font-semibold uppercase tracking-[0.25em] text-sm">
            Patient Assistance Desk
        </p>

                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2">
            How Can We Help You Today?
        </h2>

                        <p class="text-gray-700 mt-3 max-w-2xl mx-auto">
            Choose what you need and continue directly to the service.
        </p>


                    </div>

                </div>


                <div class="flex items-center gap-2 text-xs md:text-sm whitespace-nowrap">

                    <span class="w-2 h-2 bg-green-300 rounded-full"></span>

                    Services Available

                </div>

            </div>


            <!-- Service Selection -->
            <div class="p-6 md:p-10">

                <p class="text-sm font-semibold text-gray-500 mb-5">
                    What would you like to do?
                </p>


                <!-- Service Buttons -->

                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">


                    <!-- Doctor -->
                    <button
                        onclick="showService('doctor')"
                        id="service-doctor"
                        class="service-btn group
                               border-2 border-blue-100
                               bg-blue-50
                               rounded-2xl
                               p-4
                               text-left
                               transition-all duration-300
                               hover:-translate-y-1
                               hover:shadow-lg">

                        <div class="text-3xl mb-3">
                            👨‍⚕️
                        </div>

                        <h4 class="font-bold text-gray-800 text-sm">
                            Find a Doctor
                        </h4>

                        <p class="text-xs text-gray-500 mt-1">
                            Specialists & availability
                        </p>

                    </button>


                    <!-- Appointment -->
                    <button
                        onclick="showService('appointment')"
                        id="service-appointment"
                        class="service-btn group
                               border-2 border-gray-100
                               bg-gray-50
                               rounded-2xl
                               p-4
                               text-left
                               transition-all duration-300
                               hover:-translate-y-1
                               hover:shadow-lg">

                        <div class="text-3xl mb-3">
                            📅
                        </div>

                        <h4 class="font-bold text-gray-800 text-sm">
                            Book Appointment
                        </h4>

                        <p class="text-xs text-gray-500 mt-1">
                            Schedule your visit
                        </p>

                    </button>


                    <!-- Treatment -->
                    <button
                        onclick="showService('treatment')"
                        id="service-treatment"
                        class="service-btn group
                               border-2 border-gray-100
                               bg-gray-50
                               rounded-2xl
                               p-4
                               text-left
                               transition-all duration-300
                               hover:-translate-y-1
                               hover:shadow-lg">

                        <div class="text-3xl mb-3">
                            🩺
                        </div>

                        <h4 class="font-bold text-gray-800 text-sm">
                            My Treatment
                        </h4>

                        <p class="text-xs text-gray-500 mt-1">
                            Treatment & medicines
                        </p>

                    </button>


                    <!-- Hospital -->
                    <button
                        onclick="showService('hospital')"
                        id="service-hospital"
                        class="service-btn group
                               border-2 border-gray-100
                               bg-gray-50
                               rounded-2xl
                               p-4
                               text-left
                               transition-all duration-300
                               hover:-translate-y-1
                               hover:shadow-lg">

                        <div class="text-3xl mb-3">
                            🏥
                        </div>

                        <h4 class="font-bold text-gray-800 text-sm">
                            Hospital Info
                        </h4>

                        <p class="text-xs text-gray-500 mt-1">
                            Facilities & information
                        </p>

                    </button>


                    <!-- Staff Portal -->
                    <button
                        onclick="showService('help')"
                        id="service-help"
                        class="service-btn group
                               border-2 border-gray-100
                               bg-gray-50
                               rounded-2xl
                               p-4
                               text-left
                               transition-all duration-300
                               hover:-translate-y-1
                               hover:shadow-lg">

                        <div class="text-3xl mb-3">
                            🔐
                        </div>

                        <h4 class="font-bold text-gray-800 text-sm">
                            Staff Portal
                        </h4>

                        <p class="text-xs text-gray-500 mt-1">
                            Authorized access
                        </p>

                    </button>

                </div>


                <!-- Dynamic Service Panel -->

                <div id="service-panel"
                     class="mt-8
                            rounded-3xl
                            border border-blue-100
                            bg-gradient-to-br from-blue-50 via-white to-cyan-50
                            p-6 md:p-8
                            transition-all duration-500">


                    <!-- Doctor Panel -->

                    <div id="panel-doctor" class="service-panel">

                        <div class="flex flex-col md:flex-row
                                    md:items-center
                                    md:justify-between
                                    gap-6">

                            <div class="flex items-start gap-5">

                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-blue-600
                                            text-white
                                            flex items-center justify-center
                                            text-3xl
                                            shadow-lg
                                            flex-shrink-0">
                                    👨‍⚕️
                                </div>

                                <div>

                                    <p class="text-sm font-semibold
                                              text-blue-600 uppercase
                                              tracking-wider">
                                        Doctor Services
                                    </p>

                                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                        Find the right doctor
                                    </h3>

                                    <p class="text-gray-500 mt-2 max-w-xl">
                                        Check our doctors, their specialization,
                                        qualification and consultation availability
                                        before booking your appointment.
                                    </p>

                                </div>

                            </div>

                            <a href="/doctors/availability.php"
                               class="inline-flex items-center justify-center
                                      bg-blue-600
                                      text-white
                                      px-6 py-3
                                      rounded-xl
                                      font-semibold
                                      shadow-md
                                      hover:bg-blue-700
                                      hover:shadow-lg
                                      transition
                                      whitespace-nowrap">

                                Check Availability
                                <span class="ml-2">→</span>

                            </a>

                        </div>

                    </div>


                    <!-- Appointment Panel -->

                    <div id="panel-appointment" class="service-panel hidden">

                        <div class="flex flex-col md:flex-row
                                    md:items-center
                                    md:justify-between
                                    gap-6">

                            <div class="flex items-start gap-5">

                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-cyan-600
                                            text-white
                                            flex items-center justify-center
                                            text-3xl
                                            shadow-lg
                                            flex-shrink-0">
                                    📅
                                </div>

                                <div>

                                    <p class="text-sm font-semibold
                                              text-cyan-600 uppercase
                                              tracking-wider">
                                        Appointment Desk
                                    </p>

                                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                        Schedule your hospital visit
                                    </h3>

                                    <p class="text-gray-500 mt-2 max-w-xl">
                                        Select a doctor, choose a convenient date
                                        and time, and submit your appointment request.
                                    </p>

                                </div>

                            </div>

                            <a href="/appointments/book.php"
                               class="inline-flex items-center justify-center
                                      bg-cyan-600
                                      text-white
                                      px-6 py-3
                                      rounded-xl
                                      font-semibold
                                      shadow-md
                                      hover:bg-cyan-700
                                      hover:shadow-lg
                                      transition
                                      whitespace-nowrap">

                                Book Appointment
                                <span class="ml-2">→</span>

                            </a>

                        </div>

                    </div>


                    <!-- Treatment Panel -->

                    <div id="my-treatment" class="scroll-mt-28">
    <div id="panel-treatment" class="service-panel hidden">
                        <div class="flex flex-col md:flex-row
                                    md:items-center
                                    md:justify-between
                                    gap-6">

                            <div class="flex items-start gap-5">

                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-green-600
                                            text-white
                                            flex items-center justify-center
                                            text-3xl
                                            shadow-lg
                                            flex-shrink-0">
                                    🩺
                                </div>

                                <div>

                                    <p class="text-sm font-semibold
                                              text-green-600 uppercase
                                              tracking-wider">
                                        Patient Care
                                    </p>

                                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                        View your treatment
                                    </h3>

                                    <p class="text-gray-500 mt-2 max-w-xl">
                                        Check your treatment details and prescribed
                                        medicines using your Appointment ID and
                                        registered phone number.
                                    </p>

                                </div>

                            </div>

                            <a href="/appointments/my_treatment.php"
                               class="inline-flex items-center justify-center
                                      bg-green-600
                                      text-white
                                      px-6 py-3
                                      rounded-xl
                                      font-semibold
                                      shadow-md
                                      hover:bg-green-700
                                      hover:shadow-lg
                                      transition
                                      whitespace-nowrap">

                                View Treatment
                                <span class="ml-2">→</span>

                            </a>

                        </div>

                    </div>
    </div>


                    <!-- Hospital Information Panel -->

                    <div id="panel-hospital" class="service-panel hidden">

                        <div class="flex flex-col md:flex-row
                                    md:items-center
                                    md:justify-between
                                    gap-6">

                            <div class="flex items-start gap-5">

                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-indigo-600
                                            text-white
                                            flex items-center justify-center
                                            text-3xl
                                            shadow-lg
                                            flex-shrink-0">
                                    🏥
                                </div>

                                <div>

                                    <p class="text-sm font-semibold
                                              text-indigo-600 uppercase
                                              tracking-wider">
                                        Hospital Information
                                    </p>

                                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                        Know our hospital
                                    </h3>

                                    <p class="text-gray-500 mt-2 max-w-xl">
                                        Explore information about our hospital,
                                        departments, facilities and healthcare
                                        services.
                                    </p>

                                </div>

                            </div>

                            <a href="/hospital_info.php"
                               class="inline-flex items-center justify-center
                                      bg-indigo-600
                                      text-white
                                      px-6 py-3
                                      rounded-xl
                                      font-semibold
                                      shadow-md
                                      hover:bg-indigo-700
                                      hover:shadow-lg
                                      transition
                                      whitespace-nowrap">

                                Hospital Information
                                <span class="ml-2">→</span>

                            </a>

                        </div>

                    </div>


                    <!-- Staff Portal Panel -->

                    <div id="panel-help" class="service-panel hidden">

                        <div class="flex flex-col md:flex-row
                                    md:items-center
                                    md:justify-between
                                    gap-6">

                            <div class="flex items-start gap-5">

                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-slate-700
                                            text-white
                                            flex items-center justify-center
                                            text-3xl
                                            shadow-lg
                                            flex-shrink-0">
                                    🔐
                                </div>

                                <div>

                                    <p class="text-sm font-semibold
                                              text-slate-600 uppercase
                                              tracking-wider">
                                        Authorized Access
                                    </p>

                                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                        Hospital staff portal
                                    </h3>

                                    <p class="text-gray-500 mt-2 max-w-xl">
                                        Authorized hospital staff can securely
                                        manage patients, appointments, treatments,
                                        medicines and bills.
                                    </p>

                                </div>

                            </div>

                            <a href="/admin/login.php"
                               class="inline-flex items-center justify-center
                                      bg-slate-700
                                      text-white
                                      px-6 py-3
                                      rounded-xl
                                      font-semibold
                                      shadow-md
                                      hover:bg-slate-800
                                      hover:shadow-lg
                                      transition
                                      whitespace-nowrap">

                                Staff Login
                                <span class="ml-2">→</span>

                            </a>

                        </div>

                    </div>

                </div>


                <!-- Small Reception Message -->

                <div class="mt-6 flex items-center justify-center gap-2
                            text-xs text-gray-400">

                    <span>🏥</span>

                    <span>
                        Please select a service above to continue
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Service Selection JavaScript -->

<script>

function showService(service) {

    /* Hide all service panels */
    document.querySelectorAll(".service-panel").forEach(panel => {
        panel.classList.add("hidden");
    });


    /* Reset all service buttons */
    document.querySelectorAll(".service-btn").forEach(button => {

        button.classList.remove(
            "border-blue-500",
            "bg-blue-100",
            "shadow-md"
        );

        button.classList.add(
            "border-gray-100",
            "bg-gray-50"
        );

    });


    /* Show selected service panel */
    const selectedPanel =
        document.getElementById("panel-" + service);

    if (selectedPanel) {
        selectedPanel.classList.remove("hidden");
    }


    /* Highlight selected service */
    const selectedButton =
        document.getElementById("service-" + service);

    if (selectedButton) {

        selectedButton.classList.remove(
            "border-gray-100",
            "bg-gray-50"
        );

        selectedButton.classList.add(
            "border-blue-500",
            "bg-blue-100",
            "shadow-md"
        );

    }

}

function openServiceFromURL() {
    const hash = window.location.hash;

    if (hash === "#my-treatment") {
        showService("treatment");

        setTimeout(() => {
            document.getElementById("my-treatment")?.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }, 100);

    } else {
        showService("doctor");
    }
}

window.addEventListener("DOMContentLoaded", openServiceFromURL);
window.addEventListener("hashchange", openServiceFromURL);
</script>




<!-- Hospital Rating Section -->

<section id="hospital-rating" class="mt-16">

    <div class="relative rounded-3xl shadow-lg
            overflow-hidden
            px-6 md:px-10 py-10
            bg-cover bg-center"
     style="background-image: url('/assets/images/feedback.jpg');">

     <div class="absolute inset-0 bg-blue-900/10"></div>

<div class="relative z-10">

        <!-- Heading -->

        <div class="text-center mb-8">

            <p class="text-sm uppercase tracking-wider
                      text-blue-600 font-semibold">

                Patient Experience

            </p>

            <h2 class="text-3xl md:text-4xl font-bold
                       text-gray-800 mt-2">

                We Value Your Feedback

            </h2>

            <p class="text-gray-500 mt-3">

                Your experience helps us improve our hospital services.

            </p>

        </div>


        <!-- Three Rating Cards -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6
                    max-w-5xl mx-auto">


            <!-- Average Rating -->

           <div class="bg-transparent rounded-2xl
            p-6 text-center
            border border-white/20
            shadow-lg transition">
                <div class="text-4xl mb-3">
                    ⭐
                </div>

                <p class="text-3xl font-bold text-blue-700">

                    <?php echo $averageRating; ?>/5

                </p>

                <p class="text-gray-600 mt-2 font-medium">

                    Average Rating

                </p>

            </div>


            <!-- Total Reviews -->

            <div class="bg-transparent rounded-2xl
                p-6 text-center
                border border-white/20
                shadow-lg transition">

                <div class="text-4xl mb-3">
                    👥
                </div>

                <p class="text-3xl font-bold text-cyan-700">

                    <?php echo $totalRatings; ?>

                </p>

                <p class="text-gray-600 mt-2 font-medium">

                    Patient Reviews

                </p>

            </div>


            <!-- Positive Feedback -->

            <div class="bg-transparent rounded-2xl
                p-6 text-center
                border border-white/20
                shadow-lg transition">

                <div class="text-4xl mb-3">
                    💙
                </div>

                <p class="text-3xl font-bold text-indigo-700">

                    <?php
                    if ($totalRatings > 0) {
                        echo round(
                            ($averageRating / 5) * 100
                        );
                    } else {
                        echo "0";
                    }
                    ?>%

                </p>

                <p class="text-gray-600 mt-2 font-medium">

                    Positive Feedback

                </p>

            </div>

        </div>


        <!-- Give Rating -->

       <div class="mt-10 max-w-2xl mx-auto
            bg-white/20 backdrop-blur-sm rounded-2xl
            p-6 md:p-8 text-center
            border border-white/30
            shadow-lg">

            <h3 class="text-xl font-bold text-gray-800">

                Share Your Experience

            </h3>

            <p class="text-gray-500 mt-2">

                How was your experience with our hospital?

            </p>


            <!-- Rating Form -->

            <form action="rating/submit.php"
                  method="POST"
                  class="mt-6">


                <!-- Stars -->

                <div class="flex justify-center gap-2"
                     id="starRating">

                    <button type="button"
                            class="star text-5xl text-gray-300
                                   hover:text-yellow-400 transition"
                            data-value="1">

                        ★

                    </button>

                    <button type="button"
                            class="star text-5xl text-gray-300
                                   hover:text-yellow-400 transition"
                            data-value="2">

                        ★

                    </button>

                    <button type="button"
                            class="star text-5xl text-gray-300
                                   hover:text-yellow-400 transition"
                            data-value="3">

                        ★

                    </button>

                    <button type="button"
                            class="star text-5xl text-gray-300
                                   hover:text-yellow-400 transition"
                            data-value="4">

                        ★

                    </button>

                    <button type="button"
                            class="star text-5xl text-gray-300
                                   hover:text-yellow-400 transition"
                            data-value="5">

                        ★

                    </button>

                </div>


                <!-- Hidden rating value -->

                <input type="hidden"
                       name="rating"
                       id="ratingValue"
                       required>


                <!-- Selected rating -->

                <p id="ratingText"
                   class="text-gray-500 mt-3">

                    Select a rating

                </p>


                <!-- Submit -->

                <button type="submit"
                        class="mt-5 bg-blue-600
                               text-white px-7 py-3
                               rounded-xl
                               hover:bg-blue-700
                               transition font-semibold
                               shadow-sm">

                    Submit Rating

                </button>

            </form>

        </div>

    </div>

</section>


<!-- Star Rating JavaScript -->

<script>

const stars = document.querySelectorAll(".star");

const ratingValue =
    document.getElementById("ratingValue");

const ratingText =
    document.getElementById("ratingText");


stars.forEach(function(star) {

    star.addEventListener("click", function() {

        const selectedRating =
            parseInt(this.dataset.value);

        ratingValue.value = selectedRating;


        stars.forEach(function(s) {

            const starValue =
                parseInt(s.dataset.value);

            if (starValue <= selectedRating) {

                s.classList.remove("text-gray-300");

                s.classList.add("text-yellow-400");

            } else {

                s.classList.remove("text-yellow-400");

                s.classList.add("text-gray-300");

            }

        });


        ratingText.textContent =
            selectedRating +
            " out of 5 stars selected";

    });


    star.addEventListener("mouseover", function() {

        const hoverRating =
            parseInt(this.dataset.value);


        stars.forEach(function(s) {

            const starValue =
                parseInt(s.dataset.value);

            if (starValue <= hoverRating) {

                s.classList.remove("text-gray-300");

                s.classList.add("text-yellow-400");

            } else {

                s.classList.remove("text-yellow-400");

                s.classList.add("text-gray-300");

            }

        });

    });

});


document.getElementById("starRating")
.addEventListener("mouseleave", function() {

    const selectedRating =
        parseInt(ratingValue.value || 0);


    stars.forEach(function(s) {

        const starValue =
            parseInt(s.dataset.value);


        if (starValue <= selectedRating) {

            s.classList.remove("text-gray-300");

            s.classList.add("text-yellow-400");

        } else {

            s.classList.remove("text-yellow-400");

            s.classList.add("text-gray-300");

        }

    });

});

</script>

<!-- SONY - Hospital Assistant -->
<div id="sony-chat" class="fixed bottom-6 right-6 z-50">

    <!-- Chat Window -->
    <div id="sony-window"
         class="hidden w-80 sm:w-96 bg-white rounded-2xl shadow-2xl
                border border-gray-200 overflow-hidden mb-3">

        <!-- Header -->
        <div class="bg-blue-600 text-white px-5 py-4 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg">🤖 Sony</h3>
                <p class="text-xs text-blue-100">Hospital Assistant</p>
            </div>

            <button onclick="toggleSony()"
                    class="text-white text-xl hover:text-blue-200">
                ×
            </button>
        </div>

        <!-- Messages -->
        <div id="sony-messages"
             class="h-80 overflow-y-auto p-4 space-y-3 bg-gray-50">

            <!-- Sony welcome message -->
            <div class="flex justify-start">
                <div class="bg-white border border-gray-200 rounded-2xl
                            rounded-tl-none px-4 py-3 max-w-[85%] shadow-sm">
                    <p class="text-sm text-gray-700">
                        Hi! I'm <b>Sony</b> 👋
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        I can help you with hospital departments,
                        doctors, appointments and other hospital services.
                    </p>
                </div>
            </div>

        </div>

        <!-- Input -->
        <div class="p-3 bg-white border-t flex gap-2">

            <input
                id="sony-input"
                type="text"
                placeholder="Ask Sony..."
                class="flex-1 border border-gray-300 rounded-xl
                       px-4 py-2 text-sm outline-none
                       focus:ring-2 focus:ring-blue-400">

            <button
                onclick="sendToSony()"
                class="bg-blue-600 hover:bg-blue-700 text-white
                       px-4 py-2 rounded-xl font-semibold">
                ➤
            </button>

        </div>
    </div>

    <!-- Sony Button -->
    <button
        onclick="toggleSony()"
        class="w-16 h-16 rounded-full bg-blue-600
               hover:bg-blue-700 text-white shadow-xl
               flex flex-col items-center justify-center
               transition transform hover:scale-105">

        <span class="text-2xl">🤖</span>
        <span class="text-xs font-bold">Sony</span>

    </button>

</div>


<script>
function toggleSony() {
    const window = document.getElementById("sony-window");

    window.classList.toggle("hidden");

    if (!window.classList.contains("hidden")) {
        document.getElementById("sony-input").focus();
    }
}


async function sendToSony() {

    const input = document.getElementById("sony-input");
    const messages = document.getElementById("sony-messages");

    const message = input.value.trim();

    if (message === "") {
        return;
    }


    // Display patient's message
    messages.innerHTML += `
        <div class="flex justify-end">

            <div class="bg-blue-600
                        text-white
                        rounded-2xl
                        rounded-tr-none
                        px-4 py-3
                        max-w-[280px]
                        shadow-sm">

                <p class="text-sm"></p>

            </div>

        </div>
    `;

    // Safely display the patient's text
    const patientMessages = messages.querySelectorAll(".flex.justify-end p");
    patientMessages[patientMessages.length - 1].textContent = message;

    input.value = "";

    messages.scrollTop = messages.scrollHeight;


    // Show Sony thinking message
    const thinking = document.createElement("div");

    thinking.className = "flex items-start gap-3";

    thinking.innerHTML = `
        <div class="w-9 h-9 rounded-full
                    bg-blue-100
                    flex items-center justify-center
                    flex-shrink-0">
            🤖
        </div>

        <div class="bg-white
                    rounded-2xl
                    rounded-tl-none
                    px-4 py-3
                    shadow-sm
                    border border-gray-100">

            <p class="text-sm text-gray-500">
                Sony is thinking...
            </p>

        </div>
    `;

    messages.appendChild(thinking);

    messages.scrollTop = messages.scrollHeight;


    try {

        const response = await fetch("/ai/sony.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                message: message
            })

        });


        const data = await response.json();


        // Remove thinking message
        thinking.remove();


        // Sony's response
        const sonyMessage = document.createElement("div");

        sonyMessage.className = "flex items-start gap-3";

        sonyMessage.innerHTML = `
            <div class="w-9 h-9 rounded-full
                        bg-blue-100
                        flex items-center justify-center
                        flex-shrink-0">
                🤖
            </div>

            <div class="bg-white
                        rounded-2xl
                        rounded-tl-none
                        px-4 py-3
                        shadow-sm
                        border border-gray-100
                        max-w-[280px]">

                <p class="text-sm text-gray-700 whitespace-pre-line"></p>

            </div>
        `;


        sonyMessage.querySelector("p").textContent =
            data.message || "Sorry, I could not understand that.";

        messages.appendChild(sonyMessage);

        messages.scrollTop = messages.scrollHeight;


    } catch (error) {

        thinking.remove();

        const errorMessage = document.createElement("div");

        errorMessage.className = "flex items-start gap-3";

        errorMessage.innerHTML = `
            <div class="w-9 h-9 rounded-full
                        bg-red-100
                        flex items-center justify-center
                        flex-shrink-0">
                ⚠️
            </div>

            <div class="bg-white
                        rounded-2xl
                        rounded-tl-none
                        px-4 py-3
                        shadow-sm
                        border border-gray-100">

                <p class="text-sm text-red-600">
                    Sorry, Sony could not connect to the hospital database.
                    Please try again.
                </p>

            </div>
        `;

        messages.appendChild(errorMessage);

        messages.scrollTop = messages.scrollHeight;
    }
}


// Press Enter to send
document.getElementById("sony-input").addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
        sendToSony();
    }
});
</script>

<?php
require_once "includes/footer.php";
?>