<?php
require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";
?>

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-blue-700">
        Patient Medicines
    </h1>

    <a href="add.php"
       class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800">
        + Add Medicine
    </a>

</div>

<div class="overflow-x-auto bg-white rounded-lg shadow-md">

<table class="min-w-full">

    <thead class="bg-blue-700 text-white">
        <tr>
            <th class="px-6 py-3 text-left">Treatment ID</th>
            <th class="px-6 py-3 text-left">Medicine Name</th>
            <th class="px-6 py-3 text-left">Quantity</th>
            <th class="px-6 py-3 text-left">Duration</th>
            <th class="px-6 py-3 text-left">Actions</th>
        </tr>
    </thead>

    <tbody>

<?php

$sql = "SELECT
            t_id,
            medicine_name,
            quantity,
            duration
        FROM TREATMENT_MEDICINE
        ORDER BY t_id";

$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
?>

        <tr class="border-b hover:bg-gray-50">

            <td class="px-6 py-4">
                <?php echo htmlspecialchars($row['t_id']); ?>
            </td>

            <td class="px-6 py-4 font-semibold">
                <?php echo htmlspecialchars($row['medicine_name']); ?>
            </td>

            <td class="px-6 py-4">
                <?php echo htmlspecialchars($row['quantity']); ?>
            </td>

            <td class="px-6 py-4">
                <?php echo htmlspecialchars($row['duration']); ?>
            </td>

            <td class="px-6 py-4">

                <div class="flex gap-2">

                    <a href="edit.php?t_id=<?php echo htmlspecialchars($row['t_id']); ?>&medicine=<?php echo urlencode($row['medicine_name']); ?>"
                        class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700">
                            Edit
                    </a>

                    <a href="delete.php?t_id=<?php echo htmlspecialchars($row['t_id']); ?>&medicine=<?php echo urlencode($row['medicine_name']); ?>"
                        onclick="return confirm('Are you sure you want to delete this medicine?');"
                        class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700">
                            Delete
                    </a>

                </div>

            </td>

        </tr>

<?php
}
?>

    </tbody>

</table>

</div>

<?php
require_once "../includes/footer.php";
?>