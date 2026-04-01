<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_report'])) {
    $period = $_POST['period'];
    $platform = $_POST['platform'];
    $success = "Generating your $period report for " . ($platform ?: 'all platforms') . "... Your download will start shortly.";
}
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <h2 class="fw-bold mb-4">Performance Reports</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-info alert-dismissible fade show"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card p-4">
                    <h5 class="fw-bold mb-4">Generate New Report</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Report Period</label>
                            <select name="period" class="form-select" required>
                                <option value="Weekly">Last 7 Days (Weekly)</option>
                                <option value="Monthly">Last 30 Days (Monthly)</option>
                                <option value="Quarterly">Last 90 Days (Quarterly)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Platform</label>
                            <select name="platform" class="form-select">
                                <option value="">All Platforms</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Twitter">Twitter (X)</option>
                                <option value="LinkedIn">LinkedIn</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Format</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" value="pdf" id="pdf_fmt" checked>
                                <label class="form-check-label" for="pdf_fmt">PDF Document (.pdf)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" value="excel" id="excel_fmt">
                                <label class="form-check-label" for="excel_fmt">Excel Spreadsheet (.xlsx)</label>
                            </div>
                        </div>
                        <button type="submit" name="generate_report" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="fas fa-file-pdf me-2"></i>Generate & Download
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">Recent Reports</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Report Name</th>
                                        <th>Date Generated</th>
                                        <th>Period</th>
                                        <th class="pe-4 text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-pdf text-danger me-3 fs-4"></i>
                                                <span class="fw-bold">Monthly_Analytics_Feb_2026</span>
                                            </div>
                                        </td>
                                        <td>Mar 01, 2026</td>
                                        <td>Feb 1 - Feb 28</td>
                                        <td class="pe-4 text-end">
                                            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-pdf text-danger me-3 fs-4"></i>
                                                <span class="fw-bold">Weekly_Growth_Mar_W1</span>
                                            </div>
                                        </td>
                                        <td>Mar 08, 2026</td>
                                        <td>Mar 1 - Mar 7</td>
                                        <td class="pe-4 text-end">
                                            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>
