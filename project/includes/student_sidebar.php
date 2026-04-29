<?php
$current_page = basename($_SERVER['PHP_SELF']);

$sb_user_name = $user_name ?? $data['name'] ?? $_SESSION['name'] ?? 'User';
$sb_user_email = $user_email ?? $data['email'] ?? $_SESSION['email'] ?? '';
$sb_profile_pic = $profile_pic ?? $data['profile_pic'] ?? $profile_data['profile_pic'] ?? null;
?>
<aside class="w-72 glass-sidebar hidden md:flex flex-col relative z-20 no-print">
    <div class="pt-10"></div>

    <div class="px-6 pb-6 text-center border-b border-gray-50/50">
        <div
            class="w-20 h-20 mx-auto rounded-full p-1 bg-white shadow-xl border border-slate-100 mb-4 relative group/avatar">
            <?php if (!empty($sb_profile_pic) && file_exists(__DIR__ . "/../portals/student/" . $sb_profile_pic)): ?>
                <img src="<?php echo htmlspecialchars($sb_profile_pic) . '?v=' . time(); ?>"
                    class="w-full h-full rounded-full object-cover">
            <?php else: ?>
                <div
                    class="w-full h-full bg-gradient-to-br from-gd-green-500 to-gd-green-600 rounded-full flex items-center justify-center text-white font-black shadow-inner">
                    <span class="text-3xl italic">
                        <?php echo strtoupper(substr($sb_user_name, 0, 1)); ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
        <h3 class="font-black text-gray-900 text-sm truncate">
            <?php echo htmlspecialchars($sb_user_name); ?>
        </h3>
        <p class="text-[10px] font-bold text-slate-400 truncate mt-1">
            <?php echo htmlspecialchars($sb_user_email); ?>
        </p>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto custom-scrollbar">
        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-4">Navigation</p>

        <a href="student_dashboard.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'student_dashboard.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300">
            <i
                class="<?php echo ($current_page == 'student_dashboard.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-squares-four text-xl"></i>
            <span>Dashboard</span>
        </a>

        <a href="student_profile.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'student_profile.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'student_profile.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-user-circle text-xl group-hover:scale-110 transition-transform"></i>
            <span>My Profile</span>
        </a>

        <a href="internships.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'internships.php' || $current_page == 'apply_internship.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'internships.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-briefcase text-xl group-hover:scale-110 transition-transform"></i>
            <span>Browse Internships</span>
        </a>

        <a href="my_applications.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'my_applications.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'my_applications.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-paper-plane-tilt text-xl group-hover:scale-110 transition-transform"></i>
            <span>Applications</span>
        </a>

        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-8 mb-4">Resources</p>

        <a href="student_guide.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'student_guide.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'student_guide.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-book-open text-xl group-hover:scale-110 transition-transform"></i>
            <span>Student Guide</span>
        </a>
    </nav>

    <div class="p-6 space-y-3">
        <a href="../../index.php"
            class="flex items-center gap-3 px-5 py-3 text-slate-500 hover:bg-slate-50 hover:text-gd-green-600 rounded-xl transition-all font-bold group">
            <i class="ph ph-browser text-xl group-hover:rotate-12 transition-transform"></i>
            <span>Return to Website</span>
        </a>

        <?php
        $logout_path = file_exists('../../auth/logout.php') ? '../../auth/logout.php' : (file_exists('../auth/logout.php') ? '../auth/logout.php' : 'auth/logout.php');
        ?>
        <a href="<?php echo $logout_path; ?>"
            class="flex items-center gap-3 px-5 py-3 text-red-500 hover:bg-red-50 hover:text-red-600 rounded-xl transition-all duration-300 font-bold group">
            <i class="ph ph-sign-out text-xl group-hover:-translate-x-1 transition-transform"></i>
            <span>Sign Out</span>
        </a>
    </div>
</aside>