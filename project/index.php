<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Internship Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="assets/css/glass_theme.css">
    <style>

    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <nav class="glass-nav fixed w-full top-0 z-50 border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">

                <div class="flex items-center gap-3">
                    <img src="assets/images/logo.png" alt="InternSystem Logo" class="h-12 w-auto object-contain">


                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="text-gd-green-600 font-bold transition">Home</a>
                    <a href="about.php" class="text-gray-600 hover:text-gd-green-600 font-medium transition">About</a>
                    <a href="#footer" class="text-gray-600 hover:text-gd-green-600 font-medium transition">Contact</a>

                    <div class="flex items-center gap-3 ml-4">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php
                            $dashboard_link = "portals/student/student_dashboard.php";
                            if ($_SESSION['role'] === 'company')
                                $dashboard_link = "portals/company/company_dashboard.php";
                            if ($_SESSION['role'] === 'admin')
                                $dashboard_link = "portals/admin/admin_dashboard.php";
                            ?>
                            <a href="<?php echo $dashboard_link; ?>"
                                class="px-6 py-2.5 bg-gd-green-600 text-white rounded-full font-bold hover:bg-gd-green-700 shadow-lg hover:shadow-green-500/30 transition transform hover:-translate-y-0.5 text-sm flex items-center gap-2">
                                <i class="ph ph-squares-four"></i> Go to Dashboard
                            </a>
                        <?php else: ?>
                            <a href="auth/login.php"
                                class="px-5 py-2.5 text-gd-green-600 font-bold hover:bg-gd-green-50 rounded-full transition text-sm">Log
                                In</a>
                            <a href="auth/register.php"
                                class="px-5 py-2.5 bg-gd-green-600 text-white rounded-full font-bold hover:bg-gd-green-700 shadow-lg hover:shadow-green-500/30 transition transform hover:-translate-y-0.5 text-sm">Register
                                Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="pt-32 pb-20 hero-gradient overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-left z-10">
                    <div
                        class="inline-flex items-center px-3 py-1 rounded-full bg-gd-green-100 text-gd-green-700 text-xs font-bold mb-6">
                        <span class="flex h-2 w-2 bg-gd-green-600 rounded-full mr-2"></span> New Academic Year 2026
                    </div>
                    <h1 class="text-4xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                        Streamline Your <br>
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-green-800">Internship
                            Journey</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Connecting the brightest students with industry leaders. Manage
                        applications, digital logbooks, and evaluations seamlessly in one platform.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="<?php echo $dashboard_link; ?>"
                                class="px-8 py-4 bg-gd-green-600 text-white rounded-xl font-bold hover:bg-gd-green-700 shadow-xl shadow-green-200 transition transform hover:-translate-y-1 text-center flex items-center justify-center gap-2">
                                <i class="ph ph-squares-four"></i> My Dashboard
                            </a>
                        <?php else: ?>
                            <a href="auth/register.php"
                                class="px-8 py-4 bg-gd-green-600 text-white rounded-xl font-bold hover:bg-gd-green-700 shadow-xl shadow-green-200 transition transform hover:-translate-y-1 text-center">
                                Get Started
                            </a>
                        <?php endif; ?>
                        <a href="#features"
                            class="px-8 py-4 bg-white text-gray-700 border border-gray-200 rounded-xl font-bold hover:bg-gray-50 hover:border-gray-300 transition text-center flex items-center justify-center gap-2">
                            <i class="ph ph-info"></i> Learn More
                        </a>
                    </div>
                </div>
                <div class="relative lg:block">
                    <div
                        class="absolute top-0 -right-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob">
                    </div>
                    <div
                        class="absolute -bottom-8 -left-4 w-72 h-72 bg-gd-green-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000">
                    </div>
                    <img src="uploads/hero_students.png" alt="Students working"
                        class="relative rounded-2xl shadow-2xl border-4 border-white transform rotate-2 hover:rotate-0 transition duration-500 object-cover h-[500px] w-full">
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-gd-green-600 font-bold tracking-wide uppercase text-sm mb-2">Our Features</h2>
                <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">Everything you need to manage internships
                </h3>
                <p class="mt-4 text-gray-500 max-w-2xl mx-auto">A centralized platform designed to bridge the gap
                    between students, companies, and the university administration.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div
                    class="group bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-green-100 transition duration-300 hover:-translate-y-2">
                    <div
                        class="w-14 h-14 bg-gd-green-50 text-gd-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-gd-green-600 group-hover:text-white transition duration-300">
                        <i class="ph ph-student text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">For Students</h3>
                    <p class="text-gray-600 leading-relaxed">Create your profile, apply for top internships, maintain
                        digital logbooks, and track your evaluation progress in real-time.</p>
                </div>
                <div
                    class="group bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-green-100 transition duration-300 hover:-translate-y-2">
                    <div
                        class="w-14 h-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-600 group-hover:text-white transition duration-300">
                        <i class="ph ph-buildings text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">For Companies</h3>
                    <p class="text-gray-600 leading-relaxed">Post internship vacancies, review student applications,
                        approve logbooks, and submit final performance evaluations.</p>
                </div>
                <div
                    class="group bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-purple-100 transition duration-300 hover:-translate-y-2">
                    <div
                        class="w-14 h-14 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-purple-600 group-hover:text-white transition duration-300">
                        <i class="ph ph-bank text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">For University</h3>
                    <p class="text-gray-600 leading-relaxed">Monitor student placement status, generate detailed
                        reports, and streamline the entire internship management process.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>

</html>