<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Соба с соусом из хереса и сыром пармезан | Ням-Ням - Японская Кухня</title>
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
                    <h1 class="recipe-title">Соба с соусом  <span>из хереса и сыром пармезан</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Легко</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Япония</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/soba.jpg')"></div>
                </div>
            </div>

                <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="12">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Соба с соусом из хереса и пармезаном – изысканное блюдо, сочетающее японские традиции и европейские вкусы. Гречневая лапша соба подается с ароматным соусом на основе хереса (сухого или олоросо), который придает легкую ореховую сладость и глубину. Завершающий штрих – тертый пармезан, добавляющий пикантную солоноватость и сливочность. Блюдо можно дополнить жареными грибами, трюфельным маслом или хрустящими овощами для контраста текстур.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Сахар</span> <span>1 чайная ложка</span></li>
                            <li><span>Сливочное масло</span> <span>10 г</span></li>
                            <li><span>Молотый чёрный перец</span> <span>по вкусу</span></li>
                            <li><span>Соль</span> <span>по вкусу</span></li>
                            <li><span>Растительное масло</span> <span>20 мл</span></li>
                            <li><span>Соевый соус</span> <span>1 столовая ложка</span></li>
                            <li><span>Зелень</span> <span>по вкусу</span></li>
                            <li><span>Херес</span> <span>100 мл</span></li>
                            <li><span>Лапша соба</span> <span>200 г</span></li>
                            <li><span>Сыр пармезан</span> <span>40 г</span></li>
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
                            <div class="step-content">В сотейник налить сладкий херес, соевый соус и насыпать ложку сахара, поставить на быстрый огонь выпариваться. Выпарившись примерно на треть (на серьез­ном огне это происходит молниеносно), соус начнет густеть, тогда снять его с огня, вбить в соус венчиком кусок ледяного сливочного масла и отставить в сторону.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Тем временем в кипящую подсоленную воду бросить лапшу соба, варить пять минут, после чего откинуть на дуршлаг, промыть холодной водой, пересыпать в миску и перемешать с растительным маслом, чтобы лапша не слипалась.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Выложить на тарелку, полить соусом, посыпать тертым пармезаном и зеленью — кинзой, или зеленым луком, или базиликом, или всем сразу.</div>
                        </li>
                    </ol>
                </section>
            </div>

                         <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="otbivnie.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="sweetrise.php" class="nav-btn next-recipe">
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