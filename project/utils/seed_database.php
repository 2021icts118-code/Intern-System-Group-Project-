<?php
include '../includes/db_connection.php';

echo "Seeding Database...\n";

$password = password_hash("password123", PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$name = "John Student";
$email = "student@vau.ac.lk";
$role = "student";
$stmt->bind_param("ssss", $name, $email, $password, $role);
$stmt->execute();
$student_id = $conn->insert_id;
if ($stmt->affected_rows > 0) {
    echo "Created Student: $email / password123\n";
    $conn->query("INSERT INTO students (user_id, reg_no, gpa, skills) VALUES ($student_id, '2021/ICT/001', 3.5, 'PHP, MySQL, HTML, CSS')");
} else {
    echo "Student already exists.\n";
    $res = $conn->query("SELECT id FROM users WHERE email='$email'");
    $student_id = $res->fetch_assoc()['id'];
}

$name = "Tech Corp";
$email = "hr@techcorp.com";
$role = "company";
$stmt->bind_param("ssss", $name, $email, $password, $role);
$stmt->execute();
$company_id = $conn->insert_id;
if ($stmt->affected_rows > 0) {
    echo "Created Company: $email / password123\n";
} else {
    echo "Company already exists.\n";
    $res = $conn->query("SELECT id FROM users WHERE email='$email'");
    $company_id = $res->fetch_assoc()['id'];
}

$name = "Super Admin";
$email = "admin@vau.ac.lk";
$role = "admin";
$stmt->bind_param("ssss", $name, $email, $password, $role);
$stmt->execute();
if ($stmt->affected_rows > 0) {
    echo "Created Admin: $email / password123\n";
} else {
    echo "Admin already exists.\n";
}
$stmt->close();

if ($company_id) {
    $stmt = $conn->prepare("INSERT INTO internships (company_id, title, type, duration, description, requirements, status, posted_date) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())");
    $title = "Junior Web Developer";
    $type = "On-site";
    $duration = "6 Months";
    $desc = "Join our dynamic team to build web applications.";
    $req = "Basic PHP and JS knowledge.";

    $stmt->bind_param("isssss", $company_id, $title, $type, $duration, $desc, $req);
    $stmt->execute();
    echo "Created Internship: $title\n";
    $stmt->close();
}

echo "Seeding Complete!\n";
?>