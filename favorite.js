document.addEventListener('DOMContentLoaded', function() {
    // Обработчик для кнопок удаления
    document.querySelectorAll('.remove-favorites').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation(); // Предотвращаем всплытие события
            const dishId = this.getAttribute('data-id');
            const card = this.closest('.dish-card');
            
            // Остальной код обработки удаления...
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.favorite-btn').forEach(button => {
        button.addEventListener('click', () => {
            const dishId = button.dataset.id;

            fetch('../add_favorites.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'dish_id=' + encodeURIComponent(dishId),
                credentials: 'same-origin'  // ОБЯЗАТЕЛЬНО для отправки cookie-сессии
            })
            .then(res => {
                if (!res.ok) throw new Error('Network error');
                return res.json();
            })
            .then(response => {
                if (response.success) {
                    button.innerHTML = '<i class="fas fa-heart"></i> В избранном';
                    button.classList.add('added');
                    button.disabled = true;
                    showNotification('Блюдо добавлено в избранное!');
                } else {
                    handleFavoriteError(response.message || 'Ошибка добавления');
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Произошла ошибка при добавлении в избранное');
            });
        });
    });
});

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'favorite-notification';
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.classList.add('fade-out');
        setTimeout(() => notification.remove(), 500);
    }, 2000);
}

function handleFavoriteError(message) {
    switch(message) {
        case 'Блюдо не найдено в базе':
            alert('Это блюдо не найдено в нашей базе');
            break;
        case 'Не авторизован':
            alert('Пожалуйста, войдите в аккаунт');
            window.location.href = '../login.php';
            break;
        case 'Нет ID блюда':
            console.error('Отсутствует ID блюда');
            break;
        default:
            alert(message);
    }
}
