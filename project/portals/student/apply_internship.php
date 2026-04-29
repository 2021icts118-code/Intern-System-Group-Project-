<?php
session_start();
include '../../includes/db_connection.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    echo "<script>alert('Please login as a student first.'); window.location.href='../../auth/login.php';</script>";
    exit();
}

$student_id = $_SESSION['user_id'];
$internship_id = "";
$internship_title = "";
$company_name = "";
$error = "";


$user_name = $_SESSION['name'] ?? 'User';
$user_email = '';
$profile_pic = null;

$stmt = $conn->prepare("SELECT u.name, u.email, s.profile_pic FROM users u LEFT JOIN students s ON u.id = s.user_id WHERE u.id = ?");
if ($stmt) {
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $row = $res->fetch_assoc()) {
        $user_name = $row['name'];
        $user_email = $row['email'];
        $profile_pic = $row['profile_pic'];
    }
    $stmt->close();
}


if (isset($_GET['id'])) {
    $internship_id = intval($_GET['id']);


    $check_sql = "SELECT i.title, u.name FROM internships i JOIN users u ON i.company_id = u.id WHERE i.id = $internship_id";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $internship_title = $row['title'];
        $company_name = $row['name'];
    } else {
        $error = "Invalid Internship ID selected.";
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $internship_id = $_POST['internship_id'];
    $cover_letter = $_POST['cover_letter'];


    $check_validity = $conn->query("SELECT id FROM internships WHERE id = '$internship_id'");

    if ($check_validity->num_rows > 0) {

        $check_applied = $conn->query("SELECT id FROM applications WHERE internship_id = '$internship_id' AND student_id = '$student_id'");

        if ($check_applied->num_rows == 0) {

            $stmt = $conn->prepare("INSERT INTO applications (internship_id, student_id, cover_letter) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $internship_id, $student_id, $cover_letter);

            if ($stmt->execute()) {
                echo "<script>alert('Application Submitted Successfully!'); window.location.href='student_dashboard.php';</script>";
                exit();
            } else {
                $error = "Error submitting application: " . $conn->error;
            }
        } else {
            $error = "You have already applied for this internship.";
        }
    } else {
        $error = "Cannot find the internship. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Internship - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #bbb;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/student_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-3xl mx-auto">
                <header class="mb-10">
                    <h2 class="text-3xl font-bold text-slate-800">Submit Application</h2>
                    <p class="text-slate-500 font-medium">Pitch yourself to your dream company</p>
                </header>

                <?php if ($error): ?>
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl flex items-center gap-3">
                        <i class="ph-fill ph-warning-circle text-xl"></i>
                        <span class="font-bold"><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>

                <div class="glass-panel p-8 rounded-2xl shadow-sm border border-slate-200">
                    <?php if ($internship_title): ?>
                        <div class="mb-8 p-6 bg-gd-green-50 rounded-xl border border-gd-green-100">
                            <p class="text-xs font-bold text-gd-green-600 uppercase tracking-wider mb-1">Applying for
                                Position</p>
                            <h3 class="text-2xl font-bold text-slate-800"><?php echo htmlspecialchars($internship_title); ?>
                            </h3>
                            <div class="flex items-center gap-2 mt-2 text-slate-600 font-medium">
                                <i class="ph ph-buildings"></i>
                                <span><?php echo htmlspecialchars($company_name); ?></span>
                            </div>
                        </div>

                        <form action="apply_internship.php" method="POST">
                            <input type="hidden" name="internship_id" value="<?php echo $internship_id; ?>">
                            <div class="mb-8">
                                <label class="block text-sm font-bold text-slate-700 mb-2">Cover Letter <span
                                        class="text-slate-400 font-normal ml-1">(Optional)</span></label>
                                <textarea name="cover_letter" rows="8"
                                    class="w-full px-5 py-4 border border-slate-300 rounded-xl focus:ring-2 focus:ring-green-500 outline-none glass-input bg-gd-green-50/30 transition shadow-sm"
                                    placeholder="Tell the employer why you're a great fit for this role..."></textarea>
                                <p class="mt-2 text-xs text-slate-400">Your profile information and CV will be automatically
                                    attached to this application.</p>
                            </div>

                            <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-100">
                                <a href="internships.php"
                                    class="px-6 py-3 border border-slate-300 rounded-xl text-slate-600 hover:bg-slate-50 font-bold transition">Cancel</a>
                                <button type="submit"
                                    class="px-8 py-3.5 glass-btn-primary text-white rounded-xl hover:shadow-lg hover:shadow-green-200 transition-all transform active:scale-95 font-bold flex items-center gap-2">
                                    <i class="ph-bold ph-paper-plane-tilt"></i>
                                    Submit Application
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-10">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="ph ph-warning text-4xl text-slate-300"></i>
                            </div>
                            <p class="text-slate-500 mb-6 font-medium">Please select an internship from the listings first.
                            </p>
                            <a href="internships.php"
                                class="inline-flex items-center gap-2 px-8 py-3.5 glass-btn-primary text-white rounded-xl font-bold shadow-lg transition transform active:scale-95">
                                <i class="ph-bold ph-arrow-left"></i>
                                Back to Internships
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026
                    INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>