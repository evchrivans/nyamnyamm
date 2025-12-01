<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "
    SELECT recipes.id, recipes.title, recipes.image
    FROM recipes
    JOIN favorites ON recipes.id = favorites.dish_id
    WHERE favorites.user_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Избранное</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <h1>Мои избранные рецепты</h1>
    <ul>
    <?php while ($row = $result->fetch_assoc()): ?>
        <li>
            <div class="recipe-info">
                <?php if ($row['image']): ?>
                    <img src="../images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>" style="width: 100px; height: auto; border-radius: 4px;">
                <?php endif; ?>
                <div class="recipe-text">
                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                </div>
            </div>
            <button class="remove" data-id="<?= $row['id'] ?>">Удалить</button>
        </li>
    <?php endwhile; ?>
    </ul>

    <script>
    document.querySelectorAll('.remove').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            fetch('remove_favorites.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'recipe_id=' + id
            }).then(res => res.text())
              .then(response => {
                  if (response === 'removed') {
                      btn.closest('li').remove();
                  } else {
                      alert('Ошибка удаления');
                  }
              });
        });
    });
    </script>
</body>
</html>