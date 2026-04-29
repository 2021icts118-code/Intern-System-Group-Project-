<?php
session_start();
include '../../includes/db_connection.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];


function safe_get_count($conn, $sql)
{
    if ($result = $conn->query($sql)) {
        $row = $result->fetch_assoc();
        return $row ? $row['count'] : 0;
    }
    return 0;
}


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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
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
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/student_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-7xl mx-auto">
                <header class="mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Student Dashboard</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">Welcome back, <span
                            class="text-gd-green-600 font-bold"><?php echo htmlspecialchars($_SESSION['name'] ?? 'Student'); ?></span>.
                        Here's your career progress.</p>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <div
                        class="bg-white p-8 rounded-3xl shadow-sm ring-1 ring-slate-100 hover:shadow-xl hover:shadow-gd-green-50 transition-all duration-300 group">
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="w-14 h-14 bg-gd-green-50 text-gd-green-600 rounded-2xl flex items-center justify-center text-3xl transition-all shadow-inner">
                                <i class="ph-fill ph-paper-plane-tilt"></i>
                            </div>
                            <span
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1 rounded-lg border border-slate-100">Cumulative</span>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Total
                                Applications</p>
                            <h3 class="text-4xl font-black text-slate-900 tracking-tight">
                                <?php echo safe_get_count($conn, "SELECT COUNT(*) as count FROM applications WHERE student_id = $student_id"); ?>
                            </h3>
                        </div>
                    </div>

                    <div
                        class="bg-white p-8 rounded-3xl shadow-sm ring-1 ring-slate-100 hover:shadow-xl hover:shadow-gd-green-50 transition-all duration-300 group">
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="w-14 h-14 bg-gd-green-50 text-gd-green-600 rounded-2xl flex items-center justify-center text-3xl transition-all shadow-inner">
                                <i class="ph-fill ph-clock-countdown"></i>
                            </div>
                            <span
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1 rounded-lg border border-slate-100">Waiting</span>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Pending Reviews
                            </p>
                            <h3 class="text-4xl font-black text-slate-900 tracking-tight">
                                <?php echo safe_get_count($conn, "SELECT COUNT(*) as count FROM applications WHERE student_id = $student_id AND status = 'pending'"); ?>
                            </h3>
                        </div>
                    </div>

                    <a href="student_profile.php"
                        class="bg-white p-8 rounded-3xl shadow-sm ring-1 ring-slate-100 hover:shadow-xl hover:shadow-gd-green-50 transition-all duration-300 group relative overflow-hidden">
                        <div
                            class="absolute -top-10 -right-10 w-24 h-24 bg-gd-green-50 rounded-full blur-2xl opacity-50 group-hover:scale-150 transition-transform duration-700">
                        </div>
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="w-14 h-14 bg-gd-green-600 text-white rounded-2xl flex items-center justify-center text-3xl shadow-lg shadow-gd-green-100 transition-transform">
                                <i class="ph-fill ph-user-focus"></i>
                            </div>
                            <div
                                class="flex items-center gap-1.5 bg-gd-green-50 px-3 py-1 rounded-lg border border-gd-green-100">
                                <span class="w-1.5 h-1.5 bg-gd-green-500 rounded-full animate-ping"></span>
                                <span class="text-[10px] font-black text-gd-green-600 uppercase tracking-widest">+40%
                                    Boost</span>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Profile
                                Optimization</p>
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight leading-tight">Maximize Your
                                Potential</h3>
                            <p
                                class="text-[10px] font-bold text-slate-500 mt-2 flex items-center gap-1 group-hover:text-gd-green-600 transition-colors">
                                Update CV & Skills <i class="ph-bold ph-arrow-right"></i>
                            </p>
                        </div>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm ring-1 ring-slate-100 overflow-hidden">
                        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center text-xl">
                                    <i class="ph ph-list-checks"></i>
                                </div>
                                <h3 class="font-black text-xl text-slate-800 tracking-tight">Recent Applications</h3>
                            </div>
                            <a href="my_applications.php"
                                class="px-5 py-2 bg-slate-50 text-slate-600 rounded-xl text-sm font-black hover:bg-gd-green-600 hover:text-white transition-all duration-300">View
                                History</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-slate-50/50 text-xs font-black text-slate-400 uppercase tracking-[0.2em]">
                                        <th class="py-5 pl-8 pr-4">Organization</th>
                                        <th class="py-5 px-4">Role</th>
                                        <th class="py-5 px-4">Scheduled</th>
                                        <th class="py-5 pl-4 pr-8 text-right">Progress</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php
                                    $sql = "SELECT a.status, a.applied_date, i.title, u.name as company_name 
                                            FROM applications a 
                                            JOIN internships i ON a.internship_id = i.id 
                                            JOIN users u ON i.company_id = u.id 
                                            WHERE a.student_id = $student_id
                                            ORDER BY a.applied_date DESC LIMIT 5";


                                    $result = $conn->query($sql);

                                    if ($result && $result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $statusStyle = '';
                                            $icon = '';

                                            switch ($row['status']) {
                                                case 'accepted':
                                                    $statusStyle = 'bg-green-100 text-green-700 border border-green-200';
                                                    $icon = '<i class="ph-fill ph-check-circle mr-1"></i>';
                                                    break;
                                                case 'rejected':
                                                    $statusStyle = 'bg-red-50 text-red-600 border border-red-100';
                                                    $icon = '<i class="ph-fill ph-x-circle mr-1"></i>';
                                                    break;
                                                default:
                                                    $statusStyle = 'bg-amber-50 text-amber-600 border border-amber-100';
                                                    $icon = '<i class="ph-fill ph-clock mr-1"></i>';
                                            }


                                            $formattedDate = 'N/A';
                                            if (!empty($row['applied_date'])) {
                                                try {
                                                    $dateObj = new DateTime($row['applied_date']);
                                                    $formattedDate = $dateObj->format('M d, Y');
                                                } catch (Exception $e) {
                                                    $formattedDate = $row['applied_date'];
                                                }
                                            }

                                            echo "<tr class='hover:bg-slate-50/80 transition-all group/row'>
                                                    <td class='py-6 pl-8 pr-4'>
                                                        <div class='flex items-center gap-3'>
                                                            <div class='w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-xl text-slate-400 font-black group-hover/row:bg-gd-green-600 group-hover/row:text-white transition-all'>
                                                                " . strtoupper(substr($row['company_name'], 0, 1)) . "
                                                            </div>
                                                            <span class='font-black text-slate-800 tracking-tight'>" . htmlspecialchars($row['company_name']) . "</span>
                                                        </div>
                                                    </td>
                                                    <td class='py-6 px-4 font-bold text-slate-600'>" . htmlspecialchars($row['title']) . "</td>
                                                    <td class='py-6 px-4 font-bold text-slate-400 uppercase text-[10px] tracking-tighter'>{$formattedDate}</td>
                                                    <td class='py-6 pl-4 pr-8 text-right'>
                                                        <span class='inline-flex items-center px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm ring-1 ring-inset $statusStyle'>
                                                            $icon " . $row['status'] . "
                                                        </span>
                                                    </td>
                                                </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='py-8 text-center text-slate-400 italic'>No applications found yet. Start applying!</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex flex-col gap-8">
                        <div class="bg-slate-50 rounded-3xl border border-slate-100 p-8">
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Learning
                                Resources</h4>
                            <ul class="space-y-4">
                                <li>
                                    <a href="student_guide.php#apply"
                                        class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-100 hover:border-gd-green-300 hover:shadow-md transition-all group">
                                        <div class="flex items-center gap-3">
                                            <i
                                                class="ph ph-question text-xl text-slate-400 group-hover:text-gd-green-600"></i>
                                            <span
                                                class="text-sm font-bold text-slate-600 group-hover:text-slate-900">Application
                                                Guide</span>
                                        </div>
                                        <i class="ph ph-caret-right text-slate-300"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="student_guide.php#cv"
                                        class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-100 hover:border-gd-green-300 hover:shadow-md transition-all group">
                                        <div class="flex items-center gap-3">
                                            <i
                                                class="ph ph-file-text text-xl text-slate-400 group-hover:text-gd-green-600"></i>
                                            <span class="text-sm font-bold text-slate-600 group-hover:text-slate-900">CV
                                                Standard</span>
                                        </div>
                                        <i class="ph ph-caret-right text-slate-300"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026
                    INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
    </div>
    </main>
    </div>
</body>

</html>