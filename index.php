<?php
require_once 'db.php';

$page_title = "Legal Help Portal - Your Guide to Justice";

// Fetch recent updates from database
$updates = [];
$updates_result = $conn->query("SELECT * FROM legal_updates ORDER BY date DESC LIMIT 5");
if ($updates_result && $updates_result->num_rows > 0) {
    while ($row = $updates_result->fetch_assoc()) {
        $updates[] = $row;
    }
}

// Fetch active campaigns
$campaigns = [];
$campaigns_result = $conn->query("SELECT * FROM campaigns WHERE is_active = 1 LIMIT 3");
if ($campaigns_result && $campaigns_result->num_rows > 0) {
    while ($row = $campaigns_result->fetch_assoc()) {
        $campaigns[] = $row;
    }
}

// Get statistics
$total_resources = 0;
$resources_result = $conn->query("SELECT COUNT(*) as count FROM legal_resources");
if ($resources_result) {
    $total_resources = $resources_result->fetch_assoc()['count'];
}

$total_users = 0;
$users_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
if ($users_result) {
    $total_users = $users_result->fetch_assoc()['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Additional styles for home page */
        .hero {
            background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%);
            padding: 4rem 2rem;
            text-align: center;
            border-radius: 0 0 40px 40px;
        }
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #1e293b;
        }
        .highlight {
            color: #2563eb;
        }
        .hero p {
            font-size: 1.2rem;
            color: #475569;
            max-width: 600px;
            margin: 0 auto 2rem;
        }
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        .stat {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(4px);
            padding: 0.5rem 1.5rem;
            border-radius: 60px;
            font-weight: 500;
            color: #1e293b;
        }
        .stat span {
            font-weight: 800;
            font-size: 1.8rem;
            color: #1e3a8a;
            margin-right: 6px;
        }
        .quick-access {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 1rem;
        }
        .quick-access h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #1e293b;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
        }
        .card {
            background: white;
            border-radius: 24px;
            padding: 2rem 1.5rem;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid #eef2ff;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1);
        }
        .card i {
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 1rem;
        }
        .card h3 {
            margin-bottom: 0.5rem;
            color: #1e293b;
        }
        .card p {
            color: #64748b;
        }
        .updates {
            background: #f8fafc;
            padding: 3rem 2rem;
            border-radius: 32px;
            max-width: 1200px;
            margin: 2rem auto;
        }
        .updates h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #1e293b;
        }
        .update-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .update-item {
            background: white;
            border-left: 4px solid #2563eb;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .update-date {
            font-size: 0.8rem;
            color: #64748b;
            display: block;
            margin-bottom: 0.5rem;
        }
        .update-item h4 {
            margin-bottom: 0.5rem;
            color: #1e293b;
        }
        .update-item p {
            color: #475569;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 8px rgba(37,99,235,0.2);
        }
        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: white;
            color: #2563eb;
            border: 1px solid #2563eb;
        }
        .btn-secondary:hover {
            background: #f0f9ff;
        }
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            .hero-stats {
                gap: 1rem;
            }
            .stat span {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>Your Guide to <span class="highlight">Justice</span> & Legal Rights</h1>
                <p>Free legal information, case tracking, and AI-powered assistance for everyone.</p>
                <div class="hero-buttons">
                    <a href="chatbot.php" class="btn btn-primary">Chat with Legal AI <i class="fas fa-robot"></i></a>
                    <a href="guidance.php" class="btn btn-secondary">Explore Guidance <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="hero-stats">
                <div class="stat"><span><?php echo $total_resources ?: '500'; ?>+</span> Legal Resources</div>
                <div class="stat"><span>24/7</span> AI Support</div>
                <div class="stat"><span><?php echo $total_users ?: '10k'; ?>+</span> Users Helped</div>
            </div>
        </section>

        <!-- Quick Access Cards -->
        <section class="quick-access">
            <h2>How Can We Help You Today?</h2>
            <div class="card-grid">
                <div class="card" onclick="location.href='tracker.php'">
                    <i class="fas fa-gavel"></i>
                    <h3>Case Tracker</h3>
                    <p>Track your legal case status and get updates.</p>
                </div>
                <div class="card" onclick="location.href='chatbot.php'">
                    <i class="fas fa-comments"></i>
                    <h3>AI Legal Chat</h3>
                    <p>Instant answers to your legal questions.</p>
                </div>
                <div class="card" onclick="location.href='resources.php'">
                    <i class="fas fa-book"></i>
                    <h3>Legal Library</h3>
                    <p>Browse laws, acts, and legal procedures.</p>
                </div>
                <div class="card" onclick="location.href='awareness.php'">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Awareness Campaigns</h3>
                    <p>Know your rights and legal updates.</p>
                </div>
            </div>
        </section>

        <!-- Recent Updates -->
        <section class="updates">
            <h2>Legal Awareness Spotlight</h2>
            <div class="update-list">
                <?php if (empty($updates)): ?>
                    <div class="update-item">
                        <span class="update-date">April 10, 2025</span>
                        <h4>New Data Protection Act Guidelines</h4>
                        <p>Understanding user consent and penalties for non-compliance.</p>
                    </div>
                    <div class="update-item">
                        <span class="update-date">April 5, 2025</span>
                        <h4>Free Legal Aid Clinics in May</h4>
                        <p>Locate your nearest center for pro bono legal assistance.</p>
                    </div>
                    <div class="update-item">
                        <span class="update-date">March 28, 2025</span>
                        <h4>Supreme Court Mandates Fast-track Courts</h4>
                        <p>New directives for speedy trial of pending cases.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($updates as $update): ?>
                        <div class="update-item">
                            <span class="update-date"><?php echo date('F d, Y', strtotime($update['date'])); ?></span>
                            <h4><?php echo htmlspecialchars($update['title']); ?></h4>
                            <p><?php echo htmlspecialchars($update['summary']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>
    
    <script src="js/main.js"></script>
    <script>
        // Highlight current page in navbar
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop() || 'index.php';
            document.querySelectorAll('.nav-links a').forEach(link => {
                const href = link.getAttribute('href');
                if (href === currentPage || (currentPage === 'index.php' && href === 'index.php')) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>