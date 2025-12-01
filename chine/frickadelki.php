<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Фрикадельки в кисло-сладком соусе | Ням-Ням - Китайская Кухня</title>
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
                    <h1 class="recipe-title">Фрикадельки <span>в кисло-сладком соусе</span></h1>
                    <div class="tags">
                        <span class="tag time"><i class="far fa-clock"></i> 40 мин</span>
                        <span class="tag difficulty"><i class="fas fa-star"></i> Средне</span>
                        <span class="tag origin"><i class="fas fa-flag"></i> Китай</span>
                    </div>
                </div>
                <div class="gallery">
                    <div class="main-image" style="background-image: url('../images/frickadelki.jpeg')"></div>
                </div>
            </div>

            <div class="recipe-content">
                <!-- Кнопка "Назад" и "В избранное"  -->
                <div class="content-actions">
                    <a href="main.php" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Назад
                    </a>
                    <button class="action-btn favorite-btn" data-id="3">
                        <i class="far fa-heart"></i> В избранное
                    </button>
                </div>

            <div class="recipe-content">
                <section class="section description">
                    <h2 class="section-title"><span class="title-icon"><i class="fas fa-book-open"></i></span> История блюда</h2>
                    <div class="description-text">
                        <p>С китайскими фрикадельками произошла такая же путаница, как и со шведскими: на самом деле это тефтели вроде наших ежиков. За китайский колорит отвечает как раз соус из томатов и лимонного сока с добавлением сахара. В качестве гарнира подойдут и овощи на пару — тогда получится почти диетическое блюдо, и печеная картошка — если хочется съесть что-то действительно сытное.</p>
                    </div>
                </section>

                <div class="columns">
                    <section class="section ingredients">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-list"></i></span> Ингредиенты</h2>
                        <ul class="list">
                            <li><span>Репчатый лук</span> <span>2 головки</span></li>
                            <li><span>Куриное яйцо</span> <span>2 штуки</span></li>
                            <li><span>Молотый черный перец</span> <span>по вкусу</span></li>
                            <li><span>Соль</span> <span>по вкусу</span></li>
                            <li><span>Растительное масло</span> <span>30 мл</span></li>
                            <li><span>Лимонный сок</span> <span>2 столовые ложки</span></li>
                            <li><span>Томатное пюре</span> <span>430 г</span></li>
                            <li><span>Говяжий фарш</span> <span>900 г</span></li>
                            <li><span>Длиннозерный рис</span> <span>70 г</span></li>
                            <li><span>Хлебные крошки</span> <span>145 г</span></li>
                            <li><span>Коричневый сахар</span> <span>50 г</span></li>
                        </ul>
                    </section>

                    <section class="section nutrition">
                        <h2 class="section-title"><span class="title-icon"><i class="fas fa-chart-pie"></i></span> Пищевая ценность</h2>
                        <div class="nutrition-grid">
                            <div class="nutri-cell energy">
                                <div class="nutri-value">712</div>
                                <div class="nutri-label">Ккал</div>
                                <i class="fas fa-bolt nutri-icon"></i>
                            </div>
                            <div class="nutri-cell protein">
                                <div class="nutri-value">37г</div>
                                <div class="nutri-label">Белки</div>
                                <i class="fas fa-dumbbell nutri-icon"></i>
                            </div>
                            <div class="nutri-cell fat">
                                <div class="nutri-value">40г</div>
                                <div class="nutri-label">Жиры</div>
                                <i class="fas fa-bacon nutri-icon"></i>
                            </div>
                            <div class="nutri-cell carbs">
                                <div class="nutri-value">53г</div>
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
                            <div class="step-content">В глубокой сковороде разогреть масло, обжарить одну измельченную луковицу до золотистого цвета. Добавить томатный соус, сок лимона и коричневый сахар, посолить. Довести до кипения, затем снять с огня.</div>
                        </li>
                        <li>
                            <div class="step-number">2</div>
                            <div class="step-content">Выложить фарш в миску. В другой смешать вилкой слегка взбитые яйца, отваренный в течение трех минут рис, хлебные крошки, измельченную луковицу, соль и перец. Затем тщательно смешать с мясом.</div>
                        </li>
                        <li>
                            <div class="step-number">3</div>
                            <div class="step-content">Снова поставить на средний огонь соус и довести до легкого кипения. Из фарша слепить небольшие фрикадельки и аккуратно погрузить в горячий соус. Тушить фрикадельки в умеренно кипящем соусе десять-пятнадцать минут. В конце посолить и поперчить по вкусу и подавать горячими.</div>
                        </li>
                    </ol>
                </section>
            </div>

             <!-- Кнопки навигации по рецептам -->
               <div class="recipe-navigation bottom">
                    <a href="utka.php" class="nav-btn prev-recipe">
                        <i class="fas fa-chevron-left"></i> Предыдущий рецепт
                    </a>
                    <a href="tofu.php" class="nav-btn next-recipe">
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