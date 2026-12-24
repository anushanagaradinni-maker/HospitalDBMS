<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_id"])) {
    header("Location: /admin/login.php");
    exit;
}

require_once "../config/database.php";
require_once "../includes/header.php";


// Get rating summary

$summaryStmt = $pdo->query("
    SELECT
        ROUND(AVG(rating), 1) AS average_rating,
        COUNT(*) AS total_ratings
    FROM RATING
");

$summary = $summaryStmt->fetch(PDO::FETCH_ASSOC);

$averageRating = $summary["average_rating"] ?? 0;
$totalRatings = $summary["total_ratings"] ?? 0;


// Get all ratings

$ratingStmt = $pdo->query("
    SELECT
        rating_id,
        rating,
        rating_date
    FROM RATING
    ORDER BY rating_id DESC
");

$ratings = $ratingStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Page Header -->

    <div class="mb-8">

        <h1 class="text-3xl font-bold text-gray-800">
            ⭐ Hospital Ratings
        </h1>

        <p class="text-gray-500 mt-2">
            View ratings submitted by hospital visitors.
        </p>

    </div>


    <!-- Summary Cards -->

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

        <!-- Average Rating -->

        <div class="bg-white rounded-2xl shadow-md p-6
                    border border-gray-100">

            <p class="text-gray-500 text-sm font-medium">
                Average Rating
            </p>

            <div class="flex items-center gap-3 mt-3">

                <span class="text-4xl font-bold text-gray-800">
                    ⭐ <?php echo $averageRating; ?>
                </span>

                <span class="text-gray-500">
                    / 5
                </span>

            </div>

        </div>


        <!-- Total Ratings -->

        <div class="bg-white rounded-2xl shadow-md p-6
                    border border-gray-100">

            <p class="text-gray-500 text-sm font-medium">
                Total Ratings
            </p>

            <p class="text-4xl font-bold text-blue-600 mt-3">
                <?php echo $totalRatings; ?>
            </p>

        </div>

    </div>


    <!-- Ratings Table -->

    <div class="bg-white rounded-2xl shadow-md
                border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="text-xl font-bold text-gray-800">
                Rating History
            </h2>

        </div>


        <?php if (count($ratings) > 0) { ?>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-4
                                       text-sm font-semibold
                                       text-gray-600">
                                Rating ID
                            </th>

                            <th class="px-6 py-4
                                       text-sm font-semibold
                                       text-gray-600">
                                Rating
                            </th>

                            <th class="px-6 py-4
                                       text-sm font-semibold
                                       text-gray-600">
                                Date
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        <?php foreach ($ratings as $rating) { ?>

                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4
                                           text-gray-700
                                           font-medium">

                                    <?php echo $rating["rating_id"]; ?>

                                </td>


                                <td class="px-6 py-4">

                                    <span class="text-yellow-400
                                                 text-xl">

                                        <?php

                                        echo str_repeat(
                                            "★",
                                            (int)$rating["rating"]
                                        );

                                        ?>

                                    </span>

                                    <span class="text-gray-500 ml-2">

                                        <?php echo $rating["rating"]; ?>/5

                                    </span>

                                </td>


                                <td class="px-6 py-4
                                           text-gray-600">

                                    <?php echo $rating["rating_date"]; ?>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="p-10 text-center">

                <p class="text-gray-500">
                    No ratings have been submitted yet.
                </p>

            </div>

        <?php } ?>

    </div>


    <!-- Back Button -->

    <div class="mt-6">

        <a href="/admin/dashboard.php"
           class="inline-block bg-blue-600
                  text-white px-5 py-3
                  rounded-lg
                  hover:bg-blue-700
                  transition font-semibold">

            ← Back to Admin Dashboard

        </a>

    </div>

</div>


<?php

require_once "../includes/footer.php";

?>