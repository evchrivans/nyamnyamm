<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хэмуль-паджон | Ням-Ням - Корейская Кухня</title>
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
                    <h1 class="recipe-title">Хэмуль-паджон <span>корейские морепродуктовые оладьи</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Легко</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Корея</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/haemul-pajeon.jpeg')"></div>
                </div>
            </div>
            
            <div class="recipe-content">
            <!-- Кнопка "Назад" и "В избранное"-->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="23">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>
                
            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Хэмуль-паджон — традиционные корейские оладьи с морепродуктами, особенно популярные в прибрежных регионах. Возникли в период Чосон (1392-1897) как способ использования свежего улова. Название происходит от слов "хэмуль" (морепродукты) и "паджон" (зелёный лук + оладьи). Особенно любимы в дождливую погоду — корейцы верят, что хруст жареного паджона гармонирует со звуком дождя. Часто подаются с донгдонг-джу (рисовым вином) как анчжу (закуска к алкоголю).</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Мука для паджона (или пшеничная)</span> <span>1.5 стакана</span></li>
                            <li><span>Кукурузный крахмал</span> <span>½ стакана</span></li>
                            <li><span>Ледяная вода</span> <span>1.5 стакана</span></li>
                            <li><span>Яйцо</span> <span>1 шт.</span></li>
                            <li><span>Креветки</span> <span>100 г</span></li>
                            <li><span>Кальмары</span> <span>100 г</span></li>
                            <li><span>Мидии</span> <span>100 г</span></li>
                            <li><span>Зелёный лук (па)</span> <span>10 стеблей</span></li>
                            <li><span>Перец чили</span> <span>2 шт.</span></li>
                            <li><span>Соевый соус</span> <span>¼ стакана</span></li>
                            <li><span>Рисовый уксус</span> <span>1 ст.л.</span></li>
                            <li><span>Кунжутное масло</span> <span>1 ч.л.</span></li>
                            <li><span>Сахар</span> <span>1 ч.л.</span></li>
                            <li><span>Кунжутные семена</span> <span>1 ст.л.</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">280</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">15г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">12г</div>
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
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-utensils"></i></span> Приготовление</h2>
                    <ol class="steps">
                        <li>
                            <div class="step-number">1</div>
                            <div class="step-content">Приготовьте соус для макания: смешайте соевый соус, уксус, сахар, кунжутное масло, ½ измельчённого чили и кунжутные семена.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Морепродукты очистите: креветки разрежьте вдоль, кальмары нарежьте кольцами, мидии отделите от раковин.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Смешайте муку, крахмал, яйцо и ледяную воду до консистенции жидкой сметаны. Тесто должно пузыриться.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Добавьте ¾ зелёного лука (нарезанного длинными полосками) и оставшийся перец чили кольцами.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">В хорошо разогретую сковороду с маслом (5 мм слоем) вылейте тесто, распределите морепродукты и оставшийся лук сверху.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Жарьте 4-5 минут на среднем огне до хрустящей корочки, затем переверните и жарьте ещё 3 минуты.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Подавайте сразу с соусом, нарезав на кусочки как пиццу. Идеально сочетается с макколли!</div>
                        </li>
                    </ol>
                </section>

                <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="sup2.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="sundubu-jjigae.php" class="nav-btn next-recipe">
                        Следующий рецепт <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

            </div>
        </article>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Корейская кухня</p>
        </div>
    </footer>
    <script src="/mysite/favorite.js"></script>
</body>
</html>