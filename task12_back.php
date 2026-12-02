<?php
session_start();

$host = 'localhost';
$username = 'root';
$password_db = '';
$db = 'calc';

$mysqli = new mysqli($host, $username, $password_db, $db);

if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}

$login = $_POST['login'];
$pwd = $_POST['pwd'];

$query = "SELECT name, pwd_hash FROM user WHERE login = '$login' AND pwd_hash = '$pwd'";

$result = $mysqli->query($query);

if ($result && $result->num_rows > 0) {
    $user_data = $result->fetch_assoc();
    $_SESSION['name'] = $user_data['name'];
    $_SESSION['login'] = $login;
    
    echo "<h1>Добро пожаловать, " . htmlspecialchars($_SESSION['name']) . "!</h1>";
    echo "<p>Вы успешно вошли, используя уязвимость SQL Injection.</p>";
    echo "<p><strong>Выполненный SQL запрос:</strong><br><code>" . htmlspecialchars($query) . "</code></p>";
    echo "<meta http-equiv='refresh' content='5; url=calc.php' />";
} else {
    echo "<h1>Неправильный логин или пароль!</h1>";
    echo "<p><strong>Выполненный SQL запрос:</strong><br><code>" . htmlspecialchars($query) . "</code></p>";
    echo "<meta http-equiv='refresh' content='3; url=task12_front.php'></meta>";
}

$result->close();
$mysqli->close();
?>