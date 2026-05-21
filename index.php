<!-- =========================
FILE: index.php
========================= -->
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

$conn = new mysqli("localhost", "root", "", "todo_app");

$user = $_SESSION['user'];

if (isset($_POST['add_task'])) {
    $task = $_POST['task'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO tasks(user, task, task_date, status)
    VALUES('$user','$task','$date','pending')");
}

if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $conn->query("UPDATE tasks SET status='done' WHERE id=$id");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id=$id");
}

$result = $conn->query("SELECT * FROM tasks WHERE user='$user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ToDo App</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="sidebar">

    <div class="profile">
        <img src="avatar.png">
        <h2><?php echo $user; ?></h2>
    </div>

    <ul>
        <li>📅 Today</li>
        <li>🗓 Upcoming</li>
        <li>✅ Completed</li>
    </ul>

    <div class="lang">
        <button onclick="changeLang('en')">EN</button>
        <button onclick="changeLang('ru')">RU</button>
        <button onclick="changeLang('kz')">KZ</button>
    </div>

    <a href="logout.php" class="logout">Logout</a>

</div>

<div class="main">

    <h1 id="title">My Tasks</h1>

    <form method="POST" class="task-form">
        <input type="text" name="task" placeholder="New Task..." required>

        <input type="date" name="date" required>

        <button name="add_task">Add</button>
    </form>

    <div class="tasks">

        <?php while($row = $result->fetch_assoc()) { ?>

        <div class="task <?php echo $row['status']; ?>">

            <div>
                <h3><?php echo $row['task']; ?></h3>
                <p><?php echo $row['task_date']; ?></p>
            </div>

            <div class="actions">

                <a href="?done=<?php echo $row['id']; ?>">✔</a>

                <a href="?delete=<?php echo $row['id']; ?>">🗑</a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<script src="script.js"></script>

</body>
</html>