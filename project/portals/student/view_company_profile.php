<?php
session_start();
include '../../includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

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

if (!isset($_GET['company_id'])) {
    header("Location: internships.php");
    exit();
}

$view_company_id = intval($_GET['company_id']);

$sql = "SELECT u.name, u.email, c.description, c.website, c.location, c.logo
        FROM users u
        LEFT JOIN companies c ON u.id = c.user_id
        WHERE u.id = ? AND u.role = 'company'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $view_company_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Company profile not found.");
}

$company = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo htmlspecialchars($company['name']); ?> - Company Profile
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
</head>

<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/student_sidebar.php'; ?>


        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            <header class="glass-nav shadow-sm h-20 flex items-center justify-between px-10 z-10">
                <div class="flex items-center gap-4">
                    <a href="internships.php" class="p-2 hover:bg-slate-100 rounded-full transition text-slate-500">
                        <i class="ph ph-arrow-left text-xl"></i>
                    </a>
                    <h2 class="text-2xl font-bold text-slate-800">Company Profile</h2>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 lg:p-10">
                <div class="max-w-4xl mx-auto">
                    <div class="glass-panel rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                        <div class="bg-gradient-to-r from-green-700 to-green-900 px-8 py-10 text-white">
                            <div class="flex flex-col md:flex-row items-center gap-6">
                                <div class="w-32 h-32 bg-white p-1 rounded-full shadow-lg">
                                    <div
                                        class="w-full h-full bg-slate-100 rounded-full flex items-center justify-center text-slate-400 overflow-hidden">
                                        <?php if (!empty($company['logo']) && file_exists(__DIR__ . "/" . $company['logo'])): ?>
                                            <img src="<?php echo htmlspecialchars($company['logo']); ?>"
                                                class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div
                                                class="w-full h-full bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-4xl">
                                                <?php echo strtoupper(substr($company['name'], 0, 1)); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="text-center md:text-left flex-1">
                                    <h1 class="text-3xl font-bold font-display tracking-tight">
                                        <?php echo htmlspecialchars($company['name']); ?>
                                    </h1>
                                    <p
                                        class="text-green-100/80 text-lg flex items-center justify-center md:justify-start gap-2 mt-1">
                                        <i class="ph ph-map-pin"></i>
                                        <?php echo htmlspecialchars($company['location'] ?? 'Location not specified'); ?>
                                    </p>
                                    <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-4">
                                        <?php if (!empty($company['website'])): ?>
                                            <a href="<?php echo htmlspecialchars($company['website']); ?>" target="_blank"
                                                class="px-4 py-1.5 bg-white shadow-md text-green-700 rounded-full text-xs font-bold border border-green-100 hover:bg-green-50 transition flex items-center gap-2">
                                                <i class="ph ph-globe"></i> Visit Website
                                            </a>
                                        <?php endif; ?>
                                        <span
                                            class="px-4 py-1.5 bg-white/20 rounded-full text-xs font-medium border border-white/10 flex items-center gap-2">
                                            <i class="ph ph-envelope"></i>
                                            <?php echo htmlspecialchars($company['email']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="p-10 space-y-10">

                            <section>
                                <h3
                                    class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2 uppercase tracking-wider text-sm opacity-50">
                                    About the Company
                                </h3>
                                <div class="text-slate-600 leading-relaxed text-lg">
                                    <?php echo nl2br(htmlspecialchars($company['description'] ?? 'No description available for this company.')); ?>
                                </div>
                            </section>

                            <hr class="border-slate-100">


                            <section>
                                <h3
                                    class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2 uppercase tracking-wider text-sm opacity-50">
                                    Active Opportunities
                                </h3>
                                <div class="grid grid-cols-1 gap-4">
                                    <?php
                                    $job_sql = "SELECT id, title, type, duration FROM internships WHERE company_id = ? AND status = 'active' ORDER BY posted_date DESC";
                                    $job_stmt = $conn->prepare($job_sql);
                                    $job_stmt->bind_param("i", $view_company_id);
                                    $job_stmt->execute();
                                    $job_res = $job_stmt->get_result();

                                    if ($job_res->num_rows > 0) {
                                        while ($job = $job_res->fetch_assoc()) {
                                            echo "
                                            <a href='apply_internship.php?id={$job['id']}' class='group flex items-center justify-between p-5 rounded-2xl border border-slate-100 hover:border-green-200 hover:bg-green-50/30 transition shadow-sm'>
                                                <div>
                                                    <h4 class='font-bold text-slate-800 group-hover:text-green-700 transition'>{$job['title']}</h4>
                                                    <div class='flex gap-4 mt-1 text-sm text-slate-500'>
                                                        <span class='flex items-center gap-1'><i class='ph ph-map-pin'></i> {$job['type']}</span>
                                                        <span class='flex items-center gap-1'><i class='ph ph-clock'></i> {$job['duration']}</span>
                                                    </div>
                                                </div>
                                                <i class='ph ph-arrow-right text-slate-300 group-hover:text-green-500 group-hover:translate-x-1 transition'></i>
                                            </a>";
                                        }
                                    } else {
                                        echo "<p class='text-slate-400 italic py-4'>No active internships at the moment.</p>";
                                    }
                                    ?>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026
                    INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>