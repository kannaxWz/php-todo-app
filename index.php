<?php
// 1. Database Connection (Make sure 'todo_app' matches the database you created)
$host = '127.0.0.1';
$db   = 'todo_app';
$user = 'root'; // Default username for XAMPP/WAMP
$pass = '';     // Default password is usually empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // Set PDO to throw exceptions on errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// 2. Add task
if (isset($_POST['task']) && !empty(trim($_POST['task']))) {
    $task = trim($_POST['task']);
    $stmt = $pdo->prepare('INSERT INTO todos (task) VALUES (?)');
    $stmt->execute([$task]);
    
    // Redirect to refresh the page and prevent duplicate form submissions
    header('Location: index.php');
    exit;
}

// 3. Delete task
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM todos WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    
    header('Location: index.php');
    exit;
}

// 4. Fetch all tasks
$todos = $pdo->query('SELECT * FROM todos ORDER BY created DESC')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My To-Do List</title>
    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 40px auto; }
        ul { list-style-type: none; padding: 0; }
        li { padding: 10px; border-bottom: 1px solid #ccc; display: flex; justify-content: space-between; }
        a { color: red; text-decoration: none; }
    </style>
</head>
<body>

    <h1>My To-Do List</h1>
    
    <form method="POST" action="index.php">
        <input type="text" name="task" required placeholder="Enter a new task...">
        <button type="submit">Add</button>
    </form>

    <ul>
        <?php foreach ($todos as $todo): ?>
            <li>
                <span><?= htmlspecialchars($todo['task']) ?></span> 
                <a href="?delete=<?= $todo['id'] ?>">[Delete]</a>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>