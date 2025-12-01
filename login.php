<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Сохраняем и user_id отдельно, и весь объект пользователя
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user;
            header("Location: profile.php");
            exit;
        } else {
            $error = "Неверный пароль";
        }
    } else {
        $error = "Пользователь не найден";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Ням-Ням - Азиатская Кухня</title>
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
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2>Вход в аккаунт</h2>
                    <p>Введите свои данные, чтобы войти</p>
                </div>

                <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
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
                    <button type="submit" class="auth-btn login-btn">Войти</button>
                    <div class="auth-footer">
                        <p>Ещё нет аккаунта? <a href="register.php" class="register-link">Зарегистрироваться</a></p>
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