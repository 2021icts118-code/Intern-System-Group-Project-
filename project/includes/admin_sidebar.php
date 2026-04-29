<?php
$current_page = basename($_SERVER['PHP_SELF']);

if (isset($_SESSION['user_id'])) {
    $sidebar_stmt = $conn->prepare("SELECT name, profile_pic FROM users WHERE id = ?");
    $sidebar_stmt->bind_param("i", $_SESSION['user_id']);
    $sidebar_stmt->execute();
    $sidebar_result = $sidebar_stmt->get_result();
    if ($admin_data = $sidebar_result->fetch_assoc()) {
        $_SESSION['name'] = $admin_data['name'];
        $admin_pic = $admin_data['profile_pic'];
    }
    $sidebar_stmt->close();
}
?>
<aside class="w-72 glass-sidebar hidden md:flex flex-col relative z-20 no-print">
    <div class="pt-10"></div>

    <div class="px-6 pb-6 text-center border-b border-gray-50/50">
        <?php
        $display_pic = isset($admin_pic) ? $admin_pic : null;
        $use_pic = false;

        if ($display_pic) {
            $check_path = str_replace("portals/admin/", "", $display_pic);
            if (file_exists($check_path) || file_exists(__DIR__ . "/../portals/admin/" . $check_path)) {
                $use_pic = true;
                $final_img_src = $check_path;
            }
        }
        ?>

        <?php if ($use_pic): ?>
            <div class="w-20 h-20 mx-auto rounded-full p-1 bg-white shadow-xl mb-4 border-2 border-slate-100">
                <img src="<?php echo htmlspecialchars($final_img_src); ?>" alt="Admin"
                    class="w-full h-full rounded-full object-cover">
            </div>
        <?php else: ?>
            <div
                class="w-20 h-20 mx-auto rounded-full bg-gray-900 flex items-center justify-center text-white font-black italic shadow-xl mb-4 transform hover:rotate-3 transition-transform duration-300 border-4 border-white">
                <span class="text-3xl"><?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?></span>
            </div>
        <?php endif; ?>

        <h3 class="font-black text-gray-900 text-sm truncate"><?php echo htmlspecialchars($_SESSION['name']); ?></h3>
        <p class="text-[10px] font-bold text-gd-green-600 uppercase tracking-widest mt-1">System Administrator</p>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto custom-scrollbar">
        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-4">Core Management</p>

        <a href="admin_dashboard.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'admin_dashboard.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300">
            <i
                class="<?php echo ($current_page == 'admin_dashboard.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-squares-four text-xl"></i>
            <span>Dashboard</span>
        </a>

        <a href="manage_students.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'manage_students.php' || $current_page == 'add_student.php' || $current_page == 'edit_student.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'manage_students.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-student text-xl group-hover:scale-110 transition-transform"></i>
            <span>Students</span>
        </a>

        <a href="manage_companies.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'manage_companies.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'manage_companies.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-buildings text-xl group-hover:scale-110 transition-transform"></i>
            <span>Partners</span>
        </a>

        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-8 mb-4">Operations</p>

        <a href="admin_profile.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'admin_profile.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'admin_profile.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-user-circle text-xl group-hover:scale-110 transition-transform"></i>
            <span>My Profile</span>
        </a>

        <a href="admin_reports.php"
            class="flex items-center gap-3 px-5 py-3.5 <?php echo ($current_page == 'admin_reports.php') ? 'bg-gd-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-500 hover:bg-gd-green-50 hover:text-gd-green-600'; ?> rounded-xl font-bold transition-all duration-300 group">
            <i
                class="<?php echo ($current_page == 'admin_reports.php') ? 'ph-bold' : 'ph-duotone'; ?> ph-file-text text-xl group-hover:scale-110 transition-transform"></i>
            <span>Insights Reports</span>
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