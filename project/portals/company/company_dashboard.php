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


$count_sql = "SELECT COUNT(*) as total FROM internships WHERE company_id = $company_id";
$count_result = $conn->query($count_sql);
$total_posts = $count_result->fetch_assoc()['total'];


$active_sql = "SELECT COUNT(*) as active FROM internships WHERE company_id = $company_id AND status = 'active'";
$active_result = $conn->query($active_sql);
$active_posts = $active_result->fetch_assoc()['active'];


$apps_sql = "SELECT COUNT(a.id) as total FROM applications a JOIN internships i ON a.internship_id = i.id WHERE i.company_id = $company_id";
$apps_result = $conn->query($apps_sql);
$total_applicants = $apps_result->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - InternSystem</title>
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

<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/company_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-7xl mx-auto">
                <header class="mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Organization Overview</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">Manage your recruitment pipeline and active
                        listings.</p>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <div
                        class="bg-white p-8 rounded-3xl shadow-sm ring-1 ring-slate-100 group hover:shadow-xl hover:shadow-blue-50 transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-3xl group-hover:bg-blue-600 group-hover:text-white transition-all shadow-inner">
                                <i class="ph-fill ph-briefcase"></i>
                            </div>
                            <span
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1 rounded-lg border border-slate-100">Total
                                Listings</span>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Opportunities
                                Posted</p>
                            <h3 class="text-4xl font-black text-slate-900 tracking-tight"><?php echo $total_posts; ?>
                            </h3>
                        </div>
                    </div>

                    <div
                        class="bg-white p-8 rounded-3xl shadow-sm ring-1 ring-slate-100 group hover:shadow-xl hover:shadow-gd-green-50 transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="w-14 h-14 bg-gd-green-50 text-gd-green-600 rounded-2xl flex items-center justify-center text-3xl group-hover:bg-gd-green-600 group-hover:text-white transition-all shadow-inner">
                                <i class="ph-fill ph-check-circle"></i>
                            </div>
                            <span
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1 rounded-lg border border-slate-100">Currently
                                Live</span>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Active Positions
                            </p>
                            <h3 class="text-4xl font-black text-slate-900 tracking-tight"><?php echo $active_posts; ?>
                            </h3>
                        </div>
                    </div>

                    <div
                        class="bg-white p-8 rounded-3xl shadow-sm ring-1 ring-slate-100 group hover:shadow-xl hover:shadow-purple-50 transition-all duration-300">
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-3xl group-hover:bg-purple-600 group-hover:text-white transition-all shadow-inner">
                                <i class="ph-fill ph-users-three"></i>
                            </div>
                            <span
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1 rounded-lg border border-slate-100">Potential
                                Talent</span>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Total Applicants
                            </p>
                            <h3 class="text-4xl font-black text-slate-900 tracking-tight">
                                <?php echo $total_applicants; ?>
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm ring-1 ring-slate-100 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center text-xl">
                                <i class="ph ph-briefcase"></i>
                            </div>
                            <h3 class="font-black text-xl text-slate-800 tracking-tight">Recent Postings</h3>
                        </div>
                        <a href="post_internship.php"
                            class="px-6 py-3 bg-gd-green-600 text-white rounded-xl text-sm font-black hover:bg-gd-green-700 hover:shadow-xl hover:shadow-gd-green-100 transition-all duration-300 flex items-center gap-2">
                            <i class="ph-bold ph-plus"></i> Post Opportunity
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    <th class="py-5 pl-8 pr-4">Role Designation</th>
                                    <th class="py-5 px-4 font-black">Contract</th>
                                    <th class="py-4 px-4 font-black">Engagement</th>
                                    <th class="py-5 px-4 font-black">Release Date</th>
                                    <th class="py-5 px-4 font-black text-center">Lifecycle</th>
                                    <th class="py-5 pl-4 pr-8 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php
                                $sql = "SELECT * FROM internships WHERE company_id = ? ORDER BY posted_date DESC LIMIT 10";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("i", $company_id);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $statusClass = $row['status'] == 'active'
                                            ? 'bg-gd-green-100 text-gd-green-700 border-green-200'
                                            : 'bg-gray-100 text-gray-600 border-gray-200';


                                        $date = date("M d, Y", strtotime($row['posted_date']));

                                        echo "<tr class='hover:bg-slate-50/80 transition-all group/row'>
                                            <td class='py-6 pl-8 pr-4 font-black text-slate-800 tracking-tight'>{$row['title']}</td>
                                            <td class='py-6 px-4 font-bold text-slate-500 text-xs uppercase tracking-tighter'>{$row['type']}</td>
                                            <td class='py-6 px-4 font-bold text-slate-400 text-xs'>{$row['duration']}</td>
                                            <td class='py-6 px-4 font-bold text-slate-400 text-xs'>{$date}</td>
                                            <td class='py-6 px-4 text-center'>
                                                <span class='inline-flex items-center px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest bg-white ring-1 ring-inset shadow-sm $statusClass'>" . $row['status'] . "</span>
                                            </td>
                                            <td class='py-6 pl-4 pr-8 text-right'>
                                                <button class='w-10 h-10 bg-slate-50 text-slate-400 rounded-xl hover:bg-white hover:text-blue-600 hover:shadow-md transition-all'><i class='ph-bold ph-pencil-simple text-lg'></i></button>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='px-6 py-12 text-center text-gray-500'>
                                        <div class='flex flex-col items-center justify-center'>
                                            <i class='ph ph-files text-4xl text-gray-300 mb-2'></i>
                                            <p>No internships posted yet.</p>
                                            <a href='post_internship.php' class='mt-2 text-gd-green-600 font-medium hover:underline'>Create your first post</a>
                                        </div>
                                    </td></tr>";
                                }
                                $stmt->close();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.querySelector('.fallback-img').onerror = function () {
            this.style.display = 'none';

            const fallback = document.createElement('div');
            fallback.className = 'text-center mb-2';
            fallback.innerHTML = '<i class="ph ph-buildings text-4xl text-green-600"></i><h1 class="font-bold text-gray-800 mt-1">InternSystem</h1>';
            this.parentElement.insertBefore(fallback, this.nextSibling);
        };
    </script>
</body>

</html>