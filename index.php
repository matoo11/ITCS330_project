<?php
require_once 'database/create_database.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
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
            display: flex;
            flex-direction: column;
            
        }

        form {
            width: 100%;
            max-width: 500px;
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        section h1 {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <h4>Library System</h4>
        <ul>
            <li><a href="/ITCS330_project/index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
            <?php if (!isset($_SESSION['user_id'])) : ?>
                <li><a href="/ITCS330_project/users/login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="/ITCS330_project/users/register.php"><i class="fas fa-user-plus"></i> Register</a></li>
            <?php else : ?>
                <?php if ($_SESSION['role'] === 'admin') : ?>
                    <li><a href="/ITCS330_project/admin/admin_dashboard.php"><i class="fas fa-tools"></i> Admin Dashboard</a></li>
                <?php endif; ?>
                <li><a href="/ITCS330_project/users/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            <?php endif; ?>
            <li><a href="/search"><i class="fas fa-search"></i> Search Books</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div id="content">
        <?php if (isset($_SESSION['user_id'])): ?>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</span>
        <?php endif; ?>

        <section>
            <h1>Welcome to the Library Management System</h1>
            <p>Search for books by title, author, or genre. Admins can manage the library database efficiently.</p>
            <form action="/search" method="GET">
                <input type="text" class="text" name="query" placeholder="Search books..." required>
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </section>
    </div>
</body>

</html>
