<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сяолунбао | Ням-Ням - Китайская Кухня</title>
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
                    <h1 class="recipe-title">Сяолунбао <span>суповые пельмени</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 4 часа</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Сложно</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Шанхай, Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/xiaolongbao.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="12">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Сяолунбао (小笼包) — знаменитые шанхайские пельмени с бульоном внутри, появившиеся в конце XIX века. Название переводится как "маленькие корзиночки на пару". Особенность — технология "суп внутри": бульон застывает в холоде и тает при приготовлении. В 2006 году ресторан Nanxiang Mantou Dian получил статус "Родина сяолунбао". Идеальный пельмень должен иметь ровно 18 складок на тесте, содержать 5 мл бульона и не протекать при поднятии палочками. В Шанхае ежегодно проводится фестиваль сяолунбао, где мастера соревнуются в скорости лепки.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        
                        <h3 class="ingredient-subtitle">Для теста:</h3>
                        <ul class="list">
                            <li><span>Мука пшеничная</span> <span>250 г</span></li>
                            <li><span>Горячая вода (70°C)</span> <span>120 мл</span></li>
                            <li><span>Соль</span> <span>½ ч.л.</span></li>
                        </ul>

                        <h3 class="ingredient-subtitle">Для начинки:</h3>
                        <ul class="list">
                            <li><span>Свиной фарш (грудинка)</span> <span>300 г</span></li>
                            <li><span>Имбирь</span> <span>20 г</span></li>
                            <li><span>Зелёный лук</span> <span>3 стебля</span></li>
                            <li><span>Светлый соевый соус</span> <span>1 ст.л.</span></li>
                            <li><span>Кунжутное масло</span> <span>1 ч.л.</span></li>
                            <li><span>Сахар</span> <span>1 ч.л.</span></li>
                            <li><span>Перец белый</span> <span>¼ ч.л.</span></li>
                        </ul>

                        <h3 class="ingredient-subtitle">Для супа-желе:</h3>
                        <ul class="list">
                            <li><span>Куриные лапки</span> <span>500 г</span></li>
                            <li><span>Свиная кожа</span> <span>300 г</span></li>
                            <li><span>Имбирь</span> <span>50 г</span></li>
                            <li><span>Шаосинское вино</span> <span>2 ст.л.</span></li>
                            <li><span>Вода</span> <span>1.5 л</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность (1 шт)</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">85</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">5г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">6г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">4г</div>
                                <div class="nutri-label">Углеводы</div>
                                <i class="fas fa-bread-slice nutri-icon"></i>
                            </div>
                        </div>
                    </section>
                </div>

                <section class="section instructions">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-utensils"></i></span> Как приготовить</h2>
                    
                    <h3 class="step-subtitle">Приготовление супа-желе:</h3>
                    <ol class="steps">
                        <li>
                            <div class="step-number">1</div>
                            <div class="step-content">Куриные лапки и свиную кожу тщательно очистите, залейте холодной водой, доведите до кипения и варите 5 минут. Слейте воду.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Залейте чистой водой, добавьте нарезанный имбирь и вино. Варите на медленном огне 4 часа.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Процедите, охладите и уберите в холодильник на 6 часов до полного застывания.</div>
                        </li>
                    </ol>

                    <h3 class="step-subtitle">Приготовление теста:</h3>
                    <ol class="steps" start="4">
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Муку смешайте с солью, постепенно вливайте горячую воду, замешивая эластичное тесто. Накройте полотенцем, оставьте на 30 минут.</div>
                        </li>
                    </ol>

                    <h3 class="step-subtitle">Формирование пельменей:</h3>
                    <ol class="steps" start="5">
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Застывшее желе нарежьте мелкими кубиками (0.5 см). Смешайте с фаршем и остальными ингредиентами начинки.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Тесто раскатайте в колбаску, нарежьте на 20 кусочков. Каждый раскатайте в круг диаметром 8 см с утолщённым центром.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">На середину положите 1 ст.л. начинки. Формируйте складки, вращая тесто и создавая 18 складок. Верх плотно закрутите.</div>
                        </li>
                        <li>
                            <div class="step-number">8</div>
                            <div class="step-content">Выложите в бамбуковую пароварку, выстланную капустными листьями. Готовьте на пару 8 минут.</div>
                        </li>
                    </ol>
                </section>

            <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="mapo-tofu.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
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