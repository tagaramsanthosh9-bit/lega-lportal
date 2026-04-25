<?php
require_once 'db.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get user statistics
$stats = [];
$stats['saved_cases'] = getRecord("SELECT COUNT(*) as count FROM user_saved_cases WHERE user_id = ?", [$user_id], "i")['count'];
$stats['chat_count'] = getRecord("SELECT COUNT(*) as count FROM chat_history WHERE user_id = ? AND is_bot = 0", [$user_id], "i")['count'];
$stats['recent_activity'] = getRecords("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5", [$user_id], "i");

// Get saved cases
$saved_cases = getRecords("SELECT * FROM user_saved_cases WHERE user_id = ? ORDER BY created_at DESC LIMIT 5", [$user_id], "i");

// Get recent chat history
$recent_chats = getRecords("SELECT * FROM chat_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 5", [$user_id], "i");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Legal Help Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        .welcome-header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            border-radius: 24px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            background: #eef2ff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #2563eb;
        }
        .stat-info h3 {
            font-size: 1.8rem;
            margin: 0;
            color: #1e293b;
        }
        .stat-info p {
            margin: 0;
            color: #64748b;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
        }
        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .dashboard-card h3 {
            margin-top: 0;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
        }
        .activity-item, .case-item, .chat-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .activity-item:last-child, .case-item:last-child, .chat-item:last-child {
            border-bottom: none;
        }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .badge-success {
            background: #dcfce7;
            color: #16a34a;
        }
        .badge-warning {
            background: #fef3c7;
            color: #d97706;
        }
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        .quick-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <div class="dashboard-container">
        <div class="welcome-header">
            <h1><i class="fas fa-tachometer-alt"></i> Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p>Your legal journey starts here. Track cases, get AI assistance, and stay informed.</p>
            <div class="quick-actions">
                <a href="chatbot.php" class="btn btn-primary btn-sm"><i class="fas fa-comments"></i> Ask Legal AI</a>
                <a href="tracker.php" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i> Track Case</a>
                <a href="resources.php" class="btn btn-secondary btn-sm"><i class="fas fa-book"></i> Browse Resources</a>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-gavel"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['saved_cases']; ?></h3>
                    <p>Saved Cases</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-comments"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['chat_count']; ?></h3>
                    <p>AI Conversations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar"></i></div>
                <div class="stat-info">
                    <h3>24/7</h3>
                    <p>Support Available</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3><i class="fas fa-history"></i> Recent Activity</h3>
                <?php if(empty($stats['recent_activity'])): ?>
                    <p class="text-muted">No recent activity</p>
                <?php else: ?>
                    <?php foreach($stats['recent_activity'] as $activity): ?>
                        <div class="activity-item">
                            <strong><?php echo ucfirst($activity['action']); ?></strong>
                            <span class="badge badge-success"><?php echo date('M d, H:i', strtotime($activity['created_at'])); ?></span>
                            <p class="text-sm"><?php echo htmlspecialchars($activity['details']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="dashboard-card">
                <h3><i class="fas fa-save"></i> Saved Cases</h3>
                <?php if(empty($saved_cases)): ?>
                    <p class="text-muted">No saved cases yet. <a href="tracker.php">Track a case</a> to save it.</p>
                <?php else: ?>
                    <?php foreach($saved_cases as $case): ?>
                        <div class="case-item">
                            <strong>Case ID: <?php echo htmlspecialchars($case['case_id']); ?></strong>
                            <p><?php echo htmlspecialchars($case['notes']); ?></p>
                            <small class="text-muted">Saved on <?php echo date('M d, Y', strtotime($case['created_at'])); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'components/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>