<?php
require_once '../db.php';
requireAdmin();

// Get admin statistics
$stats = [];
$stats['total_users'] = getRecord("SELECT COUNT(*) as count FROM users")['count'];
$stats['total_messages'] = getRecord("SELECT COUNT(*) as count FROM contact_messages")['count'];
$stats['unread_messages'] = getRecord("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'")['count'];
$stats['total_cases'] = getRecord("SELECT COUNT(*) as count FROM cases")['count'];
$stats['active_campaigns'] = getRecord("SELECT COUNT(*) as count FROM campaigns WHERE is_active = 1")['count'];
$stats['total_resources'] = getRecord("SELECT COUNT(*) as count FROM legal_resources")['count'];

// Get recent users
$recent_users = getRecords("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

// Get recent messages
$recent_messages = getRecords("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");

// Get recent activity
$recent_activity = getRecords("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Legal Help Portal</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
        }
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 280px;
            background: #0f172a;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid #1e293b;
        }
        .sidebar-header h3 {
            margin-top: 0.5rem;
            font-size: 1.1rem;
        }
        .sidebar-nav {
            padding: 1rem 0;
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: #1e293b;
            color: white;
            border-left: 3px solid #3b82f6;
        }
        .sidebar-nav a i {
            width: 24px;
        }
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 1.5rem;
        }
        .top-bar {
            background: white;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 55px;
            height: 55px;
            background: #eef2ff;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #2563eb;
        }
        .stat-info h2 {
            font-size: 1.8rem;
            margin: 0;
            color: #1e293b;
        }
        .stat-info p {
            margin: 0;
            color: #64748b;
            font-size: 0.875rem;
        }
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
        }
        .admin-card {
            background: white;
            border-radius: 16px;
            padding: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .admin-card h3 {
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
        }
        .user-item, .message-item, .activity-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .user-item:last-child, .message-item:last-child, .activity-item:last-child {
            border-bottom: none;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
        }
        .badge-admin {
            background: #e0e7ff;
            color: #4338ca;
        }
        .badge-user {
            background: #dcfce7;
            color: #16a34a;
        }
        .badge-unread {
            background: #fee2e2;
            color: #dc2626;
        }
        .btn-icon {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            margin-left: 0.5rem;
        }
        .text-sm {
            font-size: 0.8rem;
            color: #64748b;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-balance-scale" style="font-size: 2rem;"></i>
                <h3>Admin Panel</h3>
                <p class="