<?php
session_start();
include '../../includes/db_connection.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

$admin_name = $_SESSION['name'];


if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='student'");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $msg = "Student record deleted successfully.";
        $msg_type = "green";
    } else {
        $msg = "Error deleting student.";
        $msg_type = "red";
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'approve' && isset($_GET['id'])) {
    $target_id = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE users SET status='approved' WHERE id=? AND role='student'");
    $stmt->bind_param("i", $target_id);
    if ($stmt->execute()) {
        $msg = "Student approved successfully.";
        $msg_type = "green";
    }
    $stmt->close();
}


$sql = "SELECT u.id, u.name, u.email, u.status, s.reg_no 
        FROM users u 
        LEFT JOIN students s ON u.id = s.user_id 
        WHERE u.role = 'student' 
        ORDER BY u.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F9FA;
        }

        .glass-nav {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(229, 231, 235, 0.8);
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out forwards;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-7xl mx-auto">
                <header class="mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight mb-2">Student Directory</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">Manage and monitor all student accounts.</p>
                </header>

                <?php if (isset($msg)): ?>
                    <div
                        class="mb-8 p-5 rounded-2xl <?php echo $msg_type == 'green' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?> shadow-sm flex items-center gap-3">
                        <i
                            class="ph-fill <?php echo $msg_type == 'green' ? 'ph-check-circle' : 'ph-warning-circle'; ?> text-2xl"></i>
                        <span class="font-bold"><?php echo $msg; ?></span>
                    </div>
                <?php endif; ?>

                <div class="mb-8">
                    <div class="relative group">
                        <i
                            class="ph ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
                        <input type="text" id="searchInput" placeholder="Search by name, registration no, or email..."
                            class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-gd-green-500 focus:border-transparent outline-none transition-all shadow-sm font-medium text-slate-600 placeholder:text-slate-400">
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm ring-1 ring-slate-100 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center text-xl">
                                <i class="ph ph-list-dashes"></i>
                            </div>
                            <h3 class="font-black text-xl text-slate-800 tracking-tight">
                                Registered Students
                                <span
                                    class="ml-2 text-sm bg-slate-100 text-slate-500 py-1 px-3 rounded-lg border border-slate-200"
                                    id="studentCount"><?php echo $result->num_rows; ?></span>
                            </h3>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="studentTable">
                            <thead>
                                <tr
                                    class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    <th class="py-5 pl-8 pr-4">Student Identity</th>
                                    <th class="py-5 px-4 font-black">Registration No</th>
                                    <th class="py-5 px-4 font-black">Contact Details</th>
                                    <th class="py-5 px-4 font-black text-center">Status</th>
                                    <th class="py-5 px-4 font-black text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr class="hover:bg-slate-50/80 transition-all group/row">
                                            <td class="py-6 pl-8 pr-4">
                                                <div class="flex items-center gap-4">
                                                    <div
                                                        class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 group-hover/row:bg-gd-green-600 group-hover/row:text-white flex items-center justify-center font-black text-lg transition-all">
                                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <div class="font-black text-slate-800 tracking-tight text-base">
                                                            <?php echo htmlspecialchars($row['name']); ?>
                                                        </div>
                                                        <div
                                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">
                                                            Undergraduate</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-6">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold font-mono bg-slate-100 text-slate-600 ring-1 ring-slate-200">
                                                    <?php echo htmlspecialchars($row['reg_no'] ?? 'UNREGISTERED'); ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-6">
                                                <div class="flex items-center gap-2 text-slate-500 font-medium text-sm">
                                                    <i class="ph-bold ph-envelope-simple text-slate-400"></i>
                                                    <?php echo htmlspecialchars($row['email']); ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-6 text-center">
                                                <?php if (isset($row['status']) && $row['status'] == 'approved'): ?>
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100 ring-1 ring-emerald-50">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        Verified
                                                    </span>
                                                <?php else: ?>
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-100 ring-1 ring-amber-50">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                        Pending
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-6 px-4 text-center">
                                                <div class="flex items-center justify-center gap-3">
                                                    <?php if (!isset($row['status']) || $row['status'] !== 'approved'): ?>
                                                        <a href="manage_students.php?action=approve&id=<?php echo $row['id']; ?>"
                                                            class="w-10 h-10 flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white hover:shadow-lg hover:shadow-blue-100 rounded-xl transition-all"
                                                            title="Approve Student">
                                                            <i class="ph-bold ph-check text-lg"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <a href="edit_student.php?id=<?php echo $row['id']; ?>"
                                                        class="w-10 h-10 flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white hover:shadow-lg hover:shadow-blue-100 rounded-xl transition-all"
                                                        title="Edit Profile">
                                                        <i class="ph-bold ph-pencil-simple text-lg"></i>
                                                    </a>
                                                    <a href="manage_students.php?delete_id=<?php echo $row['id']; ?>"
                                                        onclick="return confirm('Secure action required: Are you sure you want to remove this student account?');"
                                                        class="w-10 h-10 flex items-center justify-center bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white hover:shadow-lg hover:shadow-rose-100 rounded-xl transition-all"
                                                        title="Delete Student">
                                                        <i class="ph-bold ph-trash text-lg"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-20 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <div
                                                    class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                                    <i class="ph ph-users-three text-4xl text-slate-300"></i>
                                                </div>
                                                <p class="text-xl font-black text-slate-800 tracking-tight">No students
                                                    found</p>
                                                <p class="text-slate-500 font-medium mt-1">Get started by registering a new
                                                    student.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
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
        document.getElementById('searchInput').addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#studentTable tbody tr.group\\/row');
            let visibleCount = 0;
            let tbody = document.querySelector('#studentTable tbody');
            let noResultRow = document.getElementById('noResultsRow');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                if (text.includes(filter)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            let countBadge = document.getElementById('studentCount');
            if (countBadge) countBadge.innerText = visibleCount;


            if (visibleCount === 0) {
                if (!noResultRow) {
                    let tr = document.createElement('tr');
                    tr.id = 'noResultsRow';
                    tr.innerHTML = '<td colspan="4" class="py-12 text-center text-slate-500 font-medium bg-slate-50/30">No students match your search</td>';
                    tbody.appendChild(tr);
                } else {
                    noResultRow.style.display = '';
                }
            } else {
                if (noResultRow) noResultRow.style.display = 'none';
            }
        });
    </script>
</body>

</html>