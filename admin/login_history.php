<?php
session_start();
require_once '../database/connection.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /ITCS330_project/index.php");
    exit;
}

$login_history = [];
$search_query = '';

// Handle search query for login history
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = htmlspecialchars(trim($_GET['search']));
    try {
        $stmt = $db->prepare("
            SELECT Login_History.id, Users.name AS user_name, Login_History.login_time, Login_History.ip_address
            FROM Login_History
            JOIN Users ON Login_History.user_id = Users.id
            WHERE Users.name LIKE :search
            ORDER BY Login_History.login_time DESC
        ");
        $stmt->bindValue(':search', '%' . $search_query . '%');
        $stmt->execute();
        $login_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        echo "Error fetching login history: " . $ex->getMessage();
        exit;
    }
} else {
    // Fetch all login history if no search query
    try {
        $stmt = $db->query("
            SELECT Login_History.id, Users.name AS user_name, Login_History.login_time, Login_History.ip_address
            FROM Login_History
            JOIN Users ON Login_History.user_id = Users.id
            ORDER BY Login_History.login_time DESC
        ");
        $login_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        echo "Error fetching login history: " . $ex->getMessage();
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login History</title>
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

        #sidebar ul li a:hover,
        #sidebar ul li a.active {
            background-color: #495057;
        }

        /* Main content */
        #content {
            flex: 1;
            padding: 20px;
            background-color: #f4f4f4;
        }

        h1 {
            margin-bottom: 20px;
        }

        .search-container {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-container input[type="text"] {
            flex: 1;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .search-container button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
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
        <h1>Login History</h1>

        <!-- Search Bar -->
        <form class="search-container" action="login_history.php" method="GET">
            <input type="text" name="search" placeholder="Search by user name..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Login Time</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($login_history)): ?>
                    <?php foreach ($login_history as $entry): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($entry['id']); ?></td>
                            <td><?php echo htmlspecialchars($entry['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($entry['login_time']); ?></td>
                            <td><?php echo htmlspecialchars($entry['ip_address']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No login history found matching your search.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
