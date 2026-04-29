<?php
session_start();
include '../../includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $profile_pic_path = null;
    $upload_dir = __DIR__ . "/uploads/admin_photos/";
    $db_dir = "uploads/admin_photos/";

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_ext = strtolower(pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($file_ext, $allowed)) {
            $new_filename = "admin_" . $user_id . "_" . time() . "." . $file_ext;
            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $upload_dir . $new_filename)) {
                $profile_pic_path = "portals/admin/uploads/admin_photos/" . $new_filename;
            } else {
                $msg = "Error uploading image to " . $upload_dir;
                $msg_type = "red";
            }
        } else {
            $msg = "Invalid file type. Only JPG, PNG, GIF, WEBP allowed.";
            $msg_type = "red";
        }
    }

    if (empty($name) || empty($email)) {
        $msg = "Name and Email are required.";
        $msg_type = "red";
    } elseif (!empty($password) && $password !== $confirm_password) {
        $msg = "Passwords do not match.";
        $msg_type = "red";
    } else {
        $sql = "UPDATE users SET name=?, email=?";
        $types = "ss";
        $params = [$name, $email];

        if (!empty($password)) {
            $sql .= ", password=?";
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $types .= "s";
            $params[] = $hashed_password;
        }

        if ($profile_pic_path) {
            $sql .= ", profile_pic=?";
            $types .= "s";
            $params[] = $profile_pic_path;
        }

        $sql .= " WHERE id=?";
        $types .= "i";
        $params[] = $user_id;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $msg = "Profile updated successfully.";
            $msg_type = "green";
            $_SESSION['name'] = $name;
        } else {
            $msg = "Error updating profile: " . $stmt->error;
            $msg_type = "red";
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare("SELECT name, email, profile_pic FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Admin Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F9FA;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-4xl mx-auto">
                <header class="mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight mb-2">My Profile</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">Manage your administrator account details.</p>
                </header>

                <?php if (!empty($msg)): ?>
                    <div
                        class="mb-8 p-5 rounded-2xl <?php echo $msg_type == 'green' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?> shadow-sm flex items-center gap-3">
                        <i
                            class="ph-fill <?php echo $msg_type == 'green' ? 'ph-check-circle' : 'ph-warning-circle'; ?> text-2xl"></i>
                        <span class="font-bold"><?php echo $msg; ?></span>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data"
                    class="bg-white rounded-3xl shadow-sm ring-1 ring-slate-100 p-8 lg:p-10">
                    <div class="grid grid-cols-1 gap-8">
                        <div class="flex items-center gap-6 mb-4">
                            <div class="relative group cursor-pointer w-24 h-24">
                                <?php
                                $relative_path = "../../" . ($admin['profile_pic'] ?? '');
                                $display_src = "../../" . ($admin['profile_pic'] ?? '');

                                if (!empty($admin['profile_pic']) && file_exists($relative_path)):
                                    ?>
                                    <img src="<?php echo htmlspecialchars($display_src); ?>" alt="Profile"
                                        class="w-full h-full rounded-full object-cover shadow-xl ring-4 ring-slate-50">
                                <?php else: ?>
                                    <div
                                        class="w-full h-full bg-slate-900 rounded-full flex items-center justify-center text-white font-black text-3xl shadow-xl ring-4 ring-slate-50">
                                        <?php echo strtoupper(substr($admin['name'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>

                                <label for="profile_upload"
                                    class="absolute bottom-0 right-0 p-1.5 bg-white rounded-full shadow-lg border border-slate-200 cursor-pointer hover:bg-slate-50 transition-colors z-10">
                                    <i class="ph-bold ph-camera text-slate-600"></i>
                                </label>
                                <input type="file" id="profile_upload" name="profile_pic" class="hidden"
                                    accept="image/*" onchange="this.form.submit()">
                            </div>

                            <div>
                                <h3 class="text-2xl font-bold text-slate-900">
                                    <?php echo htmlspecialchars($admin['name']); ?>
                                </h3>
                                <div class="flex items-center gap-2 text-slate-500 mt-1">
                                    <i class="ph-fill ph-crown text-amber-500"></i>
                                    <span class="font-medium text-sm uppercase tracking-wider">Super
                                        Administrator</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
                                <div class="relative">
                                    <i
                                        class="ph-bold ph-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="name"
                                        value="<?php echo htmlspecialchars($admin['name']); ?>" required
                                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-gd-green-500 focus:border-transparent outline-none transition-all font-medium text-slate-700">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
                                <div class="relative">
                                    <i
                                        class="ph-bold ph-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="email" name="email"
                                        value="<?php echo htmlspecialchars($admin['email']); ?>" required
                                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-gd-green-500 focus:border-transparent outline-none transition-all font-medium text-slate-700">
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-2"></div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">New Password <span
                                        class="text-slate-400 font-normal">(Optional)</span></label>
                                <div class="relative">
                                    <i
                                        class="ph-bold ph-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="password" name="password" placeholder="Leave blank to keep current"
                                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-gd-green-500 focus:border-transparent outline-none transition-all font-medium text-slate-700">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Confirm Password</label>
                                <div class="relative">
                                    <i
                                        class="ph-bold ph-lock-key absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="password" name="confirm_password" placeholder="Re-enter new password"
                                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-gd-green-500 focus:border-transparent outline-none transition-all font-medium text-slate-700">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 mt-10">
                        <button type="reset"
                            class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition-all">Cancel</button>
                        <button type="submit"
                            class="px-6 py-3 bg-gd-green-600 text-white font-bold rounded-xl hover:shadow-lg hover:shadow-green-200 transition-all flex items-center gap-2">
                            <i class="ph-bold ph-floppy-disk"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 pb-8">&copy; 2026
                    INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>
</body>

</html>