<?php
require_once "../admin/auth.php";
require_once "../config/database.php";


/* Add bill */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $b_date = $_POST["b_date"];
    $paymethod = $_POST["paymethod"];
    $paystatus = $_POST["paystatus"];
    $totalamount = $_POST["totalamount"];
    $t_id = $_POST["t_id"];


    /* Generate Bill ID */

    $maxId = $pdo->query(
        "SELECT MAX(b_id) FROM BILL"
    )->fetchColumn();

    $b_id = $maxId ? $maxId + 1 : 501;


    /* Insert bill */

    $sql = "INSERT INTO BILL
            (b_id, b_date, paymethod, paystatus, totalamount, t_id)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $b_id,
        $b_date,
        $paymethod,
        $paystatus,
        $totalamount,
        $t_id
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
    Add Patient Bill
</h1>

<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">

<form method="POST">


    <!-- Bill Date -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Bill Date
        </label>

        <input
            type="date"
            name="b_date"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Payment Method -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Payment Method
        </label>

        <select
            name="paymethod"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="">Select Payment Method</option>
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="UPI">UPI</option>

        </select>

    </div>


    <!-- Payment Status -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Payment Status
        </label>

        <select
            name="paystatus"
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="">Leave Blank - Pending</option>
            <option value="Pending">Pending</option>
            <option value="Paid">Paid</option>

        </select>

    </div>


    <!-- Total Amount -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Total Amount
        </label>

        <input
            type="number"
            name="totalamount"
            step="0.01"
            min="0"
            required
            placeholder="Enter amount"
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Treatment -->

    <div class="mb-6">

        <label class="block font-semibold mb-2">
            Treatment
        </label>

        <select
            name="t_id"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="">Select Treatment</option>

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


    <!-- Buttons -->

    <div class="flex gap-3">

        <button
            type="submit"
            class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800"
        >
            Add Bill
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