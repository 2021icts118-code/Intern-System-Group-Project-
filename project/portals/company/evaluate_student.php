<?php
session_start();
include '../../includes/db_connection.php';
$company_id = $_SESSION['user_id'] ?? 2;


$student_id = $_GET['student_id'] ?? 0;
if ($student_id) {
    $s_res = $conn->query("SELECT name FROM users WHERE id = $student_id");
    $student_name = ($s_res->num_rows > 0) ? $s_res->fetch_assoc()['name'] : "Unknown Student";
} else {
    $student_name = "Select a student first";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $s_id = $_POST['student_id'];
    $rec = $_POST['recommendation'];
    $comm = $_POST['comments'];

    $stmt = $conn->prepare("INSERT INTO evaluations (student_id, company_id, recommendation, comments) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $s_id, $company_id, $rec, $comm);

    if ($stmt->execute()) {
        echo "<script>alert('Evaluation Submitted!'); window.location.href='company_dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Evaluate Student - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            <p class="text-sm text-gray-500">Evaluating Student: </p> <h3 class="text-xl font-bold text-gray-900" ><?php echo htmlspecialchars($student_name); ?></h3> </div> <form method="POST" action="evaluate_student.php" > <input type="hidden" name="student_id" value="<?php echo $student_id; ?>" > <div class="mb-6" > <label class="block text-sm font-medium text-gray-700 mb-2" >Performance Comments</label> <textarea name="comments" rows="5"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 glass-input bg-gd-green-50 outline-none focus:ring-green-500"
                placeholder="Describe the student's performance..." ></textarea> </div> <div class="mb-8" > <label class="block text-sm font-medium text-gray-700 mb-2" >Final Recommendation</label> <select name="recommendation"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 glass-input bg-gd-green-50 focus:ring-green-500 outline-none" > <option>Highly Recommended</option> <option>Recommended</option> <option>Needs Improvement</option> <option>Not Recommended</option> </select> </div> <div class="flex justify-end gap-4 border-t pt-6" > <a href="company_dashboard.php"
                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium" >Cancel</a> <button type="submit"
                class="px-6 py-2 glass-btn-primary text-white rounded-lg hover:bg-green-700 font-bold shadow-md" > Submit Evaluation </button> </div> </form> </div> </main> </div> </body> </html>