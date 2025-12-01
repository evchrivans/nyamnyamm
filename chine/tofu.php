<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тофу | Ням-Ням - Китайская Кухня</title>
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
                    <h1 class="recipe-title"><span>Тофу</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 30 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Легко</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/tofu.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="4">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Тофу - знаменитое сычуаньское блюдо с более чем 100-летней историей. Согласно легенде, оно было создано пожилой женщиной (по-китайски "мапо") с рябым лицом, которая держала небольшой ресторанчик в Чэнду. Её фирменное блюдо из мягкого тофу с острым мясным соусом покорило местных жителей и стало одним из самых популярных блюд сычуаньской кухни. Сегодня мапо тофу известно во всём мире как эталон сочетания нежности тофу и огненной остроты сычуаньских специй.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Мягкий тофу</span> <span>400 г</span></li>
                            <li><span>Свиной фарш</span> <span>150 г</span></li>
                            <li><span>Сычуаньский перец</span> <span>1 ч. ложка</span></li>
                            <li><span>Чили-паста</span> <span>2 ст. ложки</span></li>
                            <li><span>Чеснок</span> <span>3 зубчика</span></li>
                            <li><span>Имбирь</span> <span>1 см корня</span></li>
                            <li><span>Зелёный лук</span> <span>2 стебля</span></li>
                            <li><span>Соевый соус</span> <span>1 ст. ложка</span></li>
                            <li><span>Куриный бульон</span> <span>200 мл</span></li>
                            <li><span>Крахмал</span> <span>1 ч. ложка</span></li>
                            <li><span>Кунжутное масло</span> <span>1 ч. ложка</span></li>
                            <li><span>Растительное масло</span> <span>2 ст. ложки</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                             <div class="nutri-cell energy">
                                <div class="nutri-value">220</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">18г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">14г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">6г</div>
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
                            <div class="step-content">Тофу нарежьте кубиками 2×2 см. Чеснок и имбирь мелко порубите. Зелёный лук нарежьте тонкими колечками.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">В воке или глубокой сковороде разогрейте растительное масло. Обжарьте фарш на сильном огне до румяности, разбивая комочки.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Добавьте чеснок, имбирь и чили-пасту. Жарьте 30 секунд до появления аромата. Влейте соевый соус и перемешайте.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Аккуратно добавьте тофу и залейте бульоном. Доведите до кипения, уменьшите огонь и тушите 5 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Крахмал разведите в 2 ст. ложках воды, влейте в сковороду и аккуратно перемешайте, чтобы соус загустел.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Перед подачей посыпьте сычуаньским перцем и зелёным луком, сбрызните кунжутным маслом. Подавайте с рисом.</div>
                        </li>
                    </ol>
                </section>
            </div>

             <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="frickadelki.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="cookie.php" class="nav-btn next-recipe">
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