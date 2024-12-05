<?php
session_start();
require_once '../database/connection.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /ITCS330_project/index.php");
    exit;
}

$errors = [];
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $genre_name = htmlspecialchars(trim($_POST['genre_name']));

    // Validate input
    if (empty($genre_name)) {
        $errors[] = "Genre name is required.";
    }

    if (empty($errors)) {
        try {
            // Check if the genre already exists
            $check_stmt = $db->prepare("SELECT COUNT(*) FROM Genres WHERE name = :name");
            $check_stmt->bindParam(':name', $genre_name);
            $check_stmt->execute();
            $genre_exists = $check_stmt->fetchColumn();

            if ($genre_exists) {
                $errors[] = "The genre '$genre_name' already exists.";
            } else {
                // Insert the genre into the database
                $stmt = $db->prepare("INSERT INTO Genres (name) VALUES (:name)");
                $stmt->bindParam(':name', $genre_name);

                if ($stmt->execute()) {
                    $success = "Genre added successfully!";
                } else {
                    $errors[] = "An error occurred while adding the genre.";
                }
            }
        } catch (PDOException $ex) {
            $errors[] = "Database error: " . $ex->getMessage();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Genre</title>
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
            justify-content: center;
            align-items: center;
        }

        form {
            width: 100%;
            max-width: 500px;
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        form h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"], button {
            display: block;
            width: 90%;
            margin-bottom: 15px;
            margin-left: 20px;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .genre{
            width: 430px !important;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error, .success {
            max-width: 500px;
            margin: 10px auto;
            padding: 10px;
            border-radius: 5px;
        }
        .error {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
        .success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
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
        <form action="add_genres.php" method="POST">
            <h1>Add a New Genre</h1>

            <!-- Display errors -->
            <?php if (!empty($errors)): ?>
                <div class="error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Display success message -->
            <?php if (!empty($success)): ?>
                <div class="success">
                    <p><?php echo $success; ?></p>
                </div>
            <?php endif; ?>

            <!-- Form fields -->
            <input type="text" class="genre" name="genre_name" placeholder="Genre Name" required>
            <button type="submit">Add Genre</button>
        </form>
    </div>
</body>
</html>
