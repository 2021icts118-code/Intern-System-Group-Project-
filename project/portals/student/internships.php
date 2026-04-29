<?php
session_start();
include '../../includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'] ?? 0;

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
    <title>Find Internships - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            <div class="max-w-7xl mx-auto">
                <header class="mb-10">
                    <h2 class="text-3xl font-bold text-slate-800">Browse Internships</h2>
                    <p class="text-slate-500 font-medium">Discover your next career milestone</p>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $sql = "SELECT i.*, u.name as company_name, u.id as company_user_id, c.logo 
                            FROM internships i 
                            JOIN users u ON i.company_id = u.id 
                            LEFT JOIN companies c ON u.id = c.user_id
                            WHERE i.status = 'active' 
                            ORDER BY i.posted_date DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $hasLogo = !empty($row['logo']) && file_exists(__DIR__ . "/" . $row['logo']);
                            $initial = strtoupper(substr($row['company_name'] ?? 'C', 0, 1));
                            $postedDate = date("M d, Y", strtotime($row['posted_date']));

                            echo "
                            <div class='glass-panel p-7 rounded-2xl shadow-sm border border-slate-200 hover:shadow-lg hover:border-green-200 transition duration-300 flex flex-col h-full group'>
                                <div class='flex items-start justify-between mb-5'>
                                    <div class='w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600 font-bold text-2xl shadow-inner group-hover:bg-gd-green-50 group-hover:text-gd-green-600 transition overflow-hidden'>";
                            if ($hasLogo) {
                                echo "<img src='{$row['logo']}' class='w-full h-full object-cover'>";
                            } else {
                                echo "$initial";
                            }
                            echo "</div>
                                    <span class='text-xs font-medium text-slate-400 bg-slate-50 px-2 py-1 rounded border border-slate-100'>
                                        $postedDate
                                    </span>
                                </div>
                                
                                <h3 class='font-bold text-xl text-slate-800 mb-1 leading-tight group-hover:text-gd-green-700 transition'>{$row['title']}</h3>
                                <a href='view_company_profile.php?company_id={$row['company_user_id']}' class='text-sm text-slate-500 font-medium mb-5 hover:text-green-600 hover:underline transition-all inline-block w-fit'>{$row['company_name']}</a>
                                
                                <div class='space-y-3 mb-6'>
                                    <div class='flex items-center gap-3 text-sm text-slate-600'>
                                        <div class='w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400'>
                                            <i class='ph-fill ph-map-pin'></i>
                                        </div>
                                        <span>" . htmlspecialchars($row['type'] ?? 'N/A') . "</span>
                                    </div>
                                    <div class='flex items-center gap-3 text-sm text-slate-600'>
                                        <div class='w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400'>
                                            <i class='ph-fill ph-clock'></i>
                                        </div>
                                        <span>" . htmlspecialchars($row['duration'] ?? 'N/A') . "</span>
                                    </div>
                                </div>

                                <div class='mt-auto pt-6 border-t border-slate-100'>
                                    <a href='apply_internship.php?id={$row['id']}' class='w-full py-3 bg-white border-2 border-green-600 text-green-600 rounded-xl font-bold hover:bg-green-600 hover:text-white transition duration-300 flex justify-center items-center gap-2 group-hover:shadow-md'>
                                        Apply Now <i class='ph-bold ph-arrow-right'></i>
                                    </a>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "
                        <div class='col-span-full flex flex-col items-center justify-center py-20 text-center'>
                            <div class='w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-4'>
                                <i class='ph-fill ph-magnifying-glass text-4xl text-slate-400'></i>
                            </div>
                            <h3 class='text-xl font-bold text-slate-700'>No Internships Found</h3>
                            <p class='text-slate-500 mt-2'>There are currently no active listings available.</p>
                        </div>";
                    }
                    ?>
                </div>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026 INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>