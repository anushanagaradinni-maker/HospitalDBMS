<?php

require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

$dept_id = $_GET["id"] ?? "";

if ($dept_id === "") {
    header("Location: index.php");
    exit;
}

/* Get department details */
$stmt = $pdo->prepare("
    SELECT dept_id, dept_name
    FROM DEPARTMENT
    WHERE dept_id = ?
");

$stmt->execute([$dept_id]);

$department = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$department) {
    header("Location: index.php");
    exit;
}

$message = "";


/* Update department */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $dept_name = trim($_POST["dept_name"] ?? "");

    if ($dept_name === "") {

        $message = "Please enter the department name.";

    } else {

        try {

            $sql = "
                UPDATE DEPARTMENT
                SET dept_name = ?
                WHERE dept_id = ?
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $dept_name,
                $dept_id
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            $message = "Unable to update department.";
        }
    }
}

?>

<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-2xl shadow-md p-8">

        <h1 class="text-3xl font-bold text-blue-700 mb-2">
            Edit Department
        </h1>

        <p class="text-gray-500 mb-8">
            Update the department information.
        </p>


        <?php if ($message !== "") { ?>

            <div class="bg-red-50 border border-red-200
                        text-red-700 px-4 py-3 rounded-lg mb-6">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>


        <form method="POST">

            <!-- Department ID -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Department ID
                </label>

                <input
                    type="text"
                    value="<?php echo htmlspecialchars($department["dept_id"]); ?>"
                    readonly
                    class="w-full bg-gray-100 border border-gray-300
                           rounded-lg px-4 py-3 text-gray-600"
                >

            </div>


            <!-- Department Name -->
            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">
                    Department Name
                </label>

                <input
                    type="text"
                    name="dept_name"
                    value="<?php echo htmlspecialchars($department["dept_name"]); ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- Buttons -->
            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-3
                           rounded-lg font-semibold
                           hover:bg-blue-700 transition">

                    Update Department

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