<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гедза | Ням-Ням - Японская Кухня</title>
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
                    <h1 class="recipe-title">Гедза <span>с креветками</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 1 час</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Сложно</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Япония</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/gojo.jpg')"></div>
                </div>
            </div>

                        <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное" -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="10">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Гёдза с креветками — японские пельмени, приготовленные с креветками в качестве начинки. Они могут быть обжарены или приготовлены на пару. В Википедии также описано, что гёдза — это общее название для различных видов пельменей в японской кухне, включая те, которые готовятся с мясом, овощами, рыбой, как и с креветками. </p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Молотый чёерный перец</span> <span>по вкусу</span></li>
                            <li><span>Соль</span> <span>по вкусу</span></li>
                            <li><span>Растительное масло</span> <span>по вкусу</span></li>
                            <li><span>Чеснок</span> <span>1 зубчик</span></li>
                            <li><span>Пшеничная мука</span> <span>30 г</span></li>
                            <li><span>Лук-порей</span> <span>6 г</span></li>
                            <li><span>Яичный белок</span> <span>1 штука</span></li>
                            <li><span>Зеленый лук</span> <span>8 г</span></li>
                            <li><span>Картофельный крахмал</span> <span>50 г</span></li>
                            <li><span>Соевый соус</span> <span>по вкусу</span></li>
                            <li><span>Китайская капуста</span> <span>250 г</span></li>
                            <li><span>Кунжутное масло</span> <span>по вкусу</span></li>
                            <li><span>Рисовая мука</span> <span>10 г</span></li>
                            <li><span>Разрыхлитель</span> <span>2 г</span></li>
                            <li><span>Порошок даши</span> <span>4 г</span></li>
                            <li><span>Кукурузный крахмал</span> <span>10 г</span></li>
                            <li><span>Тигровые креветки</span> <span>120 г</span></li>
                            <li><span>Фунчоза</span> <span>15 г</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">139</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">9г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">1г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">26г</div>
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
                            <div class="step-content">Пшеничную и рисовую муку, кукурузный и 35 грамм картофельного крахмала соединить в миске с разрыхлителем и щепоткой соли, затем добавить туда белок 1 яйца. Перемешать тесто руками, пока все ингредиенты не соединятся.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Добавить 2 столовые ложки воды и несколько капель растительного масла, замесить тесто. Оно должно получиться похожим на пластилин: не тугим, не жидким, а очень эластичным и податливым. Похожим на тесто для пельменей, но более сухим. Тесто нужно как следует вымесить, пока оно не станет гладким и блестящим, и оставить под пленкой при комнатной температуре на 30 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Китайскую капусту порубить ножом в труху. Затем капусту надо отжать через марлю, чтобы из нее вышла лишняя влага. Так же мелко надо нарубить 15 грамм отваренной крахмальной лапши, белую часть лука-порея, чеснок и зеленый лук.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Креветки порубить, но не так мелко, как капусту и лапшу.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">Соединить все нарезанные ингредиенты для фарша, добавить чайную ложку растительного масла, 6 мл соевого соуса, порошок даши и по щепотке соли и черного перца. Перемешать фарш руками, разделить его на порции по 15 грамм и слепить из них колобки.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">С тестом поступить точно так же: руками оторвать кусочки весом примерно по 5–6 грамм. Можно и по 8 грамм, но тогда гедза будут потяжелее, хотя раскатывать и лепить их будет проще. Разделенное на порции тесто сразу же убрать под пленку, чтобы оно не высыхало и трескалось. Посыпать доску и скалку картофельным крахмалом. Затем взять кусочек теста, смочить пальцы в воде, капнуть немного в центр кружка и завернуть влагу внутрь теста (без влаги оно может потрескаться при раскатывании). Немного, минуту, тесто помесить. Затем раскатать порцию теста скалкой, пока диаметр кружка не достигнет примерно 11 см. Ни в коем случае не останавливаться в процессе, иначе тесто мгновенно высохнет и, вместо того чтобы эластично растягиваться, начнет рваться. Постоянно подсыпать крахмал на доску и на скалку. Если края получились неровные, обрезать их кольцом для выпечки. Тесто диаметра 11 см будет очень тоненьким. Раскатанный кружок теста сразу же убрать под пленку, чтобы оно не засохло. Таким образом раскатать все тесто.</div>
                            <li>
                            <div class="step-number">7</div>
                            <div class="step-content">В центр кружка выложить фарш. Затем смочить водой палец и провести по половине окружности теста — и тут же начинать лепить. Секунды промедления — и вода высохнет, а тесто перестанет лепиться. Смоченную часть кружка начать складывать внахлест и приклеивать к противоположной, сухой части. Получится 5–6 нахлестов-складок.</div>
                        </li>
                        <li>
                            <div class="step-number">8</div>
                            <div class="step-content">Слепленные гезда нужно сразу же начинать готовить. Сначала обжарить их на разогретой сковороде с растительным маслом и щепоткой крахмала на нижней стороне до золотистого цвета. На это потребуется минуты 3–4.</div>
                        </li>
                        <li>
                            <div class="step-number">9</div>
                            <div class="step-content">Слить масло. После этого нужно налить в сковороду воду — так, чтобы она покрыла все донышко тонким слоем, закрыть крышкой, вернуть на огонь и подождать, пока вода выпарится. Затем повторить процедуру. Если гедза не станут прозрачными, повторить еще раз. Скорость приготовления зависит от того, насколько тонко раскатано тесто: чем оно тоньше, тем быстрее они приготовятся. Подавать гедза с соевым соусом с каплей кунжутного масла.</div>
                        </li>
                        </li>
                    </ol>
                </section>
            </div>

                <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="chicken.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="otbivnie.php" class="nav-btn next-recipe">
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