<?php
session_start();

require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user']['username'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль | Ням-Ням - Азиатская Кухня</title>
    <link rel="stylesheet" href="profile.css">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFF5F7;
            color: #2E2E3A;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        .main-profile {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            width: 90%;
        }
        .profile-section {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 0 auto;
            max-width: 1000px;
        }
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #FFF5F7;
            padding-bottom: 20px;
        }
        .section-title {
            font-family: 'Chakra Petch', sans-serif;
            font-size: 2rem;
            color: #2E2E3A;
        }
        .logout-btn {
            background-color: #FF2D54;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .logout-btn:hover {
            background-color: #D1003F;
        }
        .profile-info {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
        }
        .user-avatar {
            font-size: 3rem;
            color: #FF2D54;
        }
        .user-name {
            font-family: 'Chakra Petch', sans-serif;
            font-size: 1.5rem;
            color: #2E2E3A;
            font-weight: 600;
        }
        .favorites-title {
            font-family: 'Chakra Petch', sans-serif;
            font-size: 1.3rem;
            color: #2E2E3A;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .favorites-title i {
            color: #FF2D54;
        }
        .dishes-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .dish-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            min-height: 300px;
            display: flex;
            flex-direction: column;
        }
        .dish-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 5px;
        }
        .dish-card h4 {
            padding: 15px 0;
            margin: 0;
            font-size: 16px;
            color: #333;
        }
        .action-btn.remove-favorites {
            background: #FF2D54;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: auto;
        }
        .action-btn.remove-favorites:hover {
            background: #D1003F;
        }
        .no-favorites {
            text-align: center;
            color: #666;
            font-style: italic;
            grid-column: 1 / -1;
        }
        .dish-link {
            display: block;
            text-decoration: none;
            color: inherit;
            margin-bottom: 10px;
        }

        .dish-link:hover h4 {
            color: #FF2D54;
        }

        .dish-card {
            position: relative;
        }

        .action-btn.remove-favorites {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 30px);
        }
        </style>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo-container">
                <div class="logo">
                    <img src="images/logo.png" alt="Ням-Ням" class="logo-img">
                </div>
                <h1>НЯМ-НЯМ</h1>
            </div>
            
            <nav class="nav">
                <a href="main.php" class="nav-btn"><span>Главная</span></a>
                <a href="japan/main.php" class="nav-btn"><span>Япония</span></a>
                <a href="korea/main.php" class="nav-btn"><span>Корея</span></a>
                <a href="chine/main.php" class="nav-btn"><span>Китай</span></a>
                <a href="random.php" class="nav-btn random"><i class="fas fa-random"></i> <span>Случайно!</span></a>
            </nav>
            <div class="user-profile">
                <a href="<?php echo isset($_SESSION['user']) ? 'profile.php' : 'login.php'; ?>" class="profile-link">
                    <i class="fas fa-user-circle"></i>
                    <span>Профиль</span>
                </a>
            </div>
        </div>
    </header>

    <main class="main-profile">
        <section class="profile-section">
            <div class="profile-header">
                <h2 class="section-title">Мой профиль</h2>
                <form method="post" action="logout.php" style="display: inline;">
                    <button type="submit" id="logout-btn" class="action-btn logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Выйти
                    </button>
                </form>
            </div>
            
            <div class="profile-info">
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3 id="username" class="user-name"><?= htmlspecialchars($username) ?></h3>
            </div>
            
            <div class="favorites-section">
                <h3 class="favorites-title">
                    <i class="fas fa-heart"></i> Мои избранные блюда
                </h3>
                <div id="favorites-container" class="dishes-container">
                    <?php
                        $query = "SELECT DISTINCT r.id, r.title, r.image, r.path 
                                FROM favorites f
                                JOIN recipes r ON f.dish_id = r.id
                                WHERE f.user_id = ?";
                        $stmt = $conn->prepare($query);
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<div class="dish-card">';
                                echo '<a href="'.htmlspecialchars($row['path']).'" class="dish-link">';
                                echo '<img src="images/'.htmlspecialchars($row['image']).'" alt="'.htmlspecialchars($row['title']).'" width="250" height="180">';
                                echo '<h4>'.htmlspecialchars($row['title']).'</h4>';
                                echo '</a>';
                                echo '<button class="action-btn remove-favorites" data-id="'.$row['id'].'">';
                                echo '<i class="fas fa-trash"></i> Удалить';
                                echo '</button>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p class="no-favorites">У вас пока нет избранных блюд</p>';
                        }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Азиатская кухня</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Обработчик для кнопок удаления
        document.querySelectorAll('.remove-favorites').forEach(button => {
            button.addEventListener('click', function() {
                const dishId = this.getAttribute('data-id');
                const card = this.closest('.dish-card');
                
                // Отправляем AJAX-запрос на сервер
                fetch('remove_favorites.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `dish_id=${dishId}`
                })
                .then(response => response.text())
                .then(data => {
                    if (data === 'removed') {
                        // Удаляем карточку только после успешного ответа от сервера
                        card.remove();
                        
                        // Если больше нет избранных, показываем сообщение
                        if (document.querySelectorAll('.dish-card').length === 0) {
                            const container = document.getElementById('favorites-container');
                            container.innerHTML = '<p class="no-favorites">У вас пока нет избранных блюд</p>';
                        }
                    } else {
                        console.error('Ошибка при удалении:', data);
                        alert('Не удалось удалить блюдо из избранного');
                    }
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Произошла ошибка при удалении');
                });
            });
        });
    });
</script>
</body>
</html>