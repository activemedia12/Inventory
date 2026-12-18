<?php
$c = require __DIR__ . '/legal-config.php';
$h = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - <?= $h($c['business']) ?></title>
    <link rel="icon" type="image/png" href="../assets/images/plainlogo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/main.css">
    <noscript>
        <style>
            .hide {
                opacity: 1;
                filter: none;
                transform: none
            }
        </style>
    </noscript>
</head>

<body class="legal-page">
    <!-- Top bar -->
    <div class="legal-top">
        <a href="../website/sub-main.php" class="auth-brandmark">
            <img src="../assets/images/plainlogo.png" alt="Active Media Designs Logo">
            AMDP Website
        </a>
        <a href="javascript:history.back()" class="auth-backlink"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <!-- Hero -->
    <section class="about-hero hide">
        <div class="container">
            <div class="section-header legal-head">
                <span class="section-eyebrow"><span class="reg-mark"></span> Effective <?= $h($c['effective']) ?> &middot; Last updated <?= $h($c['updated']) ?></span>
                <h1 class="section-title">Privacy Policy</h1>
                <p class="section-subtitle"><?= $h($c['business']) ?> (&ldquo;<?= $h($c['short']) ?>,&rdquo; &ldquo;we,&rdquo; &ldquo;us&rdquo;) respects your privacy. This policy explains what personal data we collect through our website and services, why we collect it, how we protect it, and the rights you have under the <strong>Data Privacy Act of 2012 (Republic Act No. 10173)</strong>, its Implementing Rules and Regulations, and the issuances of the National Privacy Commission (NPC).</p>
            </div>
        </div>
    </section>

    <!-- Contents -->
    <section class="about-section legal-toc-section hide">
        <div class="container">
            <nav class="legal-toc" aria-label="Contents">
                <a href="#collect"><span>1</span> Data we collect</a>
                <a href="#why"><span>2</span> Why we use it</a>
                <a href="#basis"><span>3</span> Legal basis</a>
                <a href="#share"><span>4</span> Sharing and disclosure</a>
                <a href="#cookies"><span>5</span> Cookies and sessions</a>
                <a href="#retention"><span>6</span> Retention</a>
                <a href="#security"><span>7</span> Security</a>
                <a href="#rights"><span>8</span> Your rights</a>
                <a href="#minors"><span>9</span> Minors</a>
                <a href="#breach"><span>10</span> Data breaches</a>
                <a href="#changes"><span>11</span> Changes</a>
                <a href="#contact"><span>12</span> Contact and complaints</a>
            </nav>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="collect">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 1</span>
                <h2 class="section-title">Data we collect</h2>
                <ul>
                    <li><strong>Account data:</strong> email address (used as your username), password (stored only as a secure hash, never in plain text), and email verification status and tokens.</li>
                    <li><strong>Contact and order data:</strong> your name (or company name for company accounts), phone number, delivery or billing address, and the product specifications, quantities, cart items, quotations, and job order details you submit.</li>
                    <li><strong>Files you upload:</strong> artwork, logos, photos, and documents sent for printing or design. These may contain personal data about you or others.</li>
                    <li><strong>AI design tool data:</strong> the text prompts you enter and the images or designs generated from them.</li>
                    <li><strong>Chat data:</strong> messages you send through our website chat, with timestamps.</li>
                    <li><strong>Payment records:</strong> proof or reference of payment and amounts. We do not store full card details on this website.</li>
                    <li><strong>Technical data:</strong> IP address, browser type, device information, and session data generated when you use the site.</li>
                </ul>
                <p>We collect this directly from you, and automatically through your use of the site. We do not intentionally collect sensitive personal information (such as health, religion, or government ID numbers) unless it is part of a job you ask us to print, in which case we handle it only for that job.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="why">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 2</span>
                <h2 class="section-title">Why we use it</h2>
                <ul>
                    <li>To create and secure your account, including sending verification and account emails.</li>
                    <li>To prepare quotations, process orders and job orders, produce and deliver your items, and handle payments.</li>
                    <li>To generate designs when you use our AI design tools.</li>
                    <li>To communicate with you about your orders, answer chat inquiries, and provide support.</li>
                    <li>To keep records for accounting, tax, and legal compliance.</li>
                    <li>To prevent fraud, abuse, and unauthorized access, and to maintain and improve the website.</li>
                </ul>
                <p>We do not sell your personal data and we do not use it for third-party advertising.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="basis">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 3</span>
                <h2 class="section-title">Legal basis</h2>
                <p>We process personal data based on your <strong>consent</strong> (for example, when you register and accept this policy), the need to perform a <strong>contract</strong> with you (fulfilling your order), compliance with a <strong>legal obligation</strong> (such as tax and bookkeeping rules), and our <strong>legitimate interests</strong> in running and securing our business, as permitted by Section 12 of the Data Privacy Act. You may withdraw consent at any time, though this may limit our ability to serve you.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="share">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 4</span>
                <h2 class="section-title">Sharing and disclosure</h2>
                <p>Only authorized staff who need the data to do their job can access it. We share data with others only when necessary:</p>
                <ul>
                    <li><strong>Service providers:</strong> web hosting, email delivery (SMTP/email service used to send verification and order emails), and couriers or delivery partners, under obligations to protect your data.</li>
                    <li><strong>AI provider:</strong> prompts you submit to our AI design tools are sent to a third-party AI service to generate images. Please do not include personal or confidential information in prompts.</li>
                    <li><strong>Payment channels:</strong> banks or e-wallets you choose to pay through.</li>
                    <li><strong>Authorities:</strong> when required by law, court order, or lawful government request.</li>
                </ul>
                <p>If you are using our services from outside the Philippines, note that some providers may process data outside the country; we require them to keep it protected.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="cookies">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 5</span>
                <h2 class="section-title">Cookies and sessions</h2>
                <p>We use session cookies to keep you logged in and to make forms and chat work. These are essential to the site. We may use basic, non-advertising analytics to understand site performance. Our pages also load resources from third parties, such as Google Fonts, Font Awesome (via cdnjs), and an embedded Google Map on the Contact page. These providers may receive your IP address and browser details when the page loads and handle them under their own policies. You can block cookies in your browser, but parts of the site (such as login) may not work.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="retention">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 6</span>
                <h2 class="section-title">Retention</h2>
                <p>We keep personal data only as long as needed for the purposes above. Account data is kept while your account is active. Order and payment records are kept for the period required by Philippine tax and accounting rules. Uploaded files and chat logs are kept for a limited period after your order is completed, then securely deleted or anonymized. Unverified accounts and expired verification tokens may be removed periodically.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="security">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 7</span>
                <h2 class="section-title">Security</h2>
                <p>We use reasonable organizational, physical, and technical measures to protect your data, including hashed passwords, access controls limited to authorized staff, time-limited email verification links, and secure (HTTPS) connections. No system is completely secure, so please use a strong, unique password and keep it private.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="rights">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 8</span>
                <h2 class="section-title">Your rights</h2>
                <p>Under the Data Privacy Act you have the right to:</p>
                <ul>
                    <li><strong>Be informed</strong> about how your data is processed.</li>
                    <li><strong>Access</strong> the personal data we hold about you.</li>
                    <li><strong>Object</strong> to processing, including withdrawing consent.</li>
                    <li><strong>Rectify</strong> inaccurate or incomplete data.</li>
                    <li><strong>Erasure or blocking</strong> of data that is outdated, unlawfully obtained, or no longer necessary.</li>
                    <li><strong>Data portability</strong>, where applicable, to obtain your data in a commonly used format.</li>
                    <li><strong>Claim damages</strong> for inaccurate, incomplete, outdated, false, or unlawfully obtained data or unauthorized use.</li>
                    <li><strong>File a complaint</strong> with the National Privacy Commission.</li>
                </ul>
                <p>To exercise these rights, email us at the address in Section 12. We may ask you to verify your identity first and will respond within a reasonable time. Some data we must keep to meet legal obligations.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="minors">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 9</span>
                <h2 class="section-title">Minors</h2>
                <p>Our services are intended for adults. If you are under 18, please use the site only with the involvement of a parent or guardian. If you believe a minor has given us data without consent, contact us and we will delete it.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="breach">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 10</span>
                <h2 class="section-title">Data breaches</h2>
                <p>If a personal data breach occurs that is likely to put you at risk of serious harm, we will notify the National Privacy Commission and affected individuals within 72 hours of knowledge, as required by law.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="changes">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 11</span>
                <h2 class="section-title">Changes</h2>
                <p>We may update this policy. The &ldquo;Last updated&rdquo; date shows the current version. For material changes, we will post a notice on the site or email you.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="contact">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 12</span>
                <h2 class="section-title">Contact and complaints</h2>
                <p><strong>Data Protection Officer / Privacy contact:</strong> <?= $h($c['dpo_name']) ?><br>
                    Email: <?= $h($c['dpo_email']) ?><br>
                    <?= $h($c['business']) ?>, <?= $h($c['address']) ?><br>
                    Phone: <?= $h($c['phone']) ?><br>
                    Hours: <?= $h($c['hours']) ?></p>
                <p>If you are not satisfied with our response, you may lodge a complaint with the <a href="https://privacy.gov.ph">National Privacy Commission</a>.</p>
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
                        <a href="https://www.facebook.com/profile.php?id=100063881538670" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="../website/about.php">About Us</a></li>
                        <li><a href="terms.php">Terms &amp; Conditions</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="../website/contact.php">Contact Us</a></li>
                        <li><a href="../website/contact.php">FAQ</a></li>
                        <li><a href="../website/contact.php">Shipping Info</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> <?= $h($c['address']) ?></li>
                        <li><i class="fas fa-phone"></i> <?= $h($c['phone']) ?></li>
                        <li><i class="fas fa-envelope"></i> <?= $h($c['email']) ?></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="copyright">
                    <p>&copy; <?= date('Y') ?> Active Media Designs &amp; Printing. All rights reserved.</p>
                </div>
                <div class="footer-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="terms.php">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (function() {
            var els = document.querySelectorAll('.hide');
            if (!('IntersectionObserver' in window)) {
                els.forEach(function(el) {
                    el.classList.add('show');
                });
                return;
            }
            var io = new IntersectionObserver(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('show');
                        io.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0,
                rootMargin: '0px 0px -6% 0px'
            });
            els.forEach(function(el) {
                io.observe(el);
            });
        })();
    </script>
</body>

</html>