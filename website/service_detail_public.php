<?php
session_start();
$navOpen = isset($_COOKIE['sideNavOpen']) && $_COOKIE['sideNavOpen'] === '1';
require_once '../config/db.php';

// Logged-in users order from the full page. Set this to service_detail.php's path
// (relative to this file) and logged-in visitors, e.g. right after login, get sent there.
$member_page = '../pages/website/service_detail.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id === 0) {
    header("Location: sub-main.php");
    exit;
}

if ($member_page !== '' && isset($_SESSION['user_id'])) {
    header("Location: " . $member_page . "?id=" . $product_id);
    exit;
}

// Fetch product details
$query = "SELECT id, product_name, category, price FROM products_offered WHERE id = ?";
$stmt = $inventory->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: sub-main.php");
    exit;
}

// Category -> ink colour + home-page catalog tab (mirrors the catalog on the home page)
$ink_map = [
    'Offset Printing'  => ['ink' => 'black',   'anchor' => 'offset'],
    'Digital Printing' => ['ink' => 'cyan',    'anchor' => 'digital'],
    'RISO Printing'    => ['ink' => 'magenta', 'anchor' => 'riso'],
    'Riso Printing'    => ['ink' => 'magenta', 'anchor' => 'riso'],
    'Other Services'   => ['ink' => 'yellow',  'anchor' => 'other'],
];
$cat_meta = $ink_map[$product['category']] ?? ['ink' => 'black', 'anchor' => 'services'];

// Collect up to 5 product images: service-ID.jpg, service-ID-1.jpg ...
$product_images = [];
for ($i = 0; $i < 5; $i++) {
    $suffix = $i > 0 ? '-' . $i : '';
    $image_path = "../assets/images/services/service-" . $product['id'] . $suffix . ".jpg";

    if (file_exists($image_path)) {
        $product_images[] = [
            'path' => $image_path,
            'alt' => $product['product_name'] . ($i > 0 ? ' - View ' . ($i + 1) : ''),
            'index' => $i
        ];
    }
}

// If no images found, use placeholder
if (empty($product_images)) {
    $product_images[] = [
        'path' => "https://via.placeholder.com/500x500/2c5aa0/ffffff?text=Product+Image",
        'alt' => $product['product_name'],
        'index' => 0
    ];
}

$main_image = $product_images[0];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - Active Media Designs & Printing</title>
    <link rel="icon" type="image/png" href="../assets/images/plainlogo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/service_detail.css">
</head>

<body>
    <!-- Side Pill Navigation -->
    <nav class="side-nav" id="sideNav" aria-label="Primary">
        <ul class="side-nav-list<?php echo $navOpen ? ' active' : ' suppress-hover'; ?>">
            <li class="has-sub">
                <a href="main.php"><i class="fas fa-home"></i><span class="side-nav-label">Home</span></a>
                <ul class="side-nav-sub" aria-label="Printing services">
                    <li><a href="sub-main.php#offset" data-service="offset"><span class="side-nav-dot" data-ink="black" aria-hidden="true"></span><span class="side-nav-label">Offset Printing</span></a></li>
                    <li><a href="sub-main.php#digital" data-service="digital"><span class="side-nav-dot" data-ink="cyan" aria-hidden="true"></span><span class="side-nav-label">Digital Printing</span></a></li>
                    <li><a href="sub-main.php#riso" data-service="riso"><span class="side-nav-dot" data-ink="magenta" aria-hidden="true"></span><span class="side-nav-label">RISO Printing</span></a></li>
                    <li><a href="sub-main.php#other" data-service="other"><span class="side-nav-dot" data-ink="yellow" aria-hidden="true"></span><span class="side-nav-label">Other Services</span></a></li>
                </ul>
            </li>
            <li><a href="sub-ai_image.php"><i class="fas fa-robot"></i><span class="side-nav-label">AI Services</span></a></li>
            <li><a href="sub-about.php"><i class="fas fa-info-circle"></i><span class="side-nav-label">About</span></a></li>
            <li><a href="sub-contact.php"><i class="fas fa-phone"></i><span class="side-nav-label">Contact</span></a></li>

            <li class="side-nav-divider"></li>

            <li><a href="../accounts/login.php" class="log"><i class="fas fa-right-to-bracket"></i><span class="side-nav-label">Login</span></a></li>
            <li><a href="../accounts/customer.php" class="sign"><i class="fas fa-user-plus"></i><span class="side-nav-label">Sign Up</span></a></li>
        </ul>
    </nav>

    <!-- Product detail -->
    <main class="pd-page" data-ink="<?php echo $cat_meta['ink']; ?>">
        <div class="pd-shell">
            <nav class="pd-crumbs" aria-label="Breadcrumb">
                <a href="sub-main.php">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="sub-main.php#<?php echo $cat_meta['anchor']; ?>"><?php echo htmlspecialchars($product['category']); ?></a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page"><?php echo htmlspecialchars($product['product_name']); ?></span>
            </nav>


            <!-- Product overview + login prompt (this page is for guests only) -->
            <div class="pd-top">
                <section class="pd-gallery" aria-label="Product images">
                    <div class="pd-proof">
                        <div class="pd-proof__sheet">
                            <img src="<?php echo htmlspecialchars($main_image['path']); ?>" alt="<?php echo htmlspecialchars($main_image['alt']); ?>" class="main-image" id="mainImage">
                        </div>
                    </div>

                    <?php if (count($product_images) > 1): ?>
                        <div class="pd-thumbs">
                            <?php foreach ($product_images as $index => $image): ?>
                                <img src="<?php echo htmlspecialchars($image['path']); ?>"
                                    alt="Thumbnail <?php echo $index + 1; ?>"
                                    class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>"
                                    role="button" tabindex="0"
                                    onclick="changeImage(this)"
                                    onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }"
                                    data-image-index="<?php echo $index; ?>">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <div class="pd-config">
                    <header class="pd-head">
                        <span class="pd-cat"><span class="reg-mark"></span><?php echo htmlspecialchars($product['category']); ?></span>
                        <h1 class="pd-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                        <p class="pd-price"><span class="pd-price__from">From</span><span class="pd-price__amt">₱<?php echo number_format($product['price'], 2); ?></span></p>
                    </header>

                    <div class="login-prompt">
                        <div class="login-message">
                            <i class="fas fa-info-circle"></i>
                            <h3>Please login to place an order</h3>
                            <p>You need to be logged in to customize and add items to your cart.</p>
                        </div>
                        <div class="hero-actions">
                            <a href="../accounts/login.php?redirect=<?php echo urlencode('service_detail_public.php?id=' . $product['id']); ?>" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Login to Order
                            </a>
                            <a href="../accounts/customer.php" class="btn btn-secondary">
                                <i class="fas fa-user-plus"></i> Sign Up for Free!
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>AMDP</h3>
                    <p>Professional printing services with quality, speed, and precision for all your business needs.</p>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/profile.php?id=100063881538670"><i class="fab fa-facebook-f"></i></a>
                        <a href=""><i class="fab fa-twitter"></i></a>
                        <a href=""><i class="fab fa-instagram"></i></a>
                        <a href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="sub-main.php#offset">Offset Printing</a></li>
                        <li><a href="sub-main.php#digital">Digital Printing</a></li>
                        <li><a href="sub-main.php#riso">RISO Printing</a></li>
                        <li><a href="sub-main.php#other">Other Services</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="sub-about.php">About Us</a></li>
                        <li><a href="sub-about.php">Our Team</a></li>
                        <li><a href="sub-about.php">Careers</a></li>
                        <li><a href="sub-about.php">Testimonials</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="sub-contact.php">Contact Us</a></li>
                        <li><a href="sub-contact.php">FAQ</a></li>
                        <li><a href="sub-contact.php">Shipping Info</a></li>
                        <li><a href="sub-contact.php">Returns</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i>Fausta Rd Lucero St Mabolo, Malolos, Philippines</li>
                        <li><i class="fas fa-phone"></i> (044) 796-4101</li>
                        <li><i class="fas fa-envelope"></i> activemediaprint@gmail.com</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="copyright">
                    <p>&copy; 2025 Active Media Designs & Printing. All rights reserved.</p>
                </div>
                <div class="footer-links">
                    <a href="">Privacy Policy</a>
                    <a href="">Terms of Service</a>
                    <a href="">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script>
        // Swap the main gallery image when a thumbnail is clicked
        function changeImage(element) {
            document.getElementById('mainImage').src = element.src;
            document.querySelectorAll('.thumbnail').forEach(function(thumb) {
                thumb.classList.remove('active');
            });
            element.classList.add('active');
        }
    </script>
</body>

</html>