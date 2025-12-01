<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Суп кукси | Ням-Ням - Корейская Кухня</title>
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
            <a href="main.php" class="nav-btn header-nav-btn"><span>Корея</span></a>
            <a href="../chine/main.php" class="nav-btn header-nav-btn"><span>Китай</span></a>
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
                    <h1 class="recipe-title">Суп <span>кукси</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 40 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Корея</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/sup.jpeg')"></div>
                </div>
            </div>

            <div class="recipe-content">
            <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="21">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>
                
            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Словом «куксу», или «кукси», как говорят русские корейцы, в корейском языке обозначают любую лапшу и блюда с лапшой. В данном случае это корейский суп, имеющий массу региональных вариаций, степеней остроты и глубины детализации. В частности, овощной салат в нем часто заправляют не простым, а предварительно раскаленным растительным маслом. Финального соотношения кислого и острого — двух главных тем этого блюда — нужно добиваться индивидуально, в каждой отдельно взятой тарелке.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Сахар</span> <span>по вкусу</span></li>
                            <li><span>Вода</span> <span>1 л</span></li>
                            <li><span>Куриное яйцо</span> <span>2 штуки</span></li>
                            <li><span>Молотый черный перец</span> <span>по вкусу</span></li>
                            <li><span>Соль</span> <span>по вкусу</span></li>
                            <li><span>Уксус</span> <span>по вкусу</span></li>
                            <li><span>Растительное масло</span> <span>100 мл</span></li>
                            <li><span>Редис</span> <span>100 г</span></li>
                            <li><span>Чеснок</span> <span>2 зубчика</span></li>
                            <li><span>Белокочанная капуста</span> <span>200 г</span></li>
                            <li><span>Говядина</span> <span>300 г</span></li>
                            <li><span>Соевый соус</span> <span>по вкусу</span></li>
                            <li><span>Кинза</span> <span>50 г</span></li>
                            <li><span>Лапша</span> <span>300 г</span></li>
                            <li><span>Кайенский перец</span> <span>по вкусу</span></li>
                            <li><span>Огурцы</span> <span>300 г</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">461</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">20г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">27г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">35г</div>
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
                            <div class="step-content">Подготовить необходимые ингредиенты.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Мясо нарезать тонкой соломкой.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Обжарить в течение 2 минут в небольшом количестве растительного масла на раскаленной сковороде.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Добавить к мясу тонко нашинкованную капусту. Посолить, поперчить черным и кайенским перцем, перемешать, убавить огонь и тушить минут 10.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Снять с огня, переложить в отдельную емкость и дать остыть.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Пшеничную лапшу отварить в подсоленной воде, промыть холодной водой, чтобы остыла, в глубокой миске смешать с небольшим количеством растительного масла, чтобы лапша не слипалась.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Редиску и огурцы настрогать на терке.</div>
                        </li>
                    </ol>
                </section>
            </div>

                <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="tokpokki.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="sup2.php" class="nav-btn next-recipe">
                        Следующий рецепт <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

        </article>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Корейская Кухня</p>
        </div>
    </footer>
    <script src="/mysite/favorite.js"></script>
</body>
</html>