<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../includes/header.php";

?>

<div class="mb-8">

    <p class="text-sm uppercase tracking-wider text-blue-600 font-semibold">
        Administrator Panel
    </p>

    <h1 class="text-3xl font-bold text-gray-800 mt-1">
        Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>
    </h1>

    <p class="text-gray-500 mt-2">
        Manage hospital information and patient records.
    </p>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <a href="../patients/"
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition border border-gray-100">

        <div class="text-4xl mb-3">🧑‍🤝‍🧑</div>

        <h2 class="text-xl font-bold text-gray-800">
            Patients
        </h2>

        <p class="text-gray-500 mt-2">
            Manage patient records and profiles.
        </p>

    </a>

    <a href="../doctors/"
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition border border-gray-100">

        <div class="text-4xl mb-3">👨‍⚕️</div>

        <h2 class="text-xl font-bold text-gray-800">
            Doctors
        </h2>

        <p class="text-gray-500 mt-2">
            Manage doctors and their information.
        </p>

    </a>

    <a href="../appointments/"
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition border border-gray-100">

        <div class="text-4xl mb-3">📅</div>

        <h2 class="text-xl font-bold text-gray-800">
            Appointments
        </h2>

        <p class="text-gray-500 mt-2">
            Manage patient appointments.
        </p>

    </a>

    <a href="../treatments/"
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition border border-gray-100">

        <div class="text-4xl mb-3">🩺</div>

        <h2 class="text-xl font-bold text-gray-800">
            Treatments
        </h2>

        <p class="text-gray-500 mt-2">
            Manage patient treatments.
        </p>

    </a>

    <a href="../medicines/"
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition border border-gray-100">

        <div class="text-4xl mb-3">💊</div>

        <h2 class="text-xl font-bold text-gray-800">
            Medicines
        </h2>

        <p class="text-gray-500 mt-2">
            Manage treatment medicines.
        </p>

    </a>

    <a href="../bills/"
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition border border-gray-100">

        <div class="text-4xl mb-3">💳</div>

        <h2 class="text-xl font-bold text-gray-800">
            Bills
        </h2>

        <p class="text-gray-500 mt-2">
            Manage patient bills and payments.
        </p>

    </a>

    <!-- ADD RATINGS CARD HERE -->

    <a href="/admin/ratings.php"
        class="block bg-white p-6 rounded-xl shadow
          hover:shadow-lg transition">

    <h3 class="text-xl font-bold text-gray-800">
        ⭐ Ratings
    </h3>

    <p class="text-gray-500 mt-2">
        View hospital ratings submitted by visitors.
    </p>

</a>


</div>

<div class="mt-8">

    <a href="logout.php"
       class="bg-red-600 text-white px-5 py-3 rounded-lg
              hover:bg-red-700 transition font-semibold">
        Logout
    </a>

</div>

<?php

require_once "../includes/footer.php";

?>