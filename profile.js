document.addEventListener('DOMContentLoaded', function() {
    loadFavorites();
});

function loadFavorites() {
    fetch('get_favorites.php')
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(data => {
            console.log('Received data:', data); // Для отладки
            const container = document.getElementById('favorites-container');
            
            if (data.success && data.dishes && data.dishes.length > 0) {
                container.innerHTML = data.dishes.map(dish => `
                    <div class="dish-card">
                        <img src="${dish.image || 'images/default.jpg'}" 
                             alt="${dish.name}" 
                             onerror="this.src='images/default.jpg'">
                        <h4>${dish.name}</h4>
                        <button class="action-btn remove-favorite" data-id="${dish.id}">
                            <i class="fas fa-trash"></i> Удалить
                        </button>
                    </div>
                `).join('');
                
                // Обработчики для кнопок удаления
                document.querySelectorAll('.remove-favorite').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const dishId = this.dataset.id;
                        removeFavorite(dishId, this.closest('.dish-card'));
                    });
                });
            } else {
                container.innerHTML = '<p class="no-favorites">У вас пока нет избранных блюд</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('favorites-container').innerHTML = `
                <p class="error">Ошибка загрузки избранного</p>
            `;
        });
}

function removeFavorite(dishId, element) {
    fetch('remove_favorite.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `dish_id=${dishId}`  // Изменили recipe_id на dish_id
    })
    .then(response => {
        if (!response.ok) throw new Error('Remove failed');
        return response.text();
    })
    .then(response => {
        if (response === 'removed') {
            element.remove();
            // Проверка на пустой список
            if (!document.querySelector('.dish-card')) {
                document.getElementById('favorites-container').innerHTML = 
                    '<p class="no-favorites">У вас пока нет избранных блюд</p>';
            }
        } else {
            alert('Ошибка при удалении');
        }
    })
    .catch(error => console.error('Remove error:', error));
}
