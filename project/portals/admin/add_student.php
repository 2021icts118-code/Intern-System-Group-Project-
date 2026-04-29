<?php
session_start();
include '../../includes/db_connection.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

$message = "";
$msg_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);


    $sql_user = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'student')";

    if ($conn->query($sql_user) === TRUE) {
        $last_id = $conn->insert_id;


        $sql_student = "INSERT INTO students (user_id, reg_no) VALUES ('$last_id', '$reg_no')";

        if ($conn->query($sql_student) === TRUE) {
            echo "<script>alert('Student Added Successfully!'); window.location.href = 'manage_students.php';</script>";
            exit();
        }
    } else {
        $message = "Error: " . $conn->error;
        $msg_type = "red";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    $sql_student = "INSERT INTO students (user_id, reg_no) VALUES ('$last_id', '$reg_no')";

    if ($conn->query($sql_student) === TRUE) {
    echo "
    <script>alert('Student Added Successfully!'); window.location.href = 'manage_students.php';</script>";
    exit();
    }
    } else {
    $message = "Error: " . $conn->error;
    $msg_type = "red";
    }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add New Student - Admin</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://unpkg.com/@phosphor-icons/web"></script>
        <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    </head>

<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto">
            <?php
            $page_title = "Add New Candidate";
            $page_subtitle = "Student Registration";
            include '../../includes/admin_header.php';
            ?>

            <div class="p-8 max-w-2xl mx-auto">
                <a href="manage_students.php"
                    class="inline-flex items-center gap-2 text-gray-500 hover:text-gd-green-600 font-bold text-xs uppercase tracking-widest mb-8 transition-colors group">
                    <i class="ph-bold ph-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                    Back to Directory
                </a>

                <div
                    class="white-panel rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-gray-900 to-gray-800 p-8 text-white relative overflow-hidden">
                        <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/5 rounded-full blur-2xl"></div>
                        <div class="relative z-10 flex items-center gap-4">
                            <div
                                class="w-14 h-14 bg-gd-green-600 rounded-2xl flex items-center justify-center text-3xl shadow-lg shadow-green-900/20">
                                <i class="ph-duotone ph-user-plus"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black tracking-tight">Register Student</h2>
                                <p class="text-gray-400 text-xs font-medium mt-1">Initialize a new academic profile in
                                    the system</p>
                            </div>
                        </div>
                    </div>

                    <form action="add_student.php" method="POST" class="p-10 space-y-8">
                        <?php if ($message): ?>
                            <div
                                class="p-4 bg-red-50 text-red-700 border border-red-100 rounded-2xl text-sm font-medium flex items-center gap-3 animate-slide-in">
                                <i class="ph-fill ph-warning-circle text-lg"></i>
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 gap-8">
                            <div class="space-y-2 group">
                                <label
                                    class="block text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Legal
                                    Full Name</label>
                                <div class="relative">
                                    <i
                                        class="ph ph-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors"></i>
                                    <input type="text" name="name" placeholder="e.g. John Doe" required
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-gd-green-500/10 focus:border-gd-green-500 transition-all duration-300 font-medium text-sm">
                                </div>
                            </div>

                            <div class="space-y-2 group">
                                <label
                                    class="block text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Institutional
                                    Email</label>
                                <div class="relative">
                                    <i
                                        class="ph ph-envelope-simple absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors"></i>
                                    <input type="email" name="email" placeholder="student@university.edu" required
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-gd-green-500/10 focus:border-gd-green-500 transition-all duration-300 font-medium text-sm">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2 group">
                                    <label
                                        class="block text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Registration
                                        No.</label>
                                    <div class="relative">
                                        <i
                                            class="ph ph-identification-badge absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors"></i>
                                        <input type="text" name="reg_no" placeholder="UWU/ICT/20/001" required
                                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-gd-green-500/10 focus:border-gd-green-500 transition-all duration-300 font-medium text-sm uppercase">
                                    </div>
                                </div>

                                <div class="space-y-2 group">
                                    <label
                                        class="block text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Secure
                                        Password</label>
                                    <div class="relative">
                                        <i
                                            class="ph ph-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors"></i>
                                        <input type="password" name="password" placeholder="••••••••" required
                                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-gd-green-500/10 focus:border-gd-green-500 transition-all duration-300 font-medium text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit"
                                class="w-full py-4 bg-gd-green-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-green-200 hover:bg-gd-green-700 transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                                <i class="ph-bold ph-user-plus text-lg"></i>
                                Complete Registration
                            </button>
                        </div>
                    </form>
                </div>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026
                    INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>