<?php
require_once "../admin/auth.php";
require_once "../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$b_id = $_GET["id"];


/* Update bill */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $b_date = $_POST["b_date"];
    $paymethod = $_POST["paymethod"];
    $paystatus = $_POST["paystatus"];
    $totalamount = $_POST["totalamount"];

    $sql = "UPDATE BILL
            SET b_date = ?, paymethod = ?, paystatus = ?, totalamount = ?
            WHERE b_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $b_date,
        $paymethod,
        $paystatus,
        $totalamount,
        $b_id
    ]);

    header("Location: index.php");
    exit;
}


/* Get current bill */

$sql = "SELECT *
        FROM BILL
        WHERE b_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$b_id]);

$bill = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bill) {
    die("Bill not found.");
}


require_once "../includes/header.php";

?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Edit Patient Bill
</h1>

<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">

<form method="POST">

    <!-- Bill ID -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Bill ID
        </label>

        <input
            type="text"
            value="<?php echo htmlspecialchars($bill['b_id']); ?>"
            disabled
            class="w-full border rounded-lg px-4 py-2 bg-gray-100"
        >

    </div>


    <!-- Bill Date -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Bill Date
        </label>

        <input
            type="date"
            name="b_date"
            value="<?php echo htmlspecialchars($bill['b_date']); ?>"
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

            <option value="Cash"
                <?php if ($bill['paymethod'] == 'Cash') echo 'selected'; ?>>
                Cash
            </option>

            <option value="Card"
                <?php if ($bill['paymethod'] == 'Card') echo 'selected'; ?>>
                Card
            </option>

            <option value="UPI"
                <?php if ($bill['paymethod'] == 'UPI') echo 'selected'; ?>>
                UPI
            </option>

        </select>

    </div>


    <!-- Payment Status -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Payment Status
        </label>

        <select
            name="paystatus"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="Pending"
                <?php if ($bill['paystatus'] == 'Pending') echo 'selected'; ?>>
                Pending
            </option>

            <option value="Paid"
                <?php if ($bill['paystatus'] == 'Paid') echo 'selected'; ?>>
                Paid
            </option>

        </select>

    </div>


    <!-- Total Amount -->

    <div class="mb-6">

        <label class="block font-semibold mb-2">
            Total Amount
        </label>

        <input
            type="number"
            name="totalamount"
            value="<?php echo htmlspecialchars($bill['totalamount']); ?>"
            step="0.01"
            min="0"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Buttons -->

    <div class="flex gap-3">

        <button
            type="submit"
            class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800"
        >
            Update Bill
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