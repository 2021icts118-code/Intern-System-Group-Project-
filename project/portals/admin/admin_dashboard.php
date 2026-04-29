<?php
session_start();
include '../../includes/db_connection.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

$admin_name = $_SESSION['name'];


$total_students = $conn->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetch_row()[0];
$total_companies = $conn->query("SELECT COUNT(*) FROM users WHERE role='company'")->fetch_row()[0];
$active_internships = $conn->query("SELECT COUNT(*) FROM internships WHERE status='active'")->fetch_row()[0];
$pending_approvals = $conn->query("SELECT COUNT(*) FROM applications WHERE status='pending'")->fetch_row()[0];


if (isset($_GET['action']) && isset($_GET['id'])) {
    $target_id = intval($_GET['id']);
    $role_type = isset($_GET['role']) ? $_GET['role'] : 'company';

    if ($role_type !== 'company' && $role_type !== 'student') {
        $role_type = 'company';
    }

    if ($_GET['action'] == 'reject') {

        $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role=?");
        $stmt->bind_param("is", $target_id, $role_type);

        if ($stmt->execute()) {
            $msg = ucfirst($role_type) . " profile rejected and removed.";
            $msg_type = "red";
        }
        $stmt->close();
    } elseif ($_GET['action'] == 'approve') {
        $stmt = $conn->prepare("UPDATE users SET status='approved' WHERE id=? AND role=?");
        $stmt->bind_param("is", $target_id, $role_type);
        if ($stmt->execute()) {
            $msg = ucfirst($role_type) . " profile approved successfully.";
            $msg_type = "green";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto">
            <?php
            $page_title = "System Overview";
            $page_subtitle = "Welcome back, Administrator";
            include '../../includes/admin_header.php';
            ?>

            <div class="p-8 max-w-7xl mx-auto">
                <?php if (isset($msg)): ?>
                    <div
                        class="mb-6 p-4 rounded-xl bg-<?php echo $msg_type; ?>-50 text-<?php echo $msg_type; ?>-700 border border-<?php echo $msg_type; ?>-200 flex items-center gap-3 animate-slide-in">
                        <i class="ph-fill ph-check-circle text-xl"></i>
                        <span class="font-medium"><?php echo $msg; ?></span>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <a href="manage_students.php"
                        class="white-panel p-6 relative overflow-hidden group hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 cursor-pointer">
                        <div
                            class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="relative z-10 flex flex-col">
                            <div
                                class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl mb-4">
                                <i class="ph-duotone ph-student"></i>
                            </div>
                            <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider mb-1">Total Students
                            </p>
                            <h3 class="text-3xl font-extrabold text-gray-900"><?php echo $total_students; ?></h3>
                        </div>
                    </a>

                    <a href="manage_companies.php"
                        class="white-panel p-6 relative overflow-hidden group hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 cursor-pointer">
                        <div
                            class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="relative z-10 flex flex-col">
                            <div
                                class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center text-2xl mb-4">
                                <i class="ph-duotone ph-buildings"></i>
                            </div>
                            <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider mb-1">Company
                                Partners</p>
                            <h3 class="text-3xl font-extrabold text-gray-900"><?php echo $total_companies; ?></h3>
                        </div>
                    </a>

                    <div
                        class="white-panel p-6 relative overflow-hidden group hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                        <div
                            class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="relative z-10 flex flex-col">
                            <div
                                class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-2xl mb-4">
                                <i class="ph-duotone ph-briefcase"></i>
                            </div>
                            <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider mb-1">Active
                                Internships</p>
                            <h3 class="text-3xl font-extrabold text-gray-900"><?php echo $active_internships; ?></h3>
                        </div>
                    </div>

                    <div
                        class="white-panel p-6 relative overflow-hidden group hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                        <div
                            class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="relative z-10 flex flex-col">
                            <div
                                class="w-12 h-12 bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center text-2xl mb-4">
                                <i class="ph-duotone ph-clock-countdown"></i>
                            </div>
                            <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider mb-1">Pending Apps
                            </p>
                            <h3 class="text-3xl font-extrabold text-gray-900"><?php echo $pending_approvals; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="white-panel rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <div>
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="ph-fill ph-buildings text-gd-green-600"></i>
                                New Company Registrations
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">Pending verification and approval</p>
                        </div>
                        <a href="manage_companies.php"
                            class="px-4 py-2 bg-white text-gd-green-600 border border-gd-green-100 rounded-xl text-sm font-bold hover:bg-gd-green-50 transition-all duration-300 shadow-sm">
                            View Directory
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr
                                    class="text-gray-400 uppercase text-[11px] font-bold tracking-widest border-b border-gray-100">
                                    <th class="px-8 py-4">Company Name</th>
                                    <th class="px-8 py-4">Contact Email</th>
                                    <th class="px-8 py-4">Status</th>
                                    <th class="px-8 py-4 text-center">Quick Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php
                                $companies = $conn->query("SELECT * FROM users WHERE role='company' AND status='pending' LIMIT 5");

                                if ($companies->num_rows > 0) {
                                    while ($row = $companies->fetch_assoc()) {
                                        echo "<tr class='hover:bg-gd-green-50/30 transition-colors group'>
                                            <td class='px-8 py-5'>
                                                <div class='flex items-center gap-3'>
                                                    <div class='w-10 h-10 rounded-xl bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 flex items-center justify-center text-gd-green-600 font-bold group-hover:from-white group-hover:to-white transition-all'>
                                                        " . strtoupper(substr($row['name'], 0, 1)) . "
                                                    </div>
                                                    <span class='font-bold text-gray-900 group-hover:text-gd-green-700 transition-colors'>" . htmlspecialchars($row['name']) . "</span>
                                                </div>
                                            </td>
                                            <td class='px-8 py-5'>
                                                <div class='flex items-center gap-2 text-gray-600'>
                                                    <i class='ph ph-envelope text-gray-400'></i>
                                                    " . htmlspecialchars($row['email']) . "
                                                </div>
                                            </td>
                                            <td class='px-8 py-5'>
                                                <span class='inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-orange-50 text-orange-600 border border-orange-100'>
                                                    <span class='w-1.5 h-1.5 rounded-full bg-orange-400 animate-pulse'></span>
                                                    Pending
                                                </span>
                                            </td>
                                            <td class='px-8 py-5 text-center'>
                                                <div class='flex items-center justify-center gap-3'>
                                                    <a href='admin_dashboard.php?action=approve&id={$row['id']}&role=company' 
                                                       class='w-9 h-9 flex items-center justify-center bg-green-50 text-green-600 hover:bg-green-600 hover:text-white rounded-xl transition-all transform hover:scale-110 shadow-sm' title='Approve'>
                                                        <i class='ph-bold ph-check text-lg'></i>
                                                    </a>
                                                    <a href='admin_dashboard.php?action=reject&id={$row['id']}&role=company' 
                                                       onclick='return confirm(\"Are you sure you want to delete this company?\")'
                                                       class='w-9 h-9 flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl transition-all transform hover:scale-110 shadow-sm' title='Reject'>
                                                        <i class='ph-bold ph-trash text-lg'></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='px-8 py-20 text-center'>
                                            <div class='flex flex-col items-center justify-center'>
                                                <div class='w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mb-4'>
                                                    <i class='ph ph-buildings text-4xl'></i>
                                                </div>
                                                <p class='text-gray-400 font-medium'>No new companies awaiting approval.</p>
                                            </div>
                                        </td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="white-panel rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-8">
                    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <div>
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="ph-fill ph-student text-blue-600"></i>
                                New Student Registrations
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">Pending verification and approval</p>
                        </div>
                        <a href="manage_students.php"
                            class="px-4 py-2 bg-white text-blue-600 border border-blue-100 rounded-xl text-sm font-bold hover:bg-blue-50 transition-all duration-300 shadow-sm">
                            View Directory
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr
                                    class="text-gray-400 uppercase text-[11px] font-bold tracking-widest border-b border-gray-100">
                                    <th class="px-8 py-4">Student Name</th>
                                    <th class="px-8 py-4">Contact Email</th>
                                    <th class="px-8 py-4">Status</th>
                                    <th class="px-8 py-4 text-center">Quick Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php
                                $students = $conn->query("SELECT * FROM users WHERE role='student' AND status='pending' LIMIT 5");

                                if ($students->num_rows > 0) {
                                    while ($row = $students->fetch_assoc()) {
                                        echo "<tr class='hover:bg-blue-50/30 transition-colors group'>
                                            <td class='px-8 py-5'>
                                                <div class='flex items-center gap-3'>
                                                    <div class='w-10 h-10 rounded-xl bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 flex items-center justify-center text-blue-600 font-bold group-hover:from-white group-hover:to-white transition-all'>
                                                        " . strtoupper(substr($row['name'], 0, 1)) . "
                                                    </div>
                                                    <span class='font-bold text-gray-900 group-hover:text-blue-700 transition-colors'>" . htmlspecialchars($row['name']) . "</span>
                                                </div>
                                            </td>
                                            <td class='px-8 py-5'>
                                                <div class='flex items-center gap-2 text-gray-600'>
                                                    <i class='ph ph-envelope text-gray-400'></i>
                                                    " . htmlspecialchars($row['email']) . "
                                                </div>
                                            </td>
                                            <td class='px-8 py-5'>
                                                <span class='inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-orange-50 text-orange-600 border border-orange-100'>
                                                    <span class='w-1.5 h-1.5 rounded-full bg-orange-400 animate-pulse'></span>
                                                    Pending
                                                </span>
                                            </td>
                                            <td class='px-8 py-5 text-center'>
                                                <div class='flex items-center justify-center gap-3'>
                                                    <a href='admin_dashboard.php?action=approve&id={$row['id']}&role=student' 
                                                       class='w-9 h-9 flex items-center justify-center bg-green-50 text-green-600 hover:bg-green-600 hover:text-white rounded-xl transition-all transform hover:scale-110 shadow-sm' title='Approve'>
                                                        <i class='ph-bold ph-check text-lg'></i>
                                                    </a>
                                                    <a href='admin_dashboard.php?action=reject&id={$row['id']}&role=student' 
                                                       onclick='return confirm(\"Are you sure you want to delete this student?\")'
                                                       class='w-9 h-9 flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl transition-all transform hover:scale-110 shadow-sm' title='Reject'>
                                                        <i class='ph-bold ph-trash text-lg'></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='px-8 py-20 text-center'>
                                            <div class='flex flex-col items-center justify-center'>
                                                <div class='w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mb-4'>
                                                    <i class='ph ph-student text-4xl'></i>
                                                </div>
                                                <p class='text-gray-400 font-medium'>No new students awaiting approval.</p>
                                            </div>
                                        </td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026
                    INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>

    <script>

        document.querySelector('.fallback-img').onerror = function () {
            this.style.display = 'none';
            const fallback = document.createElement('div');
            fallback.className = 'text-center mb-2';
            fallback.innerHTML = '<i class="ph ph-graduation-cap text-4xl text-gd-green-600"></i><h1 class="font-bold text-gray-800 mt-1">InternSystem</h1>';
            this.parentElement.insertBefore(fallback, this.nextSibling);
        };
    </script>
</body>

</html>