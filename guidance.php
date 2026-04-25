<?php
require_once 'db.php';
$page_title = "Legal Guidance | Step-by-Step";
$topics = getRecords("SELECT * FROM guidance_topics ORDER BY views DESC");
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
        <h1>Legal Guidance by Topic</h1>
        <div class="guidance-categories">
            <?php foreach($topics as $topic): 
                $steps = json_decode($topic['steps'], true);
            ?>
            <div class="guidance-card">
                <i class="fas <?php echo $topic['icon']; ?>"></i>
                <h3><?php echo htmlspecialchars($topic['title']); ?></h3>
                <p><?php echo htmlspecialchars($topic['description']); ?></p>
                <ul>
                    <?php foreach($steps as $step): ?>
                        <li><?php echo htmlspecialchars($step); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>