<?php
require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";
?>

<div class="max-w-7xl mx-auto">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between
                gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-blue-700">
                Our Doctors
            </h1>

            <p class="text-gray-500 mt-2">
                Manage hospital doctors and their information.
            </p>
        </div>

        <a href="add.php"
           class="inline-block bg-blue-600 text-white px-5 py-3
                  rounded-lg font-semibold hover:bg-blue-700 transition">
            + Add Doctor
        </a>

    </div>


    <!-- Doctors Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php

        $sql = "SELECT 
                    d.dr_id,
                    d.dr_fn,
                    d.dr_ln,
                    d.qualification,
                    d.consultation_fee,
                    d.specialization,
                    dep.dept_name
                FROM DOCTOR d
                LEFT JOIN DEPARTMENT dep
                ON d.dep_id = dep.dept_id
                ORDER BY d.dr_id";

        $stmt = $pdo->query($sql);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>

<div class="bg-white rounded-xl shadow-md
            border border-gray-100
            overflow-hidden hover:shadow-lg transition">

    <!-- Doctor Photo -->
    <img
        src="../assets/images/doctorsimages/<?php echo htmlspecialchars($row['dr_id']); ?>.jpeg"
        alt="Dr. <?php echo htmlspecialchars($row['dr_fn'] . ' ' . $row['dr_ln']); ?>"
        class="w-full h-100 object-cover"
    >

    <!-- Doctor Information -->
    <div class="p-6">

        <h2 class="text-xl font-semibold text-blue-700 mb-3">
            Dr.
            <?php
            echo htmlspecialchars(
                $row['dr_fn'] . ' ' . $row['dr_ln']
            );
            ?>
        </h2>

        <p class="text-gray-600 mb-1">
            <strong>Doctor ID:</strong>
            <?php echo htmlspecialchars($row['dr_id']); ?>
        </p>

        <p class="text-gray-600 mb-1">
            <strong>Qualification:</strong>
            <?php echo htmlspecialchars($row['qualification']); ?>
        </p>

        <p class="text-gray-600 mb-1">
            <strong>Specialization:</strong>
            <?php echo htmlspecialchars($row['specialization']); ?>
        </p>

        <p class="text-gray-600 mb-1">
            <strong>Department:</strong>
            <?php echo htmlspecialchars($row['dept_name']); ?>
        </p>

        <p class="text-gray-600 mb-5">
            <strong>Consultation Fee:</strong>
            ₹<?php echo htmlspecialchars($row['consultation_fee']); ?>
        </p>

        <!-- Action Buttons -->
        <div class="flex gap-3">

            <a href="edit.php?id=<?php echo $row['dr_id']; ?>"
               class="flex-1 text-center bg-yellow-500 text-white
                      px-4 py-2 rounded-lg
                      hover:bg-yellow-600 transition font-semibold">
                Edit
            </a>

            <a href="delete.php?id=<?php echo $row['dr_id']; ?>"
               onclick="return confirm(
                   'Are you sure you want to delete this doctor?'
               );"
               class="flex-1 text-center bg-red-600 text-white
                      px-4 py-2 rounded-lg
                      hover:bg-red-700 transition font-semibold">
                Delete
            </a>

        </div>

    </div>

</div>

        <?php
        }
        ?>

    </div>

</div>


<?php
require_once "../includes/footer.php";
?>