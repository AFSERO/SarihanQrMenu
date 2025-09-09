<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SARIHAN İŞKEMBE - Menü Kategorileri</title>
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
            <h1>SARIHAN İŞKEMBE</h1>
            <h2>Menü Kategorileri</h2>
            <p>Çorbaya sanat kattık!</p>
        </header>
        
        <div class="restaurant-info">
            <h3>Restoran Bilgileri</h3>
            <div class="info-grid">
                <div class="info-item">
                    <h4><i class="fas fa-calendar-alt"></i> Fiyat Güncelleme</h4>
                    <p>{{ date('d.m.Y') }} tarihinde güncellenmiştir</p>
                </div>
                
                <div class="info-item">
                    <h4><i class="fas fa-leaf"></i> Üretim</h4>
                    <p>Tüm ürünlerimiz yerli üretimdir</p>
                </div>
                <div class="info-item">
                    <h4><i class="fas fa-tax"></i> KDV</h4>
                    <p>Fiyatlarımıza KDV dahildir</p>
                </div>
            </div>
        </div>
        
        <!-- Social Media & Map Links -->
        <div class="social-links">
            <a href="{{ config('app.social_facebook', '#') }}" target="_blank">
                <i class="fab fa-facebook"></i> Facebook
            </a>
            <a href="{{ config('app.social_instagram', '#') }}" target="_blank">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="{{ config('app.social_twitter', '#') }}" target="_blank">
                <i class="fab fa-twitter"></i> Twitter
            </a>
            <a href="{{ config('app.map_link', '#') }}" target="_blank">
                <i class="fas fa-map-marker-alt"></i> Harita
            </a>
        </div>
        
        <div class="search-container">
            <input type="text" id="searchInput" class="search-input" placeholder="Kategori ara..." autocomplete="off">
        </div>
        
        
        
        <div class="categories-list" id="categoriesList">
            @foreach($categories as $category)
                <a href="{{ route('menu.category.items', $category) }}" class="category-card" 
                   data-name="{{ strtolower($category->name) }}"
                   data-description="{{ strtolower($category->description ?? '') }}"
                   data-popular="{{ $category->items_count ?? 0 }}">
                    <div class="category-image-container">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}">
                        <div class="category-overlay">
                            <h3>{{ $category->name }}</h3>
                            @if($category->description)
                                <p>{{ $category->description }}</p>
                            @endif
                            
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        
        <div id="noResults" class="no-results" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>Aradığınız kategori bulunamadı</h3>
            <p>Farklı anahtar kelimeler deneyin veya filtreleri değiştirin.</p>
        </div>
    </div>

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
            const categoriesList = document.getElementById('categoriesList');
            const noResults = document.getElementById('noResults');
            const categoryCards = document.querySelectorAll('.category-card');
            
            
            // Search functionality
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                filterAndDisplay(searchTerm, currentFilter);
            });
            
            function filterAndDisplay(searchTerm) {
                let visibleCount = 0;
                
                categoryCards.forEach(card => {
                    const categoryName = card.dataset.name;
                    const categoryDescription = card.dataset.description;
                    
                    let shouldShow = true;
                    
                    // Search filter
                    if (searchTerm && !categoryName.includes(searchTerm) && !categoryDescription.includes(searchTerm)) {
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
                    categoriesList.style.display = 'none';
                    noResults.style.display = 'block';
                } else {
                    categoriesList.style.display = 'grid';
                    noResults.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>

