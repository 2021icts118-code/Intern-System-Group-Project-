<?php
session_start();

include '../../includes/db_connection.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$message = "";
$msg_type = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);
    $gpa = $_POST['gpa'];
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);

    if ($gpa !== '' && !is_numeric($gpa)) {
        $message .= "GPA must be a valid number. ";
        $msg_type = "error";
    }

    $gpa = mysqli_real_escape_string($conn, $gpa);


    $upload_folder = "uploads/";


    $server_dir = __DIR__ . "/" . $upload_folder;


    if (!is_dir($server_dir)) {
        if (!mkdir($server_dir, 0777, true)) {
            die("Failed to create upload folder. Check permissions.");
        }
    }


    $profile_pic_db_path = null;

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {

        $file_ext = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($file_ext), $allowed_ext)) {

            $new_pic_name = time() . "_dp_" . $user_id . "." . $file_ext;

            $upload_path = $server_dir . $new_pic_name;
            $db_path_img = $upload_folder . $new_pic_name;


            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $upload_path)) {
                $profile_pic_db_path = $db_path_img;
            } else {
                $message .= "Image upload failed. Check folder permissions. ";
                $msg_type = "error";
            }
        } else {
            $message .= "Invalid image format. Only JPG, PNG, GIF allowed. ";
            $msg_type = "error";
        }
    }


    $cv_file_db_path = null;

    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES["cv_file"]["name"], PATHINFO_EXTENSION));
        $allowed_cv_ext = ['pdf', 'doc', 'docx'];

        if (in_array($file_ext, $allowed_cv_ext)) {
            $new_cv_name = time() . "_cv_" . $user_id . "." . $file_ext;
            $upload_path_cv = $server_dir . $new_cv_name;
            $db_path_cv = $upload_folder . $new_cv_name;

            if (move_uploaded_file($_FILES["cv_file"]["tmp_name"], $upload_path_cv)) {
                $cv_file_db_path = $db_path_cv;
            }
        } else {
            $message .= "Invalid CV format. Only PDF, DOC, DOCX allowed. ";
            $msg_type = "error";
        }
    }




    $check_query = "SELECT * FROM students WHERE user_id='$user_id'";
    $check_result = $conn->query($check_query);


    $gpa_val = ($gpa === '') ? "NULL" : "'$gpa'";

    if ($check_result->num_rows > 0) {

        $sql = "UPDATE students SET reg_no='$reg_no', gpa=$gpa_val, skills='$skills'";


        if ($profile_pic_db_path != null) {
            $sql .= ", profile_pic='$profile_pic_db_path'";
        }
        if ($cv_file_db_path != null) {
            $sql .= ", cv_file='$cv_file_db_path'";
        }

        $sql .= " WHERE user_id='$user_id'";

    } else {

        $pic_val = ($profile_pic_db_path != null) ? "'$profile_pic_db_path'" : "NULL";
        $cv_val = ($cv_file_db_path != null) ? "'$cv_file_db_path'" : "NULL";

        $sql = "INSERT INTO students (user_id, reg_no, gpa, skills, profile_pic, cv_file) 
                VALUES ('$user_id', '$reg_no', $gpa_val, '$skills', $pic_val, $cv_val)";
    }

    if ($msg_type !== "error") {
        if ($conn->query($sql) === TRUE) {
            $message = "Profile Updated Successfully!";
            $msg_type = "success";

            echo "<script>alert('Profile Updated Successfully!'); window.location.href = 'student_profile.php';</script>";
            exit();
        } else {
            $message = "Database Error: " . $conn->error;
            $msg_type = "error";
        }
    }
}


$query = "SELECT students.*, users.name, users.email FROM students RIGHT JOIN users ON students.user_id = users.id WHERE users.id = $user_id";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
} else {
    $user_query = "SELECT name, email FROM users WHERE id = $user_id";
    $user_res = $conn->query($user_query);
    $user_data = $user_res->fetch_assoc();
    $data = [
        'reg_no' => '',
        'gpa' => '',
        'skills' => '',
        'profile_pic' => '',
        'cv_file' => '',
        'name' => $user_data['name'] ?? 'User',
        'email' => $user_data['email'] ?? ''
    ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - InternSystem</title>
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
        <?php include '../../includes/student_sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <div class="max-w-5xl mx-auto">
                <header class="mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Personal Profile</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">Manage your identity and academic credentials</p>
                </header>

                <?php if (!empty($message)): ?>
                    <div
                        class="mb-8 p-5 rounded-2xl <?php echo $msg_type == 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'; ?> shadow-sm flex items-center gap-3">
                        <i
                            class="ph-fill <?php echo $msg_type == 'success' ? 'ph-check-circle' : 'ph-warning-circle'; ?> text-2xl"></i>
                        <span class="font-bold"><?php echo $message; ?></span>
                    </div>
                <?php endif; ?>

                <form action="student_profile.php" method="POST" enctype="multipart/form-data">
                    <div class="glass-panel rounded-3xl shadow-xl border border-white/50 overflow-hidden">
                        <div class="bg-white px-10 py-12 border-b border-slate-100 relative overflow-hidden">
                            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-gd-green-50 opacity-50 rounded-full blur-3xl"></div>

                            <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
                                <div class="w-32 h-32 bg-slate-50 p-1.5 rounded-full shadow-xl relative group ring-4 ring-slate-100">
                                    <div
                                        class="w-full h-full bg-slate-100 rounded-full flex items-center justify-center text-slate-400 overflow-hidden relative">
                                        <?php
                                        $pic_path = $data['profile_pic'];
                                        $show_img = (!empty($pic_path) && file_exists(__DIR__ . "/" . $pic_path));
                                        ?>
                                        <img id="profilePreview"
                                            src="<?php echo $show_img ? $pic_path . '?v=' . time() : 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs='; ?>"
                                            class="<?php echo $show_img ? '' : 'hidden'; ?> w-full h-full object-cover">
                                        <i id="defaultIcon"
                                            class="ph-fill ph-user text-6xl absolute <?php echo $show_img ? 'hidden' : ''; ?>"></i>
                                    </div>
                                    <label for="profile_upload"
                                        class="absolute bottom-0 right-0 bg-white text-gd-green-700 p-2.5 rounded-full border-4 border-gd-green-700 hover:bg-gd-green-50 transition-all shadow-xl cursor-pointer z-20 scale-110">
                                        <i class="ph-bold ph-camera text-lg"></i>
                                        <input type="file" id="profile_upload" name="profile_pic" class="hidden"
                                            accept="image/*" onchange="previewImage(this)">
                                    </label>
                                </div>
                                <div class="text-center md:text-left">
                                    <h1 class="text-4xl md:text-5xl font-black tracking-tight mb-2 text-slate-900">
                                        <?php echo htmlspecialchars($data['name']); ?>
                                    </h1>
                                    <div class="flex flex-wrap justify-center md:justify-start items-center gap-x-6 gap-y-3 mt-3">
                                        <div class="flex items-center gap-2.5 text-slate-600">
                                            <i class="ph ph-envelope-simple text-xl text-gd-green-600"></i>
                                            <span class="text-sm font-semibold tracking-wide"><?php echo htmlspecialchars($data['email']); ?></span>
                                        </div>
                                        <div class="hidden md:block w-px h-4 bg-slate-200"></div>
                                        <div class="flex items-center gap-2.5 text-slate-600">
                                            <i class="ph ph-student text-xl text-gd-green-600"></i>
                                            <span class="text-sm font-bold uppercase tracking-[0.1em]">Student Account</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-10 bg-white shadow-sm ring-1 ring-slate-100 rounded-b-3xl">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                                <div class="col-span-1">
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1 flex items-center gap-2">
                                        <i class="ph ph-identification-card text-lg"></i>
                                        Registration ID
                                    </label>
                                    <div class="relative group">
                                        <input type="text" name="reg_no"
                                            value="<?php echo htmlspecialchars($data['reg_no'] ?? ''); ?>"
                                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                            placeholder="Enter Reg No (e.g. 2021/ICT/01)">
                                    </div>
                                </div>

                                <div class="col-span-1">
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1 flex items-center gap-2">
                                        <i class="ph ph-chart-line-up text-lg"></i>
                                        Academic Performance (GPA)
                                    </label>
                                    <div class="relative group">
                                        <input type="number" step="0.01" max="4.00" name="gpa"
                                            value="<?php echo htmlspecialchars($data['gpa'] ?? ''); ?>"
                                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                            placeholder="0.00">
                                    </div>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1 flex items-center gap-2">
                                        <i class="ph ph-code text-lg"></i>
                                        Technical Skills & Expertise
                                    </label>
                                    <div class="relative group">
                                        <textarea name="skills" rows="4"
                                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-gd-green-500 focus:bg-white focus:ring-4 focus:ring-gd-green-50 outline-none transition-all font-bold text-slate-700 shadow-sm"
                                            placeholder="Languages, Frameworks, Tools..."><?php echo htmlspecialchars($data['skills'] ?? ''); ?></textarea>
                                    </div>
                                </div>

                                <div class="md:col-span-2 mt-2">
                                    <div class="p-8 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 hover:border-gd-green-300 transition-all duration-300 group/cv">
                                        <div class="flex flex-col md:flex-row items-center gap-10">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-3 mb-3">
                                                    <div class="w-10 h-10 bg-gd-green-600 text-white rounded-xl flex items-center justify-center text-xl shadow-lg shadow-gd-green-100">
                                                        <i class="ph-fill ph-file-pdf"></i>
                                                    </div>
                                                    <h4 class="text-xl font-black text-slate-800 tracking-tight">Curriculum Vitae (CV)</h4>
                                                </div>
                                                <p class="text-slate-500 text-sm font-medium mb-5 leading-relaxed">Upload your latest professional resume in PDF or DOCX format. A well-structured CV significantly increases your chances of getting hired.</p>
                                                
                                                <?php if (!empty($data['cv_file'])): ?>
                                                    <div class="inline-flex items-center gap-3 px-4 py-2 bg-white rounded-xl text-emerald-700 text-sm font-bold border border-emerald-100 shadow-sm ring-1 ring-emerald-50">
                                                        <i class="ph-fill ph-check-circle text-lg"></i>
                                                        <span>CV Currently Active</span>
                                                        <a href="<?php echo htmlspecialchars($data['cv_file']); ?>" target="_blank" class="ml-2 px-3 py-1 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition-colors">View Document</a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <label for="cv_file_upload" class="shrink-0 w-full md:w-auto">
                                                <div class="px-10 py-10 bg-white border border-slate-200 rounded-3xl hover:border-gd-green-500 hover:shadow-2xl hover:shadow-gd-green-50 transition-all cursor-pointer flex flex-col items-center gap-4 active:scale-95 group/btn">
                                                    <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center text-3xl group-hover/btn:bg-gd-green-600 group-hover/btn:text-white transition-all shadow-inner">
                                                        <i class="ph ph-upload-simple"></i>
                                                    </div>
                                                    <div class="text-center">
                                                        <span class="block font-black text-slate-800 text-sm">Update CV</span>
                                                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">PDF, DOCX < 5MB</span>
                                                    </div>
                                                    <input id="cv_file_upload" type="file" name="cv_file" class="hidden" accept=".pdf,.doc,.docx">
                                                </div>
                                            </label>
                                        </div>
                                        <div id="cv_file_info" class="hidden mt-8 p-5 bg-gd-green-600 rounded-2xl flex items-center justify-between shadow-xl shadow-gd-green-100 animate-in fade-in slide-in-from-top-4 duration-300">
                                            <div class="flex items-center gap-4 text-white">
                                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center text-2xl">
                                                    <i class="ph-fill ph-file-arrow-up"></i>
                                                </div>
                                                <div>
                                                    <p id="cv_filename" class="text-sm font-black truncate max-w-[250px]"></p>
                                                    <p id="cv_filesize" class="text-xs font-bold text-white/70 uppercase tracking-tighter"></p>
                                                </div>
                                            </div>
                                            <span class="px-4 py-2 bg-white/20 backdrop-blur-md text-white text-[10px] font-black uppercase rounded-lg border border-white/20">Ready to Synchronize</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-16 pt-10 border-t border-slate-100 flex items-center justify-end">
                                <button type="submit" class="w-full sm:w-auto px-16 py-6 bg-gd-green-600 text-white rounded-2xl hover:bg-gd-green-700 hover:shadow-2xl hover:shadow-gd-green-200 transition-all font-black text-xl tracking-tight flex items-center justify-center gap-4 transform active:scale-95 group">
                                    <i class="ph-fill ph-floppy-disk-back group-hover:rotate-12 transition-transform"></i>
                                    Update Profile
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <p class="text-center text-slate-400 text-[10px] uppercase tracking-widest mt-12 mb-10 font-medium tracking-wide">&copy; 2026 INTERNSYSTEM MANAGEMENT. ALL RIGHTS RESERVED.</p>
            </div>
        </main>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    var img = document.getElementById('profilePreview');
                    var icon = document.getElementById('defaultIcon');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    if (icon) icon.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        document.getElementById('cv_file_upload').addEventListener('change', function (e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const fileName = file.name;
                const fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';

                const infoContainer = document.getElementById('cv_file_info');
                const nameLabel = document.getElementById('cv_filename');
                const sizeLabel = document.getElementById('cv_filesize');

                nameLabel.textContent = fileName;
                sizeLabel.textContent = fileSize;
                infoContainer.classList.remove('hidden');

                const extension = fileName.split('.').pop().toLowerCase();
                const iconElement = infoContainer.querySelector('i');
                if (extension === 'pdf') {
                    iconElement.className = 'ph-fill ph-file-pdf';
                } else {
                    iconElement.className = 'ph-fill ph-file-doc';
                }
            }
        });
    </script>
</body>

</html>