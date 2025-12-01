<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Печенье с предсказаниями | Ням-Ням - Китайская Кухня</title>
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
                    <h1 class="recipe-title">Печенье <span>с предсказаниями</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 1 час</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/cookie.jpeg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="5">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Основная версия происхождения этого печенья не подразумевает какой-либо связи с китайскими традициями. И действительно, в самом Китае эти маленькие сдобные шкатулки с пожеланиями на праздниках не встретишь. Но зато fortune cookies есть во всех китайских ресторанах США. Однако основная версия не исключает и такого сюжета: у бедных китайских рабочих, задействованных в строительстве трансконтинентальной железной дороги, не было возможности печь традиционные лунные пироги юэбин с начинкой из бобов и лотоса, когда проводился Праздник луны (Чжунцю — «середина осени»). Поэтому они стали печь печенье в виде сложенного пополам месяца.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Ванильная эссенция</span> <span>½ чайные ложки</span></li>
                            <li><span>Сахарная пудра</span> <span>90 г</span></li>
                            <li><span>Яичный белок</span> <span>3 штуки</span></li>
                            <li><span>Соль</span> <span>по вкусу</span></li>
                            <li><span>Пшеничная мука</span> <span>90 г</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">181</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">6г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">0г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">40г</div>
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
                            <div class="step-content">Необходимо заранее подготовить пожелания, написанные на узких бумажных листках по количеству выпечки.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Белок взбить в крутую пену.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Отдельно соединить муку, сахарную пудру, соль и эссенцию, постепенно добавить к белку, легко перемешивая.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Приготовить 2 антипригарных противня для запекания. На первый разложить ложкой тесто, стараясь делать печенья тонкими и аккуратной круглой формы.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Поместить противень в духовку на 5 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Вынуть первый лист из духовки, пока печенья горячие, с помощью деревянной лопатки завернуть в них листок с пожеланием. Печенье заворачивать легко, просто сложить круг сначала пополам, потом еще пополам. Со второй порцией проделать тоже самое. Готовые печенья при остывании затвердеют и станут хрустящими.</div>
                        </li>
                    </ol>
                </section>
            </div>

             <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="tofu.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="chow-mein.php" class="nav-btn next-recipe">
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