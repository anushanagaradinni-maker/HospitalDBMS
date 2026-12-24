<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $p_id = $_POST["p_id"];
    $p_fn = $_POST["p_fn"];
    $p_ln = $_POST["p_ln"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $street = $_POST["street"];
    $city = $_POST["city"];
    $state = $_POST["state"];
    $pincode = $_POST["pincode"];

    $sql = "INSERT INTO PATIENT
            (p_id, p_fn, p_ln, gender, dob, street, city, state, pincode)
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $p_id,
        $p_fn,
        $p_ln,
        $gender,
        $dob,
        $street,
        $city,
        $state,
        $pincode
    ]);

    header("Location: index.php");
    exit;
}

require_once "../includes/header.php";
?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Add New Patient
</h1>

<div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">

    <form method="POST" action="">

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Patient ID
            </label>

            <input
                type="number"
                name="p_id"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                First Name
            </label>

            <input
                type="text"
                name="p_fn"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Last Name
            </label>

            <input
                type="text"
                name="p_ln"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Gender
            </label>

            <select
                name="gender"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Date of Birth
            </label>

            <input
                type="date"
                name="dob"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Street
            </label>

            <input
                type="text"
                name="street"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                City
            </label>

            <input
                type="text"
                name="city"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                State
            </label>

            <input
                type="text"
                name="state"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">
                Pincode
            </label>

            <input
                type="text"
                name="pincode"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>

        <button
            type="submit"
            class="bg-blue-700 text-white px-6 py-3 rounded-lg hover:bg-blue-800"
        >
            Add Patient
        </button>

    </form>

</div>

<?php
require_once "../includes/footer.php";
?>