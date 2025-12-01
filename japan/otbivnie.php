<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Свиные отбивные в сухарях с маринованной морковью | Ням-Ням - Японская Кухня</title>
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
                    <h1 class="recipe-title">Отбивные   <span> с маринованной морковью</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 20 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Япония</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/otbivnie.jpg')"></div>
                </div>
            </div>

                <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="11">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Свиные отбивные в сухарях с маринованной морковью – простое, но очень вкусное блюдо с хрустящей корочкой и ярким гарниром. Нежные отбивные из свинины, панированные в золотистых сухарях с чесноком и травами, жарятся до хруста, сохраняя сочность внутри.

Маринованная морковь с уксусом, сахаром, перцем и зеленью добавляет свежесть, кисло-сладкие нотки и приятный хруст. Подавать можно с картофельным пюре или зеленым салатом.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Сахар</span> <span>1 столовая ложка</span></li>
                            <li><span>Вода</span> <span>1 столовая ложка</span></li>
                            <li><span>Репчатый лук</span> <span>2 головки</span></li>
                            <li><span>Куриное яйцо</span> <span>1 штука</span></li>
                            <li><span>Молотый черный перец</span> <span>1/2 чайные ложки</span></li>
                            <li><span>Соль</span> <span>3/4 чайные ложки</span></li>
                            <li><span>Растительное масло</span> <span>4 столовые ложки</span></li>
                            <li><span>Морковь</span> <span>2 штуки</span></li>
                            <li><span>Панировочные сухари</span> <span>1/3 г</span></li>
                            <li><span>Белый винный уксус</span> <span>3 столовые ложки</span></li>
                            <li><span>Свинные отбивные</span> <span>2 штуки</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">504</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">21г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">41г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">15г</div>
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
                            <div class="step-content">Смешать уксус, воду, сахар, пол чайной ложки соли, четверть чайной ложки черного перца в большой миске.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">С помощью овощечистки нарезать морковь тонкими, почти прозрачными ленточками. Лук очень тонко по диагонали нарезать кружками. Поместить овощи в ранее приготовленную смесь уксуса и специй и мариновать в ней, пока готовится мясо.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Разбить одно яйцо в неглубокой миске и слегка взбить вилкой. Добавить панировочных сухарей, четверть чайной ложки соли и и щепотку перца, все тщательно перемешать и перелить в большую тарелку.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Тщательно обвалять отбивные в панировочной смеси.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">В сковороде с толстым дном разогреть на медленном огне 3 ложки масла и, когда зашипит, выложить туда мясо. Готовить отбивные примерно 5 минут, пока мясо не покроется золотистой корочкой. При необходимости добавить еще ложку масла, чтобы отбивные не подгорели и не были слишком сухими.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Готовые отбивные ненадолго переложить на бумажное полотенце, чтобы удалить излишки масла.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Подавать отбивные с ранее приготовленной морковью с луком.</div>
                        </li>
                    </ol>
                </section>
            </div>

                         <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="gojo.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="soba.php" class="nav-btn next-recipe">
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