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
    $title = htmlspecialchars(trim($_POST['title']));
    $author = htmlspecialchars(trim($_POST['author']));
    $isbn = htmlspecialchars(trim($_POST['isbn']));
    $genre_id = $_POST['genre'];
    $availability = $_POST['availability'];

    // Validate inputs
    if (empty($title) || empty($author) || empty($isbn) || empty($genre_id) || $availability === "") {
        $errors[] = "All fields are required.";
    }

    // Validate ISBN format (10 or 13 digits)
    if (!preg_match('/^\d{10}(\d{3})?$/', $isbn)) {
        $errors[] = "ISBN must be 10 or 13 digits.";
    }

    if (empty($errors)) {
        try {
            // Insert the book into the database
            $stmt = $db->prepare("INSERT INTO Books (title, author, isbn, genre_id, availability) VALUES (:title, :author, :isbn, :genre_id, :availability)");
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':author', $author);
            $stmt->bindParam(':isbn', $isbn);
            $stmt->bindParam(':genre_id', $genre_id);
            $stmt->bindParam(':availability', $availability);

            if ($stmt->execute()) {
                $success = "Book added successfully!";
            } else {
                $errors[] = "An error occurred while adding the book.";
            }
        } catch (PDOException $ex) {
            $errors[] = "Database error: " . $ex->getMessage();
        }
    }
}

// Fetch genres from the database for the dropdown
try {
    $genres_stmt = $db->query("SELECT * FROM Genres");
    $genres = $genres_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $errors[] = "Error fetching genres: " . $ex->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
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
        input[type="text"], select, button {
            display: block;
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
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
            <li><a href="/ITCS330_project/users/index.php">Home</a></li>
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
        <form action="add_book.php" method="POST">
            <h1>Add a New Book</h1>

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
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="text" name="isbn" placeholder="ISBN (10 or 13 digits)" required>
            <select name="genre" required>
                <option value="">Select Genre</option>
                <?php foreach ($genres as $genre): ?>
                    <option value="<?php echo $genre['id']; ?>"><?php echo htmlspecialchars($genre['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="availability" required>
                <option value="">Select Availability</option>
                <option value="1">Available</option>
                <option value="0">Unavailable</option>
            </select>
            <button type="submit">Add Book</button>
        </form>
    </div>
</body>
</html>
