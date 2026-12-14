<?php
session_start();
$navOpen = isset($_COOKIE['sideNavOpen']) && $_COOKIE['sideNavOpen'] === '1';
require_once '../config/db.php';

/* ------------------------------
   Fetch all products from products_offered
--------------------------------*/
$sql = "SELECT id, product_name, category, price FROM products_offered";
$result = $inventory->query($sql);

// Define product IDs for each category
$offset_ids = [1, 2, 3, 4];
$digital_ids = [7, 8, 9, 10];
$riso_ids   = [13, 14, 15, 16];
$other_ids  = [18, 19, 20, 21];

// Fetch products for each category
$offset_result = $inventory->query("SELECT id, product_name, category, price 
                                    FROM products_offered 
                                    WHERE id IN (" . implode(',', $offset_ids) . ") OR category = 'Offset Printing' 
                                    ORDER BY (id IN (" . implode(',', $offset_ids) . ")) DESC, id 
                                    LIMIT 5");

$digital_result = $inventory->query("SELECT id, product_name, category, price 
                                     FROM products_offered 
                                     WHERE id IN (" . implode(',', $digital_ids) . ") OR category = 'Digital Printing' 
                                     ORDER BY (id IN (" . implode(',', $digital_ids) . ")) DESC, id 
                                     LIMIT 5");

$riso_result = $inventory->query("SELECT id, product_name, category, price 
                                  FROM products_offered 
                                  WHERE id IN (" . implode(',', $riso_ids) . ") OR category = 'RISO Printing' 
                                  ORDER BY (id IN (" . implode(',', $riso_ids) . ")) DESC, id 
                                  LIMIT 5");

$other_result = $inventory->query("SELECT id, product_name, category, price 
                                   FROM products_offered 
                                   WHERE id IN (" . implode(',', $other_ids) . ") OR category = 'Other Services' 
                                   ORDER BY (id IN (" . implode(',', $other_ids) . ")) DESC, id 
                                   LIMIT 5");

if ($result === false) {
    die("Error executing query: " . $inventory->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Media Designs & Printing</title>
    <link rel="icon" type="image/png" href="../assets/images/plainlogo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="../assets/css/main.css">
</head>

<body>
    <!-- Side Pill Navigation -->
    <nav class="side-nav" id="sideNav" aria-label="Primary">
        <ul class="side-nav-list<?php echo $navOpen ? ' active' : ' suppress-hover'; ?>">
            <li class="has-sub">
                <a href="#" class="active"><i class="fas fa-home"></i><span class="side-nav-label">Home</span></a>
                <ul class="side-nav-sub" aria-label="Printing services">
                    <li><a href="#services" data-service="offset"><span class="side-nav-dot" data-ink="black" aria-hidden="true"></span><span class="side-nav-label">Offset Printing</span></a></li>
                    <li><a href="#services" data-service="digital"><span class="side-nav-dot" data-ink="cyan" aria-hidden="true"></span><span class="side-nav-label">Digital Printing</span></a></li>
                    <li><a href="#services" data-service="riso"><span class="side-nav-dot" data-ink="magenta" aria-hidden="true"></span><span class="side-nav-label">RISO Printing</span></a></li>
                    <li><a href="#services" data-service="other"><span class="side-nav-dot" data-ink="yellow" aria-hidden="true"></span><span class="side-nav-label">Other Services</span></a></li>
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

    <!-- Welcome -->
    <section class="welcome" id="welcome">
        <div class="container welcome__inner">
            <div class="welcome__copy">
                <p class="welcome__greeting">Welcome to</p>
                <h1 class="welcome__title">
                    <span><img class="welcome__wordmark" src="../assets/images/active-media-wordmark.png" alt="Active Media" width="671" height="220"></span>
                    <span><img class="welcome__wordmark welcome__wordmark--sub" src="../assets/images/designs-printing-wordmark.png" alt="Designs &amp; Printing" width="689" height="60"></span>
                </h1>
                <div class="welcome__actions">
                    <a href="#services" class="welcome__btn">Browse services<i class="fas fa-arrow-right"></i></a>
                </div>
                <dl class="welcome__facts">
                    <div>
                        <dt>1,000+</dt>
                        <dd>businesses served</dd>
                    </div>
                    <div>
                        <dt>10+</dt>
                        <dd>years in service</dd>
                    </div>
                </dl>
            </div>

            <div class="welcome__logo" id="logo3d">
                <div class="logo3d__shadow" aria-hidden="true"></div>
                <div class="logo3d__enter">
                    <div class="logo3d__scene" id="logoScene">
                        <?php /* stacked, metal-filled copies of the logo shape give the disc a polished rim when it tilts */ ?>
                        <?php $layers = 10; ?>
                        <?php for ($i = 0; $i < $layers; $i++):
                            $t = $i / ($layers - 1); ?>
                            <span class="logo3d__layer" aria-hidden="true" style="--z:<?php echo round(-10 + $t * 19, 2); ?>px;--dk:<?php echo round(0.1 + (1 - $t) * 0.45, 2); ?>"></span>
                        <?php endfor; ?>
                        <img class="logo3d__face" src="../assets/images/plainlogo.png" alt="Active Media Designs &amp; Printing logo">
                        <span class="logo3d__metal" aria-hidden="true"></span>
                        <span class="logo3d__shimmer" aria-hidden="true"><i></i></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Catalog (tabbed) -->
    <section class="catalog-section hide" id="services">
        <div class="container">
            <div class="section-header">
                <span class="section-eyebrow"><span class="reg-mark"></span> Four inks, four crafts</span>
                <h2 class="section-title">Our Printing Services</h2>
                <p class="section-subtitle">Every job starts with the right process, pick a method to see what it's built for.</p>
            </div>

            <div class="catalog-shell">
                <div class="catalog-tabs" role="tablist">
                    <button type="button" class="catalog-tab active" data-target="offset" data-ink="black" role="tab" aria-selected="true">
                        <span class="catalog-tab-icon"><i class="fas fa-industry"></i></span>
                        <span class="catalog-tab-text">
                            <strong>Offset</strong>
                            <small>High-volume runs</small>
                        </span>
                    </button>
                    <button type="button" class="catalog-tab" data-target="digital" data-ink="cyan" role="tab" aria-selected="false">
                        <span class="catalog-tab-icon"><i class="fas fa-print"></i></span>
                        <span class="catalog-tab-text">
                            <strong>Digital</strong>
                            <small>Fast, sharp detail</small>
                        </span>
                    </button>
                    <button type="button" class="catalog-tab" data-target="riso" data-ink="magenta" role="tab" aria-selected="false">
                        <span class="catalog-tab-icon"><i class="fas fa-tint"></i></span>
                        <span class="catalog-tab-text">
                            <strong>RISO</strong>
                            <small>Eco, vibrant texture</small>
                        </span>
                    </button>
                    <button type="button" class="catalog-tab" data-target="other" data-ink="yellow" role="tab" aria-selected="false">
                        <span class="catalog-tab-icon"><i class="fas fa-cogs"></i></span>
                        <span class="catalog-tab-text">
                            <strong>Finishing</strong>
                            <small>Binding & more</small>
                        </span>
                    </button>
                </div>

                <div class="catalog-panels">
                    <?php if ($offset_result && $offset_result->num_rows > 0): ?>
                        <div class="catalog-panel active" id="offset" data-ink="black" role="tabpanel">
                            <div class="products-grid">
                                <?php while ($row = $offset_result->fetch_assoc()): ?>
                                    <div class="product-card">
                                        <div class="product-image">
                                            <span class="category-badge">Offset</span>
                                            <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                <img src="../assets/images/services/service-<?php echo $row['id']; ?>.jpg" alt="<?php echo $row["product_name"]; ?>" loading="lazy" decoding="async">
                                            </a>
                                            <div class="product-overlay">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>" class="btn btn-outline">View Details</a>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                    <?php echo $row["product_name"]; ?>
                                                </a>
                                            </h3>
                                            <div class="product-price">From ₱<?php echo number_format($row["price"], 2); ?></div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($digital_result && $digital_result->num_rows > 0): ?>
                        <div class="catalog-panel" id="digital" data-ink="cyan" role="tabpanel">
                            <div class="products-grid">
                                <?php while ($row = $digital_result->fetch_assoc()): ?>
                                    <div class="product-card">
                                        <div class="product-image">
                                            <span class="category-badge">Digital</span>
                                            <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                <img src="../assets/images/services/service-<?php echo $row['id']; ?>.jpg" alt="<?php echo $row["product_name"]; ?>" loading="lazy" decoding="async">
                                            </a>
                                            <div class="product-overlay">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>" class="btn btn-outline">View Details</a>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                    <?php echo $row["product_name"]; ?>
                                                </a>
                                            </h3>
                                            <div class="product-price">From ₱<?php echo number_format($row["price"], 2); ?></div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($riso_result && $riso_result->num_rows > 0): ?>
                        <div class="catalog-panel" id="riso" data-ink="magenta" role="tabpanel">
                            <div class="products-grid">
                                <?php while ($row = $riso_result->fetch_assoc()): ?>
                                    <div class="product-card">
                                        <div class="product-image">
                                            <span class="category-badge">RISO</span>
                                            <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                <img src="../assets/images/services/service-<?php echo $row['id']; ?>.jpg" alt="<?php echo $row["product_name"]; ?>" loading="lazy" decoding="async">
                                            </a>
                                            <div class="product-overlay">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>" class="btn btn-outline">View Details</a>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                    <?php echo $row["product_name"]; ?>
                                                </a>
                                            </h3>
                                            <div class="product-price">From ₱<?php echo number_format($row["price"], 2); ?></div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($other_result && $other_result->num_rows > 0): ?>
                        <div class="catalog-panel" id="other" data-ink="yellow" role="tabpanel">
                            <div class="products-grid">
                                <?php while ($row = $other_result->fetch_assoc()): ?>
                                    <div class="product-card">
                                        <div class="product-image">
                                            <span class="category-badge">Other</span>
                                            <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                <img src="../assets/images/services/service-<?php echo $row['id']; ?>.jpg" alt="<?php echo $row["product_name"]; ?>" loading="lazy" decoding="async">
                                            </a>
                                            <div class="product-overlay">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>" class="btn btn-outline">View Details</a>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name">
                                                <a href="service_detail_public.php?id=<?php echo $row['id']; ?>">
                                                    <?php echo $row["product_name"]; ?>
                                                </a>
                                            </h3>
                                            <div class="product-price">From ₱<?php echo number_format($row["price"], 2); ?></div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="accordion-wrap">
                    <div id="servicesAccordion"></div>
                    <a href="#all-services" class="view-all services-viewall" id="servicesViewAll" data-category="Offset Printing">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="process-section hide">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">How an Order Comes Together</h2>
                <p class="section-subtitle">From file to finished print, here's what happens after you order</p>
            </div>
            <div class="process-grid">
                <div class="process-step">
                    <span class="step-num">1</span>
                    <h3>Send your files</h3>
                    <p>Upload artwork or request a design from our team, in the format your job needs.</p>
                </div>
                <div class="process-step">
                    <span class="step-num">2</span>
                    <h3>We proof it</h3>
                    <p>You get a digital proof to review colors, layout and stock before anything runs.</p>
                </div>
                <div class="process-step">
                    <span class="step-num">3</span>
                    <h3>We print & finish</h3>
                    <p>Offset, digital or RISO - plus any cutting, binding or lamination the job calls for.</p>
                </div>
                <div class="process-step">
                    <span class="step-num">4</span>
                    <h3>Pickup or delivery</h3>
                    <p>Collect in Malolos or have it shipped to you, tracked from our floor to your door.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- All Services Section -->
    <section id="all-services" class="all-services-section hide">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">All Printing Services</h2>
                <p class="section-subtitle">Browse our complete catalog of printing services</p>
            </div>

            <div class="browse-layout">
                <aside class="filter-sidebar">
                    <div class="search-box">
                        <div class="search-input-wrapper">
                            <input type="text" id="search-input" class="search-input" placeholder="Search services...">
                            <button id="search-btn" class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="filter-group">
                        <label for="category-filter">Category</label>
                        <select id="category-filter" class="filter-select">
                            <option value="all">All Categories</option>
                            <option value="Offset Printing">Offset Printing</option>
                            <option value="Digital Printing">Digital Printing</option>
                            <option value="RISO Printing">RISO Printing</option>
                            <option value="Other Services">Other Services</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="sort-filter">Sort By</label>
                        <select id="sort-filter" class="filter-select">
                            <option value="name">Name (A-Z)</option>
                            <option value="category">Category</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                        </select>
                    </div>
                </aside>

                <div class="products-grid">
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="product-card" data-category="' . $row["category"] . '" data-price="' . (float) $row["price"] . '">';
                            echo '  <div class="product-image">';
                            echo '    <a href="service_detail_public.php?id=' . $row['id'] . '" tabindex="-1" aria-hidden="true">';
                            echo '      <img src="../assets/images/services/service-' . $row['id'] . '.jpg" alt="' . $row["product_name"] . '" loading="lazy" decoding="async">';
                            echo '    </a>';
                            echo '    <span class="product-category">' . $row["category"] . '</span>';
                            echo '  </div>';
                            echo '  <div class="product-info">';
                            echo '    <h3 class="product-name"><a href="service_detail_public.php?id=' . $row['id'] . '">' . $row["product_name"] . '</a></h3>';
                            echo '    <div class="product-foot">';
                            echo '      <div class="product-price"><small>From</small><strong>₱' . number_format($row["price"], 2) . '</strong></div>';
                            echo '      <span class="product-go" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>';
                            echo '    </div>';
                            echo '  </div>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p class='no-results'>No services found in the database.</p>";
                    }

                    // Close connection AFTER processing all results
                    $inventory->close();
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section hide">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Start Your Printing Project?</h2>
                <p>Create an account to place orders and manage your projects</p>
                <div class="hero-actions">
                    <a href="../accounts/login.php" class="btn btn-secondary">Login your Account Now!</a>
                    <a href="../accounts/customer.php" class="btn btn-primary">Sign Up for Free!</a>
                </div>
            </div>
        </div>
    </section>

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
                        <li><a href="#offset">Offset Printing</a></li>
                        <li><a href="#digital">Digital Printing</a></li>
                        <li><a href="#riso">RISO Printing</a></li>
                        <li><a href="#other">Other Services</a></li>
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
        // Home > printing services sub-branch: open the matching catalog tab and scroll to it
        document.querySelectorAll('.side-nav-sub a[data-service]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                var section = document.getElementById('services');
                if (!section) return; // not on the home page: let the link behave normally
                e.preventDefault();
                var tab = document.querySelector('.catalog-tab[data-target="' + link.dataset.service + '"]');
                if (tab) tab.click();
                section.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });
    </script>

</body>

</html>