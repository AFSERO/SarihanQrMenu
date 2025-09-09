<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $category->name }} - SARIHAN İŞKEMBE</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Theme Toggle Button -->
    <div class="theme-toggle" onclick="toggleTheme()">
        <i class="fas fa-moon" id="themeIcon"></i>
    </div>

    <div class="container">
        <header>
            <h1>{{ $category->name }}</h1>
            <h2>SARIHAN İŞKEMBE</h2>
            @if($category->description)
                <p>{{ $category->description }}</p>
            @endif
        </header>

        <a href="{{ route('menu.categories') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kategorilere Dön
        </a>

        <div class="search-container">
            <input type="text" id="searchInput" class="search-input" placeholder="Menü öğesi ara..." autocomplete="off">
        </div>

        

        <div class="menu-items-list" id="menuItemsList">
            @foreach($category->items as $item)
                <div class="menu-item-card" 
                     data-name="{{ strtolower($item->name) }}" 
                     data-description="{{ strtolower($item->description ?? '') }}"
                     data-price="{{ $item->price }}"
                     data-id="{{ $item->id }}">
                    <div class="menu-item-image-container">
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="menu-item-image">
                        <div class="menu-item-price-overlay">{{ number_format($item->price, 2) }} ₺</div>
                        <div class="menu-item-overlay">
                            <h2>{{ $item->name }}</h2>
                        </div>
                    </div>
                    <div class="menu-item-content">
                        @if($item->description)
                            <div class="menu-item-description">{{ $item->description }}</div>
                        @endif
                        
                        <div class="menu-item-actions">
                            <button class="action-btn" onclick="toggleFavorite({{ $item->id }}, '{{ $item->name }}')" 
                                    data-item-id="{{ $item->id }}">
                                <i class="fas fa-heart"></i> Favori
                            </button>
                            <button class="action-btn" onclick="shareItem('{{ $item->name }}', {{ $item->price }})">
                                <i class="fas fa-share-alt"></i> Paylaş
                            </button>
                            <button class="action-btn" onclick="showItemDetails({{ $item->id }})">
                                <i class="fas fa-info-circle"></i> Detay
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div id="noResults" class="no-results" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>Aradığınız menü öğesi bulunamadı</h3>
            <p>Farklı anahtar kelimeler deneyin veya filtreleri değiştirin.</p>
        </div>
        
        <!-- Item Details Modal -->
        <div id="itemDetailsModal" class="modal" style="display: none;">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div id="itemDetailsContent">
                    <!-- Item details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <style>
        .price-filter {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .price-range {
            display: flex;
            justify-content: center;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .price-input {
            padding: 10px 15px;
            border: 2px solid var(--border-color);
            border-radius: 20px;
            width: 120px;
            text-align: center;
            font-size: 14px;
            background: var(--bg-secondary);
            color: var(--text-primary);
        }
        
        .modal {
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: var(--bg-secondary);
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            position: relative;
            border: 1px solid var(--border-color);
        }
        
        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: var(--text-secondary);
        }
        
        .close:hover {
            color: var(--text-primary);
        }
        
        .item-details-content {
            text-align: center;
        }
        
        .item-details-content img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .nutrition-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .nutrition-item {
            background: var(--bg-primary);
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid var(--border-color);
        }
        
        .nutrition-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--accent-color);
            margin-bottom: 5px;
        }
        
        .nutrition-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
    </style>

    <script>
        // Theme Management
        let currentTheme = localStorage.getItem('theme') || 'light';
        
        function toggleTheme() {
            currentTheme = currentTheme === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', currentTheme);
            localStorage.setItem('theme', currentTheme);
            updateThemeIcon();
        }
        
        function updateThemeIcon() {
            const icon = document.getElementById('themeIcon');
            if (currentTheme === 'dark') {
                icon.className = 'fas fa-sun';
            } else {
                icon.className = 'fas fa-moon';
            }
        }
        
        // Initialize theme
        document.addEventListener('DOMContentLoaded', function() {
            document.documentElement.setAttribute('data-theme', currentTheme);
            updateThemeIcon();
            
            const searchInput = document.getElementById('searchInput');
            const menuItemsList = document.getElementById('menuItemsList');
            const noResults = document.getElementById('noResults');
            const menuItemCards = document.querySelectorAll('.menu-item-card');
            
            
            // Load favorites from localStorage
            loadFavorites();
            
            // Search functionality
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                filterAndDisplay(searchTerm);
            });
            
            function filterAndDisplay(searchTerm) {
                let visibleCount = 0;
                
                menuItemCards.forEach(card => {
                    const itemName = card.dataset.name;
                    const itemDescription = card.dataset.description;
                    
                    let shouldShow = true;
                    
                    // Search filter
                    if (searchTerm && !itemName.includes(searchTerm) && !itemDescription.includes(searchTerm)) {
                        shouldShow = false;
                    }
                    
                    if (shouldShow) {
                        card.style.display = 'block';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });
                
                // Show/hide no results
                if (visibleCount === 0) {
                    menuItemsList.style.display = 'none';
                    noResults.style.display = 'block';
                } else {
                    menuItemsList.style.display = 'grid';
                    noResults.style.display = 'none';
                }
            }
            
            
            
            // Favorites functionality
            window.toggleFavorite = function(itemId, itemName) {
                const favorites = JSON.parse(localStorage.getItem('menuFavorites') || '[]');
                const favoriteBtn = document.querySelector(`[data-item-id="${itemId}"]`);
                
                if (favorites.includes(itemId)) {
                    // Remove from favorites
                    const index = favorites.indexOf(itemId);
                    favorites.splice(index, 1);
                    favoriteBtn.classList.remove('favorited');
                    favoriteBtn.querySelector('i').style.color = 'var(--accent-color)';
                } else {
                    // Add to favorites
                    favorites.push(itemId);
                    favoriteBtn.classList.add('favorited');
                    favoriteBtn.querySelector('i').style.color = 'var(--price-color)';
                }
                
                localStorage.setItem('menuFavorites', JSON.stringify(favorites));
            };
            
            function loadFavorites() {
                const favorites = JSON.parse(localStorage.getItem('menuFavorites') || '[]');
                favorites.forEach(itemId => {
                    const favoriteBtn = document.querySelector(`[data-item-id="${itemId}"]`);
                    if (favoriteBtn) {
                        favoriteBtn.classList.add('favorited');
                        favoriteBtn.querySelector('i').style.color = 'var(--price-color)';
                    }
                });
            }
            
            // Share functionality
            window.shareItem = function(itemName, price) {
                if (navigator.share) {
                    navigator.share({
                        title: itemName,
                        text: `${itemName} - ${price} ₺`,
                        url: window.location.href
                    });
                } else {
                    // Fallback for browsers that don't support Web Share API
                    const text = `${itemName} - ${price} ₺`;
                    navigator.clipboard.writeText(text).then(() => {
                        alert('Yemek bilgisi kopyalandı!');
                    });
                }
            };
            
            // Item details functionality
            window.showItemDetails = function(itemId) {
                const itemCard = document.querySelector(`[data-item-id="${itemId}"]`);
                const itemName = itemCard.querySelector('.menu-item-overlay h2').textContent;
                const itemDescription = itemCard.querySelector('.menu-item-overlay p')?.textContent || '';
                const itemPrice = itemCard.querySelector('.menu-item-price-overlay').textContent;
                const itemImage = itemCard.querySelector('.menu-item-image').src;
                
                const modal = document.getElementById('itemDetailsModal');
                const content = document.getElementById('itemDetailsContent');
                
                content.innerHTML = `
                    <div class="item-details-content">
                        <img src="${itemImage}" alt="${itemName}">
                        <h2>${itemName}</h2>
                        <p>${itemDescription}</p>
                        <div class="price-display">${itemPrice}</div>
                        
                        <div class="nutrition-info">
                            <div class="nutrition-item">
                                <div class="nutrition-value">~250</div>
                                <div class="nutrition-label">Kalori/100g</div>
                            </div>
                            <div class="nutrition-item">
                                <div class="nutrition-value">12g</div>
                                <div class="nutrition-label">Protein</div>
                            </div>
                            <div class="nutrition-item">
                                <div class="nutrition-value">8g</div>
                                <div class="nutrition-label">Yağ</div>
                            </div>
                            <div class="nutrition-item">
                                <div class="nutrition-value">25g</div>
                                <div class="nutrition-label">Karbonhidrat</div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107; color: #856404;">
                            <strong>Alerjen Bilgisi:</strong> Çapraz bulaşma nedeniyle eser miktarda gluten, fındık, susam ve ceviz içerebilir. Çölyak hastaları için uygun değildir.
                        </div>
                    </div>
                `;
                
                modal.style.display = 'block';
            };
            
            // Modal functionality
            const itemDetailsModal = document.getElementById('itemDetailsModal');
            const closeBtns = document.querySelectorAll('.close');
            
            // Close modals
            closeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    itemDetailsModal.style.display = 'none';
                });
            });
            
            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === itemDetailsModal) {
                    itemDetailsModal.style.display = 'none';
                }
            });
            
            // Track recently viewed items
            menuItemCards.forEach(card => {
                const itemId = card.dataset.id;
                const itemName = card.querySelector('.menu-item-overlay h2').textContent;
                
                // Add to recently viewed
                const recent = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
                const existingIndex = recent.findIndex(item => item.id === itemId);
                
                if (existingIndex > -1) {
                    recent.splice(existingIndex, 1);
                }
                
                recent.unshift({ id: itemId, name: itemName, timestamp: Date.now() });
                
                // Keep only last 10 items
                if (recent.length > 10) {
                    recent.splice(10);
                }
                
                localStorage.setItem('recentlyViewed', JSON.stringify(recent));
            });
        });
    </script>
</body>
</html>
