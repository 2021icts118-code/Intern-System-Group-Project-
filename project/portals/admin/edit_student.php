<?php
session_start();
include '../../includes/db_connection.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

$message = "";
$msg_type = "";


if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);


    $sql = "SELECT u.name, u.email, s.reg_no, s.gpa, s.skills, s.profile_pic FROM users u 
            LEFT JOIN students s ON u.id = s.user_id 
            WHERE u.id = $user_id AND u.role = 'student'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        die("Student not found.");
    }
} else {
    header("Location: manage_students.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);
    $gpa = $_POST['gpa'];
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);


    if ($gpa !== '' && !is_numeric($gpa)) {
        $message = "GPA must be a valid number.";
        $msg_type = "red";
    } else {
        $gpa_val = ($gpa === '') ? "NULL" : "'$gpa'";

        $update_user = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";

        if ($conn->query($update_user) === TRUE) {

            $update_student = "UPDATE students SET reg_no='$reg_no', gpa=$gpa_val, skills='$skills' WHERE user_id=$user_id";

            if ($conn->query($update_student) === TRUE) {
                echo "<script>alert('Student Updated Successfully!'); window.location.href = 'manage_students.php';</script>";
                exit();
            }
        } else {
            $message = "Error updating record: " . $conn->error;
            $msg_type = "red";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Admin Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-4xl mx-auto">
                <a href="manage_students.php"
                    class="inline-flex items-center gap-2 text-slate-500 hover:text-gd-green-600 font-bold text-xs uppercase tracking-widest mb-8 transition-colors group">
                    <i class="ph-bold ph-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                    Back to Directory
                </a>

                <header class="mb-10">
                    <div class="flex items-center gap-4 mb-2">
                        <div
                            class="w-14 h-14 bg-gd-green-100 text-gd-green-600 rounded-2xl flex items-center justify-center text-3xl shadow-sm ring-1 ring-gd-green-50">
                            <i class="ph-bold ph-pencil-simple"></i>
                        </div>
                        <div>
                            <h2 class="text-4xl font-black text-slate-900 tracking-tight">Edit Student</h2>
                            <p class="text-slate-500 font-medium text-lg">Update academic and personal details.</p>
                        </div>
                    </div>
                </header>

                <form action="edit_student.php?id=<?php echo $user_id; ?>" method="POST" class="space-y-8">
                    <?php if ($message): ?>
                        <div
                            class="p-5 rounded-2xl <?php echo $msg_type == 'green' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?> shadow-sm flex items-center gap-3 animate-slide-in">
                            <i
                                class="ph-fill <?php echo $msg_type == 'green' ? 'ph-check-circle' : 'ph-warning-circle'; ?> text-2xl"></i>
                            <span class="font-bold"><?php echo $message; ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="glass-panel rounded-3xl shadow-xl border border-white/50 overflow-hidden bg-white">
                        <div class="bg-slate-50/50 px-10 py-12 border-b border-slate-100 relative overflow-hidden">
                            <div
                                class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-gd-green-50 opacity-50 rounded-full blur-3xl">
                            </div>

                            <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
                                <div class="w-32 h-32 bg-white p-1.5 rounded-full shadow-xl ring-4 ring-slate-50/50">
                                    <?php
                                    $pic_path = $data['profile_pic'] ?? '';
                                    $full_path = '../student/' . $pic_path;
                                    $file_check_path = __DIR__ . '/../student/' . $pic_path;

                                    if (!empty($pic_path) && file_exists($file_check_path)):
                                        ?>
                                        <img src="<?php echo htmlspecialchars($full_path); ?>" alt="Student Photo"
                                            class="w-full h-full object-cover rounded-full">
                                    <?php else: ?>
                                        <div
                                            class="w-full h-full bg-slate-100 rounded-full flex items-center justify-center text-slate-400 text-4xl font-black">
                                            <?php echo strtoupper(substr($data['name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="text-center md:text-left">
                                    <h1 class="text-3xl md:text-4xl font-black tracking-tight mb-2 text-slate-900">
                                        <?php echo htmlspecialchars($data['name']); ?>
                                    </h1>
                                    <div
                                        class="flex flex-wrap justify-center md:justify-start items-center gap-x-6 gap-y-2 mt-2">
                                        <div class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph-fill ph-student text-gd-green-500"></i>
                                            <span>Undergraduate</span>
                                        </div>
                                        <div class="hidden md:block w-px h-4 bg-slate-200"></div>
                                        <div class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph-fill ph-envelope-simple text-gd-green-500"></i>
                                            <span><?php echo htmlspecialchars($data['email']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                            <div class="col-span-1 md:col-span-2">
                                <h3
                                    class="text-lg font-black text-slate-800 tracking-tight flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                                    <i class="ph-duotone ph-user-circle text-2xl text-gd-green-600"></i>
                                    Basic Information
                                </h3>
                            </div>

                            <div class="col-span-1">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Full
                                    Name</label>
                                <div class="relative group">
                                    <i
                                        class="ph ph-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
                                    <input type="text" name="name"
                                        value="<?php echo htmlspecialchars($data['name']); ?>" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm">
                                </div>
                            </div>

                            <div class="col-span-1">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Email
                                    Address</label>
                                <div class="relative group">
                                    <i
                                        class="ph ph-envelope-simple absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
                                    <input type="email" name="email"
                                        value="<?php echo htmlspecialchars($data['email']); ?>" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-medium text-slate-600 shadow-sm">
                                </div>
                            </div>

                            <div class="col-span-1 md:col-span-2 mt-4">
                                <h3
                                    class="text-lg font-black text-slate-800 tracking-tight flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                                    <i class="ph-duotone ph-graduation-cap text-2xl text-gd-green-600"></i>
                                    Academic Record
                                </h3>
                            </div>

                            <div class="col-span-1">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Registration
                                    No</label>
                                <div class="relative group">
                                    <i
                                        class="ph ph-identification-card absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
                                    <input type="text" name="reg_no"
                                        value="<?php echo htmlspecialchars($data['reg_no'] ?? ''); ?>" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-black text-slate-700 uppercase tracking-wider shadow-sm">
                                </div>
                            </div>

                            <div class="col-span-1">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">GPA</label>
                                <div class="relative group">
                                    <i
                                        class="ph ph-chart-line-up absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
                                    <input type="number" step="0.01" max="4.00" name="gpa"
                                        value="<?php echo htmlspecialchars($data['gpa'] ?? ''); ?>"
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm">
                                </div>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Technical
                                    Skills</label>
                                <div class="relative group">
                                    <textarea name="skills" rows="4" placeholder="Languages, Frameworks, Tools..."
                                        class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-medium text-slate-700 shadow-sm leading-relaxed"><?php echo htmlspecialchars($data['skills'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="px-10 py-8 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
                            <button type="submit"
                                class="px-8 py-4 bg-gd-green-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-green-200 hover:bg-gd-green-700 transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-3">
                                <i class="ph-bold ph-floppy-disk text-lg"></i>
                                Save Changes
                            </button>
                        </div>
                    </div>
                </form>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026
                    INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>