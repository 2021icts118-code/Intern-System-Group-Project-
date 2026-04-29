<?php
session_start();
include '../../includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

$table = isset($_GET['table']) ? $_GET['table'] : '';
$allowed_tables = ['applications', 'companies', 'internships', 'students', 'users'];

if (!in_array($table, $allowed_tables)) {
    die("Invalid table requested.");
}


$result = $conn->query("SELECT * FROM `$table` LIMIT 1000");
if (!$result) {
    die("Error fetching data: " . $conn->error);
}

$fields = $result->fetch_fields();
$rows = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Export
        <?php echo ucfirst($table); ?> - InternSystem
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-gray-50 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8 no-print">
            <a href="admin_reports.php" class="text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                        clip-rule="evenodd" />
                </svg>
                Back to Reports
            </a>
            <button onclick="downloadPDF()"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-md">
                Download PDF
            </button>
        </div>

        <div id="report-content" class="bg-white p-10 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-10 border-b pb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">System Data Report</h1>
                    <p class="text-gray-500">Table Source: <span class="font-semibold text-indigo-600">
                            <?php echo ucfirst($table); ?>
                        </span></p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-400 uppercase font-bold tracking-wider">Generated On</p>
                    <p class="text-gray-900 font-semibold">
                        <?php echo date('Y-m-d H:i:s'); ?>
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-gray-50">
                            <?php foreach ($fields as $field): ?>
                                <th class="px-4 py-3 font-bold text-gray-600 border-b">
                                    <?php echo $field->name; ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <?php foreach ($row as $value): ?>
                                    <td class="px-4 py-3 text-gray-600">
                                        <?php echo htmlspecialchars($value ?? ''); ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="<?php echo count($fields); ?>" class="px-4 py-10 text-center text-gray-400">No
                                    data found in this table.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-12 pt-8 border-t text-center">
                <p class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">InternSystem Administrative
                    Documentation - Strictly Confidential</p>
            </div>
        </div>
    </div>

    <script>
        async function downloadPDF() {
            const element = document.getElementById('report-content');
            const opt = {
                margin: 0.5,
                filename: 'report_<?php echo $table; ?>_<?php echo date('Ymd'); ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'landscape' }
            };


            try {
                await html2pdf().set(opt).from(element).save();
            } catch (error) {
                console.error('PDF Generation failed:', error);
                alert('An error occurred during PDF generation.');
            }
        }
    </script>
</body>

</html>