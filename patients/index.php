<?php

require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

?>

<div class="flex justify-between items-center mb-6">

    <div>
        <p class="text-sm uppercase tracking-wider text-blue-600 font-semibold">
            Patient Management
        </p>

        <h1 class="text-3xl font-bold text-gray-800 mt-1">
            Our Patients
        </h1>

        <p class="text-gray-500 mt-1">
            View and manage patient information
        </p>
    </div>

    <a href="add.php"
       class="bg-blue-600 text-white px-5 py-3 rounded-lg
              hover:bg-blue-700 transition shadow-md font-semibold">
        + Add Patient
    </a>

</div>

<div class="bg-blue-50 border border-blue-100 rounded-xl px-5 py-4 mb-6">
    <p class="text-sm text-blue-600 font-semibold">
        Total Patients
    </p>

    <p class="text-2xl font-bold text-blue-800">
        <?php
        $countStmt = $pdo->query("SELECT COUNT(*) FROM PATIENT");
        echo $countStmt->fetchColumn();
        ?>
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

<?php

$sql = "SELECT 
            p_id,
            p_fn,
            p_ln,
            gender,
            dob,
            city,
            state
        FROM PATIENT
        ORDER BY p_id";

$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
?>

    <div class="bg-white p-6 rounded-2xl shadow-md
            hover:shadow-xl hover:-translate-y-1 transition
            border border-gray-100">

        <h2 class="text-xl font-bold text-gray-800 mb-3">
            <?php echo htmlspecialchars($row['p_fn'] . ' ' . $row['p_ln']); ?>
        </h2>

        <p class="text-gray-600 mb-2">
            👤 <strong>Patient ID:</strong>
            <?php echo htmlspecialchars($row['p_id']); ?>
        </p>

        <p class="text-gray-600 mb-2">
            ⚧️ <strong>Gender:</strong>
            <?php echo htmlspecialchars($row['gender']); ?>
        </p>

        <p class="text-gray-600 mb-2">
            🎂 <strong>Date of Birth:</strong>
            <?php echo htmlspecialchars($row['dob']); ?>
        </p>

        <p class="text-gray-600 mb-2">
            📍 <strong>City:</strong>
            <?php echo htmlspecialchars($row['city']); ?>
        </p>

        <p class="text-gray-600 mb-2">
            🏠 <strong>State:</strong>
             <?php echo htmlspecialchars($row['state']); ?>
        </p>

        <div class="mt-5 flex gap-2 flex-wrap border-t pt-4">

            <a href="profile.php?id=<?php echo $row['p_id']; ?>"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                    View Profile
            </a>
    
             <a href="edit.php?id=<?php echo htmlspecialchars($row['p_id']); ?>"
                class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition font-medium">
                    Edit
            </a>

            <a href="delete.php?id=<?php echo htmlspecialchars($row['p_id']); ?>"
                onclick="return confirm('Are you sure you want to delete this patient?');"
                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-medium">
                    Delete
            </a>

            <a href="phone.php?id=<?php echo htmlspecialchars($row['p_id']); ?>"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                    Phone Numbers
            </a>

        </div>

    </div>

<?php
}
?>

</div>

<?php
require_once "../includes/footer.php";
?>