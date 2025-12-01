<?php
session_start();
require_once 'db.php'; // Подключаем ваш файл с MySQLi подключением

// Функция для получения случайного блюда (адаптирована под вашу таблицу)
function getRandomDish($conn) {
    $result = $conn->query("SELECT * FROM recipes ORDER BY RAND() LIMIT 1");
    return $result->fetch_assoc();
}

$randomDish = getRandomDish($conn);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Случайное блюдо | Ням-Ням - Азиатская Кухня</title>
    <link rel="stylesheet" href="style.css">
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
                <a href="<?php echo isset($_SESSION['user']) ? '/mysite/profile.php' : 'login.php'; ?>" class="profile-link">
                    <i class="fas fa-user-circle"></i>
                    <span>Профиль</span>
                </a>
            </div>
        </div>
    </header>
    
    <main class="main-random">
        <section class="random-section">
            <h2 class="section-title">Что приготовить сегодня?</h2>
            
            <div class="random-container">
                <?php if ($randomDish): ?>
                    <div class="random-dish-card">
                        <div class="dish-image" style="background-image: url('images/<?php echo htmlspecialchars($randomDish['image']); ?>')"></div>
                        <h3 class="dish-title"><?php echo htmlspecialchars($randomDish['title']); ?></h3>
                        <a href="<?php echo htmlspecialchars($randomDish['path']); ?>" class="dish-btn">перейти к рецепту</a>
                    </div>
                <?php else: ?>
                    <p class="error-message">Не удалось загрузить случайное блюдо. Попробуйте позже.</p>
                <?php endif; ?>
                
                <div class="random-btn-container">
                    <a href="random.php" class="random-generate-btn">
                        <i class="fas fa-random"></i> Другое блюдо
                    </a>
                </div>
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