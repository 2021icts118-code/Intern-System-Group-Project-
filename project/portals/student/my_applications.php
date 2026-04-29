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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - InternSystem</title>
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

<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/student_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-7xl mx-auto">
                <header class="mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Application Tracker</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">Monitor the status of your submitted internship
                        requests.</p>
                </header>

                <div class="bg-white rounded-3xl shadow-sm ring-1 ring-slate-100 overflow-hidden mb-12">
                    <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center text-xl">
                                <i class="ph ph-stack"></i>
                            </div>
                            <h3 class="font-black text-xl text-slate-800 tracking-tight">Active Inquiries</h3>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    <th class="py-5 pl-8 pr-4">Organization</th>
                                    <th class="py-5 px-4 font-black">Position</th>
                                    <th class="py-5 px-4 font-black">Submission Date</th>
                                    <th class="py-5 pl-4 pr-8 text-center font-black">Current Lifecycle</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php
                                $stmt = $conn->prepare("SELECT a.*, i.title, u.name as company_name 
                                                      FROM applications a 
                                                      JOIN internships i ON a.internship_id = i.id 
                                                      JOIN users u ON i.company_id = u.id 
                                                      WHERE a.student_id = ? 
                                                      ORDER BY a.applied_date DESC");
                                $stmt->bind_param("i", $student_id);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $status = strtolower($row['status']);
                                        $badgeClass = 'bg-slate-100 text-slate-600';
                                        $icon = 'ph-minus';

                                        if ($status == 'accepted') {
                                            $badgeClass = 'bg-emerald-100 text-emerald-700 border border-emerald-200';
                                            $icon = 'ph-check-circle';
                                        } elseif ($status == 'rejected') {
                                            $badgeClass = 'bg-red-50 text-red-600 border border-red-100';
                                            $icon = 'ph-x-circle';
                                        } elseif ($status == 'pending') {
                                            $badgeClass = 'bg-amber-50 text-amber-600 border border-amber-100';
                                            $icon = 'ph-clock';
                                        }

                                        $date = date("M d, Y", strtotime($row['applied_date']));
                                        $companyInitial = strtoupper(substr($row['company_name'] ?? 'C', 0, 1));

                                        echo "<tr class='hover:bg-slate-50/80 transition-all group/row'>
                                                <td class='px-8 py-6'>
                                                    <div class='flex items-center gap-4'>
                                                        <div class='w-12 h-12 rounded-xl bg-slate-100 text-slate-400 group-hover/row:bg-gd-green-600 group-hover/row:text-white flex items-center justify-center font-black text-lg transition-all'>
                                                            $companyInitial
                                                        </div>
                                                        <div class='font-black text-slate-800 tracking-tight text-base'>" . htmlspecialchars($row['company_name']) . "</div>
                                                    </div>
                                                </td>
                                                <td class='px-4 py-6 font-bold text-slate-600'>" . htmlspecialchars($row['title']) . "</td>
                                                <td class='px-4 py-6 font-bold text-slate-400 uppercase text-[10px] tracking-tighter'>{$date}</td>
                                                <td class='px-8 py-6 text-center'>
                                                    <span class='inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest bg-white ring-1 ring-inset shadow-sm $badgeClass'>
                                                        <i class='ph-fill $icon text-sm'></i>
                                                        " . $row['status'] . "
                                                    </span>
                                                </td>
                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='px-6 py-20 text-center text-slate-400 flex flex-col items-center justify-center'>
                                            <div class='w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3'>
                                                <i class='ph ph-files text-3xl opacity-50'></i>
                                            </div>
                                            <p class='text-lg font-medium text-slate-600'>No applications yet.</p>
                                            <p class='text-sm mt-1'>Start by browsing available internships!</p>
                                            <a href='internships.php' class='mt-4 text-green-600 font-bold hover:underline'>Browse Internships &rarr;</a>
                                        </td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-4">&copy; 2026 INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>