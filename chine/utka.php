<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Утка по-пекински | Ням-Ням - Китайская Кухня</title>
    <link rel="stylesheet" href="style.css">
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
            <a href="../main.php" class="nav-btn header-nav-btn"><span>Главная</span></a>
            <a href="../japan/main.php" class="nav-btn header-nav-btn"><span>Япония</span></a>
            <a href="../korea/main.php" class="nav-btn header-nav-btn"><span>Корея</span></a>
            <a href="main.php" class="nav-btn header-nav-btn"><span>Китай</span></a>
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
    <main class="main">
        <article class="recipe">
            <div class="recipe-header">
                <div class="title-container">
                    <h1 class="recipe-title">Утка <span>по-пекински</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 2 дня</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Сложно</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/utka.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="2">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Утка по-пекински - одно из самых известных блюд китайской кухни, которое появилось во времена династии Юань (XIII-XIV века). Изначально это было императорское блюдо, подаваемое при дворе, но со временем оно стало доступно и простым людям. Особенность приготовления - хрустящая золотистая корочка и нежное мясо, которое традиционно подают с тонкими блинчиками, зелёным луком и сладким соусом.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Утка (целая)</span> <span>1,5-2 кг</span></li>
                            <li><span>Мёд</span> <span>4 ст. ложки</span></li>
                            <li><span>Соевый соус</span> <span>100 мл</span></li>
                            <li><span>Китайский пятиспеций</span> <span>1 ч. ложка</span></li>
                            <li><span>Имбирь свежий</span> <span>50 г</span></li>
                            <li><span>Чеснок</span> <span>5 зубчиков</span></li>
                            <li><span>Зелёный лук</span> <span>1 пучок</span></li>
                            <li><span>Кунжутное масло</span> <span>2 ст. ложки</span></li>
                            <li><span>Рисовый уксус</span> <span>3 ст. ложки</span></li>
                            <li><span>Мука пшеничная</span> <span>200 г (для блинчиков)</span></li>
                            <li><span>Вода кипячёная</span> <span>1,5 л</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">450</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">28г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">35г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">10г</div>
                                <div class="nutri-label">Углеводы</div>
                                <i class="fas fa-bread-slice nutri-icon"></i>
                            </div>
                        </div>
                    </section>
                </div>

                <section class="section instructions">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-utensils"></i></span> Как приготовить</h2>
                    <ol class="steps">
                        <li>
                            <div class="step-number">1</div>
                            <div class="step-content">Подготовка утки: тщательно промойте утку, удалите внутренности. Ошпарьте кипятком кожу, затем подвесьте для просушки на 4-6 часов.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Приготовьте глазурь: смешайте мёд, соевый соус, рисовый уксус, кунжутное масло и специи. Натрите утку этой смесью внутри и снаружи.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Подвесьте утку в прохладном месте на 24 часа для маринования и образования корочки. Можно использовать вентилятор для равномерного высыхания.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Запекайте утку в духовке при 180°C около 1,5 часов, периодически поливая выделяющимся жиром. Затем увеличьте температуру до 220°C на 15 минут для хрустящей корочки.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Подавайте утку, нарезанную тонкими ломтиками с кожей, с тонкими блинчиками, нарезанным зелёным луком и сладким соусом.</div>
                        </li>
                    </ol>
                </section>
            </div>

             <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="chicken.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="frickadelki.php" class="nav-btn next-recipe">
                        Следующий рецепт <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

        </article>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Китайская Кухня</p>
        </div>
    </footer>

    <script src="/mysite/favorite.js"></script>
    
</body>
</html>