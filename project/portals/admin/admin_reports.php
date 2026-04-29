<?php
session_start();
include '../../includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

$admin_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Reports - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .minimal-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
        }

        .minimal-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.05);
            background: rgba(255, 255, 255, 0.85);
        }

        @media print {

            aside,
            header,
            .no-print {
                display: none !important;
            }

            main {
                padding: 0 !important;
            }

            .minimal-card {
                border: 1px solid #e2e8f0;
                background: #fff !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body class="text-gray-800">

    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto">
            <?php
            $page_title = "System Data & Reports";
            $page_subtitle = "Downloadable Database Inventories";
            include '../../includes/admin_header.php';
            ?>

            <div class="p-8 max-w-7xl mx-auto">
                <div class="mb-12">
                    <div class="flex flex-col md:flex-row justify-between items-start mb-10 gap-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Database Inventory</h3>
                            <p class="text-gray-500 text-sm mt-1">Select a table to generate and download a
                                comprehensive PDF report.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php
                        $inventory_tables = [
                            ['name' => 'Users', 'table' => 'users', 'icon' => 'ph-thin ph-users-three', 'desc' => 'All registered accounts and authentication data'],
                            ['name' => 'Students', 'table' => 'students', 'icon' => 'ph-thin ph-student', 'desc' => 'Academic profiles, GPA, and skill records'],
                            ['name' => 'Companies', 'table' => 'companies', 'icon' => 'ph-thin ph-buildings', 'desc' => 'Partner organizations and industry profiles'],
                            ['name' => 'Internships', 'table' => 'internships', 'icon' => 'ph-thin ph-briefcase', 'desc' => 'Available opportunities and job postings'],
                            ['name' => 'Applications', 'table' => 'applications', 'icon' => 'ph-thin ph-file-text', 'desc' => 'Complete history of student submissions']
                        ];

                        foreach ($inventory_tables as $inv): ?>
                            <div class="minimal-card rounded-2xl p-6 flex flex-col justify-between h-full group">
                                <div>
                                    <div
                                        class="w-12 h-12 bg-indigo-50 flex items-center justify-center rounded-xl border border-indigo-100 mb-6 group-hover:scale-110 transition-transform duration-300">
                                        <i class="<?php echo $inv['icon']; ?> text-2xl text-indigo-600"></i>
                                    </div>
                                    <h4 class="text-gray-900 font-bold text-lg mb-2"><?php echo $inv['name']; ?></h4>
                                    <p class="text-xs text-gray-500 leading-relaxed mb-8"><?php echo $inv['desc']; ?></p>
                                </div>

                                <a href="export_table.php?table=<?php echo $inv['table']; ?>"
                                    class="no-print flex items-center justify-center gap-2 w-full py-3 bg-white border border-gray-200 text-gray-700 rounded-xl hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all duration-300 font-semibold text-sm">
                                    <i class="ph-thin ph-download-simple text-lg"></i>
                                    <span>Export to PDF</span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="glass-panel p-8 border-none shadow-sm rounded-2xl bg-indigo-50/30">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-indigo-100 flex items-center justify-center rounded-full shrink-0">
                            <i class="ph-thin ph-info text-xl text-indigo-600"></i>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-gray-900 mb-1">Audit Record Notice</h5>
                            <p class="text-xs text-gray-500 leading-relaxed">
                                These reports contain raw system data. For security and privacy compliance, ensure that
                                downloaded PDFs are handled according to the institution's data protection policies.
                                Reports are generated in real-time from the active production database.
                            </p>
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