<?php
require_once 'db.php';
$page_title = "Legal Resources | Legal Help Portal";

$category = isset($_GET['cat']) ? $_GET['cat'] : 'all';
$sql = "SELECT * FROM legal_resources";
if ($category != 'all') {
    $sql .= " WHERE category = '$category'";
}
$sql .= " ORDER BY views DESC";
$resources = getRecords($sql);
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
        <h1>Legal Resource Library</h1>
        <div class="resource-filters">
            <a href="?cat=all" class="filter-btn <?php echo $category == 'all' ? 'active' : ''; ?>">All</a>
            <a href="?cat=constitution" class="filter-btn <?php echo $category == 'constitution' ? 'active' : ''; ?>">Constitution</a>
            <a href="?cat=criminal" class="filter-btn <?php echo $category == 'criminal' ? 'active' : ''; ?>">Criminal Law</a>
            <a href="?cat=civil" class="filter-btn <?php echo $category == 'civil' ? 'active' : ''; ?>">Civil Law</a>
            <a href="?cat=family" class="filter-btn <?php echo $category == 'family' ? 'active' : ''; ?>">Family Law</a>
        </div>
        <div class="resource-grid">
            <?php foreach($resources as $resource): ?>
            <div class="resource-card">
                <i class="fas <?php echo $resource['icon']; ?>"></i>
                <h3><?php echo htmlspecialchars($resource['title']); ?></h3>
                <p><?php echo htmlspecialchars($resource['description']); ?></p>
                <a href="#">Download PDF <i class="fas fa-download"></i></a>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>