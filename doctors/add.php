<?php

require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

$message = "";


/* Get departments */
$deptStmt = $pdo->query("
    SELECT dept_id, dept_name
    FROM DEPARTMENT
    ORDER BY dept_name
");

$departments = $deptStmt->fetchAll(PDO::FETCH_ASSOC);


/* Add doctor */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $dr_id = trim($_POST["dr_id"] ?? "");
    $dr_fn = trim($_POST["dr_fn"] ?? "");
    $dr_ln = trim($_POST["dr_ln"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $consultation_fee = trim($_POST["consultation_fee"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $dep_id = trim($_POST["dep_id"] ?? "");


    if (
        $dr_id === "" ||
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
                INSERT INTO DOCTOR
                (
                    dr_id,
                    dr_fn,
                    dr_ln,
                    qualification,
                    consultation_fee,
                    specialization,
                    dep_id
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $dr_id,
                $dr_fn,
                $dr_ln,
                $qualification,
                $consultation_fee,
                $specialization,
                $dep_id
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            $message = "Unable to add doctor. Doctor ID may already exist or the department may be invalid.";

        }
    }
}

?>


<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow-md p-8">

        <h1 class="text-3xl font-bold text-blue-700 mb-2">
            Add Doctor
        </h1>

        <p class="text-gray-500 mb-8">
            Enter the details of the new hospital doctor.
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
                    type="number"
                    name="dr_id"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Example: 206">

            </div>


            <!-- First Name -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    First Name
                </label>

                <input
                    type="text"
                    name="dr_fn"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Example: Ananya">

            </div>


            <!-- Last Name -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Last Name
                </label>

                <input
                    type="text"
                    name="dr_ln"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Example: Rao">

            </div>


            <!-- Qualification -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Qualification
                </label>

                <input
                    type="text"
                    name="qualification"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Example: MBBS, MD">

            </div>


            <!-- Specialization -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Specialization
                </label>

                <input
                    type="text"
                    name="specialization"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Example: Cardiology">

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
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Example: 500">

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

                    <option value="">
                        Select Department
                    </option>

                    <?php foreach ($departments as $department) { ?>

                        <option value="<?php echo $department["dept_id"]; ?>">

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

                    Add Doctor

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