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


if (isset($_GET['action']) && isset($_GET['id'])) {
    $status = $_GET['action'];
    $app_id = intval($_GET['id']);



    $check_sql = "SELECT a.id FROM applications a 
                  JOIN internships i ON a.internship_id = i.id 
                  WHERE a.id = ? AND i.company_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $app_id, $company_id);
    $check_stmt->execute();

    if ($check_stmt->get_result()->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE applications SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $app_id);
        $stmt->execute();
        $stmt->close();
    }
    $check_stmt->close();


    header("Location: company_applicants.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Applicants - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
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
        <?php include '../../includes/company_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-7xl mx-auto">
                <header class="mb-8">
                    <div class="flex items-center gap-4 mb-2">
                        <div
                            class="w-12 h-12 bg-gd-green-100 text-gd-green-600 rounded-xl flex items-center justify-center text-2xl shadow-sm ring-1 ring-gd-green-50">
                            <i class="ph-bold ph-users-three"></i>
                        </div>
                        <h2 class="text-4xl font-black text-slate-900 tracking-tight">Applicant Portal</h2>
                    </div>
                    <p class="text-slate-500 font-medium text-lg mt-1">Review and manage student applications for your
                        listings.</p>
                </header>

                <form method="GET" class="mb-8 flex flex-col md:flex-row gap-4">
                    <div class="relative flex-1">
                        <i
                            class="ph ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg"></i>
                        <input type="text" name="search" placeholder="Search applicants or roles..."
                            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                            class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-gd-green-500 focus:border-transparent outline-none transition-all shadow-sm font-medium">
                    </div>
                    <div class="relative w-full md:w-56">
                        <select name="status_filter" onchange="this.form.submit()"
                            class="w-full pl-4 pr-10 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-gd-green-500 focus:border-transparent outline-none transition-all shadow-sm font-bold text-slate-600 appearance-none cursor-pointer">
                            <option value="">All Statuses</option>
                            <option value="pending" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="accepted" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'accepted') ? 'selected' : ''; ?>>Accepted</option>
                            <option value="rejected" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                        <i
                            class="ph-bold ph-caret-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                    </div>
                </form>

                <div class="bg-white rounded-3xl shadow-sm ring-1 ring-slate-100 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center text-xl">
                                <i class="ph ph-list-dashes"></i>
                            </div>
                            <h3 class="font-black text-xl text-slate-800 tracking-tight">Talent Pipeline</h3>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    <th class="py-5 pl-8 pr-4">Candidate Information</th>
                                    <th class="py-5 px-4 font-black">Applied Role</th>
                                    <th class="py-5 px-4 font-black">Academic Std (GPA)</th>
                                    <th class="py-5 px-4 font-black text-center">Protocol Status</th>
                                    <th class="py-5 pl-4 pr-8 text-right font-black">Decision / Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php
                                $search = $_GET['search'] ?? '';
                                $status_filter = $_GET['status_filter'] ?? '';

                                $sql = "SELECT a.id as app_id, u.id as student_id, u.name, i.title, s.gpa, a.status 
                                        FROM applications a 
                                        JOIN users u ON a.student_id = u.id 
                                        JOIN internships i ON a.internship_id = i.id 
                                        JOIN students s ON u.id = s.user_id
                                        WHERE i.company_id = ?";

                                if (!empty($search)) {
                                    $sql .= " AND (u.name LIKE ? OR i.title LIKE ?)";
                                }

                                if (!empty($status_filter)) {
                                    $sql .= " AND a.status = ?";
                                }

                                $sql .= " ORDER BY a.id DESC";

                                $stmt = $conn->prepare($sql);

                                if (!empty($search) && !empty($status_filter)) {
                                    $search_term = "%$search%";
                                    $stmt->bind_param("isss", $company_id, $search_term, $search_term, $status_filter);
                                } elseif (!empty($search)) {
                                    $search_term = "%$search%";
                                    $stmt->bind_param("iss", $company_id, $search_term, $search_term);
                                } elseif (!empty($status_filter)) {
                                    $stmt->bind_param("is", $company_id, $status_filter);
                                } else {
                                    $stmt->bind_param("i", $company_id);
                                }

                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $statusClass = 'bg-gray-100 text-gray-600';
                                        if ($row['status'] == 'accepted')
                                            $statusClass = 'bg-emerald-100 text-emerald-700 border border-emerald-200';
                                        if ($row['status'] == 'rejected')
                                            $statusClass = 'bg-rose-50 text-rose-600 border border-rose-100';
                                        if ($row['status'] == 'pending')
                                            $statusClass = 'bg-amber-50 text-amber-600 border border-amber-100';

                                        echo "<tr class='hover:bg-slate-50/80 transition-all group/row'>
                                                <td class='py-6 pl-8 pr-4'>
                                                    <div class='flex items-center gap-4'>
                                                        <div class='w-12 h-12 rounded-xl bg-slate-100 text-slate-400 group-hover/row:bg-gd-green-600 group-hover/row:text-white flex items-center justify-center font-black text-lg transition-all'>
                                                            " . strtoupper(substr($row['name'], 0, 1)) . "
                                                        </div>
                                                        <div class='font-black text-slate-800 tracking-tight text-base'>{$row['name']}</div>
                                                    </div>
                                                </td>
                                                <td class='px-4 py-6 font-bold text-slate-600'>{$row['title']}</td>
                                                <td class='px-4 py-6 font-black text-gd-green-600 text-xs tracking-widest'>{$row['gpa']}</td>
                                                <td class='px-4 py-6 text-center'>
                                                    <span class='inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest bg-white ring-1 ring-inset shadow-sm $statusClass'>
                                                        {$row['status']}
                                                    </span>
                                                </td>
                                                <td class='py-6 pl-4 pr-8 text-right'>
                                                    <div class='flex items-center justify-end gap-3'>
                                                        <a href='company_applicants.php?action=accepted&id={$row['app_id']}' 
                                                           class='w-10 h-10 flex items-center justify-center bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white hover:shadow-lg hover:shadow-emerald-100 rounded-xl transition-all' title='Accept'>
                                                            <i class='ph-bold ph-check text-lg'></i>
                                                        </a>
                                                        <a href='company_applicants.php?action=rejected&id={$row['app_id']}' 
                                                           class='w-10 h-10 flex items-center justify-center bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white hover:shadow-lg hover:shadow-rose-100 rounded-xl transition-all' title='Reject'>
                                                            <i class='ph-bold ph-x text-lg'></i>
                                                        </a>
                                                        <a href='view_student_profile.php?student_id={$row['student_id']}' class='w-10 h-10 flex items-center justify-center bg-slate-50 text-slate-400 hover:bg-slate-900 hover:text-white hover:shadow-lg rounded-xl transition-all' title='View Profile'>
                                                            <i class='ph-bold ph-user-circle text-lg'></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>";
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="5" class="py-20 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <div
                                                    class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                                    <i class="ph ph-users-three text-4xl text-slate-300"></i>
                                                </div>
                                                <p class="text-xl font-black text-slate-800 tracking-tight">No Active
                                                    Inquiries</p>
                                                <p class="text-slate-500 font-medium mt-1">Students will appear here once
                                                    they start applying.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>