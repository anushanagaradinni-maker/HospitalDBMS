<?php

require_once "../config/database.php";

$sql = "SELECT
            d.dr_id,
            d.dr_fn,
            d.dr_ln,
            d.qualification,
            d.consultation_fee,
            d.specialization,
            dep.dept_name
        FROM DOCTOR d
        JOIN DEPARTMENT dep
            ON d.dep_id = dep.dept_id
        ORDER BY d.dr_id";

$stmt = $pdo->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Doctors - Hospital Management System</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 text-gray-800">

<nav class="bg-gradient-to-r from-blue-700 to-cyan-600 text-white shadow-lg">

    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <a href="../index.php"
           class="text-xl font-bold">

            🏥 Hospital Management System

        </a>

        <a href="../index.php"
           class="px-4 py-2 rounded-lg hover:bg-white/20 transition">

            Home

        </a>

    </div>

</nav>

<main class="max-w-7xl mx-auto px-6 py-10">

    <div class="text-center mb-10">

        <p class="text-sm uppercase tracking-wider text-blue-600 font-semibold">
            Our Medical Team
        </p>

        <h1 class="text-4xl font-bold text-gray-800 mt-2">
            Our Doctors
        </h1>

        <p class="text-gray-500 mt-3">
            Meet our experienced doctors and explore their specializations.
        </p>

    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

            <div class="bg-white p-6 rounded-2xl shadow-md
                        hover:shadow-xl hover:-translate-y-1
                        transition border border-gray-100">

                <div class="text-5xl mb-4">
                    👨‍⚕️
                </div>

                <h2 class="text-xl font-bold text-gray-800">

                    Dr.
                    <?php echo htmlspecialchars(
                        $row["dr_fn"] . " " . $row["dr_ln"]
                    ); ?>

                </h2>

                <p class="text-blue-600 font-semibold mt-2">

                    <?php echo htmlspecialchars($row["specialization"]); ?>

                </p>

                <div class="mt-4 space-y-2 text-gray-600">

                    <p>
                        🎓
                        <strong>Qualification:</strong>
                        <?php echo htmlspecialchars($row["qualification"]); ?>
                    </p>

                    <p>
                        🏥
                        <strong>Department:</strong>
                        <?php echo htmlspecialchars($row["dept_name"]); ?>
                    </p>

                    <p>
                        💰
                        <strong>Consultation Fee:</strong>
                        ₹<?php echo htmlspecialchars($row["consultation_fee"]); ?>
                    </p>

                </div>

                <div class="mt-5">

                    <a href="../appointments/book.php"
                       class="inline-block bg-blue-600 text-white
                              px-4 py-2 rounded-lg
                              hover:bg-blue-700 transition font-medium">

                        Book Appointment

                    </a>

                    <a href="availability.php"
                         class="inline-block mt-3
                             text-blue-600 border border-blue-600
                             px-4 py-2 rounded-lg
                             hover:bg-blue-50 transition font-medium">

                         🕐 View Availability

                    </a>

                </div>

            </div>

        <?php } ?>

    </div>

</main>

<footer class="bg-blue-700 text-white mt-10">

    <div class="max-w-7xl mx-auto px-6 py-6 text-center">

        <p class="font-semibold">
            Hospital Management System
        </p>

        <p class="text-sm mt-1">
            © 2026 Hospital Management System
        </p>

    </div>

</footer>

</body>

</html>