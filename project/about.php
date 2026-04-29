<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Internship Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="assets/css/glass_theme.css">
</head>

<body class="bg-gray-50 text-gray-800">

    <nav class="glass-nav fixed w-full top-0 z-50 border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <img src="assets/images/logo.png" alt="InternSystem Logo" class="h-12 w-auto object-contain">

                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-600 hover:text-gd-green-600 font-medium transition">Home</a>
                    <a href="about.php" class="text-gd-green-600 font-bold transition">About</a>
                    <a href="index.php#footer"
                        class="text-gray-600 hover:text-gd-green-600 font-medium transition">Contact</a>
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
                                class="px-5 py-2.5 text-gd-green-600 font-bold hover:bg-green-50 rounded-full transition text-sm">Log
                                In</a>
                            <a href="auth/register.php"
                                class="px-5 py-2.5 glass-btn-primary text-white rounded-full font-bold hover:bg-green-700 shadow-lg transition text-sm">Register
                                Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="pt-36 pb-20 bg-white blob-bg overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="z-10">
                    <div
                        class="inline-block px-4 py-1.5 rounded-full bg-green-50 text-gd-green-600 text-sm font-bold mb-6 border border-green-100">
                        🚀 Empowering the Future Workforce
                    </div>
                    <h1 class="text-4xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                        Digitizing the <br>
                        <span class="text-gd-green-600">Internship Experience</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Introducing a state-of-the-art platform to bridge the gap between
                        academic learning and professional industry experience. No more paperwork—just seamless
                        connections.
                    </p>
                    <div class="flex gap-4">
                        <a href="#story"
                            class="px-6 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition">Our
                            Story</a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="<?php echo $dashboard_link; ?>"
                                class="px-6 py-3 bg-white text-gd-green-600 border border-green-200 rounded-lg font-semibold hover:border-green-600 transition">Dashboard</a>
                        <?php else: ?>
                            <a href="auth/register.php"
                                class="px-6 py-3 bg-white text-gd-green-600 border border-green-200 rounded-lg font-semibold hover:border-green-600 transition">Join
                                Us</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="relative">
                    <div
                        class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
                    </div>
                    <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80"
                        alt="Team meeting"
                        class="relative rounded-2xl shadow-2xl border-4 border-white transform hover:rotate-1 transition duration-500">
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gd-green-600 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
                <div>
                    <h3 class="text-4xl font-bold">500+</h3>
                    <p class="text-blue-100 text-sm uppercase tracking-wide mt-1">Students</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold">50+</h3>
                    <p class="text-green-100 text-sm uppercase tracking-wide mt-1">Companies</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold">100%</h3>
                    <p class="text-blue-100 text-sm uppercase tracking-wide mt-1">Paperless</p>
                </div>
                <div>
                    <h3 class="text-4xl font-bold">24/7</h3>
                    <p class="text-blue-100 text-sm uppercase tracking-wide mt-1">Access</p>
                </div>
            </div>
        </div>
    </section>

    <section id="story" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Why we built InternSystem?</h2>
                <p class="text-gray-500 mt-4 text-lg">Managing internships manually was a headache for everyone. We
                    decided to change that.</p>
            </div>

            <div
                class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100">
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div
                            class="flex-shrink-0 w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-500">
                            <i class="ph ph-x-circle text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">The Old Way (Manual)</h4>
                            <p class="text-gray-600 mt-2">Students carried physical logbooks, chased supervisors for
                                signatures, and submitted hard copies. Lecturers had no real-time visibility into
                                student progress.</p>
                        </div>
                    </div>
                    <div class="h-px bg-gray-100 w-full"></div>
                    <div class="flex gap-4">
                        <div
                            class="flex-shrink-0 w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                            <i class="ph ph-check-circle text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">The New Way (Digital)</h4>
                            <p class="text-gray-600 mt-2">A centralized dashboard where Students update daily journals,
                                Companies approve them with a click, and the University monitors everything in
                                real-time. Secure, fast, and eco-friendly.</p>
                        </div>
                    </div>
                </div>
                <div class="relative h-full min-h-[300px] rounded-2xl overflow-hidden shadow-lg group">
                    <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80"
                        alt="Working on laptop"
                        class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-8">
                        <p class="text-white font-medium">"Transforming how the University connects with the Industry."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">How the System Works</h2>
                <p class="text-gray-500 mt-4">A complete lifecycle management from registration to grading.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div
                    class="group relative bg-gray-50 p-6 rounded-2xl hover:bg-blue-50 transition duration-300 border border-gray-100 hover:border-blue-100">
                    <div
                        class="absolute -top-6 left-6 w-12 h-12 bg-white border-2 border-blue-600 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg shadow-sm">
                        1</div>
                    <div class="mt-6">
                        <i class="ph ph-user-plus text-4xl text-gray-400 group-hover:text-blue-600 mb-4 transition"></i>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Register & Apply</h3>
                        <p class="text-sm text-gray-600">Students create profiles and upload CVs. Companies post
                            vacancies. Students apply directly through the portal.</p>
                    </div>
                </div>
                <div
                    class="group relative bg-gray-50 p-6 rounded-2xl hover:bg-indigo-50 transition duration-300 border border-gray-100 hover:border-indigo-100">
                    <div
                        class="absolute -top-6 left-6 w-12 h-12 bg-white border-2 border-indigo-600 text-indigo-600 rounded-full flex items-center justify-center font-bold text-lg shadow-sm">
                        2</div>
                    <div class="mt-6">
                        <i
                            class="ph ph-users-three text-4xl text-gray-400 group-hover:text-indigo-600 mb-4 transition"></i>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Interview & Select</h3>
                        <p class="text-sm text-gray-600">Companies review applications, schedule interviews, and select
                            the best candidates for the placements.</p>
                    </div>
                </div>
                <div
                    class="group relative bg-gray-50 p-6 rounded-2xl hover:bg-purple-50 transition duration-300 border border-gray-100 hover:border-purple-100">
                    <div
                        class="absolute -top-6 left-6 w-12 h-12 bg-white border-2 border-purple-600 text-purple-600 rounded-full flex items-center justify-center font-bold text-lg shadow-sm">
                        3</div>
                    <div class="mt-6">
                        <i
                            class="ph ph-notebook text-4xl text-gray-400 group-hover:text-purple-600 mb-4 transition"></i>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Digital Logbooks</h3>
                        <p class="text-sm text-gray-600">During training, students fill daily diaries online.
                            Supervisors review and approve them weekly—no paper needed.</p>
                    </div>
                </div>
                <div
                    class="group relative bg-gray-50 p-6 rounded-2xl hover:bg-green-50 transition duration-300 border border-gray-100 hover:border-green-100">
                    <div
                        class="absolute -top-6 left-6 w-12 h-12 bg-white border-2 border-green-600 text-green-600 rounded-full flex items-center justify-center font-bold text-lg shadow-sm">
                        4</div>
                    <div class="mt-6">
                        <i class="ph ph-exam text-4xl text-gray-400 group-hover:text-green-600 mb-4 transition"></i>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Final Evaluation</h3>
                        <p class="text-sm text-gray-600">At the end, the system generates performance reports, and
                            lecturers grade the internship based on the digital data.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>

</html>