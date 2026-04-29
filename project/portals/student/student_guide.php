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
    <title>Student Guide - InternSystem</title>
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

<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/student_sidebar.php'; ?>

        <main class="flex-1 flex flex-col h-screen overflow-hidden relative">

            <header class="glass-nav shadow-sm h-20 flex items-center justify-between px-10 z-10">
                <h2 class="text-2xl font-bold text-slate-800">Help & Guidelines</h2>
            </header>

            <div class="flex-1 overflow-y-auto p-8 lg:p-10">
                <div class="max-w-4xl mx-auto space-y-10">


                    <section id="apply" class="scroll-mt-24">
                        <div class="glass-panel p-8 rounded-2xl shadow-sm border border-slate-200">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="bg-gd-green-100 p-3 rounded-xl text-gd-green-600">
                                    <i class="ph-fill ph-question text-3xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-slate-800">How to Apply for Internships</h2>
                            </div>

                            <div class="space-y-4 text-slate-600 leading-relaxed">
                                <p>Following these steps will ensure your application is processed efficiently:</p>
                                <ol class="list-decimal pl-5 space-y-3 marker:text-gd-green-600 marker:font-bold">
                                    <li><strong>Complete Your Profile:</strong> Before applying, ensure your <a
                                            href="student_profile.php"
                                            class="text-gd-green-600 font-bold hover:underline">Profile</a> is 100%
                                        complete with your updated CV.</li>
                                    <li><strong>Browse Opportunities:</strong> Go to the <a href="internships.php"
                                            class="text-gd-green-600 font-bold hover:underline">Browse Internships</a>
                                        page to see available listings from companies.</li>
                                    <li><strong>Select an Internship:</strong> Click on an internship card to view
                                        detailed requirements and job descriptions.</li>
                                    <li><strong>Submit Application:</strong> Click the "Apply Now" button. Your profile
                                        and CV will be automatically shared with the company.</li>
                                    <li><strong>Track Status:</strong> Monitor the status of your applications in the <a
                                            href="my_applications.php"
                                            class="text-gd-green-600 font-bold hover:underline">My Applications</a>
                                        section.</li>
                                </ol>
                            </div>
                        </div>
                    </section>


                    <section id="cv" class="scroll-mt-24">
                        <div class="glass-panel p-8 rounded-2xl shadow-sm border border-slate-200">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="bg-blue-50 p-3 rounded-xl text-blue-600">
                                    <i class="ph-fill ph-file-text text-3xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-slate-800">CV / Resume Guidelines</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-4 text-slate-600 leading-relaxed">
                                    <h3 class="font-bold text-lg text-slate-700">Recommended Format</h3>
                                    <ul class="list-disc pl-5 space-y-2 marker:text-blue-500">
                                        <li><strong>File Type:</strong> PDF is highly recommended to preserve
                                            formatting. DOCX is also accepted.</li>
                                        <li><strong>Length:</strong> Keep it to 1-2 pages maximum.</li>
                                        <li><strong>Filename:</strong> Use a professional naming convention, e.g.,
                                            <code>Firstname_Lastname_CV.pdf</code>.
                                        </li>
                                        <li><strong>Photo:</strong> A professional headshot is optional but recommended.
                                        </li>
                                    </ul>
                                </div>

                                <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                                    <h3 class="font-bold text-lg text-slate-700 mb-3">Key Sections to Include</h3>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3">
                                            <i class="ph-fill ph-check-circle text-green-500"></i>
                                            <span class="text-sm">Contact Information</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <i class="ph-fill ph-check-circle text-green-500"></i>
                                            <span class="text-sm">Education & GPA</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <i class="ph-fill ph-check-circle text-green-500"></i>
                                            <span class="text-sm">Technical Skills & Tools</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <i class="ph-fill ph-check-circle text-green-500"></i>
                                            <span class="text-sm">Projects & Portfolio Links</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026 INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>