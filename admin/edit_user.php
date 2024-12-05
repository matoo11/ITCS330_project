<?php
session_start();
require_once '../database/connection.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /ITCS330_project/index.php");
    exit;
}

// Check if a user ID is provided in the query string
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_user_accounts.php");
    exit;
}

$user_id = htmlspecialchars($_GET['id']);
$errors = [];
$success = "";

// Fetch user details
try {
    $stmt = $db->prepare("SELECT id, name, email, role FROM Users WHERE id = :id");
    $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header("Location: manage_user_accounts.php");
        exit;
    }
} catch (PDOException $ex) {
    echo "Error fetching user details: " . $ex->getMessage();
    exit;
}

// Handle form submission to update user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $role = htmlspecialchars(trim($_POST['role']));

    // Validate inputs
    if (empty($name) || empty($email) || empty($role)) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (!in_array($role, ['admin', 'user'])) {
        $errors[] = "Invalid role.";
    }

    if (empty($errors)) {
        try {
            $update_stmt = $db->prepare("UPDATE Users SET name = :name, email = :email, role = :role WHERE id = :id");
            $update_stmt->bindParam(':name', $name);
            $update_stmt->bindParam(':email', $email);
            $update_stmt->bindParam(':role', $role);
            $update_stmt->bindParam(':id', $user_id, PDO::PARAM_INT);

            if ($update_stmt->execute()) {
                $success = "User details updated successfully.";
            } else {
                $errors[] = "Failed to update user details.";
            }
        } catch (PDOException $ex) {
            if (str_contains($ex->getMessage(), 'Duplicate entry')) {
                $errors[] = "The email address is already in use.";
            } else {
                $errors[] = "Database error: " . $ex->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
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

        input[type="text"], input[type="email"], select, button {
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
        <h1>Edit User</h1>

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

        <form action="edit_user.php?id=<?php echo $user_id; ?>" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
            </select>

            <button type="submit">Update User</button>
        </form>

        <a href="manage_user_account.php" style="display: inline-block; margin-top: 20px; text-decoration: none; color: #007bff;">Back to Manage Users</a>
    </div>
</body>
</html>
