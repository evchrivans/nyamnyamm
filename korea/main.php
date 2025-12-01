<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корейская кухня | Ням-Ням</title>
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
            <a href="main.php" class="nav-btn active"><span>Корея</span></a>
            <a href="../chine/main.php" class="nav-btn"><span>Китай</span></a>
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
            <h2 class="cuisine-title">Корейская кухня</h2>
            <p class="cuisine-description">
                Корейская кухня славится своими острыми и пряными блюдами с обилием ферментированных продуктов.
                Основные ингредиенты: рис, кимчи, кочхуджан (острая паста), соевый соус, кунжутное масло и чеснок.
                Блюда отличаются яркими вкусами и разнообразием банчанов (гарниров).
            </p>
        </section>

        <div class="dishes-grid">
            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/kimchi.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Кимчи</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 3 дня</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Сложно</span>
                    </div>
                    <a href="kimchi.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/pulkogi.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Пулькоги</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 1 час</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Сложно</span>
                    </div>
                    <a href="pulkogi.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/ramen.jpeg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Рамен</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 10 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Легко</span>
                    </div>
                    <a href="ramen.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/tokpokki.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Ттокпокки</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 45 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="tokpokki.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/sup.jpeg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Суп Кукси</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 40 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="sup.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/sup2.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Гомтанг</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 30 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="sup2.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/haemul-pajeon.jpeg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Хэмуль-паджон</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Легко</span>
                    </div>
                    <a href="haemul-pajeon.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/sundubu-jjigae.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Сундубу-чигэ</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 45 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="sundubu-jjigae.php" class="dish-btn">перейти</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Корейская кухня</p>
        </div>
    </footer>
</body>
</html>