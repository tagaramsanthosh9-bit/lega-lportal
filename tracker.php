<?php
require_once 'db.php';
$page_title = "Case Tracker | Legal Help Portal";
$case_data = null;
$error = "";

if (isset($_GET['case_id']) && !empty($_GET['case_id'])) {
    $case_id = $conn->real_escape_string($_GET['case_id']);
    $result = getRecord("SELECT * FROM cases WHERE case_id = ?", [$case_id], "s");
    
    if ($result) {
        $case_data = $result;
    } else {
        $error = "Case ID not found. Please check and try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/forms.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <main class="container">
        <h1>Track Your Legal Case</h1>
        <div class="tracker-wrapper">
            <div class="tracker-form">
                <form method="GET" action="">
                    <input type="text" name="case_id" placeholder="Enter Case ID (e.g., CASE1001)" value="<?php echo htmlspecialchars($_GET['case_id'] ?? ''); ?>" required>
                    <button type="submit" class="btn btn-primary">Track <i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <?php if($error): ?>
                <div class="track-result error">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>
            
            <?php if($case_data): ?>
                <div class="track-result">
                    <h3>Case Status: <?php echo htmlspecialchars($case_data['status']); ?></h3>
                    <p><strong>Case Title:</strong> <?php echo htmlspecialchars($case_data['case_title']); ?></p>
                    <p><strong>Court:</strong> <?php echo htmlspecialchars($case_data['court']); ?></p>
                    <p><strong>Stage:</strong> <?php echo htmlspecialchars($case_data['stage']); ?></p>
                    <?php if($case_data['next_hearing']): ?>
                        <p><strong>Next Hearing:</strong> <?php echo date('F d, Y', strtotime($case_data['next_hearing'])); ?></p>
                    <?php endif; ?>
                    <p><strong>Last Updated:</strong> <?php echo date('d M Y', strtotime($case_data['last_updated'])); ?></p>
                    <div class="progress-bar">
                        <?php
                        $progress = 0;
                        switch($case_data['status']) {
                            case 'Resolved': $progress = 100; break;
                            case 'Hearing Scheduled': $progress = 60; break;
                            case 'In Progress': $progress = 50; break;
                            case 'Pending Review': $progress = 30; break;
                            default: $progress = 20;
                        }
                        ?>
                        <div style="width: <?php echo $progress; ?>%; background:#2563eb; height:8px; border-radius:4px;"></div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="sample-ids">
                <strong>Demo IDs:</strong> CASE1001 (Pending), CASE1002 (Hearing), CASE1003 (Resolved), CASE1004 (In Progress)
            </div>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>