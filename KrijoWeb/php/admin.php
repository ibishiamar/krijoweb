<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Get user info
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Përcakto emrin e kolonës primare në orders
$order_id_column = 'id'; // orders tabela përdor 'id'

// Përcakto emrin e kolonës primare në contacts
$contact_id_column = 'contact_id'; // contacts tabela përdor 'contact_id'

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (isAdmin() || $role === 'staff') {
        $order_id = intval($_POST['order_id']);
        $new_status = sanitize($_POST['status']);
        
        $updateSql = "UPDATE orders SET status = ? WHERE $order_id_column = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("si", $new_status, $order_id);
        $updateStmt->execute();
        $updateStmt->close();
        header("Location: admin.php?tab=orders");
        exit;
    }
}

// Handle delete order (only admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order']) && isAdmin()) {
    $order_id = intval($_POST['order_id']);
    $deleteSql = "DELETE FROM orders WHERE $order_id_column = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $order_id);
    $deleteStmt->execute();
    $deleteStmt->close();
    header("Location: admin.php?tab=orders");
    exit;
}

// Handle delete contact (only admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_contact']) && isAdmin()) {
    $contact_id = intval($_POST['contact_id']);
    $deleteSql = "DELETE FROM contacts WHERE $contact_id_column = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $contact_id);
    $deleteStmt->execute();
    $deleteStmt->close();
    header("Location: admin.php?tab=contacts");
    exit;
}

// Get statistics
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='pending'")->fetch_assoc()['count'];
$in_review_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='in_review'")->fetch_assoc()['count'];
$approved_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='approved'")->fetch_assoc()['count'];
$completed_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='completed'")->fetch_assoc()['count'];
$cancelled_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='cancelled'")->fetch_assoc()['count'];
$total_contacts = $conn->query("SELECT COUNT(*) as count FROM contacts")->fetch_assoc()['count'];
$unread_contacts = $conn->query("SELECT COUNT(*) as count FROM contacts WHERE is_read=0")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

// Package statistics
$package_stats = [];
$packages = ['Basic', 'Professional', 'Enterprise'];
foreach($packages as $pkg) {
    $result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE package='$pkg'");
    $package_stats[$pkg] = $result ? $result->fetch_assoc()['count'] : 0;
}

// Get orders with filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status_filter = isset($_GET['status_filter']) ? sanitize($_GET['status_filter']) : '';
$package_filter = isset($_GET['package_filter']) ? sanitize($_GET['package_filter']) : '';

$orders_query = "SELECT * FROM orders WHERE 1=1";
if($search) {
    $orders_query .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
}
if($status_filter) {
    $orders_query .= " AND status = '$status_filter'";
}
if($package_filter) {
    $orders_query .= " AND package = '$package_filter'";
}
$orders_query .= " ORDER BY created_at DESC";
$orders_result = $conn->query($orders_query);

// Get contacts - përdor contact_id
$contacts_query = "SELECT *, contact_id as id FROM contacts ORDER BY is_read ASC, created_at DESC";
$contacts_result = $conn->query($contacts_query);

// Mark contact as read - përdor contact_id
if (isset($_GET['mark_read'])) {
    $contact_id = intval($_GET['mark_read']);
    $conn->query("UPDATE contacts SET is_read = 1 WHERE contact_id = $contact_id");
    header("Location: admin.php?tab=contacts");
    exit;
}

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - KrijoWeb.tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-header h3 {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .sidebar-header p {
            font-size: 12px;
            opacity: 0.6;
            margin-top: 8px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 20px 15px;
        }
        .sidebar-menu li {
            margin: 5px 0;
            border-radius: 12px;
            transition: all 0.3s;
        }
        .sidebar-menu li:hover, .sidebar-menu li.active {
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }
        .sidebar-menu li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .sidebar-menu li a i {
            width: 24px;
            font-size: 18px;
        }
        .main-content {
            margin-left: 280px;
            padding: 25px;
        }
        .top-header {
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .top-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-info span {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 20px;
            background: #f1f5f9;
            border-radius: 50px;
            font-weight: 500;
            color: #0f172a;
        }
        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239,68,68,0.3);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            font-size: 32px;
            font-weight: 800;
            color: #6366f1;
            margin-bottom: 8px;
        }
        .stat-card p {
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tab-pane {
            display: none;
        }
        .tab-pane.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .section-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        .section-title i {
            color: #6366f1;
        }
        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filters input, .filters select {
            padding: 10px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            background: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 15px;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 600;
            font-size: 13px;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        tr:hover {
            background: #f8fafc;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-in_review { background: #dbeafe; color: #1e40af; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-completed { background: #a7f3d0; color: #064e3b; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .package-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .package-basic { background: #e0e7ff; color: #3730a3; }
        .package-professional { background: #fce7f3; color: #9d174d; }
        .package-enterprise { background: #fed7aa; color: #92400e; }
        .btn-small {
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-view { background: #6366f1; color: white; }
        .btn-delete { background: #ef4444; color: white; }
        .btn-read { background: #10b981; color: white; }
        .btn-small:hover { transform: translateY(-2px); opacity: 0.9; }
        select.status-select {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: white;
            cursor: pointer;
            font-size: 13px;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal-close {
            background: #ef4444;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 20px;
        }
        @media (max-width: 768px) {
            .sidebar { left: -280px; }
            .main-content { margin-left: 0; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header"><h3><i class="fas fa-code"></i> KrijoWeb</h3><p>Admin Panel</p></div>
        <ul class="sidebar-menu">
            <li class="<?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>"><a href="?tab=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li class="<?php echo $active_tab == 'orders' ? 'active' : ''; ?>"><a href="?tab=orders"><i class="fas fa-shopping-cart"></i> Porositë</a></li>
            <li class="<?php echo $active_tab == 'contacts' ? 'active' : ''; ?>"><a href="?tab=contacts"><i class="fas fa-envelope"></i> Mesazhet</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="top-header">
            <h2><i class="fas fa-tachometer-alt"></i> Admin Panel</h2>
            <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($username); ?> <span style="color:#6366f1; font-size:11px;">(<?php echo $role; ?>)</span></span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Dil</a>
            </div>
        </div>

        <!-- Dashboard Tab -->
        <div id="dashboard" class="tab-pane <?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>">
            <div class="stats-grid">
                <div class="stat-card"><h3><?php echo $total_orders; ?></h3><p><i class="fas fa-shopping-cart"></i> Total Porosi</p></div>
                <div class="stat-card"><h3><?php echo $pending_orders; ?></h3><p><i class="fas fa-clock"></i> Në Pritje</p></div>
                <div class="stat-card"><h3><?php echo $in_review_orders; ?></h3><p><i class="fas fa-search"></i> Në Shqyrtim</p></div>
                <div class="stat-card"><h3><?php echo $approved_orders; ?></h3><p><i class="fas fa-check-circle"></i> Të Miratuara</p></div>
                <div class="stat-card"><h3><?php echo $completed_orders; ?></h3><p><i class="fas fa-award"></i> Të Kryera</p></div>
                <div class="stat-card"><h3><?php echo $cancelled_orders; ?></h3><p><i class="fas fa-times-circle"></i> Të Anuluara</p></div>
                <div class="stat-card"><h3><?php echo $total_contacts; ?></h3><p><i class="fas fa-envelope"></i> Mesazhe</p></div>
                <div class="stat-card"><h3><?php echo $unread_contacts; ?></h3><p><i class="fas fa-envelope-open"></i> Të Palexuara</p></div>
            </div>
            <div class="section-card">
                <div class="section-title"><i class="fas fa-chart-pie"></i><h3>Statistikat sipas Paketave</h3></div>
                <div style="display: flex; gap: 30px; flex-wrap: wrap; justify-content: center;">
                    <?php foreach($package_stats as $pkg => $count): ?>
                    <div style="text-align: center;">
                        <div style="width: 100px; height: 100px; margin: 0 auto; border-radius: 50%; background: conic-gradient(#6366f1 0deg <?php echo $total_orders > 0 ? ($count/$total_orders*360) : 0; ?>deg, #e2e8f0 <?php echo $total_orders > 0 ? ($count/$total_orders*360) : 0; ?>deg); display: flex; align-items: center; justify-content: center;">
                            <div style="width: 70px; height: 70px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px;"><?php echo $count; ?></div>
                        </div>
                        <p style="margin-top: 10px; font-weight: 600;"><?php echo $pkg; ?></p>
                        <p style="color: #6366f1;"><?php echo $total_orders > 0 ? round(($count/$total_orders)*100, 1) : 0; ?>%</p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Orders Tab -->
        <div id="orders" class="tab-pane <?php echo $active_tab == 'orders' ? 'active' : ''; ?>">
            <div class="section-card">
                <div class="section-title"><i class="fas fa-shopping-cart"></i><h3>Porositë e Klientëve</h3></div>
                <div class="filters">
                    <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; width: 100%;">
                        <input type="hidden" name="tab" value="orders">
                        <input type="text" name="search" placeholder="Kërko..." value="<?php echo htmlspecialchars($search); ?>" style="flex: 1;">
                        <select name="status_filter">
                            <option value="">Të gjitha</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Në Pritje</option>
                            <option value="in_review" <?php echo $status_filter == 'in_review' ? 'selected' : ''; ?>>Në Shqyrtim</option>
                            <option value="approved" <?php echo $status_filter == 'approved' ? 'selected' : ''; ?>>I Miratuar</option>
                            <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>I Kryer</option>
                            <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>I Anuluar</option>
                        </select>
                        <select name="package_filter">
                            <option value="">Të gjitha</option>
                            <option value="Basic" <?php echo $package_filter == 'Basic' ? 'selected' : ''; ?>>Basic</option>
                            <option value="Professional" <?php echo $package_filter == 'Professional' ? 'selected' : ''; ?>>Professional</option>
                            <option value="Enterprise" <?php echo $package_filter == 'Enterprise' ? 'selected' : ''; ?>>Enterprise</option>
                        </select>
                        <button type="submit" class="btn-small btn-view">Filtro</button>
                        <a href="?tab=orders" class="btn-small" style="background:#64748b; color:white; padding:6px 12px; text-decoration:none; border-radius:8px;">Rivendos</a>
                    </form>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Emri</th><th>Email</th><th>Paketa</th><th>Statusi</th><th>Data</th><th>Veprimet</th></tr>
                        </thead>
                        <tbody>
                            <?php if($orders_result && $orders_result->num_rows > 0): ?>
                            <?php while($order = $orders_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['name']); ?></br><small><?php echo htmlspecialchars($order['phone']); ?></small></td>
                                <td><?php echo htmlspecialchars($order['email']); ?></td>
                                <td><span class="package-badge package-<?php echo strtolower($order['package']); ?>"><?php echo $order['package']; ?></span></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Në Pritje</option>
                                            <option value="in_review" <?php echo $order['status'] == 'in_review' ? 'selected' : ''; ?>>Në Shqyrtim</option>
                                            <option value="approved" <?php echo $order['status'] == 'approved' ? 'selected' : ''; ?>>I Miratuar</option>
                                            <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>I Kryer</option>
                                            <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>I Anuluar</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <button onclick='viewOrder(<?php echo json_encode($order); ?>)' class="btn-small btn-view"><i class="fas fa-eye"></i></button>
                                    <?php if(isAdmin()): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('A jeni i sigurtë?')">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <button type="submit" name="delete_order" class="btn-small btn-delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; padding: 40px;">Nuk ka porosi</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Contacts Tab - Përdor contact_id -->
        <div id="contacts" class="tab-pane <?php echo $active_tab == 'contacts' ? 'active' : ''; ?>">
            <div class="section-card">
                <div class="section-title"><i class="fas fa-envelope"></i><h3>Mesazhet</h3></div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Emri</th><th>Email</th><th>Mesazhi</th><th>Data</th><th>Statusi</th><th>Veprimet</th></tr>
                        </thead>
                        <tbody>
                            <?php if($contacts_result && $contacts_result->num_rows > 0): ?>
                            <?php while($contact = $contacts_result->fetch_assoc()): ?>
                            <tr style="<?php echo !$contact['is_read'] ? 'background:#fef3c720;' : ''; ?>">
                                <td>#<?php echo $contact['contact_id']; ?></td>
                                <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                <td><?php echo substr(htmlspecialchars($contact['message']), 0, 40); ?>...</br><small><?php echo htmlspecialchars($contact['name']); ?></small></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($contact['created_at'])); ?></td>
                                <td>
                                    <?php if(!$contact['is_read']): ?>
                                        <span class="status-badge status-pending"><i class="fas fa-envelope"></i> E Palexuar</span>
                                    <?php else: ?>
                                        <span class="status-badge status-completed"><i class="fas fa-check-circle"></i> E Lexuar</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button onclick='viewContact(<?php echo json_encode($contact); ?>)' class="btn-small btn-view"><i class="fas fa-eye"></i></button>
                                    <?php if(!$contact['is_read']): ?>
                                        <a href="?mark_read=<?php echo $contact['contact_id']; ?>&tab=contacts" class="btn-small btn-read"><i class="fas fa-check"></i> Lexo</a>
                                    <?php endif; ?>
                                    <?php if(isAdmin()): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('A jeni i sigurtë?')">
                                        <input type="hidden" name="contact_id" value="<?php echo $contact['contact_id']; ?>">
                                        <button type="submit" name="delete_contact" class="btn-small btn-delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; padding: 40px;">Nuk ka mesazhe</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="orderModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-shopping-cart"></i> Detajet e Porosisë</h3>
            <div id="orderDetails"></div>
            <button class="modal-close" onclick="closeModal()">Mbyll</button>
        </div>
    </div>
    <div id="contactModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-envelope"></i> Detajet e Mesazhit</h3>
            <div id="contactDetails"></div>
            <button class="modal-close" onclick="closeModal()">Mbyll</button>
        </div>
    </div>

    <script>
        function viewOrder(order) {
            const modal = document.getElementById('orderModal');
            const details = document.getElementById('orderDetails');
            details.innerHTML = `
                <p><strong>ID:</strong> #${order.id}</p>
                <p><strong>Emri:</strong> ${order.name || ''}</p>
                <p><strong>Email:</strong> ${order.email || ''}</p>
                <p><strong>Telefoni:</strong> ${order.phone || ''}</p>
                <p><strong>Paketa:</strong> ${order.package || ''}</p>
                <p><strong>Lloji i Projektit:</strong> ${order.project_type || 'N/A'}</p>
                <p><strong>Përshkrimi:</strong> ${order.message || ''}</p>
                <p><strong>Afati:</strong> ${order.deadline || 'Nuk është specifikuar'}</p>
                <p><strong>Statusi:</strong> ${order.status || ''}</p>
                <p><strong>Data:</strong> ${order.created_at ? new Date(order.created_at).toLocaleDateString('sq') : ''}</p>
            `;
            modal.classList.add('active');
        }

        function viewContact(contact) {
            const modal = document.getElementById('contactModal');
            const details = document.getElementById('contactDetails');
            details.innerHTML = `
                <p><strong>ID:</strong> #${contact.contact_id}</p>
                <p><strong>Emri:</strong> ${contact.name}</p>
                <p><strong>Email:</strong> ${contact.email}</p>
                <p><strong>Mesazhi:</strong> ${contact.message}</p>
                <p><strong>Data:</strong> ${new Date(contact.created_at).toLocaleString('sq')}</p>
                <p><strong>Statusi:</strong> ${contact.is_read ? 'I lexuar' : 'I palexuar'}</p>
            `;
            modal.classList.add('active');
        }

        function closeModal() {
            document.querySelectorAll('.modal').forEach(m => m.classList.remove('active'));
        }
        window.onclick = function(e) { if(e.target.classList.contains('modal')) closeModal(); }
    </script>
</body>
</html>