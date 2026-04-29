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

    $sql = "SELECT u.name, u.email, c.description, c.website, c.location, c.logo FROM users u 
            LEFT JOIN companies c ON u.id = c.user_id 
            WHERE u.id = $user_id AND u.role = 'company'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        die("Company not found.");
    }
} else {
    header("Location: manage_companies.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $upload_folder = "../company/uploads/company_logos/";
    $server_dir = __DIR__ . "/../company/uploads/company_logos/";

    if (!is_dir($server_dir)) {
        mkdir($server_dir, 0777, true);
    }

    $logo_db_path = null;
    $logo_sql_part = "";

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed)) {
            $new_logo_name = time() . "_logo_" . $user_id . "." . $file_ext;
            if (move_uploaded_file($_FILES["logo"]["tmp_name"], $server_dir . $new_logo_name)) {
                $logo_db_path = "uploads/company_logos/" . $new_logo_name;
                $logo_sql_part = ", logo='$logo_db_path'";
            } else {
                $message = "Logo upload failed at: " . $server_dir;
                $msg_type = "red";
            }
        } else {
            $message = "Invalid format. Only JPG, PNG, GIF allowed.";
            $msg_type = "red";
        }
    }

    if (empty($message)) {
        $update_user = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";

        if ($conn->query($update_user) === TRUE) {


            $check_company = $conn->query("SELECT * FROM companies WHERE user_id=$user_id");
            if ($check_company->num_rows > 0) {
                $update_company = "UPDATE companies SET description='$description', website='$website', location='$location' $logo_sql_part WHERE user_id=$user_id";
                $conn->query($update_company);
            } else {
                $logo_val = $logo_db_path ? "'$logo_db_path'" : "NULL";
                $insert_company = "INSERT INTO companies (user_id, description, website, location, logo) VALUES ($user_id, '$description', '$website', '$location', $logo_val)";
                $conn->query($insert_company);
            }

            echo "<script>alert('Company Updated Successfully!'); window.location.href = 'manage_companies.php';</script>";
            exit();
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
    <title>Edit Company - Admin Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-4xl mx-auto">
                <a href="manage_companies.php"
                    class="inline-flex items-center gap-2 text-slate-500 hover:text-gd-green-600 font-bold text-xs uppercase tracking-widest mb-8 transition-colors group">
                    <i class="ph-bold ph-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                    Back to Directory
                </a>

                <header class="mb-10">
                    <div class="flex items-center gap-4 mb-2">
                        <div
                            class="w-14 h-14 bg-gd-green-100 text-gd-green-600 rounded-2xl flex items-center justify-center text-3xl shadow-sm ring-1 ring-gd-green-50">
                            <i class="ph-bold ph-buildings"></i>
                        </div>
                        <div>
                            <h2 class="text-4xl font-black text-slate-900 tracking-tight">Edit Company</h2>
                            <p class="text-slate-500 font-medium text-lg">Update corporate details and settings.</p>
                        </div>
                    </div>
                </header>

                <form action="edit_company.php?id=<?php echo $user_id; ?>" method="POST" enctype="multipart/form-data"
                    class="space-y-8">
                    <?php if ($message): ?>
                        <div
                            class="p-5 rounded-2xl <?php echo $msg_type == 'green' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?> shadow-sm flex items-center gap-3 animate-slide-in">
                            <i
                                class="ph-fill <?php echo $msg_type == 'green' ? 'ph-check-circle' : 'ph-warning-circle'; ?> text-2xl"></i>
                            <span class="font-bold">
                                <?php echo $message; ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="glass-panel rounded-3xl shadow-xl border border-white/50 overflow-hidden bg-white">
                        <div class="bg-slate-50/50 px-10 py-12 border-b border-slate-100 relative overflow-hidden">
                            <div
                                class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-gd-green-50 opacity-50 rounded-full blur-3xl">
                            </div>

                            <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
                                <div
                                    class="w-32 h-32 bg-white p-1.5 rounded-full shadow-xl ring-4 ring-slate-50/50 relative group">
                                    <?php
                                    $pic_path = $data['logo'] ?? '';
                                    $full_path = '../company/' . $pic_path;
                                    $file_check_path = __DIR__ . '/../company/' . $pic_path;

                                    $has_logo = (!empty($pic_path) && file_exists($file_check_path));
                                    ?>

                                    <div
                                        class="w-full h-full bg-slate-100 rounded-full flex items-center justify-center text-slate-400 overflow-hidden">
                                        <img id="logoPreview"
                                            src="<?php echo $has_logo ? htmlspecialchars($full_path) : ''; ?>"
                                            class="<?php echo $has_logo ? '' : 'hidden'; ?> w-full h-full object-cover">
                                        <i id="defaultIcon"
                                            class="ph-bold ph-buildings text-4xl <?php echo $has_logo ? 'hidden' : ''; ?>"></i>
                                    </div>

                                    <label for="logo_upload"
                                        class="absolute bottom-0 right-0 bg-white text-gd-green-700 p-2.5 rounded-full border-4 border-gd-green-700 hover:bg-gd-green-50 transition-all shadow-xl cursor-pointer z-20 scale-110">
                                        <i class="ph-bold ph-camera text-lg"></i>
                                        <input type="file" id="logo_upload" name="logo" class="hidden" accept="image/*"
                                            onchange="previewLogo(this)">
                                    </label>
                                </div>
                                <div class="text-center md:text-left">
                                    <h1 class="text-3xl md:text-4xl font-black tracking-tight mb-2 text-slate-900">
                                        <?php echo htmlspecialchars($data['name']); ?>
                                    </h1>
                                    <div
                                        class="flex flex-wrap justify-center md:justify-start items-center gap-x-6 gap-y-2 mt-2">
                                        <div class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph-fill ph-briefcase text-gd-green-500"></i>
                                            <span>Recruitment Partner</span>
                                        </div>
                                        <div class="hidden md:block w-px h-4 bg-slate-200"></div>
                                        <div class="flex items-center gap-2 text-slate-500 font-medium">
                                            <i class="ph-fill ph-envelope-simple text-gd-green-500"></i>
                                            <span>
                                                <?php echo htmlspecialchars($data['email']); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                            <div class="col-span-1 md:col-span-2">
                                <h3
                                    class="text-lg font-black text-slate-800 tracking-tight flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                                    <i class="ph-duotone ph-info text-2xl text-gd-green-600"></i>
                                    Company Details
                                </h3>
                            </div>

                            <div class="col-span-1">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Company
                                    Name</label>
                                <div class="relative group">
                                    <i
                                        class="ph ph-buildings absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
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

                            <div class="col-span-1">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Official
                                    Website</label>
                                <div class="relative group">
                                    <i
                                        class="ph ph-globe absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
                                    <input type="url" name="website"
                                        value="<?php echo htmlspecialchars($data['website'] ?? ''); ?>"
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                        placeholder="https://example.com">
                                </div>
                            </div>

                            <div class="col-span-1">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Headquarters</label>
                                <div class="relative group">
                                    <i
                                        class="ph ph-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-gd-green-600 transition-colors text-lg"></i>
                                    <input type="text" name="location"
                                        value="<?php echo htmlspecialchars($data['location'] ?? ''); ?>"
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                        placeholder="City, Country">
                                </div>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label
                                    class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Company
                                    Description</label>
                                <div class="relative group">
                                    <textarea name="description" rows="5" placeholder="Company mission, vision, etc..."
                                        class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-medium text-slate-700 shadow-sm leading-relaxed"><?php echo htmlspecialchars($data['description'] ?? ''); ?></textarea>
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

    <script>
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    var img = document.getElementById('logoPreview');
                    var icon = document.getElementById('defaultIcon');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    if (icon) icon.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>