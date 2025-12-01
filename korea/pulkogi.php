<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пулькоги | Ням-Ням - Корейская Кухня</title>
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
                    <h1 class="recipe-title"><span>Пулькоги</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 1 час</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Корея</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/pulkogi.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
            <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="18">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>
                
            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Пулькоги переводится с корейского как «огненное мясо» — изначально так называли любое маринованное мясо, приготовленное на открытом огне. Обычно говядину, свинину или курицу маринуют в смеси из соевого соуса, сахара, кунжутного масла и специй, но можно добавлять в маринад все, что захочется: лук, грибы или даже груши, как в нашем рецепте. И это тот случай, когда отказ от сочетания хлеба и мяса уместен: пулькоги едят, завернув в салатный лист.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Репчатый лук</span> <span>1 головка</span></li>
                            <li><span>Чеснок</span> <span>4 зубчика</span></li>
                            <li><span>Имбирь</span> <span>10 г</span></li>
                            <li><span>Зеленый лук</span> <span>10 г</span></li>
                            <li><span>Соевый соус</span> <span>2 столовые ложки</span></li>
                            <li><span>Кунжутное масло</span> <span>1 столовая ложка</span></li>
                            <li><span>Говяжья вырезка</span> <span>500 г</span></li>
                            <li><span>Коричневый сахар</span> <span>2 столовые ложки</span></li>
                            <li><span>Китайские груши</span> <span>1 штука</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">401</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">25г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">25г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">20г</div>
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
                            <div class="step-content">Грушу очистить от кожуры, избавить от семян и нарезать крупно.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Так же нарезать репчатый лук</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Пробить грушу с луком в блендере до однородного пюре.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Мелко нарезать имбирь и чеснок.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Зеленый лук нарезать кольцами.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Смешать грушево-луковое пюре, имбирь, чеснок, зеленый лук, соевый соус, сахар и кунжутное масло.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Мясо нарезать очень тонкими небольшими кусочками.</div>
                        </li>
                        <li>
                            <div class="step-number">8</div>
                            <div class="step-content">Хорошо смешать его с маринадом, накрыть пленкой и убрать в холодильник минимум на 30 минут. Можно оставить и на ночь.</div>
                        </li>
                        <li>
                            <div class="step-number">9</div>
                            <div class="step-content">Обжарить маринованное мясо на гриле или на сковороде с растительным маслом.</div>
                        </li>
                        <li>
                            <div class="step-number">10</div>
                            <div class="step-content">Есть его лучше всего, завернув в лист салата.</div>
                        </li>
                    </ol>
                </section>
            </div>

                <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="kimchi.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="ramen.php" class="nav-btn next-recipe">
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