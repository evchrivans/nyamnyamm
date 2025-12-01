<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чоу-мейн | Ням-Ням - Китайская Кухня</title>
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
                    <h1 class="recipe-title">Чоу-мейн <span>жареная лапша</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/chow-mein.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="6">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Чоу-мейн (炒面) - одно из самых популярных блюд кантонской кухни, буквально означающее "жареная лапша". Возникло в провинции Гуандун в XIX веке как уличная еда. В отличие от лапши с подливой, чоу-мейн характеризуется сухой текстурой и сильным "вок-хеем" (ароматом жарки). В Америке блюдо адаптировали, создав "американский чоу-мейн" с более мягкими овощами, но традиционный вариант сохраняет хрустящие овощи и аль денте лапшу.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Яичная лапша</span> <span>300 г</span></li>
                            <li><span>Куриное филе</span> <span>200 г</span></li>
                            <li><span>Креветки</span> <span>150 г</span></li>
                            <li><span>Болгарский перец</span> <span>1 шт.</span></li>
                            <li><span>Морковь</span> <span>1 шт.</span></li>
                            <li><span>Побеги бамбука</span> <span>100 г</span></li>
                            <li><span>Капуста пак-чой</span> <span>150 г</span></li>
                            <li><span>Чеснок</span> <span>3 зубчика</span></li>
                            <li><span>Имбирь</span> <span>2 см</span></li>
                            <li><span>Соевый соус</span> <span>3 ст.л.</span></li>
                            <li><span>Устричный соус</span> <span>1 ст.л.</span></li>
                            <li><span>Кунжутное масло</span> <span>1 ч.л.</span></li>
                            <li><span>Масло арахисовое</span> <span>2 ст.л.</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">380</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">25г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">12г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">45г</div>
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
                            <div class="step-content">Лапшу отварите al dente (на 1 минуту меньше, чем указано на упаковке), слейте воду и сбрызните кунжутным маслом.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Курицу нарежьте тонкими полосками, креветки очистите. Овощи нашинкуйте соломкой, чеснок и имбирь мелко порубите.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Разогрейте вок с 1 ст.л. масла на сильном огне. Обжарьте курицу и креветки 2-3 минуты, отложите.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Добавьте оставшееся масло, обжарьте чеснок и имбирь 30 секунд до аромата. Добавьте морковь и перец, жарьте 2 минуты.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Верните мясо в вок, добавьте бамбук и пак-чой. Влейте соевый и устричный соусы, быстро перемешайте.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Добавьте лапшу, жарьте ещё 2 минуты, постоянно помешивая. Должен появиться характерный аромат "вок-хей".</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Подавайте сразу, украсив зеленым луком и кунжутом. Традиционно едят палочками с чашкой зеленого чая.</div>
                        </li>
                    </ol>
                </section>

            <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="cookie.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="mapo-tofu.php" class="nav-btn next-recipe">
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