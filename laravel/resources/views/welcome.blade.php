<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SARIHAN İŞKEMBE - QR Menü</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            margin-bottom: 40px;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .cta-button {
            display: inline-block;
            padding: 15px 30px;
            background: #fff;
            color: #667eea;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .feature {
            text-align: center;
            padding: 30px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .feature h3 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .feature p {
            color: #666;
            line-height: 1.6;
        }
        
        .qr-section {
            text-align: center;
            margin: 40px 0;
            padding: 40px 20px;
            background: #f8f9fa;
            border-radius: 20px;
        }
        
        .qr-code {
            width: 200px;
            height: 200px;
            margin: 20px auto;
            background: #ddd;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: #666;
        }
        
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .special-offers {
            background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%);
            color: white;
            padding: 40px 20px;
            border-radius: 20px;
            margin: 40px 0;
            text-align: center;
        }
        
        .special-offers h2 {
            margin-bottom: 20px;
            font-size: 1.8rem;
        }
        
        .offer-item {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
            backdrop-filter: blur(10px);
        }
        
        .contact-info {
            background: #f8f9fa;
            padding: 40px 20px;
            border-radius: 20px;
            margin: 40px 0;
            text-align: center;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .contact-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        
        .contact-item i {
            font-size: 2rem;
            color: #667eea;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }
        
        .social-link {
            width: 50px;
            height: 50px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .opening-hours {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            margin: 30px 0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .hours-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .day-hours {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .day {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .hours {
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <h1>SARIHAN İŞKEMBE</h1>
            <p>Çorbaya sanat kattık!</p>
            <a href="{{ route('menu.categories') }}" class="cta-button">Menüyü Görüntüle</a>
        </div>
        
        <div class="stats-section">
            <div class="stat-item">
                <div class="stat-number">{{ App\Models\Category::count() }}</div>
                <div class="stat-label">Kategori</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ App\Models\MenuItem::count() }}</div>
                <div class="stat-label">Yemek Çeşidi</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">15+</div>
                <div class="stat-label">Yıllık Deneyim</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">1000+</div>
                <div class="stat-label">Mutlu Müşteri</div>
            </div>
        </div>
        
        <div class="features">
            <div class="feature">
                <h3>🍲 Taze Çorbalar</h3>
                <p>Geleneksel tariflerle hazırlanan, günlük taze çorbalarımızı keşfedin.</p>
            </div>
            <div class="feature">
                <h3>🥘 Ana Yemekler</h3>
                <p>Özenle seçilmiş malzemelerle hazırlanan lezzetli ana yemeklerimiz.</p>
            </div>
            <div class="feature">
                <h3>🍰 Tatlılar</h3>
                <p>Ev yapımı özel tariflerimizle hazırlanan tatlılarımızı deneyin.</p>
            </div>
        </div>
        
        <!-- <div class="special-offers">
            <h2>🎉 Özel Teklifler</h2>
            <div class="offer-item">
                <strong>Öğle Menüsü:</strong> Çorba + Ana Yemek + İçecek sadece 45₺
            </div>
            <div class="offer-item">
                <strong>Öğrenci İndirimi:</strong> %15 indirim (öğrenci kimliği ile)
            </div>
            <div class="offer-item">
                <strong>Hafta Sonu:</strong> Tüm tatlılarda %20 indirim
            </div>
        </div> -->
        
        <!-- <div class="opening-hours">
            <h2 style="text-align: center; margin-bottom: 20px;">🕒 Çalışma Saatleri</h2>
            <div class="hours-grid">
                <div class="day-hours">
                    <div class="day">Pazartesi - Cuma</div>
                    <div class="hours">07:00 - 22:00</div>
                </div>
                <div class="day-hours">
                    <div class="day">Cumartesi</div>
                    <div class="hours">08:00 - 23:00</div>
                </div>
                <div class="day-hours">
                    <div class="day">Pazar</div>
                    <div class="hours">09:00 - 21:00</div>
                </div>
            </div>
        </div> -->
        
        <div class="contact-info">
            <h2>📞 İletişim Bilgileri</h2>
            <div class="contact-grid">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <strong>Telefon</strong><br>
                        +90 555 123 45 67
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <strong>Adres</strong><br>
                        Örnek Mahallesi, Örnek Sokak No:123<br>
                        İstanbul, Türkiye
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <strong>E-posta</strong><br>
                        info@sarihaniskembe.com
                    </div>
                </div>
            </div>
            
            <div class="social-links">
                <a href="#" class="social-link">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>
        
        <div class="qr-section">
            <h2>QR Kod ile Hızlı Erişim</h2>
            <p>Bu QR kodu telefonunuzla tarayarak menümüze anında erişebilirsiniz.</p>
            <div class="qr-code">
                QR Kod<br>
                {{ route('menu.categories') }}
            </div>
            <p style="margin-top: 20px; font-size: 0.9rem; color: #666;">
                <i class="fas fa-info-circle"></i>
                QR kodu tarayarak menümüzü görüntüleyin, favori yemeklerinizi işaretleyin ve arkadaşlarınızla paylaşın!
            </p>
        </div>
        
        <footer style="text-align: center; margin-top: 60px; padding: 20px; color: #666;">
            <p>&copy; 2025 SARIHAN İŞKEMBE. Tüm hakları saklıdır.</p>
            <p style="margin-top: 10px; font-size: 0.9rem;">
                <a href="#" style="color: #667eea; text-decoration: none;">Gizlilik Politikası</a> | 
                <a href="#" style="color: #667eea; text-decoration: none;">Kullanım Şartları</a> | 
                <a href="#" style="color: #667eea; text-decoration: none;">KVKK</a>
            </p>
        </footer>
    </div>
</body>
</html>
