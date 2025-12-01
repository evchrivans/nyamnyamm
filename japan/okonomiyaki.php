<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Окономияки | Ням-Ням - Японская Кухня</title>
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
            <a href="main.php" class="nav-btn header-nav-btn"><span>Япония</span></a>
            <a href="../korea/main.php" class="nav-btn header-nav-btn"><span>Корея</span></a>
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
                    <h1 class="recipe-title">Окономияки <span>японская пицца</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 35 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Осака/Хиросима</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/okonomiyaki.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
            <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>
                
            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Окономияки — популярное японское блюдо, название которого переводится как "жареное на ваш вкус". Возникло в период Эдо (1603-1868) как простое блюдо из муки и воды, но современный вид приобрело в послевоенной Осаке. Существует два основных стиля: осакский (где все ингредиенты смешиваются) и хиросимский (слоёный вариант с лапшой). Это блюдо особенно популярно в специализированных ресторанах, где посетители могут готовить его сами за встроенными в стол грилями.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Мука для окономияки (или пшеничная)</span> <span>200 г</span></li>
                            <li><span>Даси (бульон)</span> <span>300 мл</span></li>
                            <li><span>Яйца</span> <span>2 шт.</span></li>
                            <li><span>Капуста</span> <span>400 г</span></li>
                            <li><span>Свинина (тонкие ломтики)</span> <span>200 г</span></li>
                            <li><span>Тэнкасу (хрустящие водоросли)</span> <span>30 г</span></li>
                            <li><span>Зелёный лук</span> <span>3 стебля</span></li>
                            <li><span>Соус Окономияки</span> <span>50 мл</span></li>
                            <li><span>Майонез японский</span> <span>50 мл</span></li>
                            <li><span>Стружка тунца Кацуобуси</span> <span>20 г</span></li>
                            <li><span>Имбирь маринованный</span> <span>2 ст. ложки</span></li>
                            <li><span>Масло растительное</span> <span>для жарки</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">350</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">15г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">18г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">30г</div>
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
                            <div class="step-content">Приготовьте тесто: смешайте муку, даси и яйца до однородности. Дайте постоять 10 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Капусту нашинкуйте тонкими полосками, зелёный лук мелко нарежьте. Смешайте овощи с тестом.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Разогрейте сковороду с маслом на среднем огне. Вылейте половину смеси, формируя круг толщиной 2 см.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Сверху выложите ломтики свинины. Жарьте 5 минут до золотистой корочки снизу.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Аккуратно переверните с помощью двух лопаток. Жарьте ещё 5 минут, накрыв крышкой.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Готовый окономияки переложите на тарелку. Смажьте соусом, нарисуйте сетку майонезом.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Посыпьте кацуобуси, тэнкасу и имбирём. Кацуобуси будет "танцевать" от тепла! Подавайте сразу.</div>
                        </li>
                    </ol>
                </section>

                <!-- Кнопки навигации по рецептам -->
                <div class="recipe-navigation bottom">
                    <a href="takoyaki.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                </div>

            </div>
        </article>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Японская Кухня</p>
        </div>
    </footer>
</body>
</html>