<?php

require_once "../config/database.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$userMessage = trim($data["message"] ?? "");

if ($userMessage === "") {
    echo json_encode([
        "success" => false,
        "message" => "Please enter a question."
    ]);
    exit;
}


/*
|--------------------------------------------------------------------------
| SONY - Hospital Assistant
|--------------------------------------------------------------------------
| This version uses your HospitalDBMS MySQL database.
|--------------------------------------------------------------------------
*/


$message = strtolower($userMessage);


/* =========================================================
   1. DEPARTMENTS
   ========================================================= */

if (
    strpos($message, "department") !== false ||
    strpos($message, "departments") !== false
) {

    $stmt = $pdo->query("
        SELECT dept_id, dept_name
        FROM DEPARTMENT
        ORDER BY dept_id
    ");

    $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$departments) {

        $reply = "Sorry, I could not find the hospital departments.";

    } else {

        $reply = "Our hospital departments are:\n\n";

        foreach ($departments as $department) {
            $reply .= "• " . $department["dept_name"] . "\n";
        }
    }


    echo json_encode([
        "success" => true,
        "message" => $reply
    ]);

    exit;
}


/* =========================================================
   2. DOCTORS
   ========================================================= */

if (
    strpos($message, "doctor") !== false ||
    strpos($message, "doctors") !== false
) {

    $stmt = $pdo->query("
        SELECT 
            d.dr_fn,
            d.dr_ln,
            d.qualification,
            d.specialization,
            d.consultation_fee,
            dep.dept_name
        FROM DOCTOR d
        LEFT JOIN DEPARTMENT dep
            ON d.dep_id = dep.dept_id
        ORDER BY d.dr_id
    ");

    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$doctors) {

        $reply = "Sorry, I could not find doctor information.";

    } else {

        $reply = "Here are our available doctors:\n\n";

        foreach ($doctors as $doctor) {

            $reply .=
                "Dr. " .
                $doctor["dr_fn"] . " " .
                $doctor["dr_ln"] .
                "\n";

            $reply .=
                "Specialization: " .
                $doctor["specialization"] .
                "\n";

            $reply .=
                "Department: " .
                $doctor["dept_name"] .
                "\n";

            $reply .=
                "Consultation Fee: ₹" .
                $doctor["consultation_fee"] .
                "\n\n";
        }
    }


    echo json_encode([
        "success" => true,
        "message" => $reply
    ]);

    exit;
}


/* =========================================================
   3. APPOINTMENT
   ========================================================= */

if (
    strpos($message, "appointment") !== false ||
    strpos($message, "book") !== false
) {

    $reply =
        "You can book an appointment using the " .
        "\"Book Appointment\" option on our website.\n\n" .
        "Select the required doctor and provide the " .
        "necessary appointment details.";


    echo json_encode([
        "success" => true,
        "message" => $reply
    ]);

    exit;
}


/* =========================================================
   4. TREATMENT
   ========================================================= */

if (
    strpos($message, "treatment") !== false ||
    strpos($message, "my treatment") !== false
) {

    $reply =
        "To check your treatment details, open the " .
        "\"My Treatment\" section.\n\n" .
        "You will need your Appointment ID and " .
        "registered phone number.";


    echo json_encode([
        "success" => true,
        "message" => $reply
    ]);

    exit;
}


/* =========================================================
   5. BILL / PAYMENT
   ========================================================= */

if (
    strpos($message, "bill") !== false ||
    strpos($message, "payment") !== false ||
    strpos($message, "pay") !== false
) {

    $reply =
        "For billing and payment information, please " .
        "use the hospital billing section or contact " .
        "the hospital administration.";


    echo json_encode([
        "success" => true,
        "message" => $reply
    ]);

    exit;
}


/* =========================================================
   6. GREETING
   ========================================================= */

if (
    strpos($message, "hello") !== false ||
    strpos($message, "hi") !== false ||
    strpos($message, "hey") !== false
) {

    $reply =
        "Hello! 👋 I'm Sony, your Hospital Assistant.\n\n" .
        "You can ask me about our doctors, departments, " .
        "appointments, treatments and hospital services.";


    echo json_encode([
        "success" => true,
        "message" => $reply
    ]);

    exit;
}


/* =========================================================
   7. DEFAULT RESPONSE
   ========================================================= */

$reply =
    "I'm Sony, your Hospital Assistant. 😊\n\n" .
    "You can ask me about:\n" .
    "• Hospital departments\n" .
    "• Doctors\n" .
    "• Appointments\n" .
    "• Treatments\n" .
    "• Bills and payments";


echo json_encode([
    "success" => true,
    "message" => $reply
]);

?>