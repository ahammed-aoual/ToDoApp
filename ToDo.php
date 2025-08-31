<?php
// File to store tasks
$file = "tasks.txt";

// Add task
if (isset($_POST['task']) && $_POST['task'] != "") {
    $task = trim($_POST['task']);
    file_put_contents($file, $task . PHP_EOL, FILE_APPEND);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Delete task
if (isset($_GET['delete'])) {
    $tasks = file($file, FILE_IGNORE_NEW_LINES);
    unset($tasks[$_GET['delete']]);
    file_put_contents($file, implode(PHP_EOL, $tasks) . PHP_EOL);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Read tasks
$tasks = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple To-Do List</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h2 { text-align: center; }
        form { text-align: center; margin-bottom: 20px; }
        input[type=text] { padding: 8px; width: 60%; }
        button { padding: 8px 12px; }
        ul { list-style-type: none; padding: 0; }
        li { background: white; margin: 5px; padding: 10px; border-radius: 5px; }
        a { color: red; float: right; text-decoration: none; }
    </style>
</head>
<body>
    <h2>📝 Simple To-Do List</h2>

    <form method="POST">
        <input type="text" name="task" placeholder="Enter new task...">
        <button type="submit">Add</button>
    </form>

    <ul>
        <?php foreach ($tasks as $index => $task): ?>
            <li>
                <?= htmlspecialchars($task) ?>
                <a href="?delete=<?= $index ?>">❌</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
