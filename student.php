<?php
// Page 5: Example Process (http://localhost/student.php)
// Page 6: Example Table (students)
// Page 8: Example Scenario (Student Registration Form -> Validate -> SQL INSERT -> Confirmation)

$host = getenv("DB_HOST") ?: "localhost";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASS") !== false ? getenv("DB_PASS") : "";
$dbname = getenv("DB_NAME") ?: "student_system";

$message = "";
$error = "";
$students = [];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset("utf8mb4");

    // Step 1 & 2: Receive and validate submitted data
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $student_number = trim($_POST["student_number"] ?? "");
        $full_name = trim($_POST["full_name"] ?? "");
        $course = trim($_POST["course"] ?? "");

        if ($student_number === "" || $full_name === "" || $course === "") {
            $error = "Please fill in all fields.";
        } else {
            // Step 3 & 4: Send SQL INSERT command to MySQL and store record
            $stmt = $conn->prepare(
                "INSERT INTO students (student_number, full_name, course) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $student_number, $full_name, $course);
            $stmt->execute();
            $stmt->close();

            // Step 5: Display confirmation message
            $message = "Student record for " . htmlspecialchars($full_name, ENT_QUOTES, "UTF-8") . " has been registered successfully!";
        }
    }

    // Retrieve students from MySQL
    $result = $conn->query("SELECT student_id, student_number, full_name, course FROM students ORDER BY student_id ASC");
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    $conn->close();
} catch (mysqli_sql_exception $e) {
    $error = "Database error: " . $e->getMessage() . " (Make sure MySQL is running in XAMPP and student_system.sql is imported.)";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student System - PHP &amp; MySQL Example</title>
</head>
<body>
    <h1>Student System</h1>

    <?php if ($message !== ""): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <h2>Register a Student (Page 8 Scenario)</h2>
    <form method="POST" action="student.php">
        <label for="student_number">Student Number</label>
        <input type="text" id="student_number" name="student_number" placeholder="e.g. 2026-004" required>

        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" placeholder="e.g. Ana Lopez" required>

        <label for="course">Course</label>
        <input type="text" id="course" name="course" placeholder="e.g. BSCS" required>

        <button type="submit">Register Student</button>
    </form>

    <h2>Students Table (Page 6 Example)</h2>
    <table>
        <thead>
            <tr>
                <th>student_id</th>
                <th>student_number</th>
                <th>full_name</th>
                <th>course</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) === 0): ?>
                <tr><td colspan="4">No student records found.</td></tr>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string)$student["student_id"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($student["student_number"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($student["full_name"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($student["course"], ENT_QUOTES, "UTF-8"); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
