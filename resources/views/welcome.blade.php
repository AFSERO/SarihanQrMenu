<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Sarihan Restaurant - Geleneksel İşkembe ve Çorba Durağı. Otantik Türk lezzetleri.">
    <title>SARIHAN RESTORAN - Geleneksel İşkembe & Çorba Durağı</title>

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
    <nav class="nav" id="navbar">
        <div class="nav__container">
            <a href="{{ route('welcome') }}" class="nav__logo">SARIHAN</a>
            <div class="nav__links">
                <a href="#about" class="nav__link">Hakkımızda</a>
                <a href="#menu" class="nav__link">Menü</a>
                <a href="#contact" class="nav__link">İletişim</a>
                <a href="{{ route('menu.categories') }}" class="nav__cta">
                    <i class="fas fa-utensils"></i> Menüyü Gör
                </a>
            </div>
            <div class="nav__toggle" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- ========================================
         HERO SECTION
         ======================================== -->
    <section class="hero">
        <div class="hero__content">
            <span class="hero__badge">
                <i class="fas fa-star"></i> 1989'dan Beri Hizmetinizdeyiz
            </span>
            <h1 class="hero__title">SARIHAN RESTORAN</h1>
            <p class="hero__subtitle">
                Geleneksel İşkembe & Çorba Durağı<br>
                <span style="opacity: 0.7;">Traditional Tripe Soup House</span>
            </p>
            <div class="hero__buttons">
                <a href="{{ route('menu.categories') }}" class="btn btn-primary">
                    <i class="fas fa-utensils"></i> Dijital Menü
                </a>
                <a href="#contact" class="btn btn-secondary">
                    <i class="fas fa-map-marker-alt"></i> Bizi Bulun
                </a>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="hero__scroll">
            <div class="hero__scroll-icon">
                <div class="hero__scroll-dot"></div>
            </div>
        </div>
    </section>

    <!-- ========================================
         STATS SECTION
         ======================================== -->
    <section class="stats">
        <div class="stats__grid">
            <div class="stats__card animate-fade-in-up delay-1">
                <div class="stats__number" data-count="35">35+</div>
                <div class="stats__label">Yıllık Gelenek</div>
            </div>
            <div class="stats__card animate-fade-in-up delay-2">
                <div class="stats__number" data-count="5000">5000+</div>
                <div class="stats__label">Günlük Müşteri</div>
            </div>
            <div class="stats__card animate-fade-in-up delay-3">
                <div class="stats__number">100%</div>
                <div class="stats__label">Otantik Tarifler</div>
            </div>
            <div class="stats__card animate-fade-in-up delay-4">
                <div class="stats__number">Günlük</div>
                <div class="stats__label">Taze Malzemeler</div>
            </div>
        </div>
    </section>

    <!-- ========================================
         ABOUT SECTION
         ======================================== -->
    <section class="section" id="about">
        <div class="section__container">
            <div class="section__header">
                <span class="section__badge">Hakkımızda</span>
                <h2 class="section__title">Sarihan Kimdir?</h2>
                <p class="section__subtitle">
                    Nesiller boyu aktarılan geleneksel tariflerimizle,
                    İstanbul'un en özgün lezzetlerini sunuyoruz.
                </p>
            </div>

            <div class="bento-grid">
                <!-- Featured Card -->
                <div class="bento-card bento-card--featured">
                    <div class="bento-card__icon animate-float">
                        <i class="fas fa-bowl-food"></i>
                    </div>
                    <h3 class="bento-card__title">35 Yıllık Gelenek</h3>
                    <p class="bento-card__text">
                        1989 yılından bu yana İstanbul'un en lezzetli işkembe çorbasını
                        sunmaktan gurur duyuyoruz. Her sabah taze malzemelerle hazırlanan
                        çorbalarımız, anneanne mutfağının sıcaklığını taşır.
                    </p>
                </div>

                <!-- Small Cards -->
                <div class="bento-card">
                    <div class="bento-card__icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 class="bento-card__title">Taze Malzemeler</h3>
                    <p class="bento-card__text">
                        Günlük taze ve yerli üretim malzemeler kullanıyoruz.
                    </p>
                </div>

                <div class="bento-card">
                    <div class="bento-card__icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="bento-card__title">Aile Sıcaklığı</h3>
                    <p class="bento-card__text">
                        Misafirperverlik anlayışımızla sizleri ağırlıyoruz.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         MENU PREVIEW SECTION
         ======================================== -->
    <section class="section section--tan" id="menu" style="background: var(--color-tan-primary);">
        <div class="section__container">
            <div class="section__header">
                <span class="section__badge"
                    style="background: var(--glass-bg-light); backdrop-filter: blur(10px); color: white;">Lezzetler</span>
                <h2 class="section__title section__title--light">Menümüzü Keşfedin</h2>
                <p class="section__subtitle" style="color: rgba(255,255,255,0.8);">
                    Geleneksel tariflerimizle hazırlanan özel lezzetlerimiz
                </p>
            </div>

            <div class="category-grid">
                <a href="{{ route('menu.categories') }}" class="category-card">
                    <img src="/images/default.jpg" alt="Çorbalar" class="category-card__image">
                    <div class="category-card__content">
                        <h3 class="category-card__title">Çorbalar</h3>
                        <p class="category-card__description">Günlük taze hazırlanan geleneksel çorbalarımız</p>
                    </div>
                    <div class="category-card__arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('menu.categories') }}" class="category-card">
                    <img src="/images/default.jpg" alt="Ana Yemekler" class="category-card__image">
                    <div class="category-card__content">
                        <h3 class="category-card__title">Ana Yemekler</h3>
                        <p class="category-card__description">Lezzetli ana yemeklerimiz</p>
                    </div>
                    <div class="category-card__arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('menu.categories') }}" class="category-card">
                    <img src="/images/default.jpg" alt="Tatlılar" class="category-card__image">
                    <div class="category-card__content">
                        <h3 class="category-card__title">Tatlılar</h3>
                        <p class="category-card__description">Ev yapımı geleneksel tatlılarımız</p>
                    </div>
                    <div class="category-card__arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('menu.categories') }}" class="btn btn-primary">
                    Tüm Menüyü Görüntüle <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================
         CONTACT SECTION
         ======================================== -->
    <section class="section" id="contact">
        <div class="section__container">
            <div class="section__header">
                <span class="section__badge">İletişim</span>
                <h2 class="section__title">Bizi Ziyaret Edin</h2>
                <p class="section__subtitle">
                    Sizi ağırlamak için sabırsızlanıyoruz
                </p>
            </div>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-8);">
                <!-- Contact Info Card -->
                <div class="glass-card" style="background: var(--color-white);">
                    <h3
                        style="font-size: var(--font-size-xl); font-weight: 700; margin-bottom: var(--space-6); color: var(--color-dark-brown);">
                        <i class="fas fa-map-marker-alt" style="color: var(--color-golden);"></i> Adres & İletişim
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: var(--space-4);">
                        <div style="display: flex; align-items: flex-start; gap: var(--space-3);">
                            <i class="fas fa-location-dot" style="color: var(--color-golden); margin-top: 4px;"></i>
                            <div>
                                <strong>Adres</strong><br>
                                <span style="color: var(--color-dark-gray-brown);">Örnek Mahallesi, Örnek Sokak
                                    No:123<br>İstanbul, Türkiye</span>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: var(--space-3);">
                            <i class="fas fa-phone" style="color: var(--color-golden);"></i>
                            <div>
                                <strong>Telefon</strong><br>
                                <a href="tel:+905551234567" style="color: var(--color-golden);">+90 555 123 45 67</a>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: var(--space-3);">
                            <i class="fas fa-envelope" style="color: var(--color-golden);"></i>
                            <div>
                                <strong>E-posta</strong><br>
                                <a href="mailto:info@sarihan.com"
                                    style="color: var(--color-golden);">info@sarihan.com</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hours Card -->
                <div class="glass-card" style="background: var(--color-white);">
                    <h3
                        style="font-size: var(--font-size-xl); font-weight: 700; margin-bottom: var(--space-6); color: var(--color-dark-brown);">
                        <i class="fas fa-clock" style="color: var(--color-golden);"></i> Çalışma Saatleri
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: var(--space-3);">
                        <div
                            style="display: flex; justify-content: space-between; padding: var(--space-3) 0; border-bottom: 1px solid var(--color-subtle-gray);">
                            <span style="font-weight: 600;">Pazartesi - Cuma</span>
                            <span style="color: var(--color-golden); font-weight: 600;">07:00 - 22:00</span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; padding: var(--space-3) 0; border-bottom: 1px solid var(--color-subtle-gray);">
                            <span style="font-weight: 600;">Cumartesi</span>
                            <span style="color: var(--color-golden); font-weight: 600;">08:00 - 23:00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: var(--space-3) 0;">
                            <span style="font-weight: 600;">Pazar</span>
                            <span style="color: var(--color-golden); font-weight: 600;">09:00 - 21:00</span>
                        </div>
                    </div>
                    <div
                        style="margin-top: var(--space-4); padding: var(--space-3); background: rgba(212, 165, 116, 0.1); border-radius: var(--radius-md); font-size: var(--font-size-sm);">
                        <i class="fas fa-info-circle" style="color: var(--color-golden);"></i>
                        Resmi tatillerde saatler değişebilir.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         FOOTER
         ======================================== -->
    <footer class="footer">
        <div class="footer__grid">
            <!-- Brand -->
            <div>
                <div class="footer__brand">SARIHAN</div>
                <p class="footer__tagline">Çorbaya Sanat Kattık! • Est. 1989</p>
                <div class="footer__social">
                    <a href="#" class="footer__social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer__column-title">Sayfalar</h4>
                <a href="{{ route('welcome') }}" class="footer__link">Anasayfa</a>
                <a href="{{ route('menu.categories') }}" class="footer__link">Menü</a>
                <a href="#about" class="footer__link">Hakkımızda</a>
                <a href="#contact" class="footer__link">İletişim</a>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="footer__column-title">İletişim</h4>
                <a href="tel:+905551234567" class="footer__link">
                    <i class="fas fa-phone"></i> +90 555 123 45 67
                </a>
                <a href="mailto:info@sarihan.com" class="footer__link">
                    <i class="fas fa-envelope"></i> info@sarihan.com
                </a>
                <span class="footer__link">
                    <i class="fas fa-location-dot"></i> İstanbul, Türkiye
                </span>
            </div>

            <!-- Hours -->
            <div>
                <h4 class="footer__column-title">Çalışma Saatleri</h4>
                <span class="footer__link">Pzt - Cum: 07:00 - 22:00</span>
                <span class="footer__link">Cumartesi: 08:00 - 23:00</span>
                <span class="footer__link">Pazar: 09:00 - 21:00</span>
            </div>
        </div>

        <div class="footer__copyright">
            © {{ date('Y') }} Sarihan Restoran. Tüm hakları saklıdır.
            <span style="opacity: 0.5;">•</span>
            Aşkla pişiriyoruz <i class="fas fa-heart" style="color: var(--color-golden);"></i>
        </div>
    </footer>

    <!-- ========================================
         SCRIPTS
         ======================================== -->
    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('nav--scrolled');
            } else {
                navbar.classList.remove('nav--scrolled');
            }
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            // Simple toggle for mobile - can be expanded
            const links = document.querySelector('.nav__links');
            links.style.display = links.style.display === 'flex' ? 'none' : 'flex';
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements with animation classes
        document.querySelectorAll('.bento-card, .category-card, .glass-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(el);
        });
    </script>
</body>

</html>