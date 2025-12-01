<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мапо Тофу | Ням-Ням - Китайская Кухня</title>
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
                    <h1 class="recipe-title">Мапо Тофу <span>острая сычуаньская классика</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 30 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Сычуань, Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/mapo-tofu.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="7">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Мапо Тофу (麻婆豆腐) - культовое сычуаньское блюдо, созданное в 1862 году пожилой женщиной по имени Чэнь Мапо ("Мапо" означает "рябая старуха"). Её маленький ресторан в Чэнду славился этим острым блюдом из тофу с фаршем. Особенность - сочетание "ма ла" (остроты и покалывания) благодаря сычуаньскому перцу. В 2010 году блюдо попало в список нематериального культурного наследия Китая. Сегодня существует более 100 вариаций, но оригинальный рецепт включает 7 ключевых характеристик: острота, нежность, покалывание, ароматность, яркость, сочность и мягкость.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Мягкий тофу</span> <span>400 г</span></li>
                            <li><span>Свиной фарш</span> <span>200 г</span></li>
                            <li><span>Сычуаньский перец</span> <span>1 ст.л.</span></li>
                            <li><span>Чили-паста Доубаньцзян</span> <span>2 ст.л.</span></li>
                            <li><span>Чеснок</span> <span>4 зубчика</span></li>
                            <li><span>Имбирь</span> <span>3 см</span></li>
                            <li><span>Зелёный лук</span> <span>3 стебля</span></li>
                            <li><span>Соевый соус</span> <span>1 ст.л.</span></li>
                            <li><span>Светлый соевый соус</span> <span>1 ст.л.</span></li>
                            <li><span>Куриный бульон</span> <span>200 мл</span></li>
                            <li><span>Крахмал</span> <span>1 ч.л.</span></li>
                            <li><span>Кунжутное масло</span> <span>1 ч.л.</span></li>
                            <li><span>Масло чили</span> <span>2 ст.л.</span></li>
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
                                <div class="nutri-value">18г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">20г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">8г</div>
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
                            <div class="step-content">Тофу нарежьте кубиками 2×2 см, залейте кипятком с щепоткой соли на 5 минут для уплотнения.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">На сухой сковороде обжарьте сычуаньский перец 2 минуты до аромата, затем измельчите в ступке.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">В воке разогрейте масло чили, обжарьте фарш на сильном огне 3 минуты до хрустящей корочки.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Добавьте мелко рубленные чеснок, имбирь и белую часть лука, жарьте 30 секунд. Вмешайте чили-пасту.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Влейте бульон и соевые соусы, доведите до кипения. Аккуратно добавьте тофу, не перемешивая лопаткой (покачивайте вок).</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Тушите 5 минут. Крахмал разведите в 2 ст.л. воды, влейте по краю вока для загустения соуса.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Перед подачей посыпьте молотым сычуаньским перцем, зеленым луком и полейте кунжутным маслом. Подавайте с рисом.</div>
                        </li>
                    </ol>
                </section>

            <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="chow-mein.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="xiaolongbao.php" class="nav-btn next-recipe">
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