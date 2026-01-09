<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $category->name }} - Sarihan Restoran Menü">
    <title>{{ $category->name }} - SARIHAN RESTORAN</title>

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
        <h1 class="page-header__title">{{ $category->name }}</h1>
        @if($category->description)
            <p class="page-header__subtitle">{{ $category->description }}</p>
        @endif
    </header>

    <!-- ========================================
         MAIN CONTENT
         ======================================== -->
    <main class="section">
        <div class="section__container">
            <!-- Back Link -->
            <a href="{{ route('menu.categories') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Kategorilere Dön
            </a>

            <!-- Search -->
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Menü öğesi ara..."
                    autocomplete="off">
            </div>

            <!-- Menu Items Grid -->
            <div class="menu-grid" id="menuItemsList">
                @foreach($category->items as $item)
                    <div class="menu-card" data-name="{{ strtolower($item->name) }}"
                        data-description="{{ strtolower($item->description ?? '') }}" data-id="{{ $item->id }}">
                        <div class="menu-card__image-wrapper">
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="menu-card__image">
                            <div class="menu-card__price">{{ number_format($item->price, 2) }} ₺</div>
                        </div>
                        <div class="menu-card__content">
                            <h3 class="menu-card__title">{{ $item->name }}</h3>
                            @if($item->description)
                                <p class="menu-card__description">{{ $item->description }}</p>
                            @endif
                            <div class="menu-card__actions">
                                <button class="menu-card__action" onclick="toggleFavorite({{ $item->id }}, this)"
                                    data-item-id="{{ $item->id }}">
                                    <i class="fas fa-heart"></i> Favori
                                </button>
                                <button class="menu-card__action"
                                    onclick="shareItem('{{ $item->name }}', {{ $item->price }})">
                                    <i class="fas fa-share-alt"></i> Paylaş
                                </button>
                                <button class="menu-card__action" onclick="showItemDetails({{ $item->id }})">
                                    <i class="fas fa-info-circle"></i> Detay
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- No Results -->
            <div id="noResults" class="no-results" style="display: none;">
                <div class="no-results__icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="no-results__title">Aradığınız menü öğesi bulunamadı</h3>
                <p class="no-results__text">Farklı anahtar kelimeler deneyin.</p>
            </div>
        </div>
    </main>

    <!-- ========================================
         ITEM DETAILS MODAL
         ======================================== -->
    <div id="itemDetailsModal" class="modal">
        <div class="modal__backdrop" onclick="closeModal()"></div>
        <div class="modal__content">
            <button class="modal__close" onclick="closeModal()">&times;</button>
            <div id="itemDetailsContent"></div>
        </div>
    </div>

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
            const menuItemsList = document.getElementById('menuItemsList');
            const noResults = document.getElementById('noResults');
            const menuCards = document.querySelectorAll('.menu-card');

            // Load favorites
            loadFavorites();

            // Staggered animation on load
            menuCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 + (index * 80));
            });

            // Search functionality
            searchInput.addEventListener('input', function () {
                const searchTerm = this.value.toLowerCase().trim();
                let visibleCount = 0;

                menuCards.forEach(card => {
                    const name = card.dataset.name;
                    const description = card.dataset.description;
                    const shouldShow = !searchTerm || name.includes(searchTerm) || description.includes(searchTerm);

                    if (shouldShow) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 50);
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

                menuItemsList.style.display = visibleCount === 0 ? 'none' : 'grid';
                noResults.style.display = visibleCount === 0 ? 'block' : 'none';
            });
        });

        // Favorites
        function loadFavorites() {
            const favorites = JSON.parse(localStorage.getItem('menuFavorites') || '[]');
            favorites.forEach(itemId => {
                const btn = document.querySelector(`[data-item-id="${itemId}"]`);
                if (btn) {
                    btn.classList.add('menu-card__action--active');
                }
            });
        }

        function toggleFavorite(itemId, btn) {
            const favorites = JSON.parse(localStorage.getItem('menuFavorites') || '[]');
            const index = favorites.indexOf(itemId);

            if (index > -1) {
                favorites.splice(index, 1);
                btn.classList.remove('menu-card__action--active');
            } else {
                favorites.push(itemId);
                btn.classList.add('menu-card__action--active');

                // Quick pulse animation
                btn.style.transform = 'scale(1.2)';
                setTimeout(() => btn.style.transform = 'scale(1)', 200);
            }

            localStorage.setItem('menuFavorites', JSON.stringify(favorites));
        }

        // Share
        function shareItem(itemName, price) {
            const text = `${itemName} - ${price.toFixed(2)} ₺ @ Sarihan Restoran`;

            if (navigator.share) {
                navigator.share({ title: itemName, text: text, url: window.location.href });
            } else {
                navigator.clipboard.writeText(text).then(() => {
                    showToast('Bilgi kopyalandı!');
                });
            }
        }

        // Toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%) translateY(100px);
                background: var(--color-dark-brown);
                color: white;
                padding: 16px 32px;
                border-radius: 50px;
                font-weight: 500;
                z-index: 3000;
                box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                transition: transform 0.3s ease;
            `;
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => toast.style.transform = 'translateX(-50%) translateY(0)', 10);
            setTimeout(() => {
                toast.style.transform = 'translateX(-50%) translateY(100px)';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }

        // Modal
        function showItemDetails(itemId) {
            const card = document.querySelector(`[data-id="${itemId}"]`);
            const name = card.querySelector('.menu-card__title').textContent;
            const description = card.querySelector('.menu-card__description')?.textContent || '';
            const price = card.querySelector('.menu-card__price').textContent;
            const image = card.querySelector('.menu-card__image').src;

            const content = document.getElementById('itemDetailsContent');
            content.innerHTML = `
                <div style="text-align: center;">
                    <img src="${image}" alt="${name}" style="width: 100%; max-width: 300px; height: 200px; object-fit: cover; border-radius: var(--radius-xl); margin-bottom: var(--space-6);">
                    <h2 style="font-size: var(--font-size-2xl); font-weight: 700; color: var(--color-dark-brown); margin-bottom: var(--space-3);">${name}</h2>
                    <p style="color: var(--color-dark-gray-brown); margin-bottom: var(--space-4);">${description}</p>
                    <div style="font-size: var(--font-size-3xl); font-weight: 800; background: var(--gradient-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: var(--space-6);">${price}</div>
                    
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--space-3); margin: var(--space-6) 0;">
                        <div style="background: var(--color-tan-primary); padding: var(--space-4); border-radius: var(--radius-lg); text-align: center;">
                            <div style="font-size: var(--font-size-xl); font-weight: 700; color: white;">~250</div>
                            <div style="font-size: var(--font-size-xs); color: rgba(255,255,255,0.8);">Kalori/100g</div>
                        </div>
                        <div style="background: var(--color-tan-primary); padding: var(--space-4); border-radius: var(--radius-lg); text-align: center;">
                            <div style="font-size: var(--font-size-xl); font-weight: 700; color: white;">12g</div>
                            <div style="font-size: var(--font-size-xs); color: rgba(255,255,255,0.8);">Protein</div>
                        </div>
                        <div style="background: var(--color-tan-primary); padding: var(--space-4); border-radius: var(--radius-lg); text-align: center;">
                            <div style="font-size: var(--font-size-xl); font-weight: 700; color: white;">8g</div>
                            <div style="font-size: var(--font-size-xs); color: rgba(255,255,255,0.8);">Yağ</div>
                        </div>
                        <div style="background: var(--color-tan-primary); padding: var(--space-4); border-radius: var(--radius-lg); text-align: center;">
                            <div style="font-size: var(--font-size-xl); font-weight: 700; color: white;">25g</div>
                            <div style="font-size: var(--font-size-xs); color: rgba(255,255,255,0.8);">Karb.</div>
                        </div>
                    </div>
                    
                    <div style="background: rgba(212, 165, 116, 0.15); border-left: 4px solid var(--color-golden); padding: var(--space-4); border-radius: var(--radius-md); text-align: left; font-size: var(--font-size-sm);">
                        <i class="fas fa-exclamation-triangle" style="color: var(--color-golden);"></i>
                        <strong>Alerjen Bilgisi:</strong> Çapraz bulaşma nedeniyle eser miktarda gluten, fındık, susam ve ceviz içerebilir.
                    </div>
                </div>
            `;

            document.getElementById('itemDetailsModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('itemDetailsModal').classList.remove('active');
        }

        // Close on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeModal();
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