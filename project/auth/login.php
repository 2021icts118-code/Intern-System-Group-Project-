<?php
session_start();
include '../includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];


    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ? AND role = ?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];


            if ($role == 'student')
                header("Location: ../portals/student/student_dashboard.php");
            elseif ($role == 'company')
                header("Location: ../portals/company/company_dashboard.php");
            elseif ($role == 'admin')
                header("Location: ../portals/admin/admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password. Please try again.";
        }
    } else {
        $error = "User not found or role mismatch.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }


        .role-radio:checked+div {
            border-color: var(--gd-green-500);
            background-color: var(--gd-green-50);
            color: var(--gd-green-600);
        }

        .role-radio:checked+div .check-icon {
            opacity: 1;
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-md w-full white-panel p-8 shadow-xl border border-gray-100">

        <div class="text-center mb-8">
            <div class="flex flex-col items-center gap-4 mb-4">
                <a href="../index.php" class="hover:opacity-80 transition">
                    <img src="../assets/images/logo.png" alt="InternSystem Logo" class="h-12 w-auto object-contain">
                </a>

            </div>
            <h2 class="text-2xl font-bold text-gray-900">Welcome Back</h2>
        </div>

        <?php if (isset($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-md flex items-center">
                <i class="ph ph-warning-circle text-red-500 text-xl mr-2"></i>
                <p class="text-red-700 text-sm font-medium"><?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="login.php" class="space-y-6">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="ph ph-envelope"></i>
                    </div>
                    <input type="email" name="email" required
                        class="pl-10 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition sm:text-sm"
                        placeholder="Enter your email">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="ph ph-lock"></i>
                    </div>
                    <input type="password" name="password" required
                        class="pl-10 block w-full px-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition sm:text-sm"
                        placeholder="••••••••">
                </div>

            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Role</label>
                <div class="grid grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="student" checked class="role-radio hidden">
                        <div
                            class="border border-gray-200 rounded-lg p-3 text-center hover:bg-gray-50 transition relative">
                            <i class="ph ph-student text-xl mb-1 block"></i>
                            <span class="text-xs font-semibold">Student</span>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="company" class="role-radio hidden">
                        <div
                            class="border border-gray-200 rounded-lg p-3 text-center hover:bg-gray-50 transition relative">
                            <i class="ph ph-briefcase text-xl mb-1 block"></i>
                            <span class="text-xs font-semibold">Company</span>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="admin" class="role-radio hidden">
                        <div
                            class="border border-gray-200 rounded-lg p-3 text-center hover:bg-gray-50 transition relative">
                            <i class="ph ph-shield-check text-xl mb-1 block"></i>
                            <span class="text-xs font-semibold">Admin</span>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit"
                class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white glass-btn-primary hover:bg-gd-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                Sign In
            </button>

            <div class="text-center text-sm text-gray-600">
                Don't have an account?
                <a href="register.php" class="font-bold text-gd-green-600 hover:text-green-500 transition">Register
                    here</a>
            </div>

            <div class="text-center mt-4">
                <a href="../index.php"
                    class="text-xs font-bold text-gray-400 hover:text-gd-green-600 flex items-center justify-center gap-1 transition">
                    <i class="ph ph-arrow-left"></i> Back to Website
                </a>
            </div>

            <div class="mt-10 border-t border-gray-100 pt-6 text-center">
                <p class="text-xs text-gray-400">&copy; 2026 INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </form>
    </div>

    <script>

        document.querySelector('.fallback-img').onerror = function () {
            this.style.display = 'none';
            this.parentElement.innerHTML = '<div class="h-20 w-20 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 text-3xl mx-auto mb-2"><i class="ph ph-graduation-cap"></i></div>';
        };
    </script>
</body>

</html>