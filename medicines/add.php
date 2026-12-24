<?php
require_once "../admin/auth.php";
require_once "../config/database.php";


/* Add medicine */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $t_id = $_POST["t_id"];
    $medicine_name = $_POST["medicine_name"];
    $quantity = $_POST["quantity"];
    $duration = $_POST["duration"];


    $sql = "INSERT INTO TREATMENT_MEDICINE
            (t_id, medicine_name, quantity, duration)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $t_id,
        $medicine_name,
        $quantity,
        $duration
    ]);


    header("Location: index.php");
    exit;
}


/* Get treatments */

$treatments = $pdo->query(
    "SELECT
        t.t_id,
        t.t_date,
        CONCAT(p.p_fn, ' ', p.p_ln) AS patient_name
     FROM TREATMENT t
     JOIN APPOINTMENT a
        ON t.a_id = a.a_id
     JOIN PATIENT p
        ON a.p_id = p.p_id
     ORDER BY t.t_id"
)->fetchAll(PDO::FETCH_ASSOC);


require_once "../includes/header.php";

?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Add Patient Medicine
</h1>

<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">

<form method="POST">


    <!-- Treatment -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Treatment
        </label>

        <select
            name="t_id"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="">
                Select Treatment
            </option>

            <?php foreach ($treatments as $treatment) { ?>

                <option value="<?php echo htmlspecialchars($treatment['t_id']); ?>">

                    <?php
                    echo htmlspecialchars(
                        $treatment['t_id'] .
                        " - " .
                        $treatment['patient_name'] .
                        " - " .
                        $treatment['t_date']
                    );
                    ?>

                </option>

            <?php } ?>

        </select>

    </div>


    <!-- Medicine Name -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Medicine Name
        </label>

        <input
            type="text"
            name="medicine_name"
            required
            placeholder="Enter medicine name"
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Quantity -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Quantity
        </label>

        <input
            type="number"
            name="quantity"
            required
            min="1"
            placeholder="Enter quantity"
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Duration -->

    <div class="mb-6">

        <label class="block font-semibold mb-2">
            Duration
        </label>

        <input
            type="text"
            name="duration"
            required
            placeholder="Example: 5 days"
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Buttons -->

    <div class="flex gap-3">

        <button
            type="submit"
            class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800"
        >
            Add Medicine
        </button>

        <a
            href="index.php"
            class="bg-gray-500 text-white px-5 py-3 rounded-lg hover:bg-gray-600"
        >
            Cancel
        </a>

    </div>

</form>

</div>


<?php
require_once "../includes/footer.php";
?>