<?php
session_start();
require_once '../database/connection.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /ITCS330_project/index.php");
    exit;
}

// Check if a book ID is provided in the query string
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_books.php");
    exit;
}

$book_id = htmlspecialchars($_GET['id']);
$errors = [];
$success = "";

// Fetch book details
try {
    $stmt = $db->prepare("SELECT id, title, author, isbn, genre_id FROM Books WHERE id = :id");
    $stmt->bindParam(':id', $book_id, PDO::PARAM_INT);
    $stmt->execute();
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        header("Location: manage_books.php");
        exit;
    }
} catch (PDOException $ex) {
    echo "Error fetching book details: " . $ex->getMessage();
    exit;
}

// Fetch all genres for the dropdown
try {
    $genre_stmt = $db->query("SELECT id, name FROM Genres");
    $genres = $genre_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    echo "Error fetching genres: " . $ex->getMessage();
    exit;
}

// Handle form submission to update book details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $author = htmlspecialchars(trim($_POST['author']));
    $isbn = htmlspecialchars(trim($_POST['isbn']));
    $genre_id = htmlspecialchars(trim($_POST['genre_id']));

    // Validate inputs
    if (empty($title) || empty($author) || empty($isbn) || empty($genre_id)) {
        $errors[] = "All fields are required.";
    }

    if (empty($errors)) {
        try {
            $update_stmt = $db->prepare("UPDATE Books SET title = :title, author = :author, isbn = :isbn, genre_id = :genre_id WHERE id = :id");
            $update_stmt->bindParam(':title', $title);
            $update_stmt->bindParam(':author', $author);
            $update_stmt->bindParam(':isbn', $isbn);
            $update_stmt->bindParam(':genre_id', $genre_id);
            $update_stmt->bindParam(':id', $book_id, PDO::PARAM_INT);

            if ($update_stmt->execute()) {
                $success = "Book details updated successfully.";
            } else {
                $errors[] = "Failed to update book details.";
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
    <title>Edit Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input[type="text"], select, button {
            padding: 10px;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .error, .success {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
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
    <div class="container">
        <h1>Edit Book</h1>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success">
                <p><?php echo $success; ?></p>
            </div>
        <?php endif; ?>

        <form action="edit_book.php?id=<?php echo $book_id; ?>" method="POST">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

            <label for="author">Author:</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>

            <label for="isbn">ISBN:</label>
            <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>" required>

            <label for="genre_id">Genre:</label>
            <select id="genre_id" name="genre_id" required>
                <?php foreach ($genres as $genre): ?>
                    <option value="<?php echo $genre['id']; ?>" <?php echo $book['genre_id'] == $genre['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($genre['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Update Book</button>
        </form>

        <a href="manage_books.php" style="display: inline-block; margin-top: 20px; text-decoration: none; color: #007bff;">Back to Manage Books</a>
    </div>
</body>
</html>
