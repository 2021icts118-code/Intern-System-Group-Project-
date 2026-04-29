<?php
session_start();
include '../../includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: ../../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$msg_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $upload_folder = "uploads/company_logos/";
    $server_dir = __DIR__ . "/" . $upload_folder;

    if (!is_dir($server_dir)) {
        mkdir($server_dir, 0777, true);
    }

    $logo_db_path = null;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_ext, $allowed)) {
            $new_logo_name = time() . "_logo_" . $user_id . "." . $file_ext;
            if (move_uploaded_file($_FILES["logo"]["tmp_name"], $server_dir . $new_logo_name)) {
                $logo_db_path = $upload_folder . $new_logo_name;
            } else {
                $message .= "Logo upload failed. ";
                $msg_type = "error";
            }
        } else {
            $message .= "Invalid logo format. JPG, PNG, GIF allowed. ";
            $msg_type = "error";
        }
    }


    $check = $conn->query("SELECT * FROM companies WHERE user_id = '$user_id'");
    if ($check->num_rows > 0) {
        $sql = "UPDATE companies SET description='$description', website='$website', location='$location'";
        if ($logo_db_path)
            $sql .= ", logo='$logo_db_path'";
        $sql .= " WHERE user_id='$user_id'";
    } else {
        $logo_val = $logo_db_path ? "'$logo_db_path'" : "NULL";
        $sql = "INSERT INTO companies (user_id, description, website, location, logo) VALUES ('$user_id', '$description', '$website', '$location', $logo_val)";
    }

    if ($msg_type !== "error") {
        if ($conn->query($sql)) {
            echo "<script>alert('Profile Updated Successfully!'); window.location.href='company_profile.php';</script>";
            exit();
        } else {
            $message = "Database Error: " . $conn->error;
            $msg_type = "error";
        }
    }
}

$query = "SELECT c.*, u.name, u.email FROM users u LEFT JOIN companies c ON u.id = c.user_id WHERE u.id = $user_id";
$res = $conn->query($query);
$data = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - InternSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../../assets/css/glass_theme.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #bbb;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <?php include '../../includes/company_sidebar.php'; ?>


        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-5xl mx-auto">
                <header class="mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Corporate Profile</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">Manage your branding and organization details</p>
                </header>

                <?php if (!empty($message)): ?>
                    <div
                        class="mb-8 p-5 rounded-2xl <?php echo $msg_type == 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?> shadow-sm flex items-center gap-3">
                        <i
                            class="ph-fill <?php echo $msg_type == 'success' ? 'ph-check-circle' : 'ph-warning-circle'; ?> text-2xl"></i>
                        <span class="font-bold"><?php echo $message; ?></span>
                    </div>
                <?php endif; ?>

                <form action="company_profile.php" method="POST" enctype="multipart/form-data">
                    <div class="glass-panel rounded-3xl shadow-xl border border-white/50 overflow-hidden">
                        <div class="bg-white px-10 py-12 border-b border-slate-100 relative overflow-hidden">
                            <div
                                class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-gd-green-50 opacity-50 rounded-full blur-3xl">
                            </div>

                            <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
                                <div
                                    class="w-32 h-32 bg-slate-50 p-1.5 rounded-full shadow-xl relative group ring-4 ring-slate-100">
                                    <div
                                        class="w-full h-full bg-slate-100 rounded-full flex items-center justify-center text-slate-400 overflow-hidden relative">
                                        <img id="logoPreview"
                                            src="<?php echo !empty($data['logo']) ? $data['logo'] . '?v=' . time() : 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs='; ?>"
                                            class="<?php echo !empty($data['logo']) ? '' : 'hidden'; ?> w-full h-full object-cover">
                                        <i id="defaultIcon"
                                            class="ph ph-buildings text-6xl <?php echo !empty($data['logo']) ? 'hidden' : ''; ?>"></i>
                                    </div>
                                    <label for="logo_upload"
                                        class="absolute bottom-0 right-0 bg-white text-gd-green-700 p-2.5 rounded-full border-4 border-gd-green-700 hover:bg-gd-green-50 transition-all shadow-xl cursor-pointer z-20 scale-110">
                                        <i class="ph-bold ph-camera text-lg"></i>
                                        <input type="file" id="logo_upload" name="logo" class="hidden" accept="image/*"
                                            onchange="previewLogo(this)">
                                    </label>
                                </div>
                                <div class="text-center md:text-left">
                                    <h1 class="text-4xl md:text-5xl font-black tracking-tight mb-2 text-slate-900">
                                        <?php echo htmlspecialchars($data['name']); ?>
                                    </h1>
                                    <div
                                        class="flex flex-wrap justify-center md:justify-start items-center gap-x-6 gap-y-3 mt-3">
                                        <div class="flex items-center gap-2.5 text-slate-600">
                                            <i class="ph ph-envelope-simple text-xl text-gd-green-600"></i>
                                            <span
                                                class="text-sm font-semibold tracking-wide"><?php echo htmlspecialchars($data['email']); ?></span>
                                        </div>
                                        <div class="hidden md:block w-px h-4 bg-slate-200"></div>
                                        <div class="flex items-center gap-2.5 text-slate-600">
                                            <i class="ph ph-briefcase text-xl text-gd-green-600"></i>
                                            <span class="text-sm font-bold uppercase tracking-[0.1em]">Verified
                                                Organization</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-10 bg-white shadow-sm ring-1 ring-slate-100 rounded-b-3xl">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                                <div class="md:col-span-2">
                                    <label
                                        class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1 flex items-center gap-2">
                                        <i class="ph-fill ph-text-align-left text-lg"></i> Organization Overview
                                    </label>
                                    <div class="relative group">
                                        <textarea name="description" rows="5"
                                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                            placeholder="Tell us about your company, mission, and what you look for in interns..."><?php echo htmlspecialchars($data['description'] ?? ''); ?></textarea>
                                    </div>
                                </div>

                                <div class="col-span-1">
                                    <label
                                        class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1 flex items-center gap-2">
                                        <i class="ph-fill ph-globe text-lg"></i> Official Website
                                    </label>
                                    <div class="relative group">
                                        <i
                                            class="ph ph-link absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-gd-green-600 transition-colors text-xl"></i>
                                        <input type="url" name="website"
                                            value="<?php echo htmlspecialchars($data['website'] ?? ''); ?>"
                                            class="w-full pl-12 pr-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                            placeholder="https://example.com">
                                    </div>
                                </div>

                                <div class="col-span-1">
                                    <label
                                        class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1 flex items-center gap-2">
                                        <i class="ph-fill ph-map-pin text-lg"></i> Headquarters
                                    </label>
                                    <div class="relative group">
                                        <i
                                            class="ph ph-map-trifold absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-gd-green-600 transition-colors text-xl"></i>
                                        <input type="text" name="location"
                                            value="<?php echo htmlspecialchars($data['location'] ?? ''); ?>"
                                            class="w-full pl-12 pr-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                            placeholder="City, Country">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-16 pt-10 border-t border-slate-100 flex items-center justify-end">
                                <button type="submit"
                                    class="w-full sm:w-auto px-16 py-6 bg-gd-green-600 text-white rounded-2xl hover:bg-gd-green-700 hover:shadow-2xl hover:shadow-gd-green-200 transition-all font-black text-xl tracking-tight flex items-center justify-center gap-4 transform active:scale-95 group">
                                    <i
                                        class="ph-fill ph-floppy-disk-back group-hover:rotate-12 transition-transform"></i>
                                    Update Organization
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <p
                    class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 mb-10 font-medium tracking-wide">
                    &copy; 2026 INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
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