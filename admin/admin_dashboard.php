<?php
session_start();
require_once '../database/connection.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /ITCS330_project/index.php");
    exit;
}

// Fetch statistics from the database
try {
    // Total users
    $users_stmt = $db->query("SELECT COUNT(*) AS total_users FROM Users");
    $total_users = $users_stmt->fetch(PDO::FETCH_ASSOC)['total_users'];

    // Total books
    $books_stmt = $db->query("SELECT COUNT(*) AS total_books FROM Books");
    $total_books = $books_stmt->fetch(PDO::FETCH_ASSOC)['total_books'];

    // Total genres
    $genres_stmt = $db->query("SELECT COUNT(*) AS total_genres FROM Genres");
    $total_genres = $genres_stmt->fetch(PDO::FETCH_ASSOC)['total_genres'];

    // Recent login activity with user names
    $login_stmt = $db->query("
        SELECT Login_History.user_id, Users.name AS user_name, Login_History.login_time, Login_History.ip_address 
        FROM Login_History 
        JOIN Users ON Login_History.user_id = Users.id 
        ORDER BY Login_History.login_time DESC 
        LIMIT 5
    ");
    $recent_logins = $login_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    echo "Error: " . $ex->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Sidebar */
        #sidebar {
            width: 220px;
            background-color: #343a40;
            color: white;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }
        #sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
        }
        #sidebar ul {
            list-style: none;
            padding: 0;
        }
        #sidebar ul li {
            margin: 10px 0;
        }
        #sidebar ul li a {
            text-decoration: none;
            color: white;
            display: block;
            padding: 10px 15px;
            border-radius: 5px;
        }
        #sidebar ul li a:hover, #sidebar ul li a.active {
            background-color: #495057;
        }

        /* Main content */
        #content {
            flex: 1;
            padding: 20px;
            background-color: #f4f4f4;
        }
        #content h1 {
            margin-bottom: 20px;
        }

        /* Cards */
        .cards {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .card {
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            padding: 20px;
            text-align: center;
            flex: 1;
            margin: 0 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-decoration: none;
        }
        .card:nth-child(2) {
            background-color: #28a745;
        }
        .card:nth-child(3) {
            background-color: #17a2b8;
        }
        .card h5 {
            margin: 0 0 10px;
        }
        .card p {
            font-size: 2rem;
            margin: 0;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            overflow: hidden;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #007bff;
            color: white;
        }
        table tbody tr:nth-child(even) {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <h4>Admin Panel</h4>
        <ul>
            <li><a href="/ITCS330_project/index.php">Home</a></li>
            <li><a href="/ITCS330_project/admin/admin_dashboard.php">Admin Dashboard</a></li>
            <li><a href="/ITCS330_project/admin/add_book.php">Add Book</a></li>
            <li><a href="/ITCS330_project/admin/manage_books.php">Manage Books</a></li>
            <li><a href="/ITCS330_project/admin/manage_user_account.php">Manage User Account</a></li>
            <li><a href="/ITCS330_project/admin/create_user.php">Create User</a></li>
            <li><a href="/ITCS330_project/admin/add_genres.php" >Add Genres</a></li>
            <li><a href="/ITCS330_project/admin/login_history.php">Login History</a></li>
            <li><a href="/ITCS330_project/users/logout.php">Logout</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div id="content">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>

        <!-- Statistics Section -->
        <div class="cards">
            <a href="/ITCS330_project/admin/manage_user_account.php" class="card">
                <h5>Total Users</h5>
                <p><?php echo $total_users; ?></p>
            </a>
            <a href="/ITCS330_project/admin/manage_books.php" class="card">
                <h5>Total Books</h5>
                <p><?php echo $total_books; ?></p>
            </a>
            <a href="/ITCS330_project/admin/view_genres.php" class="card">
                <h5>Total Genres</h5>
                <p><?php echo $total_genres; ?></p>
            </a>
        </div>

        <!-- Recent Login Activity -->
        <h2>Recent Login Activity</h2>
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Login Time</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_logins as $login): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($login['user_id']); ?></td>
                        <td><?php echo htmlspecialchars($login['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($login['login_time']); ?></td>
                        <td><?php echo htmlspecialchars($login['ip_address']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
