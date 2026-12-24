<?php
require_once "includes/header.php";
?>

<section class="max-w-5xl mx-auto">

    <!-- Page Header -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8 md:p-10">

        <div class="text-center mb-10">

            <p class="text-blue-600 font-semibold uppercase tracking-widest text-sm">
                About Our Hospital
            </p>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2">
                Hospital Information
            </h1>

            <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
                Learn more about our hospital, healthcare services,
                medical staff and location.
            </p>

        </div>


        <!-- Information Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


            <!-- About Hospital -->
            <div class="bg-blue-50 rounded-xl p-6">

                <h2 class="text-xl font-bold text-gray-800 mb-3">
                    🏥 About the Hospital
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    Our hospital provides organized healthcare services
                    through qualified doctors, specialized departments
                    and efficient patient management.
                </p>

            </div>


            <!-- Healthcare Services -->
            <div class="bg-blue-50 rounded-xl p-6">

                <h2 class="text-xl font-bold text-gray-800 mb-3">
                    🩺 Healthcare Services
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    Patients can consult doctors, check availability,
                    book appointments and receive appropriate treatment
                    through our hospital management system.
                </p>

            </div>


            <!-- Medical Staff -->
            <div class="bg-gray-50 rounded-xl p-6">

                <h2 class="text-xl font-bold text-gray-800 mb-3">
                    👨‍⚕️ Medical Staff
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    Our doctors have different qualifications and
                    specializations to provide appropriate medical care
                    to patients.
                </p>

            </div>


            <!-- Departments -->
            <div class="bg-gray-50 rounded-xl p-6">

                <h2 class="text-xl font-bold text-gray-800 mb-3">
                    🏢 Departments
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    The hospital is organized into different departments
                    to support specialized healthcare services and
                    efficient hospital operations.
                </p>

            </div>


            <!-- Hospital Location -->
            <div class="bg-gray-50 rounded-xl p-6">

                <h2 class="text-xl font-bold text-gray-800 mb-3">
                    📍 Hospital Location
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    <strong>City Care Hospital</strong><br>
                    25 Healthcare Avenue,<br>
                    Indiranagar, Bengaluru,<br>
                    Karnataka – 560038, India.
                </p>

                <p class="text-gray-500 text-sm mt-3">
                    Open Monday to Saturday,
                    8:00 AM – 8:00 PM
                </p>

            </div>


            <!-- Contact Information -->
            <div class="bg-gray-50 rounded-xl p-6">

                <h2 class="text-xl font-bold text-gray-800 mb-3">
                    📞 Contact Information
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    <strong>Phone:</strong> +91 80 4567 8900<br>
                    <strong>Email:</strong> info@citycarehospital.example
                </p>

                <p class="text-gray-500 text-sm mt-3">
                    For appointments and general hospital enquiries.
                </p>

            </div>

        </div>


        <!-- Back to Home -->
        <div class="text-center mt-10">

            <a href="/index.php"
               class="inline-block bg-blue-600 text-white px-6 py-3
                      rounded-lg font-semibold hover:bg-blue-700 transition">
                ← Back to Home
            </a>

        </div>

    </div>

</section>


<?php
require_once "includes/footer.php";
?>