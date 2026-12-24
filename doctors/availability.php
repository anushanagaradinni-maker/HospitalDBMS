<?php

require_once "../config/database.php";

$sql = "SELECT
            d.dr_id,
            d.dr_fn,
            d.dr_ln,
            d.specialization,
            dep.dept_name
        FROM DOCTOR d
        JOIN DEPARTMENT dep
            ON d.dep_id = dep.dept_id
        ORDER BY d.dr_fn, d.dr_ln";

$stmt = $pdo->query($sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Doctor Availability - Hospital Management System</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 text-gray-800">


<!-- Navigation -->

<nav class="bg-gradient-to-r from-blue-700 to-cyan-600 text-white shadow-lg">

    <div class="max-w-7xl mx-auto px-6 py-4
                flex justify-between items-center">

        <a href="../index.php"
           class="text-xl font-bold">

            🏥 Hospital Management System

        </a>

        <div class="flex gap-2">

            <a href="../index.php"
               class="px-4 py-2 rounded-lg
                      hover:bg-white/20 transition">

                Home

            </a>

            <a href="public.php"
               class="px-4 py-2 rounded-lg
                      hover:bg-white/20 transition">

                Doctors

            </a>

        </div>

    </div>

</nav>


<!-- Main -->

<main class="max-w-7xl mx-auto px-6 py-10">


    <div class="text-center mb-10">

        <p class="text-sm uppercase tracking-wider
                  text-blue-600 font-semibold">

            Doctor Availability

        </p>

        <h1 class="text-4xl font-bold text-gray-800 mt-2">

            Doctor Timings

        </h1>

        <p class="text-gray-500 mt-3">

            Check doctor consultation timings and book an appointment.

        </p>

    </div>


    <!-- Doctor Cards -->

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3
                gap-6">


        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>


            <div class="bg-white rounded-2xl shadow-md
                        p-6 border border-gray-100
                        hover:shadow-xl
                        hover:-translate-y-1
                        transition">


                <div class="w-full h-[480px] mb-4 overflow-hidden rounded-xl">

                     <img
                        src="../assets/images/doctorsimages/<?php echo htmlspecialchars($row['dr_id']); ?>.jpeg"
                        alt="Dr. <?php echo htmlspecialchars($row['dr_fn'] . ' ' . $row['dr_ln']); ?>"
                        class="w-full h-full object-cover"
                     >

                </div>


                <h2 class="text-xl font-bold">

                    Dr.
                    <?php

                    echo htmlspecialchars(
                        $row["dr_fn"] . " " . $row["dr_ln"]
                    );

                    ?>

                </h2>


                <p class="text-blue-600 font-semibold mt-2">

                    <?php

                    echo htmlspecialchars(
                        $row["specialization"]
                    );

                    ?>

                </p>


                <p class="text-gray-600 mt-3">

                    🏥

                    <?php

                    echo htmlspecialchars(
                        $row["dept_name"]
                    );

                    ?>

                </p>


                <div class="mt-5 bg-blue-50
                            rounded-xl p-4">

                    <p class="font-semibold text-gray-700">

                        🕐 Consultation Hours

                    </p>

                    <p class="text-gray-600 mt-2">

                        Monday – Saturday

                    </p>

                    <p class="text-blue-700 font-semibold">

                        10:00 AM – 1:00 PM

                    </p>

                    <p class="text-gray-600 mt-2">

                        Evening

                    </p>

                    <p class="text-blue-700 font-semibold">

                        4:00 PM – 7:00 PM

                    </p>

                </div>


                <a href="../appointments/book.php"
                   class="block text-center mt-5
                          bg-blue-600 text-white
                          py-3 rounded-lg
                          hover:bg-blue-700
                          transition font-semibold">

                    📅 Book Appointment

                </a>


            </div>


        <?php } ?>


    </div>

</main>


<!-- Footer -->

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