<?php
session_start();
require_once '../database/connection.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /ITCS330_project/index.php");
    exit;
}

$books = [];
$search_query = '';

// Handle search query for books
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = htmlspecialchars(trim($_GET['search']));
    try {
        $stmt = $db->prepare("SELECT id, title, author, isbn, genre_id, created_at FROM Books WHERE title LIKE :search ORDER BY created_at DESC");
        $stmt->bindValue(':search', '%' . $search_query . '%');
        $stmt->execute();
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        echo "Error: " . $ex->getMessage();
        exit;
    }
} else {
    // Fetch all books if no search query
    try {
        $stmt = $db->query("SELECT id, title, author, isbn, genre_id, created_at FROM Books ORDER BY created_at DESC");
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        echo "Error: " . $ex->getMessage();
        exit;
    }
}

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_book_id'])) {
    $delete_book_id = $_POST['delete_book_id'];
    try {
        $delete_stmt = $db->prepare("DELETE FROM Books WHERE id = :id");
        $delete_stmt->bindParam(':id', $delete_book_id, PDO::PARAM_INT);
        $delete_stmt->execute();
        header("Location: manage_books.php"); // Refresh the page after deletion
        exit;
    } catch (PDOException $ex) {
        echo "Error deleting book: " . $ex->getMessage();
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Books</title>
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

        button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            font-size: 0.9rem;
            border-radius: 3px;
            cursor: pointer;
        }

        button:hover {
            background-color: #c82333;
        }

        .edit-button {
            background-color: #28a745;
            color: white;
        }

        .edit-button:hover {
            background-color: #218838;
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
        <h1>Manage Books</h1>

        <!-- Search Bar -->
        <form class="search-container" action="manage_books.php" method="GET">
            <input type="text" name="search" placeholder="Search by book title..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Genre ID</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($books)): ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['id']); ?></td>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                            <td><?php echo htmlspecialchars($book['genre_id']); ?></td>
                            <td><?php echo htmlspecialchars($book['created_at']); ?></td>
                            <td>
                                <form action="manage_books.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="delete_book_id" value="<?php echo $book['id']; ?>">
                                    <button type="submit">Delete</button>
                                </form>
                                <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="edit-button" style="text-decoration: none; padding: 5px 10px; border-radius: 3px;">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No books found matching your search.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
