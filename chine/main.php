<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Китайская кухня | Ням-Ням</title>
    <link rel="stylesheet" href="stylee.css">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo-container">
                <div class="logo">
                    <img src="../images/logo.png" alt="Ням-Ням" class="logo-img">
                </div>
                <h1>НЯМ-НЯМ</h1>
            </div>
        <nav class="nav">
            <a href="../main.php" class="nav-btn active"><span>Главная</span></a>
            <a href="../japan/main.php" class="nav-btn"><span>Япония</span></a>
            <a href="../korea/main.php" class="nav-btn"><span>Корея</span></a>
            <a href="main.php" class="nav-btn active"><span>Китай</span></a>
            <a href="../random.php" class="nav-btn random"><i class="fas fa-random"></i> <span>Случайно!</span></a>
        </nav>

        <div class="user-profile">
            <a href="<?php echo isset($_SESSION['user']) ? '../profile.php' : '../login.php'; ?>" class="profile-link">
                <i class="fas fa-user-circle"></i>
                <span>Профиль</span>
            </a>
        </div>

        </div>
    </header>
    <main class="main-cuisine">
        <section class="cuisine-header">
            <h2 class="cuisine-title">Китайская кухня</h2>
            <p class="cuisine-description">
                Китайская кухня - одна из самых разнообразных в мире, с региональными различиями в стилях приготовления.
                Основные ингредиенты: рис, лапша, соевые продукты, овощи и различные виды мяса.
                Характерные черты: использование вока, баланс пяти вкусов и внимание к текстуре продуктов.
            </p>
        </section>

        <div class="dishes-grid">
            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/chicken.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Курица Гунбао</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 30 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="chicken.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/utka.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Утка по-пекински</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 2 дня</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Сложно</span>
                    </div>
                    <a href="utka.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/frickadelki.jpeg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Фрикадельки</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 40 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="frickadelki.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/tofu.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Тофу</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 30 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Легко</span>
                    </div>
                    <a href="tofu.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/cookie.jpeg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Печенье</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 1 ч</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="cookie.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/chow-mein.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Чоу-мейн</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="chow-mein.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/mapo-tofu.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Мапо тофу</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 35 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="mapo-tofu.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/xiaolongbao.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Сяолунбао</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 4 часа</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Сложно</span>
                    </div>
                    <a href="xiaolongbao.php" class="dish-btn">перейти</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Китайская кухня</p>
        </div>
    </footer>
</body>
</html>