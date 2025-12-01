<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'nyamnyam';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usernameInput = trim($_POST["username"]);
    $passwordInput = trim($_POST["password"]);

    if (empty($usernameInput) || empty($passwordInput)) {
        $error = "Пожалуйста, заполните все поля.";
    } else {
        // Проверка: есть ли пользователь с таким именем
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $usernameInput);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Пользователь с таким именем уже существует.";
        } else {
            // сохранение пароля
            $hashedPassword = password_hash($passwordInput, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert->bind_param("ss", $usernameInput, $hashedPassword);
            if ($insert->execute()) {
                $success = "Регистрация прошла успешно. <a href='login.php'>Войти</a>";
            } else {
                $error = "Ошибка при регистрации. Попробуйте ещё раз.";
            }
            $insert->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Ням-Ням - Азиатская Кухня</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo-container">
                <div class="logo">
                    <img src="images/logo.png" alt="Ням-Ням" class="logo-img">
                </div>
                <h1>НЯМ-НЯМ</h1>
            </div>
            <nav class="nav">
                <a href="main.php" class="nav-btn"><span>Главная</span></a>
                <a href="japan/main.php" class="nav-btn"><span>Япония</span></a>
                <a href="korea/main.php" class="nav-btn"><span>Корея</span></a>
                <a href="chine/main.php" class="nav-btn"><span>Китай</span></a>
                <a href="random.php" class="nav-btn random"><i class="fas fa-random"></i> <span>Случайно!</span></a>
            </nav>
            <div class="user-profile">
            <a href="<?php echo isset($_SESSION['user']) ? 'profile.php' : 'login.php'; ?>" class="profile-link">
                <i class="fas fa-user-circle"></i>
                <span>Профиль</span>
            </a>
        </div>
        </div>
    </header>

    <main class="auth-main">
        <section class="auth-section">
            <div class="auth-container">
                <div class="auth-header">
                    <div class="auth-avatar">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h2>Регистрация</h2>
                    <p>Создайте аккаунт, чтобы пользоваться сайтом</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php elseif (!empty($success)): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success; ?></span>
                    </div>
                <?php endif; ?>

                <form class="auth-form" method="POST">
                    <div class="form-group">
                        <label for="username">Имя пользователя</label>
                        <input type="text" id="username" name="username" placeholder="Введите имя пользователя" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Пароль</label>
                        <input type="password" id="password" name="password" placeholder="Введите пароль" required>
                    </div>
                    <button type="submit" class="auth-btn login-btn">Зарегистрироваться</button>
                    <div class="auth-footer">
                        <p>Уже есть аккаунт? <a href="login.php" class="register-link">Войти</a></p>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Азиатская кухня</p>
        </div>
    </footer>
</body>
</html>
