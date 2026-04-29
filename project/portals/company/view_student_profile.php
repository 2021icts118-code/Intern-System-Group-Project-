<?php
session_start();
include '../../includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: ../../auth/login.php");
    exit();
}

$company_id = $_SESSION['user_id'];
$company_name = $_SESSION['name'];

$query = "SELECT c.logo, u.email FROM users u LEFT JOIN companies c ON u.id = c.user_id WHERE u.id = $company_id";
$res = $conn->query($query);
$profile_data = $res->fetch_assoc();
$company_logo = $profile_data['logo'] ?? '';
$company_email = $profile_data['email'] ?? '';

if (!isset($_GET['student_id'])) {
    header("Location: company_applicants.php");
    exit();
}

$student_id = intval($_GET['student_id']);

$sql = "SELECT u.name, u.email, s.reg_no, s.gpa, s.skills, s.profile_pic, s.cv_file
        FROM users u
        JOIN students s ON u.id = s.user_id
        WHERE u.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Student profile not found.");
}

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/company_sidebar.php'; ?>


        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            <header class="glass-nav shadow-sm h-20 flex items-center justify-between px-10 z-10">
                <div class="flex items-center gap-4">
                    <a href="company_applicants.php"
                        class="p-2 hover:bg-slate-100 rounded-full transition text-slate-500">
                        <i class="ph ph-arrow-left text-xl"></i>
                    </a>
                    <h2 class="text-2xl font-bold text-slate-800">Student Profile</h2>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 lg:p-10">
                <div class="max-w-4xl mx-auto">
                    <div class="glass-panel rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                        <div class="bg-gradient-to-r from-gd-green-600 to-gd-green-800 px-8 py-10 text-white">
                            <div class="flex flex-col md:flex-row items-center gap-6">
                                <div class="w-32 h-32 bg-white p-1 rounded-full shadow-lg">
                                    <div
                                        class="w-full h-full bg-slate-100 rounded-full flex items-center justify-center text-slate-400 overflow-hidden">
                                        <?php if (!empty($student['profile_pic']) && file_exists(__DIR__ . "/" . $student['profile_pic'])): ?>
                                            <img src="<?php echo htmlspecialchars($student['profile_pic']); ?>"
                                                class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div
                                                class="w-full h-full bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-4xl">
                                                <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="text-center md:text-left flex-1">
                                    <h1 class="text-3xl font-bold">
                                        <?php echo htmlspecialchars($student['name']); ?>
                                    </h1>
                                    <p
                                        class="text-green-100/80 text-lg flex items-center justify-center md:justify-start gap-2">
                                        <i class="ph ph-envelope"></i>
                                        <?php echo htmlspecialchars($student['email']); ?>
                                    </p>
                                    <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-4">
                                        <span
                                            class="px-3 py-1 bg-white/20 rounded-full text-xs font-medium border border-white/10">Reg
                                            No:
                                            <?php echo htmlspecialchars($student['reg_no'] ?? 'N/A'); ?>
                                        </span>
                                        <span
                                            class="px-3 py-1 bg-white/20 rounded-full text-xs font-medium border border-white/10">GPA:
                                            <?php echo htmlspecialchars($student['gpa'] ?? 'N/A'); ?>
                                        </span>
                                    </div>
                                </div>

                                <?php if (!empty($student['cv_file'])): ?>
                                    <a href="<?php echo htmlspecialchars($student['cv_file']); ?>" target="_blank"
                                        class="px-6 py-3 bg-white text-gd-green-700 rounded-xl font-bold shadow-lg hover:bg-slate-50 transition flex items-center gap-2">
                                        <i class="ph ph-file-pdf text-xl"></i> View CV
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>


                        <div class="p-8 space-y-8">

                            <section>
                                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                                    <i class="ph-fill ph-sparkle text-gd-green-600"></i> Technical Skills
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    <?php
                                    if (!empty($student['skills'])) {
                                        $skills = explode(',', $student['skills']);
                                        foreach ($skills as $skill) {
                                            echo "<span class='px-4 py-2 bg-green-50 text-gd-green-700 rounded-xl border border-green-100 text-sm font-semibold'>" . htmlspecialchars(trim($skill)) . "</span>";
                                        }
                                    } else {
                                        echo "<p class='text-slate-400 italic text-sm'>No skills listed.</p>";
                                    }
                                    ?>
                                </div>
                            </section>

                            <hr class="border-slate-100">


                            <?php if (empty($student['cv_file'])): ?>
                                <div
                                    class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-700 text-sm flex gap-3">
                                    <i class="ph ph-warning-circle text-xl flex-shrink-0"></i>
                                    <p>This student has not uploaded a CV yet. You may want to contact them via email.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>