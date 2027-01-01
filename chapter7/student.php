
<?php

// Step 1: Set JSON response format
header("Content-Type: application/json");

// Step 2: Include database connection
require "config.php";


// Step 3: Create a standard JSON response function
function response($status, $message, $data = null, $httpCode = 200)
{
    http_response_code($httpCode);

    $result = [
        "status" => $status,
        "message" => $message
    ];

    if ($data !== null) {
        $result["data"] = $data;
    }

    echo json_encode($result);
    exit;
}


// Step 4: Create student function
function createStudent($conn)
{
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $place = trim($_POST["place_of_birth"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $faculty = trim($_POST["faculty"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    // Validate required fields
    if ($fullname === "" || $email === "" || $password === "") {
        response(false, "Name, email and password are required", null, 400);
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        response(false, "Invalid email address", null, 400);
    }

    // Validate gender
    if (!in_array($gender, ["Male", "Female"], true)) {
        response(false, "Invalid gender", null, 400);
    }

    // Check duplicate email
    $check = $conn->prepare(
        "SELECT id FROM students WHERE email = ?"
    );

    $check->bind_param("s", $email);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        response(false, "Email already exists", null, 409);
    }

    $check->close();

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert student
    $sql = "INSERT INTO students
            (fullname, email, password, place_of_birth, gender, faculty, comment)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssss",
        $fullname,
        $email,
        $hashedPassword,
        $place,
        $gender,
        $faculty,
        $comment
    );

    $stmt->execute();

    $id = $conn->insert_id;

    $stmt->close();

    response(true, "Student created successfully", [
        "id" => $id
    ], 201);
}


// Step 5: Read all students
function readAll($conn)
{
    $sql = "SELECT id, fullname, email, place_of_birth,
                   gender, faculty, comment, created_at
            FROM students
            ORDER BY id DESC";

    $result = $conn->query($sql);

    $students = $result->fetch_all(MYSQLI_ASSOC);

    response(true, "Students retrieved successfully", [
        "count" => count($students),
        "students" => $students
    ]);
}


// Step 6: Read one student
function readOne($conn)
{
    $id = filter_var(
        $_POST["id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        response(false, "Valid student ID is required", null, 400);
    }

    $sql = "SELECT id, fullname, email, place_of_birth,
                   gender, faculty, comment, created_at
            FROM students
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $stmt->close();
        response(false, "Student not found", null, 404);
    }

    $student = $result->fetch_assoc();

    $stmt->close();

    response(true, "Student found", $student);
}


// Step 7: Update student
function updateStudent($conn)
{
    $id = filter_var(
        $_POST["id"] ?? null,
        FILTER_VALIDATE_INT
    );

    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $place = trim($_POST["place_of_birth"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $faculty = trim($_POST["faculty"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    // Validate information
    if (!$id || $id < 1) {
        response(false, "Valid student ID is required", null, 400);
    }

    if ($fullname === "" || $email === "") {
        response(false, "Name and email are required", null, 400);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        response(false, "Invalid email address", null, 400);
    }

    if (!in_array($gender, ["Male", "Female"], true)) {
        response(false, "Invalid gender", null, 400);
    }

    // Check whether student exists
    $check = $conn->prepare(
        "SELECT id FROM students WHERE id = ?"
    );

    $check->bind_param("i", $id);
    $check->execute();

    if ($check->get_result()->num_rows === 0) {
        $check->close();
        response(false, "Student not found", null, 404);
    }

    $check->close();

    // Check duplicate email belonging to another student
    $check = $conn->prepare(
        "SELECT id FROM students WHERE email = ? AND id != ?"
    );

    $check->bind_param("si", $email, $id);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $check->close();
        response(false, "Email already belongs to another student", null, 409);
    }

    $check->close();

    // Update student information
    $sql = "UPDATE students
            SET fullname = ?,
                email = ?,
                place_of_birth = ?,
                gender = ?,
                faculty = ?,
                comment = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssi",
        $fullname,
        $email,
        $place,
        $gender,
        $faculty,
        $comment,
        $id
    );

    $stmt->execute();

    $stmt->close();

    response(true, "Student updated successfully");
}


// Step 8: Delete student
function deleteStudent($conn)
{
    $id = filter_var(
        $_POST["id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        response(false, "Valid student ID is required", null, 400);
    }

    // Check whether student exists
    $check = $conn->prepare(
        "SELECT id FROM students WHERE id = ?"
    );

    $check->bind_param("i", $id);
    $check->execute();

    if ($check->get_result()->num_rows === 0) {
        $check->close();
        response(false, "Student not found", null, 404);
    }

    $check->close();

    // Delete student
    $stmt = $conn->prepare(
        "DELETE FROM students WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt->close();

    response(true, "Student deleted successfully");
}


// Step 9: Receive requested action
$action = $_POST["action"] ?? "";


// Step 10: Define allowed actions
$allowed = [
    "createStudent",
    "readAll",
    "readOne",
    "updateStudent",
    "deleteStudent"
];


// Step 11: Execute selected action
try {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        response(false, "Only POST requests are allowed", null, 405);
    }

    if (!in_array($action, $allowed, true)) {
        response(false, "Invalid action", null, 400);
    }

    $action($conn);

} catch (Throwable $e) {

    error_log($e->getMessage());

    response(false, "An internal server error occurred", null, 500);

} finally {

    $conn->close();

}

?>