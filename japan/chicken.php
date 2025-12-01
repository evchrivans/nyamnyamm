<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Курочка терияки | Ням-Ням - Японская Кухня</title>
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
                    <h1 class="recipe-title">Курочка <span>Терияки</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 45 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Япония</span>
                    </div>
                </div>

                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/teriyaki-chicken-2.jpg')"></div>
                </div>
            </div>

                <div class="recipe-content">
            <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="9">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Тэрияки также терияки (яп. 照り焼き, テリヤキ) — традиционный японский способ обжарки с использованием распространённого в японской кухне сладкого соуса. Слово тэрияки происходит от существительного тэри (яп. 照り), означающего блеск, и яки (яп. 焼き) — жареное. Способ приготовления заключается в обжарке продуктов в соусе до карамелизации в нём сахара, который придаёт блюду блеск.

Соус для тэрияки готовят из соевого соуса с добавлением сахара, саке и/или мирина. Используется с мясными и рыбными блюдами.

За пределами Японии под тэрияки в основном понимают блюда, приготовленные просто с использованием сладкого соуса, или использующие соус как маринад. Нередко сам соус готовят с чесноком, специями и другими «западными» добавками.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Куриное филе</span> <span>600 г</span></li>
                            <li><span>Соевый соус</span> <span>70 мл</span></li>
                            <li><span>Саке</span> <span>3 ст.л.</span></li>
                            <li><span>Сахар</span> <span>3 ст.л.</span></li>
                            <li><span>Имбирь</span> <span>10 г</span></li>
                            <li><span>Чеснок</span> <span>2 зуб.</span></li>
                            <li><span>Масло</span> <span>50 мл</span></li>
                            <li><span>Кунжут</span> <span>по вкусу</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">383</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">37г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">14г</div>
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
                            <div class="step-content">Подготовить необходимые ингредиенты.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">На мелкой терке натереть имбирь и лук.  </div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Чеснок раздавить чеснокодавкой.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Смешать соевый соус, сахар, саке, имбирь, чеснок и лук.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Нарезать филе крупными кусками и положить в маринад, оставить на 30 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">На сковороде разогреть растительное масло.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Обжарить куски курицы со всех сторон до карамельной корочки. Отложить.</div>
                        </li>
                          <li>
                            <div class="step-number">8</div>
                            <div class="step-content">В ту же сковородку вылить маринад, уварить его в течение 3–4 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">9</div>
                            <div class="step-content">Вернуть курицу в сковороду и готовить, помешивая, еще пару минут, мясо должно покрыться соусом, как глазурью.</div>
                        </li>
                          <li>
                            <div class="step-number">10</div>
                            <div class="step-content">Подавать, украсив семенами кунжута и зеленым луком.</div>
                        </li>
                    </ol>
                </section>
            </div>

                         <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="gojo.php" class="nav-btn next-recipe">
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