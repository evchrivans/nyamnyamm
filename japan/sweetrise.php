<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сладкий рис с песто из кинзы | Ням-Ням - Японская Кухня</title>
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
                    <h1 class="recipe-title">Сладкий рис <span>с песто из кинзы</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Легко</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Япония</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/sweetrise.jpg')"></div>
                </div>
            </div>

                <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное"-->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="13">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Сладкий рис с песто из кинзы – необычное и вкусное сочетание нежной сладости и свежих травяных ноток. Рис, приготовленный с кокосовым молоком, сахаром или мёдом, приобретает мягкую кремовую текстуру, а яркое песто из кинзы с чесноком, орехами, лимонным соком и оливковым маслом добавляет пикантности. Блюдо можно украсить свежими ягодами, кусочками манго или кунжутом для контраста вкусов и текстур. Идеально для любителей нестандартных десертов!</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Чеснок</span> <span>2 зубчика</span></li>
                            <li><span>Морковь</span> <span>50 г</span></li>
                            <li><span>Лук-порей</span> <span>50 г</span></li>
                            <li><span>Лимонный сок</span> <span>1  столовая ложка</span></li>
                            <li><span>Соевый соус</span> <span>1  столовая ложка</span></li>
                            <li><span>Кунжутное масло</span> <span>20 мл</span></li>
                            <li><span>Кинза</span> <span>100 г</span></li>
                            <li><span>Тростниковый сахар</span> <span>2 чайные ложки</span></li>
                            <li><span>Кунжутные семечки</span> <span>20 г</span></li>
                            <li><span>Рис для суши</span> <span>250 г</span></li>
                            <li><span>Уксус для суши</span> <span>50 мл</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">338</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">7г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">8г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">58г</div>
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
                            <div class="step-content">Рис залить водой примерно на палец, дать постоять минут пять, а потом сварить, не добавляя никаких приправ, даже соли. Варить в зависимости от типа риса — 14–18 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Смешать сахар с уксусом для суши и вылить смесь в рис, когда он будет готов, перемешать мягкой лопаткой, стараясь не превратить рис в размазню.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">В блендере смешать кинзу, кунжутные семечки, масло, лимонный сок, соевый соус и чеснок. Подавать рис с этим соусом, а также пореем и морковью, нарезанными на тонкие полоски.</div>
                        </li>
                    </ol>
                </section>
            </div>

                         <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="sweetrise.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="udon.php" class="nav-btn next-recipe">
                        Следующий рецепт <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

        </article>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Японская Кухня</p>
        </div>
    </footer>
    <script src="/mysite/favorite.js"></script>
</body>
</html>