<?php
// 3abayaDeYacine - Installateur automatique
// Copiez ce code dans un fichier install.php et exécutez-le

error_reporting(E_ALL);
ini_set('display_errors', 1);

$site_name = "3abayaDeYacine";
$your_email = "benaliyacine906@gmail.com";
$your_whatsapp = "213669467934";
$your_phone = "0669467938";

$files = array();

// 1. config.php
$files['config.php'] = <<<'EOD'
<?php
// CONFIGURATION DE LA BOUTIQUE
session_start();

// Informations de la boutique
define('BOUTIQUE_NOM', '3abayaDeYacine');
define('BOUTIQUE_SLOGAN', 'Vêtements Islamiques Élégants');
define('BOUTIQUE_TEL', '0669467938');
define('BOUTIQUE_EMAIL', 'benaliyacine906@gmail.com');
define('BOUTIQUE_WHATSAPP', '213669467934');

// Configuration admin
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin'); // CHANGEZ CE MOT DE PASSE !

// Fichiers de données
define('PRODUCTS_FILE', __DIR__ . '/data/products.json');
define('ORDERS_FILE', __DIR__ . '/data/orders.json');
define('IMAGES_DIR', __DIR__ . '/images_upload/');

// Initialisation
if (!file_exists(dirname(PRODUCTS_FILE))) mkdir(dirname(PRODUCTS_FILE), 0777, true);
if (!file_exists(IMAGES_DIR)) mkdir(IMAGES_DIR, 0777, true);
if (!file_exists(PRODUCTS_FILE)) file_put_contents(PRODUCTS_FILE, '[]');
if (!file_exists(ORDERS_FILE)) file_put_contents(ORDERS_FILE, '[]');

// Fonction pour envoyer sur WhatsApp
function envoyerWhatsApp($commande) {
    $numero_whatsapp = BOUTIQUE_WHATSAPP;
    $message = urlencode("🕌 NOUVELLE COMMANDE 3abayaDeYacine\n\n".
                "📦 Produit: {$commande['product_name']}\n".
                "💰 Prix: {$commande['product_price']} DZD\n".
                "👤 Client: {$commande['nom']}\n".
                "📞 Téléphone: {$commande['telephone']}\n".
                "📍 Adresse: {$commande['adresse']}\n".
                "🏙️ Ville: {$commande['ville']}\n".
                "📧 Email: {$commande['email']}\n".
                "🆔 Référence: #{$commande['id']}\n".
                "📅 Date: {$commande['date']}");
    
    return "https://wa.me/{$numero_whatsapp}?text={$message}";
}

// Fonction pour envoyer par email
function envoyerEmail($commande) {
    $to = BOUTIQUE_EMAIL;
    $subject = "🕌 Nouvelle Commande 3abayaDeYacine - #" . substr($commande['id'], 0, 8);
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; direction: rtl; text-align: right; }
            .header { background: #2c3e50; color: white; padding: 20px; }
            .content { padding: 20px; }
            .commande-info { background: #f8f9fa; padding: 15px; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class='header'>
            <h1>🕌 3abayaDeYacine - Nouvelle Commande</h1>
        </div>
        <div class='content'>
            <div class='commande-info'>
                <h2>Informations de la commande</h2>
                <p><strong>Référence:</strong> #{$commande['id']}</p>
                <p><strong>Produit:</strong> {$commande['product_name']}</p>
                <p><strong>Prix:</strong> {$commande['product_price']} DZD</p>
                <p><strong>Client:</strong> {$commande['nom']}</p>
                <p><strong>Téléphone:</strong> {$commande['telephone']}</p>
                <p><strong>Adresse:</strong> {$commande['adresse']}</p>
                <p><strong>Ville:</strong> {$commande['ville']}</p>
                <p><strong>Email:</strong> {$commande['email']}</p>
                <p><strong>Date:</strong> {$commande['date']}</p>
            </div>
        </div>
    </body>
    </html>";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";
    $headers .= "From: " . BOUTIQUE_NOM . " <" . BOUTIQUE_EMAIL . ">\r\n";
    
    return mail($to, $subject, $message, $headers);
}
?>
EOD;

// 2. index.php
$files['index.php'] = <<<'EOD'
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🕌 <?php echo BOUTIQUE_NOM; ?> - <?php echo BOUTIQUE_SLOGAN; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Scheherazade+New:wght@400;700&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- En-tête avec style islamique -->
    <header class="islamic-header">
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <h1><i class="fas fa-mosque"></i> <?php echo BOUTIQUE_NOM; ?></h1>
                    <p class="slogan"><?php echo BOUTIQUE_SLOGAN; ?></p>
                </div>
                <div class="contact-info">
                    <p><i class="fas fa-phone"></i> <?php echo BOUTIQUE_TEL; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo BOUTIQUE_EMAIL; ?></p>
                </div>
            </div>
            
            <nav class="islamic-nav">
                <ul>
                    <li><a href="index.php" class="active"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="#produits"><i class="fas fa-tshirt"></i> المنتجات</a></li>
                    <li><a href="#contact"><i class="fas fa-phone-alt"></i> اتصل بنا</a></li>
                    <li><a href="admin.php" target="_blank" class="admin-btn"><i class="fas fa-user-cog"></i> الإدارة</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Bannière principale -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h2>عبايات أنيقة بجودة عالية</h2>
                <p>تشكيلة مميزة من العبايات الإسلامية بتصاميم عصرية وأنيقة تناسب جميع المناسبات</p>
                <a href="#produits" class="cta-button">تصفح المنتجات <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </section>

    <!-- Section des produits -->
    <section id="produits" class="products-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-star-and-crescent"></i> منتجاتنا</h2>
            <p class="section-subtitle">اختر من بين تشكيلتنا المميزة من العبايات</p>
            
            <div class="products-grid">
                <?php
                $products = json_decode(file_get_contents(PRODUCTS_FILE), true);
                if (empty($products)): ?>
                    <div class="empty-products">
                        <i class="fas fa-box-open fa-3x"></i>
                        <h3>لا توجد منتجات حالياً</h3>
                        <p>سيتم إضافة المنتجات قريباً بإذن الله</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <div class="no-image">
                                    <i class="fas fa-tshirt"></i>
                                </div>
                            <?php endif; ?>
                            <?php if ($product['nouveau']): ?>
                                <span class="badge nouveau">جديد</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="product-meta">
                                <span class="category"><i class="fas fa-tag"></i> <?php echo $product['category']; ?></span>
                                <span class="size"><i class="fas fa-ruler"></i> <?php echo $product['size']; ?></span>
                            </div>
                            <div class="product-footer">
                                <div class="price"><?php echo $product['price']; ?> د.ج</div>
                                <a href="commander.php?id=<?php echo $product['id']; ?>" class="order-btn">
                                    <i class="fas fa-shopping-cart"></i> اطلب الآن
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Section de contact -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-headset"></i> اتصل بنا</h2>
            <div class="contact-grid">
                <div class="contact-method">
                    <div class="contact-icon whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3>الواتساب</h3>
                    <p><?php echo BOUTIQUE_WHATSAPP; ?></p>
                    <a href="https://wa.me/<?php echo BOUTIQUE_WHATSAPP; ?>" class="whatsapp-btn" target="_blank">
                        <i class="fab fa-whatsapp"></i> تواصل عبر الواتساب
                    </a>
                </div>
                
                <div class="contact-method">
                    <div class="contact-icon email">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>البريد الإلكتروني</h3>
                    <p><?php echo BOUTIQUE_EMAIL; ?></p>
                    <a href="mailto:<?php echo BOUTIQUE_EMAIL; ?>" class="email-btn">
                        <i class="fas fa-envelope"></i> ارسل بريداً
                    </a>
                </div>
                
                <div class="contact-method">
                    <div class="contact-icon phone">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>الهاتف</h3>
                    <p><?php echo BOUTIQUE_TEL; ?></p>
                    <a href="tel:<?php echo BOUTIQUE_TEL; ?>" class="phone-btn">
                        <i class="fas fa-phone"></i> اتصل الآن
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Pied de page -->
    <footer class="islamic-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-mosque"></i> <?php echo BOUTIQUE_NOM; ?></h3>
                    <p><?php echo BOUTIQUE_SLOGAN; ?></p>
                    <p>نقدم لكم أجود العبايات الإسلامية بأسعار مناسبة</p>
                </div>
                
                <div class="footer-section">
                    <h3><i class="fas fa-link"></i> روابط سريعة</h3>
                    <ul>
                        <li><a href="index.php">الرئيسية</a></li>
                        <li><a href="#produits">المنتجات</a></li>
                        <li><a href="admin.php" target="_blank">لوحة التحكم</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3><i class="fas fa-phone"></i> اتصل بنا</h3>
                    <p><i class="fas fa-phone"></i> <?php echo BOUTIQUE_TEL; ?></p>
                    <p><i class="fab fa-whatsapp"></i> <?php echo BOUTIQUE_WHATSAPP; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo BOUTIQUE_EMAIL; ?></p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>جميع الحقوق محفوظة &copy; <?php echo date('Y'); ?> <?php echo BOUTIQUE_NOM; ?></p>
                <p>تم التصميم بتقوى من الله وحسن التوكل عليه</p>
            </div>
        </div>
    </footer>

    <!-- Bouton WhatsApp flottant -->
    <a href="https://wa.me/<?php echo BOUTIQUE_WHATSAPP; ?>" class="float-whatsapp" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="script.js"></script>
</body>
</html>
EOD;

// 3. style.css
$files['style.css'] = <<<'EOD'
/* Reset et variables */
:root {
    --primary-color: #2c3e50;
    --secondary-color: #16a085;
    --accent-color: #e74c3c;
    --gold-color: #f1c40f;
    --light-bg: #f8f9fa;
    --dark-text: #2c3e50;
    --light-text: #7f8c8d;
    --border-radius: 8px;
    --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: 'Tajawal', sans-serif;
    line-height: 1.6;
    color: var(--dark-text);
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* En-tête islamique */
.islamic-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
    color: white;
    padding: 1rem 0;
    box-shadow: var(--box-shadow);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.logo h1 {
    font-family: 'Scheherazade New', serif;
    font-size: 2.2rem;
    margin-bottom: 0.5rem;
    color: var(--gold-color);
}

.logo .slogan {
    font-size: 1.1rem;
    opacity: 0.9;
}

.contact-info {
    text-align: left;
}

.contact-info p {
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.contact-info i {
    margin-left: 8px;
    color: var(--gold-color);
}

/* Navigation islamique */
.islamic-nav ul {
    display: flex;
    list-style: none;
    gap: 2rem;
    padding-top: 1rem;
}

.islamic-nav a {
    color: white;
    text-decoration: none;
    font-size: 1.1rem;
    padding: 0.5rem 1rem;
    border-radius: var(--border-radius);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}

.islamic-nav a:hover,
.islamic-nav a.active {
    background: rgba(255, 255, 255, 0.1);
    color: var(--gold-color);
}

.admin-btn {
    background: var(--secondary-color) !important;
}

.admin-btn:hover {
    background: #149174 !important;
}

/* Section héros */
.hero-section {
    background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(44, 62, 80, 0.9)),
                url('https://images.unsplash.com/photo-1523381294911-8a3f8097d72b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 6rem 0;
    text-align: center;
    margin-bottom: 3rem;
}

.hero-content h2 {
    font-family: 'Scheherazade New', serif;
    font-size: 3rem;
    margin-bottom: 1rem;
    color: var(--gold-color);
}

.hero-content p {
    font-size: 1.2rem;
    max-width: 600px;
    margin: 0 auto 2rem;
    opacity: 0.9;
}

.cta-button {
    display: inline-block;
    background: var(--secondary-color);
    color: white;
    padding: 1rem 2rem;
    border-radius: var(--border-radius);
    text-decoration: none;
    font-size: 1.1rem;
    transition: var(--transition);
    border: 2px solid var(--secondary-color);
}

.cta-button:hover {
    background: transparent;
    border-color: white;
}

/* Section produits */
.products-section {
    padding: 4rem 0;
    background: white;
}

.section-title {
    text-align: center;
    font-family: 'Scheherazade New', serif;
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.section-title i {
    color: var(--gold-color);
    margin-left: 10px;
}

.section-subtitle {
    text-align: center;
    color: var(--light-text);
    font-size: 1.1rem;
    margin-bottom: 3rem;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

/* Carte produit */
.product-card {
    background: white;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    border: 1px solid #eee;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.product-image {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.no-image {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    font-size: 4rem;
}

.badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: var(--accent-color);
    color: white;
    padding: 0.3rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: bold;
}

.product-info {
    padding: 1.5rem;
}

.product-info h3 {
    font-size: 1.4rem;
    color: var(--primary-color);
    margin-bottom: 0.8rem;
    font-weight: 700;
}

.product-description {
    color: var(--light-text);
    margin-bottom: 1rem;
    line-height: 1.6;
    font-size: 0.95rem;
}

.product-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.product-meta span {
    background: var(--light-bg);
    padding: 0.3rem 0.8rem;
    border-radius: 4px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.product-meta i {
    color: var(--secondary-color);
}

.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid #eee;
}

.price {
    font-size: 1.8rem;
    font-weight: bold;
    color: var(--secondary-color);
}

.order-btn {
    background: var(--primary-color);
    color: white;
    padding: 0.7rem 1.5rem;
    border-radius: var(--border-radius);
    text-decoration: none;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}

.order-btn:hover {
    background: var(--secondary-color);
    transform: translateX(-5px);
}

/* Section contact */
.contact-section {
    padding: 4rem 0;
    background: var(--light-bg);
}

.contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.contact-method {
    text-align: center;
    background: white;
    padding: 2rem;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    transition: var(--transition);
}

.contact-method:hover {
    transform: translateY(-5px);
}

.contact-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 1.8rem;
    color: white;
}

.whatsapp { background: #25D366; }
.email { background: #EA4335; }
.phone { background: #4285F4; }

.contact-method h3 {
    margin-bottom: 1rem;
    color: var(--primary-color);
}

.contact-method p {
    color: var(--light-text);
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
}

.whatsapp-btn, .email-btn, .phone-btn {
    display: inline-block;
    padding: 0.8rem 1.5rem;
    border-radius: var(--border-radius);
    text-decoration: none;
    color: white;
    transition: var(--transition);
    font-weight: 500;
}

.whatsapp-btn {
    background: #25D366;
}
.email-btn {
    background: #EA4335;
}
.phone-btn {
    background: #4285F4;
}

.whatsapp-btn:hover, .email-btn:hover, .phone-btn:hover {
    opacity: 0.9;
    transform: translateY(-3px);
}

/* Pied de page islamique */
.islamic-footer {
    background: var(--primary-color);
    color: white;
    padding: 3rem 0 0;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 3rem;
    margin-bottom: 2rem;
}

.footer-section h3 {
    color: var(--gold-color);
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-section p {
    margin-bottom: 0.8rem;
    opacity: 0.9;
    line-height: 1.6;
}

.footer-section ul {
    list-style: none;
}

.footer-section ul li {
    margin-bottom: 0.8rem;
}

.footer-section ul li a {
    color: white;
    text-decoration: none;
    opacity: 0.9;
    transition: var(--transition);
    display: block;
    padding: 0.3rem 0;
}

.footer-section ul li a:hover {
    opacity: 1;
    color: var(--gold-color);
    padding-right: 10px;
}

.footer-bottom {
    text-align: center;
    padding: 1.5rem 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-top: 2rem;
}

.footer-bottom p {
    margin-bottom: 0.5rem;
    opacity: 0.8;
}

/* Bouton WhatsApp flottant */
.float-whatsapp {
    position: fixed;
    bottom: 30px;
    left: 30px;
    background: #25D366;
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
    transition: var(--transition);
    z-index: 100;
}

.float-whatsapp:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
}

/* Messages vides */
.empty-products {
    text-align: center;
    padding: 4rem 2rem;
    grid-column: 1 / -1;
}

.empty-products i {
    color: var(--light-text);
    margin-bottom: 1.5rem;
}

.empty-products h3 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.empty-products p {
    color: var(--light-text);
}

/* Responsive */
@media (max-width: 768px) {
    .header-top {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .contact-info {
        text-align: center;
    }
    
    .islamic-nav ul {
        flex-wrap: wrap;
        justify-content: center;
        gap: 1rem;
    }
    
    .hero-content h2 {
        font-size: 2.2rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .float-whatsapp {
        bottom: 20px;
        left: 20px;
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }
}
EOD;

// 4. admin.php
$files['admin.php'] = <<<'EOD'
<?php
include 'config.php';

// Vérifier connexion
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_POST['username'] === ADMIN_USER && $_POST['password'] === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
        }
        ?>
        <!DOCTYPE html>
        <html lang="fr" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>تسجيل الدخول - <?php echo BOUTIQUE_NOM; ?></title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: 'Tajawal', sans-serif;
                    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    direction: rtl;
                }
                .login-container {
                    background: white;
                    padding: 3rem;
                    border-radius: 15px;
                    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
                    width: 100%;
                    max-width: 400px;
                    text-align: center;
                }
                .login-header {
                    margin-bottom: 2rem;
                }
                .login-header i {
                    font-size: 3rem;
                    color: #16a085;
                    margin-bottom: 1rem;
                }
                .login-header h1 {
                    color: #2c3e50;
                    margin-bottom: 0.5rem;
                }
                .login-header p {
                    color: #7f8c8d;
                }
                .form-group {
                    margin-bottom: 1.5rem;
                    text-align: right;
                }
                .form-group label {
                    display: block;
                    margin-bottom: 0.5rem;
                    color: #2c3e50;
                    font-weight: bold;
                }
                .form-group input {
                    width: 100%;
                    padding: 12px;
                    border: 2px solid #ddd;
                    border-radius: 8px;
                    font-size: 1rem;
                    transition: all 0.3s;
                }
                .form-group input:focus {
                    border-color: #16a085;
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(22, 160, 133, 0.2);
                }
                .login-btn {
                    background: #16a085;
                    color: white;
                    border: none;
                    padding: 12px;
                    width: 100%;
                    border-radius: 8px;
                    font-size: 1.1rem;
                    cursor: pointer;
                    transition: all 0.3s;
                }
                .login-btn:hover {
                    background: #149174;
                    transform: translateY(-2px);
                }
                .error {
                    background: #ffebee;
                    color: #c62828;
                    padding: 12px;
                    border-radius: 8px;
                    margin-bottom: 1.5rem;
                }
                .back-link {
                    display: block;
                    margin-top: 1.5rem;
                    color: #7f8c8d;
                    text-decoration: none;
                }
                .back-link:hover {
                    color: #16a085;
                }
            </style>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        </head>
        <body>
            <div class="login-container">
                <div class="login-header">
                    <i class="fas fa-user-shield"></i>
                    <h1>لوحة التحكم</h1>
                    <p><?php echo BOUTIQUE_NOM; ?></p>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label>اسم المستخدم:</label>
                        <input type="text" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>كلمة المرور:</label>
                        <input type="password" name="password" required>
                    </div>
                    
                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                    </button>
                </form>
                
                <a href="index.php" class="back-link">
                    <i class="fas fa-arrow-right"></i> العودة للموقع
                </a>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Charger les produits
$products = json_decode(file_get_contents(PRODUCTS_FILE), true);
$orders = json_decode(file_get_contents(ORDERS_FILE), true);

// Gestion des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ajouter un produit
    if ($_POST['action'] === 'add_product') {
        $new_product = [
            'id' => uniqid(),
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'price' => floatval($_POST['price']),
            'category' => $_POST['category'],
            'size' => $_POST['size'],
            'image' => $_POST['image_url'], // URL directe depuis le PC
            'nouveau' => isset($_POST['nouveau']),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $products[] = $new_product;
        file_put_contents(PRODUCTS_FILE, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $success = "✅ تمت إضافة المنتج بنجاح!";
    }
    
    // Supprimer un produit
    if ($_POST['action'] === 'delete_product') {
        $product_id = $_POST['product_id'];
        $products = array_filter($products, function($p) use ($product_id) {
            return $p['id'] !== $product_id;
        });
        $products = array_values($products);
        file_put_contents(PRODUCTS_FILE, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $success = "✅ تم حذف المنتج بنجاح!";
    }
    
    // Supprimer une commande
    if ($_POST['action'] === 'delete_order') {
        $order_id = $_POST['order_id'];
        $orders = array_filter($orders, function($o) use ($order_id) {
            return $o['id'] !== $order_id;
        });
        $orders = array_values($orders);
        file_put_contents(ORDERS_FILE, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $success = "✅ تم حذف الطلب بنجاح!";
    }
    
    // Recharger les données
    $products = json_decode(file_get_contents(PRODUCTS_FILE), true);
    $orders = json_decode(file_get_contents(ORDERS_FILE), true);
}
?>
<!DOCTYPE html>
<html lang="fr" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإدارة - <?php echo BOUTIQUE_NOM; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-actions {
            display: flex;
            gap: 1rem;
        }
        
        .admin-btn {
            background: #16a085;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .admin-btn.logout {
            background: #e74c3c;
        }
        
        .admin-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .admin-sections {
            display: grid;
            gap: 2rem;
        }
        
        .admin-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .section-title {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-family: 'Tajawal', sans-serif;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 1rem 0;
        }
        
        .submit-btn {
            background: #2c3e50;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .submit-btn:hover {
            background: #34495e;
            transform: translateY(-2px);
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }
        
        .product-item {
            border: 1px solid #eee;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .product-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .product-image {
            height: 200px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-details {
            padding: 1rem;
        }
        
        .product-actions {
            padding: 1rem;
            background: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }
        
        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            flex: 1;
        }
        
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .orders-table th,
        .orders-table td {
            padding: 12px;
            text-align: right;
            border-bottom: 1px solid #eee;
        }
        
        .orders-table th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .orders-table tr:hover {
            background: #f8f9fa;
        }
        
        .order-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        
        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .stat-card i {
            font-size: 2rem;
            color: #16a085;
            margin-bottom: 1rem;
        }
        
        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
            margin: 0.5rem 0;
        }
        
        .stat-card .label {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .image-preview {
            width: 100%;
            height: 150px;
            background: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .no-image {
            color: #7f8c8d;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .admin-actions {
                flex-direction: column;
                width: 100%;
            }
            
            .admin-btn {
                justify-content: center;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .orders-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- En-tête admin -->
        <div class="admin-header">
            <div>
                <h1><i class="fas fa-user-shield"></i> لوحة تحكم <?php echo BOUTIQUE_NOM; ?></h1>
                <p>مرحباً بك في نظام إدارة المتجر</p>
            </div>
            <div class="admin-actions">
                <a href="index.php" target="_blank" class="admin-btn">
                    <i class="fas fa-eye"></i> مشاهدة الموقع
                </a>
                <a href="admin.php?logout=1" class="admin-btn logout">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </a>
            </div>
        </div>
        
        <!-- Messages -->
        <?php if (isset($success)): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-tshirt"></i>
                <div class="number"><?php echo count($products); ?></div>
                <div class="label">المنتجات</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-shopping-cart"></i>
                <div class="number"><?php echo count($orders); ?></div>
                <div class="label">الطلبات</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-money-bill-wave"></i>
                <div class="number">
                    <?php 
                    $total = 0;
                    foreach ($orders as $order) {
                        $total += $order['product_price'];
                    }
                    echo number_format($total) . ' د.ج';
                    ?>
                </div>
                <div class="label">إجمالي المبيعات</div>
            </div>
        </div>
        
        <!-- Section: Ajouter un produit -->
        <div class="admin-section">
            <h2 class="section-title"><i class="fas fa-plus-circle"></i> إضافة منتج جديد</h2>
            
            <form method="POST">
                <input type="hidden" name="action" value="add_product">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>اسم المنتج:</label>
                        <input type="text" name="name" required placeholder="مثال: عباية سوداء مطرزة">
                    </div>
                    
                    <div class="form-group">
                        <label>السعر (دينار جزائري):</label>
                        <input type="number" name="price" required min="0" step="100" placeholder="مثال: 4500">
                    </div>
                    
                    <div class="form-group">
                        <label>الفئة:</label>
                        <select name="category" required>
                            <option value="عبايات">عبايات</option>
                            <option value="أغطية رأس">أغطية رأس</option>
                            <option value="ملابس إسلامية">ملابس إسلامية</option>
                            <option value="إكسسوارات">إكسسوارات</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>المقاس:</label>
                        <select name="size" required>
                            <option value="متوسط">متوسط</option>
                            <option value="كبير">كبير</option>
                            <option value="جديد">جديد</option>
                            <option value="مقاسات مختلفة">مقاسات مختلفة</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>وصف المنتج:</label>
                    <textarea name="description" required placeholder="وصف تفصيلي للمنتج..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>رابط الصورة (من الكمبيوتر):</label>
                    <input type="text" name="image_url" placeholder="https://example.com/image.jpg">
                    <small>انسخ رابط الصورة من جهازك أو من الإنترنت</small>
                    
                    <div class="image-preview" id="imagePreview">
                        <div class="no-image">معاينة الصورة ستظهر هنا</div>
                    </div>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="nouveau" name="nouveau" value="1">
                    <label for="nouveau">وضع علامة "جديد" على المنتج</label>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> حفظ المنتج
                </button>
            </form>
        </div>
        
        <!-- Section: المنتجات الحالية -->
        <div class="admin-section">
            <h2 class="section-title"><i class="fas fa-box-open"></i> المنتجات الحالية (<?php echo count($products); ?>)</h2>
            
            <?php if (empty($products)): ?>
                <p style="text-align: center; padding: 2rem; color: #7f8c8d;">
                    <i class="fas fa-box-open fa-2x"></i><br>
                    لا توجد منتجات حالياً
                </p>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <div class="product-image">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <div style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-tshirt fa-3x" style="color: #ddd;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-details">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><?php echo htmlspecialchars($product['description']); ?></p>
                            <p><strong>السعر:</strong> <?php echo $product['price']; ?> د.ج</p>
                            <p><strong>الفئة:</strong> <?php echo $product['category']; ?></p>
                            <p><strong>المقاس:</strong> <?php echo $product['size']; ?></p>
                            <?php if ($product['nouveau']): ?>
                                <span style="background: #e74c3c; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.9rem;">جديد</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="delete-btn">
                                    <i class="fas fa-trash"></i> حذف
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Section: الطلبات -->
        <div class="admin-section">
            <h2 class="section-title"><i class="fas fa-shopping-cart"></i> الطلبات الواردة (<?php echo count($orders); ?>)</h2>
            
            <?php if (empty($orders)): ?>
                <p style="text-align: center; padding: 2rem; color: #7f8c8d;">
                    <i class="fas fa-shopping-cart fa-2x"></i><br>
                    لا توجد طلبات حالياً
                </p>
            <?php else: ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>المنتج</th>
                            <th>العميل</th>
                            <th>التواصل</th>
                            <th>المبلغ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_reverse($orders) as $order): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($order['date'])); ?></td>
                            <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($order['nom']); ?><br>
                                <small><?php echo htmlspecialchars($order['ville']); ?></small>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($order['telephone']); ?><br>
                                <small><?php echo htmlspecialchars($order['email']); ?></small>
                            </td>
                            <td><?php echo $order['product_price']; ?> د.ج</td>
                            <td>
                                <a href="https://wa.me/<?php echo BOUTIQUE_WHATSAPP; ?>?text=مرحباً%20<?php echo urlencode($order['nom']); ?>%20نشكرك%20على%20طلبك%20رقم%20<?php echo $order['id']; ?>" 
                                   target="_blank" 
                                   style="background: #25D366; color: white; padding: 5px 10px; border-radius: 5px; text-decoration: none; display: inline-block; margin-bottom: 5px;">
                                    <i class="fab fa-whatsapp"></i> واتساب
                                </a>
                                <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟');" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_order">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <button type="submit" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // معاينة الصورة أثناء الكتابة
        document.querySelector('input[name="image_url"]').addEventListener('input', function(e) {
            const preview = document.getElementById('imagePreview');
            const url = e.target.value;
            
            if (url) {
                preview.innerHTML = `<img src="${url}" alt="معاينة الصورة" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'no-image\'>تعذر تحميل الصورة</div>'">`;
            } else {
                preview.innerHTML = '<div class="no-image">معاينة الصورة ستظهر هنا</div>';
            }
        });
    </script>
</body>
</html>
EOD;

// 5. commander.php
$files['commander.php'] = <<<'EOD'
<?php
include 'config.php';

$product_id = $_GET['id'] ?? '';
$products = json_decode(file_get_contents(PRODUCTS_FILE), true);
$product = null;

foreach ($products as $p) {
    if ($p['id'] === $product_id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order = [
        'id' => uniqid(),
        'product_id' => $product_id,
        'product_name' => $product['name'],
        'product_price' => $product['price'],
        'nom' => $_POST['nom'],
        'email' => $_POST['email'],
        'telephone' => $_POST['telephone'],
        'adresse' => $_POST['adresse'],
        'ville' => $_POST['ville'],
        'date' => date('Y-m-d H:i:s'),
        'statut' => 'en attente'
    ];
    
    $orders = json_decode(file_get_contents(ORDERS_FILE), true);
    $orders[] = $order;
    file_put_contents(ORDERS_FILE, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // Envoyer sur WhatsApp
    $whatsapp_url = envoyerWhatsApp($order);
    
    // Envoyer par email
    envoyerEmail($order);
    
    header("Location: merci.php?order_id=" . $order['id'] . "&whatsapp=" . urlencode($whatsapp_url));
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب منتج - <?php echo htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .commande-page {
            padding: 2rem 0;
            background: #f5f7fa;
            min-height: 100vh;
        }
        
        .commande-container {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 0 1rem;
        }
        
        .product-summary {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .product-summary img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .commande-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-step {
            margin-bottom: 2rem;
        }
        
        .step-title {
            color: #2c3e50;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-family: 'Tajawal', sans-serif;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #16a085;
            outline: none;
            box-shadow: 0 0 0 3px rgba(22, 160, 133, 0.2);
        }
        
        .submit-btn {
            background: #16a085;
            color: white;
            border: none;
            padding: 15px 30px;
            width: 100%;
            border-radius: 8px;
            font-size: 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .submit-btn:hover {
            background: #149174;
            transform: translateY(-2px);
        }
        
        .info-box {
            background: #e8f4fd;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-right: 4px solid #3498db;
        }
        
        .info-box i {
            color: #3498db;
            margin-left: 10px;
        }
        
        .phone-format {
            font-size: 0.9rem;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .commande-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header simplifié -->
    <header style="background: #2c3e50; padding: 1rem;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
            <a href="index.php" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-arrow-right"></i>
                العودة للمنتجات
            </a>
        </div>
    </header>
    
    <div class="commande-page">
        <div class="commande-container">
            <!-- Résumé du produit -->
            <div class="product-summary">
                <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">طلب: <?php echo htmlspecialchars($product['name']); ?></h2>
                
                <?php if (!empty($product['image'])): ?>
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                    <div style="height: 300px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-tshirt fa-4x" style="color: #ddd;"></i>
                    </div>
                <?php endif; ?>
                
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #2c3e50; margin-bottom: 1rem;">وصف المنتج:</h3>
                    <p style="color: #555; line-height: 1.6;"><?php echo htmlspecialchars($product['description']); ?></p>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1.5rem; border-top: 1px solid #eee;">
                    <div>
                        <span style="font-size: 0.9rem; color: #7f8c8d;">السعر:</span>
                        <div style="font-size: 2rem; font-weight: bold; color: #16a085;"><?php echo $product['price']; ?> د.ج</div>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.9rem; color: #7f8c8d;">المقاس: <?php echo $product['size']; ?></span>
                        <span style="display: block; font-size: 0.9rem; color: #7f8c8d;">الفئة: <?php echo $product['category']; ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire de commande -->
            <div class="commande-form">
                <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">معلومات الطلب</h2>
                
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <strong>مهم:</strong> سيتم الاتصال بك على الواتساب لتأكيد الطلب وتفاصيل التسليم
                </div>
                
                <form method="POST">
                    <!-- Étape 1: Informations personnelles -->
                    <div class="form-step">
                        <h3 class="step-title"><i class="fas fa-user"></i> المعلومات الشخصية</h3>
                        
                        <div class="form-group">
                            <label for="nom">الاسم الكامل *</label>
                            <input type="text" id="nom" name="nom" required placeholder="أدخل اسمك الكامل">
                        </div>
                        
                        <div class="form-group">
                            <label for="telephone">رقم الهاتف *</label>
                            <input type="tel" id="telephone" name="telephone" required 
                                   pattern="[0-9]{10}" placeholder="05xxxxxxxx"
                                   title="يرجى إدخال 10 أرقام (مثال: 0669467938)">
                            <div class="phone-format">مثال: 0669467938 أو 0551234567</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">البريد الإلكتروني (اختياري)</label>
                            <input type="email" id="email" name="email" placeholder="example@email.com">
                        </div>
                    </div>
                    
                    <!-- Étape 2: Adresse de livraison -->
                    <div class="form-step">
                        <h3 class="step-title"><i class="fas fa-truck"></i> عنوان التسليم</h3>
                        
                        <div class="form-group">
                            <label for="ville">المدينة *</label>
                            <input type="text" id="ville" name="ville" required placeholder="المدينة">
                        </div>
                        
                        <div class="form-group">
                            <label for="adresse">العنوان التفصيلي *</label>
                            <textarea id="adresse" name="adresse" required rows="3" 
                                      placeholder="الحي، الشارع، رقم المنزل، أي معلومات إضافية"></textarea>
                        </div>
                    </div>
                    
                    <!-- Étape 3: Confirmation -->
                    <div class="form-step">
                        <h3 class="step-title"><i class="fas fa-check-circle"></i> تأكيد الطلب</h3>
                        
                        <div class="info-box" style="background: #f0f7ff;">
                            <i class="fas fa-whatsapp" style="color: #25D366;"></i>
                            <strong>سيتم إرسال طلبك عبر الواتساب تلقائياً</strong><br>
                            سنتصل بك على الرقم الذي قدمته للتأكيد والتفاصيل
                        </div>
                        
                        <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                            <h4 style="margin-bottom: 0.5rem; color: #2c3e50;">ملخص الطلب:</h4>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>المنتج:</span>
                                <span><?php echo htmlspecialchars($product['name']); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>المبلغ الإجمالي:</span>
                                <span style="font-weight: bold; color: #16a085;"><?php echo $product['price']; ?> دينار جزائري</span>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> إرسال الطلب عبر الواتساب
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Validation du numéro de téléphone algérien
        document.querySelector('form').addEventListener('submit', function(e) {
            const phone = document.getElementById('telephone');
            const phoneRegex = /^(05|06|07)[0-9]{8}$/;
            
            if (!phoneRegex.test(phone.value)) {
                e.preventDefault();
                alert('⚠️ الرجاء إدخال رقم هاتف جزائري صحيح (10 أرقام تبدأ ب 05 أو 06 أو 07)');
                phone.focus();
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>
EOD;

// 6. merci.php
$files['merci.php'] = <<<'EOD'
<?php
include 'config.php';

$order_id = $_GET['order_id'] ?? '';
$whatsapp_url = $_GET['whatsapp'] ?? '';

// Trouver la commande
$order = null;
if ($order_id && file_exists(ORDERS_FILE)) {
    $orders = json_decode(file_get_contents(ORDERS_FILE), true);
    foreach ($orders as $o) {
        if ($o['id'] === $order_id) {
            $order = $o;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم تأكيد طلبك - <?php echo BOUTIQUE_NOM; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .confirmation-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 2rem;
        }
        
        .confirmation-box {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        
        .success-icon {
            font-size: 4rem;
            color: #16a085;
            margin-bottom: 1.5rem;
            animation: bounce 1s infinite alternate;
        }
        
        @keyframes bounce {
            from { transform: translateY(0); }
            to { transform: translateY(-10px); }
        }
        
        .confirmation-box h1 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .confirmation-box p {
            color: #7f8c8d;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .order-details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin: 2rem 0;
            text-align: right;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid #eee;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .detail-label {
            color: #7f8c8d;
        }
        
        .detail-value {
            color: #2c3e50;
            font-weight: bold;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .whatsapp-btn, .home-btn {
            flex: 1;
            padding: 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .whatsapp-btn {
            background: #25D366;
            color: white;
        }
        
        .home-btn {
            background: #2c3e50;
            color: white;
        }
        
        .whatsapp-btn:hover, .home-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .note-box {
            background: #fff3cd;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 2rem;
            border-right: 4px solid #ffc107;
            text-align: right;
        }
        
        @media (max-width: 768px) {
            .confirmation-box {
                padding: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="confirmation-page">
        <div class="confirmation-box">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h1>تم تأكيد طلبك بنجاح! 🎉</h1>
            <p>شكراً لثقتك بنا في <?php echo BOUTIQUE_NOM; ?></p>
            <p>سيتم الاتصال بك على الواتساب خلال 24 ساعة لتأكيد تفاصيل الطلب والتسليم</p>
            
            <?php if ($order): ?>
            <div class="order-details">
                <h3 style="color: #2c3e50; margin-bottom: 1rem; text-align: right;">تفاصيل الطلب:</h3>
                
                <div class="detail-row">
                    <span class="detail-label">رقم الطلب:</span>
                    <span class="detail-value">#<?php echo substr($order['id'], 0, 8); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">المنتج:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($order['product_name']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">المبلغ:</span>
                    <span class="detail-value" style="color: #16a085;"><?php echo $order['product_price']; ?> دينار جزائري</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">اسم العميل:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($order['nom']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">رقم الهاتف:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($order['telephone']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">المدينة:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($order['ville']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">تاريخ الطلب:</span>
                    <span class="detail-value"><?php echo date('d/m/Y H:i', strtotime($order['date'])); ?></span>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="note-box">
                <i class="fas fa-info-circle"></i>
                <strong>معلومة:</strong> احتفظ برقم الطلب للاستفسارات المستقبلية
            </div>
            
            <div class="action-buttons">
                <?php if ($whatsapp_url): ?>
                <a href="<?php echo htmlspecialchars($whatsapp_url); ?>" class="whatsapp-btn" target="_blank">
                    <i class="fab fa-whatsapp"></i> التواصل عبر الواتساب
                </a>
                <?php endif; ?>
                
                <a href="index.php" class="home-btn">
                    <i class="fas fa-home"></i> العودة للرئيسية
                </a>
            </div>
            
            <p style="margin-top: 2rem; font-size: 0.9rem; color: #7f8c8d;">
                للاستفسارات: <?php echo BOUTIQUE_TEL; ?> - <?php echo BOUTIQUE_EMAIL; ?>
            </p>
        </div>
    </div>
</body>
</html>
EOD;

// 7. script.js
$files['script.js'] = <<<'EOD'
// Script principal pour le site

document.addEventListener('DOMContentLoaded', function() {
    
    // Animation des cartes produit
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
        });
    });
    
    // Validation des formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#e74c3c';
                    
                    // Ajouter un message d'erreur
                    if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('error-message')) {
                        const errorMsg = document.createElement('div');
                        errorMsg.className = 'error-message';
                        errorMsg.style.color = '#e74c3c';
                        errorMsg.style.fontSize = '0.9rem';
                        errorMsg.style.marginTop = '5px';
                        errorMsg.textContent = 'هذا الحقل مطلوب';
                        field.parentNode.insertBefore(errorMsg, field.nextSibling);
                    }
                } else {
                    field.style.borderColor = '#ddd';
                    const errorMsg = field.nextElementSibling;
                    if (errorMsg && errorMsg.classList.contains('error-message')) {
                        errorMsg.remove();
                    }
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('⚠️ يرجى ملء جميع الحقول المطلوبة');
            }
        });
    });
    
    // Smooth scroll pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Compteur pour les statistiques (animation)
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 100;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current);
        }, 20);
    }
    
    // Animation des statistiques quand elles sont visibles
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const stats = entry.target.querySelectorAll('.number');
                stats.forEach(stat => {
                    const target = parseInt(stat.textContent);
                    if (!isNaN(target)) {
                        stat.textContent = '0';
                        animateCounter(stat, target);
                    }
                });
                observer.unobserve(entry.target);
            }
        });
    });
    
    const statsSection = document.querySelector('.stats-grid');
    if (statsSection) {
        observer.observe(statsSection);
    }
    
    // Menu mobile (si besoin)
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.islamic-nav ul');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('show');
            this.classList.toggle('active');
        });
    }
    
    // Afficher/masquer le mot de passe
    const togglePassword = document.querySelector('.toggle-password');
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const passwordField = this.previousElementSibling;
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
    
    // Notification toast
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            ${message}
        `;
        
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: ${type === 'success' ? '#16a085' : '#e74c3c'};
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Ajouter le CSS pour l'animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { top: -100px; opacity: 0; }
            to { top: 20px; opacity: 1; }
        }
        @keyframes slideOut {
            from { top: 20px; opacity: 1; }
            to { top: -100px; opacity: 0; }
        }
        .menu-toggle {
            display: none;
        }
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
            }
            .islamic-nav ul {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                right: 0;
                background: #2c3e50;
                width: 100%;
                padding: 1rem;
            }
            .islamic-nav ul.show {
                display: flex;
            }
        }
    `;
    document.head.appendChild(style);
    
    // Vérifier si le formulaire de commande a été soumis
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        showToast('تم إرسال طلبك بنجاح! سنتصل بك قريباً.', 'success');
    }
    
    // Initialiser les tooltips
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(tooltip => {
        tooltip.addEventListener('mouseenter', function() {
            const tooltipText = this.getAttribute('data-tooltip');
            const tooltipEl = document.createElement('div');
            tooltipEl.className = 'tooltip';
            tooltipEl.textContent = tooltipText;
            tooltipEl.style.cssText = `
                position: absolute;
                background: #2c3e50;
                color: white;
                padding: 5px 10px;
                border-radius: 4px;
                font-size: 0.9rem;
                z-index: 1000;
                white-space: nowrap;
            `;
            document.body.appendChild(tooltipEl);
            
            const rect = this.getBoundingClientRect();
            tooltipEl.style.top = (rect.top - tooltipEl.offsetHeight - 10) + 'px';
            tooltipEl.style.left = (rect.left + rect.width/2 - tooltipEl.offsetWidth/2) + 'px';
            
            this.tooltipElement = tooltipEl;
        });
        
        tooltip.addEventListener('mouseleave', function() {
            if (this.tooltipElement) {
                this.tooltipElement.remove();
            }
        });
    });
});
EOD;

// 8. .htaccess
$files['.htaccess'] = <<<'EOD'
# Sécurité pour 3abayaDeYacine
Options -Indexes

# Protéger les fichiers sensibles
<FilesMatch "\.(json|txt|log)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Protéger les dossiers
<Directory "data">
    Order Allow,Deny
    Deny from all
</Directory>

<Directory "images_upload">
    Order Allow,Deny
    Deny from all
</Directory>

# Redirections d'erreur
ErrorDocument 404 /index.php
ErrorDocument 403 /index.php

# Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>

# Cache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>

# UTF-8
AddDefaultCharset UTF-8
EOD;

// 9. README.txt
$files['README.txt'] = <<<'EOD'
🕌 3abayaDeYacine - Boutique de Vêtements Islamiques 🕌

=======================================================
📦 CONTENU DU FICHIER ZIP
=======================================================

1. index.php       - Site principal (client)
2. admin.php       - Interface d'administration
3. commander.php   - Page de commande
4. merci.php       - Page de confirmation
5. config.php      - Configuration du site
6. style.css       - Styles CSS professionnels
7. script.js       - JavaScript
8. .htaccess       - Fichier de sécurité
9. README.txt      - Ce fichier

=======================================================
🚀 INSTALLATION RAPIDE (5 MINUTES)
=======================================================

ÉTAPE 1: HÉBERGEMENT
---------------------
1. Allez sur 000webhost.com (gratuit)
2. Créez un compte gratuit
3. Créez un nouveau site

ÉTAPE 2: UPLOAD DES FICHERS
---------------------------
Option A: Via File Manager
1. Connectez-vous à votre panneau 000webhost
2. Allez dans File Manager
3. Supprimez les fichiers existants
4. Téléchargez TOUS les fichiers du ZIP

Option B: Via FTP
1. Téléchargez FileZilla (gratuit)
2. Connectez-vous avec les identifiants FTP
3. Upload dans le dossier "public_html"

ÉTAPE 3: CONFIGURATION
----------------------
1. Ouvrez config.php avec l'éditeur en ligne
2. Modifiez les informations:
   - Ligne 12: Votre mot de passe admin (IMPORTANT!)
   - Ligne 6-9: Infos de votre boutique
3. Sauvegardez

ÉTAPE 4: TEST
-------------
1. Visitez: votresite.000webhostapp.com
2. Admin: votresite.000webhostapp.com/admin.php
   Utilisateur: admin
   Mot de passe: [celui que vous avez mis]

=======================================================
🔐 ACCÈS ADMINISTRATEUR
=======================================================

URL: https://votresite.com/admin.php
Utilisateur: admin
Mot de passe: [à changer dans config.php ligne 12]

CONSEIL: Changez le mot de passe immédiatement!

=======================================================
📱 COMMENT ÇA MARCHE
=======================================================

1. VOUS (Admin):
   - Connectez-vous à admin.php
   - Ajoutez des produits avec photos (URL depuis votre PC)
   - Les produits apparaissent IMMÉDIATEMENT sur le site
   - Recevez les commandes sur WhatsApp/Email

2. CLIENTS:
   - Visitent le site sans inscription
   - Choisissent un produit
   - Remplissent le formulaire (nom, téléphone, adresse)
   - Commandent directement

3. NOTIFICATIONS:
   - Les commandes arrivent sur WhatsApp automatiquement
   - Les commandes arrivent par email aussi
   - Vous voyez toutes les commandes dans admin.php

=======================================================
📞 COORDONNÉES À MODIFIER
=======================================================

Dans config.php, modifiez:
- Ligne 7: BOUTIQUE_TEL (votre téléphone)
- Ligne 8: BOUTIQUE_EMAIL (votre email)
- Ligne 9: BOUTIQUE_WHATSAPP (votre WhatsApp avec indicatif 213)

Exemple pour l'Algérie: 213669467934

=======================================================
🖼️ AJOUTER DES IMAGES DEPUIS VOTRE PC
=======================================================

METHODE 1: Depuis Internet
1. Trouvez une image sur Google
2. Cliquez droit → "Copier l'adresse de l'image"
3. Collez dans le champ "رابط الصورة" dans admin.php

METHODE 2: Depuis votre ordinateur
1. Upload sur Imgur.com (gratuit)
2. Cliquez droit sur l'image → "Copier l'adresse de l'image"
3. Collez dans admin.php

=======================================================
⚠️ PROBLÈMES COURANTS & SOLUTIONS
=======================================================

PROBLÈME: "Impossible de se connecter à l'admin"
SOLUTION: Vérifiez le mot de passe dans config.php ligne 12

PROBLÈME: "Les images ne s'affichent pas"
SOLUTION: Utilisez des URLs d'images valides (commençant par http:// ou https://)

PROBLÈME: "Les commandes n'arrivent pas sur WhatsApp"
SOLUTION: Vérifiez le numéro WhatsApp dans config.php ligne 9 (avec indicatif 213)

PROBLÈME: "Erreur d'écriture dans le fichier"
SOLUTION: Donnez les permissions 755 au dossier "data" via File Manager

=======================================================
🔧 FONCTIONNALITÉS AVANCÉES
=======================================================

✅ Design islamique professionnel (RTL)
✅ Responsive (mobile & desktop)
✅ WhatsApp intégré automatique
✅ Email automatique
✅ Pas de base de données nécessaire
✅ Sécurisé avec .htaccess
✅ Statistiques en temps réel
✅ Marquer les produits "Nouveau"
✅ Multi-catégories
✅ Multi-tailles

=======================================================
📞 SUPPORT
=======================================================

Pour toute question:
- WhatsApp: 0669467938
- Email: benaliyacine906@gmail.com

=======================================================
🆓 HÉBERGEMENTS GRATUITS RECOMMANDÉS
=======================================================

1. 000webhost.com - Le plus simple
2. InfinityFree.net - Illimité
3. AwardSpace.com - Avec PHP
4. Freehostia.com - Stable

=======================================================
🎯 CONSEILS POUR VOTRE BOUTIQUE
=======================================================

1. Prenez de belles photos de vos abayas
2. Mettez des prix compétitifs
3. Répondez rapidement sur WhatsApp
4. Mettez à jour régulièrement les produits
5. Demandez des avis à vos clients

=======================================================
✅ VOTRE SITE EST MAINTENANT PRÊT!

Visitez: votresite.000webhostapp.com
Admin: votresite.000webhostapp.com/admin.php

Bonne chance avec votre boutique! 🤲
EOD;

// Interface d'installation
?>
<!DOCTYPE html>
<html lang="fr" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🕌 Installation - 3abayaDeYacine</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            min-height: 100vh;
            padding: 20px;
            direction: rtl;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #f1c40f;
        }
        
        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .step {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border-right: 5px solid #16a085;
        }
        
        .step h2 {
            color: #f1c40f;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .step-content {
            line-height: 1.6;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            font-size: 1rem;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #16a085;
        }
        
        .btn {
            background: #16a085;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #149174;
            transform: translateY(-2px);
        }
        
        .btn-download {
            background: #e74c3c;
        }
        
        .btn-download:hover {
            background: #c0392b;
        }
        
        .files-list {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.1);
            margin-bottom: 10px;
            border-radius: 8px;
        }
        
        .file-item:last-child {
            margin-bottom: 0;
        }
        
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .status-success {
            background: #27ae60;
            color: white;
        }
        
        .status-pending {
            background: #f39c12;
            color: white;
        }
        
        .warning {
            background: rgba(231, 76, 60, 0.2);
            border-right: 4px solid #e74c3c;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .success-message {
            background: rgba(39, 174, 96, 0.2);
            border-right: 4px solid #27ae60;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-mosque"></i> 3abayaDeYacine</h1>
            <p>Installateur automatique de la boutique en ligne</p>
        </div>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $your_email = $_POST['email'];
            $your_whatsapp = $_POST['whatsapp'];
            $your_phone = $_POST['phone'];
            $admin_pass = $_POST['admin_pass'];
            
            // Mettre à jour les variables dans les fichiers
            $files['config.php'] = str_replace(
                ['benaliyacine906@gmail.com', '213669467934', '0669467938', 'Abaya@2024'],
                [$your_email, $your_whatsapp, $your_phone, $admin_pass],
                $files['config.php']
            );
            
            // Créer les dossiers
            if (!file_exists('data')) mkdir('data', 0777, true);
            if (!file_exists('images_upload')) mkdir('images_upload', 0777, true);
            
            // Créer les fichiers
            $success_count = 0;
            $total_files = count($files);
            
            foreach ($files as $filename => $content) {
                if (file_put_contents($filename, $content)) {
                    $success_count++;
                }
            }
            
            // Créer les fichiers JSON vides
            file_put_contents('data/products.json', '[]');
            file_put_contents('data/orders.json', '[]');
            
            // Afficher le message de succès
            ?>
            <div class="success-message">
                <i class="fas fa-check-circle fa-3x" style="color: #27ae60; margin-bottom: 20px;"></i>
                <h2>✅ Installation réussie !</h2>
                <p>Votre boutique a été installée avec succès.</p>
                <p><?php echo $success_count; ?> fichiers créés sur <?php echo $total_files; ?></p>
                
                <div style="margin: 30px 0;">
                    <a href="index.php" class="btn" target="_blank">
                        <i class="fas fa-eye"></i> Voir le site
                    </a>
                    <a href="admin.php" class="btn" target="_blank" style="background: #3498db;">
                        <i class="fas fa-user-cog"></i> Aller à l'admin
                    </a>
                </div>
                
                <div class="warning">
                    <h3><i class="fas fa-key"></i> Informations de connexion :</h3>
                    <p><strong>Admin :</strong> admin.php</p>
                    <p><strong>Utilisateur :</strong> admin</p>
                    <p><strong>Mot de passe :</strong> <?php echo htmlspecialchars($admin_pass); ?></p>
                    <p><strong>⚠️ IMPORTANT :</strong> Notez ce mot de passe !</p>
                </div>
                
                <div style="margin-top: 20px; padding: 15px; background: rgba(0,0,0,0.2); border-radius: 10px;">
                    <h3>📱 Votre site est maintenant prêt :</h3>
                    <p>1. Ajoutez vos produits dans admin.php</p>
                    <p>2. Partagez index.php avec vos clients</p>
                    <p>3. Recevez les commandes sur WhatsApp</p>
                </div>
            </div>
            <?php
        } else {
        ?>
        
        <form method="POST">
            <div class="step">
                <h2><i class="fas fa-cog"></i> Étape 1 : Configuration</h2>
                <div class="step-content">
                    <p>Remplissez vos informations personnelles :</p>
                    
                    <div class="form-group">
                        <label for="email">Votre Email :</label>
                        <input type="email" id="email" name="email" value="benaliyacine906@gmail.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="whatsapp">WhatsApp (avec indicatif 213) :</label>
                        <input type="text" id="whatsapp" name="whatsapp" value="213669467934" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Téléphone :</label>
                        <input type="text" id="phone" name="phone" value="0669467938" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="admin_pass">Mot de passe Admin :</label>
                        <input type="text" id="admin_pass" name="admin_pass" value="Abaya@2024" required>
                        <small style="opacity: 0.8;">Changez ce mot de passe pour plus de sécurité</small>
                    </div>
                </div>
            </div>
            
            <div class="step">
                <h2><i class="fas fa-folder-open"></i> Étape 2 : Fichiers à créer</h2>
                <div class="step-content">
                    <p>Les fichiers suivants seront créés :</p>
                    
                    <div class="files-list">
                        <?php foreach ($files as $filename => $content): ?>
                        <div class="file-item">
                            <span><i class="fas fa-file"></i> <?php echo $filename; ?></span>
                            <span class="status status-pending">À créer</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="warning">
                <h3><i class="fas fa-exclamation-triangle"></i> Important :</h3>
                <p>1. Ce script va créer tous les fichiers du site</p>
                <p>2. Sauvegardez votre mot de passe admin</p>
                <p>3. Testez le site après installation</p>
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-rocket"></i> Installer la boutique
            </button>
        </form>
        
        <div style="margin-top: 30px; text-align: center; opacity: 0.8;">
            <p>Problèmes ? Contactez : benaliyacine906@gmail.com</p>
        </div>
        
        <?php } ?>
    </div>
</body>
</html>
<?php
// Fin du script
?>