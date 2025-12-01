<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Курица гунбао | Ням-Ням - Китайская Кухня</title>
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
                    <h1 class="recipe-title">Курица <span>гунбао</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 30 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/chicken.jpg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное"  -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="1">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>
            </div>
            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>Курица гунбао - это классическое блюдо сычуаньской кухни, которое, по легенде, было придумано чиновником Дин Баочжэнем во времена династии Цин. Дин Баочжэнь, занимавший должность "гунбао" (воспитатель наследника престола), часто угощал своих гостей этой обжаренной курицей, в итоге блюдо получило название "гунбао цзидин" (кусочки курицы, приготовленные по рецепту гунбао). </p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Сахар</span> <span>1 чайная ложка</span></li>
                            <li><span>Чеснок</span> <span>2 зубчика</span></li>
                            <li><span>Лук-порей</span> <span>2 штуки</span></li>
                            <li><span>Имбирь</span> <span>10 г</span></li>
                            <li><span>Зеленый лук</span> <span>3 стебля</span></li>
                            <li><span>Куриное филе</span> <span>700 г</span></li>
                            <li><span>Соевый соус</span> <span>2 столовые ложки</span></li>
                            <li><span>Арахисовое масло</span> <span>80 мл</span></li>
                            <li><span>Кукурузный крахмал</span> <span>1 столовая ложка</span></li>
                            <li><span>Сычуаньский перец</span> <span>2 столовые ложки</span></li>
                            <li><span>Черный рисовый уксус</span> <span>1 столовая ложка</span></li>
                            <li><span>Чили-паста</span> <span>1 столовая ложка</span></li>
                            <li><span>Сушеный перец чили</span> <span>12 штук</span></li>
                            <li><span>Очищенный несоленый арахис</span> <span>75 г</span></li>
                            <li><span>Рисовое китайское вино</span> <span>2 столовые ложки</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">601</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">50г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">33г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">25г</div>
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
                            <div class="step-content">Куриную грудку нарезать кубиком со стороной примерно 1,5 сантиметра.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Смешать ее с двумя чайными ложками соевого соуса, таким же количеством вина, и одной чайной ложкой крахмала. Оставить мариноваться на 30 минут.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Измельчить половину сычуаньского перца в ступке.</div>
                        </li>
                        <li>
                            <div class="step-number">4</div>
                            <div class="step-content">Нарезать зеленый лук вместе с белыми частями. Зеленую нарезанную часть лука смешать с молотым сычуаньским перцем.</div>
                        </li>
                        <li>
                            <div class="step-number">5</div>
                            <div class="step-content">В отдельной миске смешать оставшиеся соевый соус, рисовое вино и крахмал, добавить добавить черный уксус, пасту из чили и сахар, перемешать до растворения крахмала.</div>
                        </li>
                        <li>
                            <div class="step-number">6</div>
                            <div class="step-content">В сотейник налить масло и разогреть на сильном огне, бросить в него оставшийся целый сычуаньский перец и сушеные чили, обжарить до появления сильного аромата в течение 15 секунд процедить масло через сито.</div>
                        </li>
                        <li>
                            <div class="step-number">7</div>
                            <div class="step-content">Поставить вок на сильный огонь налить четверть масла, положить половину маринованного мяса и обжаривать не перемешивая в течение минуты, затем еще пару минут, активно помешивая. Переместить обжаренную курицу в чистую емкость, вытереть вок бумажным полотенцем, снова влить четверть масла и точно так же обжарить оставшуюся курицу. Переложить в туже емкость.</div>
                        </li>
                        <li>
                            <div class="step-number">8</div>
                            <div class="step-content">Снова вытереть вок бумажным полотенцем, влить еще четверть масла и обжарить нарезанный толстыми кольцами порей. Нужно чтобы он красиво подгорел, но оставался хрустящим, это займет около минуты.</div>
                        </li>
                        <li>
                            <div class="step-number">9</div>
                            <div class="step-content">Добавить сушеные чили перцы, которые жарились в масле, арахис, вернуть обжаренную курятину, долить оставшееся масло и сдвинуть содержимое вока в сторону, чтобы добавить измельченный чеснок, белую часть зеленого лука и имбирь, обжарить их в течение 15 секунд, затем перемешать с остальным содержимым вока.</div>
                        </li>
                        <li>
                            <div class="step-number">10</div>
                            <div class="step-content">Добавить подготовленный соус, перемешивать пока курица не покроется ровным слоем соуса. Всыпать смесь молотого сычуаньского перца и зеленого лука и тут же подавать.</div>
                        </li>
                    </ol>
                </section>

                 <!-- Кнопки навигации по рецептам-->
               <div class="recipe-navigation bottom">
                    <a href="utka.php" class="nav-btn next-recipe">
                        Следующий рецепт <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                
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