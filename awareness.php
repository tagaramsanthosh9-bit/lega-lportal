<?php
require_once 'db.php';
$page_title = "Awareness Campaigns | Legal Help Portal";
$campaigns = getRecords("SELECT * FROM campaigns WHERE is_active = 1 ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <main class="container">
        <h1>Legal Awareness & Rights Campaigns</h1>
        <div class="campaign-grid">
            <?php foreach($campaigns as $campaign): ?>
            <div class="campaign-card">
                <i class="fas <?php echo $campaign['icon']; ?>"></i>
                <h3><?php echo htmlspecialchars($campaign['title']); ?></h3>
                <p><?php echo htmlspecialchars($campaign['description']); ?></p>
                <a href="#" class="btn-outline">Learn More</a>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>