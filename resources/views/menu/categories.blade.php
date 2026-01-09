<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sarihan Restoran Menü Kategorileri - Geleneksel Türk lezzetleri">
    <title>Menü Kategorileri - SARIHAN RESTORAN</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/sarihan.css') }}">
</head>

<body>
    <!-- ========================================
         FLOATING NAVIGATION
         ======================================== -->
    <nav class="nav nav--scrolled" id="navbar">
        <div class="nav__container">
            <a href="{{ route('welcome') }}" class="nav__logo">SARIHAN</a>
            <div class="nav__links">
                <a href="{{ route('welcome') }}" class="nav__link">Anasayfa</a>
                <a href="{{ route('menu.categories') }}" class="nav__link">Menü</a>
                <a href="{{ route('welcome') }}#contact" class="nav__link">İletişim</a>
            </div>
            <div class="nav__toggle" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- ========================================
         PAGE HEADER
         ======================================== -->
    <header class="page-header">
        <h1 class="page-header__title">Menü Kategorileri</h1>
        <p class="page-header__subtitle">Lezzetli yemeklerimizi keşfedin</p>
    </header>

    <!-- ========================================
         MAIN CONTENT
         ======================================== -->
    <main class="section">
        <div class="section__container">
            <!-- Info Bar -->
            <div class="info-bar">
                <div class="info-bar__grid">
                    <div class="info-bar__item">
                        <i class="fas fa-calendar-check info-bar__icon"></i>
                        <span><strong>Fiyat Güncelleme:</strong> {{ date('d.m.Y') }}</span>
                    </div>
                    <div class="info-bar__item">
                        <i class="fas fa-leaf info-bar__icon"></i>
                        <span><strong>Üretim:</strong> Tüm ürünler yerli üretimdir</span>
                    </div>
                    <div class="info-bar__item">
                        <i class="fas fa-receipt info-bar__icon"></i>
                        <span><strong>KDV:</strong> Fiyatlarımıza dahildir</span>
                    </div>
                </div>
            </div>

            <!-- Social Buttons -->
            <div class="social-buttons">
                <a href="{{ config('app.social_facebook', '#') }}" target="_blank" class="social-btn">
                    <i class="fab fa-facebook"></i> Facebook
                </a>
                <a href="{{ config('app.social_instagram', '#') }}" target="_blank" class="social-btn">
                    <i class="fab fa-instagram"></i> Instagram
                </a>
                <a href="{{ config('app.map_link', '#') }}" target="_blank" class="social-btn">
                    <i class="fas fa-map-marker-alt"></i> Harita
                </a>
            </div>

            <!-- Search -->
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Kategori ara..."
                    autocomplete="off">
            </div>

            <!-- Categories Grid -->
            <div class="category-grid" id="categoriesList">
                @foreach($categories as $category)
                    <a href="{{ route('menu.category.items', $category) }}" class="category-card"
                        data-name="{{ strtolower($category->name) }}"
                        data-description="{{ strtolower($category->description ?? '') }}">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="category-card__image">
                        <div class="category-card__content">
                            <h3 class="category-card__title">{{ $category->name }}</h3>
                            @if($category->description)
                                <p class="category-card__description">{{ $category->description }}</p>
                            @endif
                        </div>
                        <div class="category-card__arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- No Results -->
            <div id="noResults" class="no-results" style="display: none;">
                <div class="no-results__icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="no-results__title">Aradığınız kategori bulunamadı</h3>
                <p class="no-results__text">Farklı anahtar kelimeler deneyin.</p>
            </div>
        </div>
    </main>

    <!-- ========================================
         FOOTER
         ======================================== -->
    <footer class="footer">
        <div class="footer__grid">
            <div>
                <div class="footer__brand">SARIHAN</div>
                <p class="footer__tagline">Çorbaya Sanat Kattık!</p>
                <div class="footer__social">
                    <a href="#" class="footer__social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="footer__social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="footer__social-link"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div>
                <h4 class="footer__column-title">Sayfalar</h4>
                <a href="{{ route('welcome') }}" class="footer__link">Anasayfa</a>
                <a href="{{ route('menu.categories') }}" class="footer__link">Menü</a>
            </div>
            <div>
                <h4 class="footer__column-title">İletişim</h4>
                <span class="footer__link"><i class="fas fa-phone"></i> +90 555 123 45 67</span>
                <span class="footer__link"><i class="fas fa-envelope"></i> info@sarihan.com</span>
            </div>
            <div>
                <h4 class="footer__column-title">Saatler</h4>
                <span class="footer__link">Pzt-Cum: 07:00-22:00</span>
                <span class="footer__link">Cmt: 08:00-23:00</span>
            </div>
        </div>
        <div class="footer__copyright">
            © {{ date('Y') }} Sarihan Restoran. Tüm hakları saklıdır.
        </div>
    </footer>

    <!-- ========================================
         SCRIPTS
         ======================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const categoriesList = document.getElementById('categoriesList');
            const noResults = document.getElementById('noResults');
            const categoryCards = document.querySelectorAll('.category-card');

            // Staggered animation on load
            categoryCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });

            // Search functionality
            searchInput.addEventListener('input', function () {
                const searchTerm = this.value.toLowerCase().trim();
                let visibleCount = 0;

                categoryCards.forEach(card => {
                    const name = card.dataset.name;
                    const description = card.dataset.description;
                    const shouldShow = !searchTerm || name.includes(searchTerm) || description.includes(searchTerm);

                    if (shouldShow) {
                        card.style.display = 'block';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                        visibleCount++;
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            if (!card.dataset.name.includes(searchInput.value.toLowerCase())) {
                                card.style.display = 'none';
                            }
                        }, 300);
                    }
                });

                categoriesList.style.display = visibleCount === 0 ? 'none' : 'grid';
                noResults.style.display = visibleCount === 0 ? 'block' : 'none';
            });
        });

        // Mobile menu
        function toggleMobileMenu() {
            const links = document.querySelector('.nav__links');
            if (links.style.display === 'flex') {
                links.style.display = 'none';
            } else {
                links.style.cssText = 'display: flex; position: absolute; top: 100%; left: 0; right: 0; flex-direction: column; background: rgba(26,20,16,0.95); padding: 20px; backdrop-filter: blur(20px);';
            }
        }
    </script>
</body>

</html>