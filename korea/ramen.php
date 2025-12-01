<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Рамен | Ням-Ням - Корейская Кухня</title>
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
                    <h1 class="recipe-title"><span>Рамен</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 10 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Легко</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Корея</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/ramen.jpeg')"></div>
                </div>
            </div>

            <div class="recipe-content">
            <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="19">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>
                
            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Корейский рамён (라면, ramyeon) - это лапша быстрого приготовления, которая имеет корейские корни. Он был вдохновлен японским раменом, но позже адаптирован и стал национальным блюдом Кореи. Первая корейская лапша быстрого приготовления была выпущена в 1963 году компанией Samyang Food Company.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Куриное яйцо</span> <span>1 шт</span></li>
                            <li><span>Растительное масло</span> <span>1 столовая ложка</span></li>
                            <li><span>Чеснок</span> <span>30 г</span></li>
                            <li><span>Зеленый лук перо</span> <span>50 г</span></li>
                            <li><span>Соль</span> <span>по вкусу</span></li>
                            <li><span>Вода</span> <span>720 мл</span></li>
                            <li><span>9% столовый уксус</span> <span>1 столовая ложка</span></li>
                            <li><span>Порошок перца чили</span> <span>1 столовая ложка</span></li>
                            <li><span>Куриное бедро</span> <span>200 г</span></li>
                            <li><span>82,5% масло сливочное</span> <span>10 г</span></li>
                            <li><span>Лапша быстрого приготовления</span> <span>120 г</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">332</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">12г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">18г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">28г</div>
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
                            <div class="step-content">Ополосните холодной водой зеленый лук. Обсушите его и отделите зеленые стрелки от белой части. Стрелки нарежьте поперек кусочками до 1 см. Белую часть лука разрежьте пополам вдоль.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Очистите 7–8 зубчиков чеснока от шелухи. Если она плохо снимается, то замочите зубчики на пару минут в холодной воде, после этого шелуха сойдет очень легко. Каждый зубчик нарежьте вдоль на пластинки толщиной менее 1 мм.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Снимите с куриного бедра кожу и аккуратно удалите косточку. Прижмите бедро к доске и разрежьте вдоль на два тонких пласта. На одной стороне каждого пласта острым ножом сделайте несквозные надрезы косой решеткой. Подготовленную курицу слегка посолите.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">В глубокую стеклянную или керамическую мисочку емкостью около 250 мл налейте 120 мл кипятка. Добавьте 1 ст. л. уксуса и щепотку соли. Аккуратно разбейте скорлупу и выпустите в миску яйцо. Оставьте на минуту и, когда поверхность свернется, сделайте в желтке несколько проколов зубочисткой. Закройте миску пищевой пленкой, проткните в ней несколько дырок и поставьте в микроволновку на 40 секунд на максимальную мощность. Готовое яйцо пашот переложите на тарелку, чтобы не переварилось.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Поставьте сковороду с высокими бортиками на средний огонь. Положите в нее 10 г сливочного масла, налейте 1 ст. л. растительного. Выложите в сковороду курицу и слайсированный чеснок. Обжарьте птицу до румяности с каждой стороны.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Положите в сковороду белую часть лука и 1 ст. л. порошка чили. Если острое не любите, то кладите перца меньше или замените его паприкой. Перемешивая, готовьте все на минимальном огне, пока лук не станет эластичным.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">В сковороду с обжаренной курицей влейте 600 мл воды. Аккуратно все перемешайте. Доведите до кипения на среднем огне.</div>
                        </li>
                        <li>
                            <div class="step-number">8</div>
                            <div class="step-content">Положите в сковороду белую часть лука и 1 ст. л. порошка чили. Если острое не любите, то кладите перца меньше или замените его паприкой. Перемешивая, готовьте все на минимальном огне, пока лук не станет эластичным.</div>
                        </li>
                    </ol>
                </section>
            </div>

                <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="pulkogi.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="tokpokki.php" class="nav-btn next-recipe">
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