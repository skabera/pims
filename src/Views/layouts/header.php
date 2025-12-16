<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preacher Invitation System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        /* Basic Dash Layout */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f7f6; }
        .wrapper { display: flex; height: 100vh; }
        .sidebar { width: 250px; background: #2c3e50; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; font-size: 1.2rem; font-weight: bold; background: #1a252f; }
        .nav-links { list-style: none; padding: 0; margin: 0; flex: 1; }
        .nav-links li a { display: block; padding: 15px 20px; color: #ecf0f1; text-decoration: none; border-bottom: 1px solid #34495e; transition: 0.3s; }
        .nav-links li a:hover { background: #34495e; padding-left: 25px; }
        .main-content { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
        .top-bar { background: white; padding: 15px 30px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; }
        .content { padding: 30px; }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background-color: #f8f9fa; font-weight: 600; color: #555; }
        tr:hover { background-color: #f1f1f1; }
        
        /* Buttons */
        .btn { padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .btn-primary { background: #007bff; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-success { background: #28a745; color: white; }
        
        /* Cards */
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card h3 { margin-top: 0; }
        
        /* Forms */
        input[type="text"], input[type="date"], select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <div class="sidebar-header">PIMS</div>
            <ul class="nav-links">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li><a href="<?= BASE_URL ?>/admin/dashboard">Dashboard</a></li>
                    <li><a href="<?= BASE_URL ?>/admin/districts">Districts</a></li>
                    <li><a href="<?= BASE_URL ?>/admin/local-churches">Local Churches</a></li>
                    <li><a href="<?= BASE_URL ?>/admin/pastors">Pastors</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>/pastor/dashboard">Dashboard</a></li>
                    <li><a href="<?= BASE_URL ?>/pastor/preachers">Manage Preachers</a></li>
                    <li><a href="<?= BASE_URL ?>/pastor/invitations">Invitations</a></li>
                <?php endif; ?>
                <li><a href="<?= BASE_URL ?>/logout">Logout</a></li>
            </ul>
        </nav>
        <div class="main-content">
            <header class="top-bar">
                <span>Welcome, <strong><?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?></strong></span>
                <a href="<?= BASE_URL ?>/logout" class="btn btn-danger">Logout</a>
            </header>
            <div class="content">
