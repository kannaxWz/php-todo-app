<?php
// 1. Database Connection 
$host = '127.0.0.1';
$db   = 'todo_app';
$user = 'root'; 
$pass = '';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// 2. Add task
if (isset($_POST['task']) && !empty(trim($_POST['task']))) {
    $task = trim($_POST['task']);
    $stmt = $pdo->prepare('INSERT INTO todos (task) VALUES (?)');
    $stmt->execute([$task]);
    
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
/* CSS Variables for easy color management */
:root {
    --bg-color: #121212; /* Deep black background */
    --card-bg: #1e1e1e;  /* Dark grey card */
    --text-main: #f5f5f5; /* Off-white text for readability */
    --accent: #ff8c00;    /* Bright Orange */
    --accent-hover: #e67e00; /* Darker Orange for hover */
    --danger: #ff4757;    /* A vibrant red for the delete button */
    --danger-hover: #ff6b81;
}

/* Full page styling */
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    background-color: var(--bg-color);
    color: var(--text-main);
    display: flex;
    justify-content: center;
    padding-top: 60px;
    margin: 0; 
}

/* The main app container */
.todo-container {
    background: var(--card-bg);
    width: 100%;
    max-width: 450px;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5); /* Made shadow darker */
}

h1 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 25px;
    font-size: 1.8rem;
    color: var(--accent); /* Changed title to Orange */
}

/* Form layout */
form {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}

input[type="text"] {
    flex-grow: 1;
    padding: 12px 15px;
    background-color: #2c2c2c; /* Dark input box */
    color: var(--text-main);
    border: 2px solid #333;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

input[type="text"]::placeholder {
    color: #888; /* Darker grey placeholder text */
}

input[type="text"]:focus {
    outline: none;
    border-color: var(--accent);
}

button {
    padding: 12px 20px;
    background-color: var(--accent);
    color: #121212; /* Black text on orange button */
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.1s ease;
}

button:hover {
    background-color: var(--accent-hover);
}

button:active {
    transform: scale(0.97);
}

/* List styling */
ul { 
    list-style-type: none; 
    padding: 0; 
    margin: 0;
}

li { 
    padding: 15px; 
    background: #2a2a2a; /* Dark list items */
    border: 1px solid #333;
    border-radius: 8px;
    margin-bottom: 12px;
    display: flex; 
    justify-content: space-between; 
    align-items: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

li:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    background: #333; /* Slightly lighter on hover */
}

.task-text {
    word-break: break-word;
    padding-right: 15px;
    line-height: 1.4;
}

/* Delete button styling */
a.delete-btn { 
    color: var(--danger); 
    text-decoration: none; 
    font-size: 0.85rem;
    font-weight: bold;
    padding: 8px 12px;
    border-radius: 6px;
    background: rgba(255, 71, 87, 0.1);
    transition: background 0.2s ease, color 0.2s ease;
    white-space: nowrap;
}

a.delete-btn:hover {
    background: var(--danger);
    color: white;
}
    </style>
</head>
<body>

    <div class="todo-container">
        <h1>My To-Do List</h1>
        
        <form method="POST" action="index.php">
            <input type="text" name="task" required placeholder="Enter a new task...">
            <button type="submit">Add</button>
        </form>

        <ul>
            <?php foreach ($todos as $todo): ?>
                <li>
                    <span class="task-text"><?= htmlspecialchars($todo['task']) ?></span> 
                    <a class="delete-btn" href="?delete=<?= $todo['id'] ?>">Delete</a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

</body>
</html>