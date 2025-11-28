// Инициализация видео-плеера
        document.addEventListener('DOMContentLoaded', function() {
            const trailerContainer = document.getElementById('trailerContainer');
            const previewImage = trailerContainer.querySelector('.trailer-preview');
            const playButton = trailerContainer.querySelector('.play-button');
            const videoPlayer = trailerContainer.querySelector('.video-player');
            
            // Обработчик клика на контейнер трейлера
            trailerContainer.addEventListener('click', function() {
                // Скрываем превью и кнопку воспроизведения
                previewImage.style.display = 'none';
                playButton.style.display = 'none';
                
                // Показываем видео-плеер
                videoPlayer.style.display = 'block';
                
                // Запускаем воспроизведение
                videoPlayer.play();
            });
            
            // Обработчик окончания видео
            videoPlayer.addEventListener('ended', function() {
                // Показываем превью и кнопку воспроизведения
                previewImage.style.display = 'block';
                playButton.style.display = 'flex';
                
                // Скрываем видео-плеер
                videoPlayer.style.display = 'none';
            });
            
            // Обработчик нажатия клавиши ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && videoPlayer.style.display === 'block') {
                    // Приостанавливаем видео
                    videoPlayer.pause();
                    
                    // Показываем превью и кнопку воспроизведения
                    previewImage.style.display = 'block';
                    playButton.style.display = 'flex';
                    
                    // Скрываем видео-плеер
                    videoPlayer.style.display = 'none';
                }
            });
            
            // Инициализация поиска
            initSearch();
        });
        
        // Функция инициализации поиска
        function initSearch() {
            const searchForm = document.getElementById('searchForm');
            const searchInput = document.getElementById('searchInput');
            const movieCards = document.querySelectorAll('.movie-card');
            
            if (!searchForm || !searchInput || movieCards.length === 0) return;
            
            // Обработчик формы поиска
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const searchLetter = searchInput.value.trim().toLowerCase();
                
                if (searchLetter.length === 0) {
                    resetSearch(movieCards);
                    return;
                }
                
                searchByFirstLetter(searchLetter, movieCards);
            });
            
            // Сброс поиска при очистке поля
            searchInput.addEventListener('input', function() {
                if (this.value.trim() === '') {
                    resetSearch(movieCards);
                }
            });
        }
        
        // Функция поиска по первой букве
        function searchByFirstLetter(letter, cards) {
            let foundAny = false;
            
            cards.forEach(card => {
                const title = card.querySelector('.movie-title').textContent.toLowerCase();
                
                if (title.startsWith(letter)) {
                    card.classList.remove('hidden');
                    card.classList.add('highlight');
                    foundAny = true;
                } else {
                    card.classList.add('hidden');
                    card.classList.remove('highlight');
                }
            });
            
            if (!foundAny) {
                showNoResultsMessage();
                resetSearch(cards);
            }
        }
        
        // Сброс поиска
        function resetSearch(cards) {
            cards.forEach(card => {
                card.classList.remove('hidden', 'highlight');
            });
        }
        
        // Показать сообщение "Ничего не найдено"
        function showNoResultsMessage() {
            alert('Ничего не найдено. Попробуйте другую букву.');
        }
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация поиска
    initSearch();
    
    // Инициализация фильтрации по жанрам
    initGenreFilter();
});

function initGenreFilter() {
    const genreItems = document.querySelectorAll('.genre-item');
    const moviesContainer = document.querySelector('.movies-container');
    
    // Проверяем, что элементы существуют
    if (!genreItems.length || !moviesContainer) {
        console.error('Не найдены элементы для фильтрации по жанрам');
        return;
    }
    
    genreItems.forEach(item => {
        item.addEventListener('click', function() {
            // Удаляем активный класс у всех элементов
            genreItems.forEach(i => i.classList.remove('active'));
            
            // Добавляем активный класс к выбранному элементу
            this.classList.add('active');
            
            // Получаем жанр из data-атрибута
            const genre = this.getAttribute('data-genre');
            
            // Удаляем все классы показа
            moviesContainer.className = 'movies-container';
            
            // Добавляем нужный класс в зависимости от выбранного жанра
            if (genre === 'all') {
                moviesContainer.classList.add('show-all');
            } else {
                moviesContainer.classList.add(`show-${genre}`);
            }
        });
    });
    
    // Активируем "все" по умолчанию
    const defaultGenre = document.querySelector('.genre-item[data-genre="all"]');
    if (defaultGenre) {
        defaultGenre.click();
    } else if (genreItems.length > 0) {
        genreItems[0].click();
    }
}
document.addEventListener('DOMContentLoaded', function() {
    // Функция для добавления/удаления из избранного
    function toggleFavorite(btn) {
        const id = btn.getAttribute('data-id');
        const title = btn.getAttribute('data-title');
        const year = btn.getAttribute('data-year');
        const genre = btn.getAttribute('data-genre');
        const img = btn.getAttribute('data-img');
        
        let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
        
        const existingIndex = favorites.findIndex(item => item.id === id);
        
        if (existingIndex >= 0) {
            favorites.splice(existingIndex, 1);
            btn.classList.remove('active');
        } else {
            favorites.push({ id, title, year, genre, img });
            btn.classList.add('active');
        }
        
        localStorage.setItem('favorites', JSON.stringify(favorites));
        
        // Обновляем отображение если находимся на странице профиля
        if (document.querySelector('.profile-section')) {
            displayFavorites();
        }
    }
    
    // Обработчики для кнопок избранного
    document.querySelectorAll('.favorite-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            toggleFavorite(this);
        });
        
        // Проверяем, есть ли фильм в избранном при загрузке
        const id = btn.getAttribute('data-id');
        let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
        if (favorites.some(item => item.id === id)) {
            btn.classList.add('active');
        }
    });
    
    // Функция для отображения избранного на странице профиля
    function displayFavorites() {
        const favoritesContainer = document.querySelector('.favorites-container');
        const noFavoritesMessage = document.querySelector('.no-favorites');
        
        let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
        
        // Очищаем контейнер
        favoritesContainer.innerHTML = '';
        
        // Всегда показываем контейнер (для правильного позиционирования сообщения)
        favoritesContainer.style.display = 'flex';
        
        // Управление видимостью сообщения
        if (favorites.length > 0) {
            noFavoritesMessage.style.display = 'none';
        } else {
            noFavoritesMessage.style.display = 'block';
            return; // Прекращаем выполнение если нет избранного
        }
        
        // Создаем карточки для каждого избранного фильма
        favorites.forEach(movie => {
            const favoriteCard = document.createElement('div');
            favoriteCard.className = 'favorite-card';
            favoriteCard.dataset.id = movie.id;
            favoriteCard.innerHTML = `
                <div class="favorite-image-container">
                    <div class="favorite-heart" data-id="${movie.id}">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#991B5D" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <img src="${movie.img}" alt="${movie.title}" class="favorite-image">
                </div>
                <div class="favorite-info">
                    <h3>${movie.title}</h3>
                    <p>${movie.year}, ${movie.genre}</p>
                </div>
                <button class="favorite-watch-btn">Смотреть</button>
            `;
            favoritesContainer.appendChild(favoriteCard);
            
            // Обработчик для удаления с анимацией
            const heartBtn = favoriteCard.querySelector('.favorite-heart');
            heartBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                
                // Анимация удаления
                favoriteCard.style.opacity = '0';
                favoriteCard.style.transform = 'scale(0.9)';
                favoriteCard.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    // Удаляем из хранилища
                    let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
                    favorites = favorites.filter(item => item.id !== movie.id);
                    localStorage.setItem('favorites', JSON.stringify(favorites));
                    
                    // Удаляем карточку
                    favoriteCard.remove();
                    
                    // Проверяем, остались ли карточки
                    if (document.querySelectorAll('.favorite-card').length === 0) {
                        document.querySelector('.no-favorites').style.display = 'block';
                    }
                }, 300);
            });
        });
    }
    
    // Инициализация на странице профиля
    if (document.querySelector('.profile-section')) {
        // Инициализируем контейнер
        const favoritesContainer = document.querySelector('.favorites-container');
        favoritesContainer.style.display = 'flex';
        
        // Принудительно скрываем сообщение перед проверкой
        document.querySelector('.no-favorites').style.display = 'none';
        
        // Показываем избранное
        displayFavorites();
        
        // Добавляем обработчик для кнопки "Смотреть"
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('favorite-watch-btn')) {
                // Логика для кнопки "Смотреть"
                console.log('Кнопка "Смотреть" нажата');
            }
        });
    }
});