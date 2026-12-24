<?php

require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";


$dr_id = $_GET["id"] ?? "";

if ($dr_id === "") {
    header("Location: index.php");
    exit;
}


/* Get doctor */
$stmt = $pdo->prepare("
    SELECT *
    FROM DOCTOR
    WHERE dr_id = ?
");

$stmt->execute([$dr_id]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    header("Location: index.php");
    exit;
}


/* Get departments */
$deptStmt = $pdo->query("
    SELECT dept_id, dept_name
    FROM DEPARTMENT
    ORDER BY dept_name
");

$departments = $deptStmt->fetchAll(PDO::FETCH_ASSOC);

$message = "";


/* Update doctor */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $dr_fn = trim($_POST["dr_fn"] ?? "");
    $dr_ln = trim($_POST["dr_ln"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $consultation_fee = trim($_POST["consultation_fee"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $dep_id = trim($_POST["dep_id"] ?? "");


    if (
        $dr_fn === "" ||
        $dr_ln === "" ||
        $qualification === "" ||
        $consultation_fee === "" ||
        $specialization === "" ||
        $dep_id === ""
    ) {

        $message = "Please enter all details.";

    } else {

        try {

            $sql = "
                UPDATE DOCTOR
                SET
                    dr_fn = ?,
                    dr_ln = ?,
                    qualification = ?,
                    consultation_fee = ?,
                    specialization = ?,
                    dep_id = ?
                WHERE dr_id = ?
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $dr_fn,
                $dr_ln,
                $qualification,
                $consultation_fee,
                $specialization,
                $dep_id,
                $dr_id
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            $message = "Unable to update doctor.";

        }
    }
}

?>


<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow-md p-8">

        <h1 class="text-3xl font-bold text-blue-700 mb-2">
            Edit Doctor
        </h1>

        <p class="text-gray-500 mb-8">
            Update the doctor's information.
        </p>


        <?php if ($message !== "") { ?>

            <div class="bg-red-50 border border-red-200
                        text-red-700 px-4 py-3 rounded-lg mb-6">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>


        <form method="POST">


            <!-- Doctor ID -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Doctor ID
                </label>

                <input
                    type="text"
                    value="<?php echo htmlspecialchars($doctor["dr_id"]); ?>"
                    readonly
                    class="w-full bg-gray-100 border border-gray-300
                           rounded-lg px-4 py-3 text-gray-600"
                >

            </div>


            <!-- First Name -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    First Name
                </label>

                <input
                    type="text"
                    name="dr_fn"
                    value="<?php echo htmlspecialchars($doctor["dr_fn"]); ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- Last Name -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Last Name
                </label>

                <input
                    type="text"
                    name="dr_ln"
                    value="<?php echo htmlspecialchars($doctor["dr_ln"]); ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- Qualification -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Qualification
                </label>

                <input
                    type="text"
                    name="qualification"
                    value="<?php echo htmlspecialchars($doctor["qualification"]); ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- Specialization -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Specialization
                </label>

                <input
                    type="text"
                    name="specialization"
                    value="<?php echo htmlspecialchars($doctor["specialization"]); ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- Consultation Fee -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Consultation Fee
                </label>

                <input
                    type="number"
                    name="consultation_fee"
                    step="0.01"
                    min="0"
                    value="<?php echo htmlspecialchars($doctor["consultation_fee"]); ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- Department -->
            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">
                    Department
                </label>

                <select
                    name="dep_id"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500">

                    <?php foreach ($departments as $department) { ?>

                        <option
                            value="<?php echo $department["dept_id"]; ?>"
                            <?php
                            if ($department["dept_id"] == $doctor["dep_id"]) {
                                echo "selected";
                            }
                            ?>
                        >

                            <?php
                            echo htmlspecialchars(
                                $department["dept_name"]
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
                    class="bg-blue-600 text-white px-6 py-3
                           rounded-lg font-semibold
                           hover:bg-blue-700 transition">

                    Update Doctor

                </button>


                <a
                    href="index.php"
                    class="bg-gray-200 text-gray-700 px-6 py-3
                           rounded-lg font-semibold
                           hover:bg-gray-300 transition">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>


<?php
require_once "../includes/footer.php";
?>