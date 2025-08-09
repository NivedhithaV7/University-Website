<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "university";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Create tables if they don't exist
$conn->query("
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(100),
    enrolled_date DATE
)");

$conn->query("
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100),
    description TEXT
)");
// Add a new student
if (isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $enrolled_date = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO students (name, email, course, enrolled_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $course, $enrolled_date);
    $stmt->execute();
    $stmt->close();
}
// Add a new course
if (isset($_POST['add_course'])) {
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO courses (course_name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $course_name, $description);
    $stmt->execute();
    $stmt->close();
}
// Retrieve students
$students = $conn->query("SELECT * FROM students");
// Retrieve courses
$courses = $conn->query("SELECT * FROM courses");
?>
