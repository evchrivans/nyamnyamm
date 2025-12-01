<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кимчи | Ням-Ням - Корейская Кухня</title>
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
                    <h1 class="recipe-title"><span>Кимчи</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 3 дня</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Сложно</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Корея</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/kimchi.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
            <!-- Кнопка "Назад" и "В избранное"-->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="17">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

                
            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Кимчи в первую очередь корейский способ квашения овощей с красным перцем, имбирем и рыбным соусом. Но чаще всего под этим блюдом подразумевают крайне популярную в Корее закуску — острую пекинскую капусту. На ферментирование уйдет всего два дня, на третий день процесс завершится, и капусту можно будет съесть или убрать на хранение.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Вода</span> <span>125 мл</span></li>
                            <li><span>Репчатый лук</span> <span>50 г</span></li>
                            <li><span>Соль</span> <span>40 г</span></li>
                            <li><span>Чеснок</span> <span>6 зубчиков</span></li>
                            <li><span>Морковь</span> <span>50 г</span></li>
                            <li><span>Имбирь</span> <span>5 г</span></li>
                            <li><span>Зеленый лук</span> <span>10 г</span></li>
                            <li><span>Рыбный соус</span> <span>2 столовые ложки</span></li>
                            <li><span>Рисовая мука</span> <span>1/2 столовые ложки</span></li>
                            <li><span>Пекинская капуста</span> <span>1 штука</span></li>
                            <li><span>Дайкон</span> <span>100 г</span></li>
                            <li><span>Коричневый сахар</span> <span>1/2 столовые ложки</span></li>
                            <li><span>Молотый красный корейский перец</span> <span>50 г</span></li>
                            <li><span>Соленые креветки</span> <span>1 столовая ложка</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">53</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">3г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">0г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">10г</div>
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
                            <div class="step-content">Надрезать капусту у основания пополам, а затем разорвать на две половины. Каждую половину надрезать у основания на пару сантиметров. Нужно, чтобы листья остались на основании.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Хорошенько посолить капусту между листьев, использовать больше соли там, где листья толще.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Поместить капусту в миску с водой так: чтобы она ее покрывала, оставить на 2 часа, переворачивая каждые 30 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Смешать воду с рисовой мукой в небольшом сотейнике.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">Варить на небольшом огне, помешивая, в течение 10 минут. Добавить сахар, помешать еще минуту, затем снять с огня и дать остыть.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Нарезать соломкой морковь и дайкон.</div>
                        </li>
                        <li>
                            <div class="step-number">8</div>
                            <div class="step-content">Измельчить зеленый лук. Измельчить в блендере чеснок, лук и имбирь.</div>
                        </li>
                        <li>
                            <div class="step-number">9</div>
                            <div class="step-content">Смешать рисовую «кашу» с рыбным соусом и измельченными чесноком, луком и имбирем. Добавить креветки и красный перец. Перемешать деревянной ложкой до однородности. Добавить нарезанные соломкой морковь и дайкон, нарезанный зеленый лук. Перемешать.</div>
                        </li>
                        <li>
                            <div class="step-number">10</div>
                            <div class="step-content">Промыть капусту в чистой воде, разделяя половинки капусты на четверти.</div>
                        </li>
                        <li>
                            <div class="step-number">11</div>
                            <div class="step-content">Срезать основания. Обмазать каждый лист капусты соусом, сложить вдвое и плотно уложить в посуду с крышкой.</div>
                        </li>
                        <li>
                            <div class="step-number">12</div>
                            <div class="step-content">Оставить при комнатной температуре на 2 дня, она начнет ферментироваться, тогда можно ее подавать или убрать на хранение в холодильник.</div>
                        </li>
                        <li>
                    </ol>
                </section>
            </div>

                <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="pulkogi.php" class="nav-btn next-recipe">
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