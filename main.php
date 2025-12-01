<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная | Ням-Ням - Азиатская Кухня</title>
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
    <main class="main-home">
        <!-- Японская кухня -->
        <section class="cuisine-section">
            <h2 class="section-title">Японская кухня</h2>
            <div class="dishes-wrapper">
                <div class="dishes-container">
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/udon.jpg')"></div>
                        <h3 class="dish-title">Удон с курицей</h3>
                        <a href="japan/udon.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/sweetrise.jpg')"></div>
                        <h3 class="dish-title">Сладкий рис</h3>
                        <a href="japan/sweetrise.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/soba.jpg')"></div>
                        <h3 class="dish-title">Соба с соусом</h3>
                        <a href="japan/soba.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/otbivnie.jpg')"></div>
                        <h3 class="dish-title">Свиные отбивные</h3>
                        <a href="japan/otbivnie.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/gojo.jpg')"></div>
                        <h3 class="dish-title">Гедза с креветками</h3>
                        <a href="japan/gojo.php" class="dish-btn">перейти</a>
                    </div>
                </div>
                <a href="japan/main.php" class="arrow-btn">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </section>

        <!-- Корейская кухня -->
        <section class="cuisine-section">
            <h2 class="section-title">Корейская кухня</h2>
            <div class="dishes-wrapper">
                <div class="dishes-container">
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/kimchi.jpg')"></div>
                        <h3 class="dish-title">Кимчи</h3>
                        <a href="korea/kimchi.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/pulkogi.jpg')"></div>
                        <h3 class="dish-title">Пулькоги</h3>
                        <a href="korea/pulkogi.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/ramen.jpeg')"></div>
                        <h3 class="dish-title">Рамен</h3>
                        <a href="korea/ramen.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/tokpokki.jpg')"></div>
                        <h3 class="dish-title">Ттокпокки</h3>
                        <a href="korea/tokpokki.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/sup2.jpg')"></div>
                        <h3 class="dish-title">Суп</h3>
                        <a href="korea/sup2.php" class="dish-btn">перейти</a>
                    </div>
                </div>
                <a href="korea/main.php" class="arrow-btn">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </section>

        <!-- Китайская кухня -->
        <section class="cuisine-section">
            <h2 class="section-title">Китайская кухня</h2>
            <div class="dishes-wrapper">
                <div class="dishes-container">
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/chicken.jpg')"></div>
                        <h3 class="dish-title">Курица гунбао</h3>
                        <a href="chine/chicken.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/utka.jpg')"></div>
                        <h3 class="dish-title">Утка по-пекински</h3>
                        <a href="chine/utka.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/frickadelki.jpeg')"></div>
                        <h3 class="dish-title">Фрикадельки</h3>
                        <a href="chine/frickadelki.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/tofu.jpg')"></div>
                        <h3 class="dish-title">Тофу</h3>
                        <a href="chine/tofu.php" class="dish-btn">перейти</a>
                    </div>
                    <div class="dish-card">
                        <div class="dish-image" style="background-image: url('images/cookie.jpeg')"></div>
                        <h3 class="dish-title">Печенье</h3>
                        <a href="chine/cookie.php" class="dish-btn">перейти</a>
                    </div>
                </div>
                <a href="chine/main.php" class="arrow-btn">
                    <i class="fas fa-chevron-right"></i>
                </a>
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