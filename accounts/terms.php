<?php
$c = require __DIR__ . '/legal-config.php';
$h = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions - <?= $h($c['business']) ?></title>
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
                <h1 class="section-title">Terms &amp; Conditions</h1>
                <p class="section-subtitle">Welcome to <?= $h($c['business']) ?> (&ldquo;<?= $h($c['short']) ?>,&rdquo; &ldquo;we,&rdquo; &ldquo;us&rdquo;), a printing and design business based in Malolos, Bulacan, Philippines, operating since 2010. By creating an account, requesting a quotation, placing an order, or otherwise using our website and online services (the &ldquo;Services&rdquo;), you agree to these Terms and Conditions. If you do not agree, please do not use the Services.</p>
            </div>
        </div>
    </section>

    <!-- Contents -->
    <section class="about-section legal-toc-section hide">
        <div class="container">
            <nav class="legal-toc" aria-label="Contents">
                <a href="#accounts"><span>1</span> Accounts</a>
                <a href="#quotes"><span>2</span> Quotations and pricing</a>
                <a href="#orders"><span>3</span> Orders and job orders</a>
                <a href="#files"><span>4</span> Your files and content</a>
                <a href="#payment"><span>5</span> Payment</a>
                <a href="#production"><span>6</span> Production and delivery</a>
                <a href="#returns"><span>7</span> Quality, reprints and refunds</a>
                <a href="#chat"><span>8</span> Chat and communications</a>
                <a href="#ai"><span>9</span> AI Design Tools</a>
                <a href="#conduct"><span>10</span> Acceptable use</a>
                <a href="#ip"><span>11</span> Intellectual property</a>
                <a href="#liability"><span>12</span> Limitation of liability</a>
                <a href="#privacy"><span>13</span> Privacy</a>
                <a href="#changes"><span>14</span> Changes and termination</a>
                <a href="#law"><span>15</span> Governing law</a>
                <a href="#contact"><span>16</span> Contact</a>
            </nav>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="accounts">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 1</span>
                <h2 class="section-title">Accounts</h2>
                <ul>
                    <li>You must provide accurate information and a valid email address. Your email is used as your login and to verify your account.</li>
                    <li>You must be at least 18 years old, or have the consent of a parent or guardian, to create an account or place an order.</li>
                    <li>You are responsible for keeping your password confidential and for all activity under your account. Tell us immediately if you suspect unauthorized use.</li>
                    <li>Accounts may be registered as a personal customer or a company customer. If you register for a company, you confirm that you are authorized to act and place orders on its behalf.</li>
                    <li>We may suspend or close accounts that are inaccurate, inactive, or used in breach of these Terms.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="quotes">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 2</span>
                <h2 class="section-title">Quotations and pricing</h2>
                <ul>
                    <li>Quotations, including those from our online Quotation Simulator, are <strong>estimates</strong> based on the details you enter (product type, size, quantity, materials, finishing, and similar).</li>
                    <li>The final price is confirmed by our staff and may change if your files, specifications, or quantities differ from what was quoted, or if material costs change.</li>
                    <li>Unless stated otherwise, quotations are valid for a limited period, which our staff will tell you when confirming.</li>
                    <li>Design services are billed separately from printing costs, and we will provide a quote before starting any design work.</li>
                    <li>Prices are in Philippine Pesos (PHP) and, unless stated, are exclusive of delivery fees and applicable taxes.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="orders">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 3</span>
                <h2 class="section-title">Orders and job orders</h2>
                <ul>
                    <li>An order is accepted only when we confirm it (for example, by issuing a job order or reply from our staff). Submitting a request does not guarantee acceptance.</li>
                    <li>Please review specifications, spelling, colors, sizes, quantities and contact details before approving. <strong>Once you approve a proof or confirm the order, you are responsible for any errors in the approved content.</strong></li>
                    <li>Changes or cancellations after production has started may not be possible, or may be charged for work and materials already used.</li>
                    <li>Custom and personalized items are made specifically for you and are generally non-cancellable once production begins.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="files">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 4</span>
                <h2 class="section-title">Your files and content</h2>
                <ul>
                    <li>You confirm that you own, or have permission to use, all text, images, logos, and designs you send us, and that printing them does not infringe anyone&rsquo;s rights.</li>
                    <li>We may refuse any job that contains unlawful, defamatory, obscene, counterfeit, or infringing material, or that is intended to deceive (for example, forged documents or IDs).</li>
                    <li>You are responsible for keeping your own copies. We may delete files after a reasonable period following completion of your order.</li>
                    <li>We accept PDF, JPG, JPEG, PNG and PSD files. For best results, send high-resolution PDFs (300 DPI) or vector or layered files. Our team can help you prepare files for printing.</li>
                    <li>Print-ready quality depends on your files (resolution, bleed, color mode). Colors on screen may differ slightly from the printed result.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="payment">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 5</span>
                <h2 class="section-title">Payment</h2>
                <ul>
                    <li>Payment terms (for example, a down payment before production and the balance before release) will be stated in your quotation or job order.</li>
                    <li>We may hold completed items until payment is received in full.</li>
                    <li>Accepted payment methods will be communicated by our staff. Please keep your proof of payment.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="production">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 6</span>
                <h2 class="section-title">Production and delivery</h2>
                <ul>
                    <li>Standard printing jobs typically take <strong>3 to 5 business days</strong>, and large or complex projects may take <strong>7 to 10 business days</strong>. Rush service may be available for an additional fee. We will give a specific timeline when we confirm your quotation.</li>
                    <li>Production and delivery dates are estimates. We will make reasonable efforts to meet them but are not liable for delays caused by events beyond our control, such as supplier shortages, equipment failure, weather, power or network outages, or government restrictions.</li>
                    <li>Items not claimed within a reasonable period after we notify you may be subject to storage charges or disposal, as communicated at the time of your order.</li>
                    <li>We offer pick-up at our shop during business hours (<?= $h($c['hours']) ?>), local delivery, and nationwide shipping through third-party carriers. Local delivery is free for orders within a 20-kilometer radius; other delivery and shipping fees will be confirmed by our staff.</li>
                    <li>For delivery, risk passes to you when the item is handed to you or to the courier.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="returns">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 7</span>
                <h2 class="section-title">Quality, reprints and refunds</h2>
                <ul>
                    <li>Please inspect your order upon receipt and report any defect or discrepancy with our approved specifications within <strong>[3] days</strong> of receipt, with photos where possible.</li>
                    <li>If an item is defective due to our error, we will reprint or correct it, or refund the affected portion at our discretion.</li>
                    <li>We are not responsible for errors in content you approved, minor color variations, or slight variations in size or quantity that are normal in the printing industry (typically within a small percentage).</li>
                    <li>Nothing in this section limits your rights under the Consumer Act of the Philippines (R.A. 7394) or other applicable law.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="chat">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 8</span>
                <h2 class="section-title">Chat and communications</h2>
                <ul>
                    <li>Our website chat lets you message our staff about quotations and orders. Please be respectful and do not send sensitive information such as card numbers or passwords.</li>
                    <li>Chat messages may be stored and reviewed by authorized staff to serve you, keep records of agreed specifications, and improve our service.</li>
                    <li>We may email you about your account, verification, quotations, and order status. These are service messages needed to operate your account.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="ai">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 9</span>
                <h2 class="section-title">AI Design Tools</h2>
                <ul>
                    <li>Our AI design tools let you generate images and designs from text prompts. Results are produced automatically and may be inaccurate, unexpected, or similar to other outputs. They are not guaranteed to be unique.</li>
                    <li>You are responsible for your prompts and for reviewing the generated design before ordering. Do not enter prompts that ask for unlawful, infringing, hateful, sexual, or deceptive content, or that use real people&rsquo;s names or likenesses without permission. We may refuse to print such designs.</li>
                    <li>As between you and us, you may use the designs you generate for your print orders, subject to these Terms and the terms of the underlying AI provider. We make no promise that an AI-generated design can be protected by copyright or trademark.</li>
                    <li>Prompts and generated images are processed by a third-party AI provider to produce the result. Please do not include personal or confidential information in your prompts. See our <a href="privacy.php">Privacy Policy</a>.</li>
                    <li>We may limit usage of the AI tools to keep the service fair and available.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="conduct">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 10</span>
                <h2 class="section-title">Acceptable use</h2>
                <p>You agree not to: attempt to gain unauthorized access to the Services or other users&rsquo; accounts; interfere with or overload the website; upload malware; scrape or copy the site in bulk; use the Services for unlawful purposes; or impersonate another person.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="ip">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 11</span>
                <h2 class="section-title">Intellectual property</h2>
                <p>The website, our logo, templates, and original designs are owned by <?= $h($c['business']) ?> or its licensors. You may not copy or reuse them without permission. Designs we create for you are transferred to you upon full payment unless we agree otherwise in writing, but we may display finished work in our portfolio unless you ask us not to.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="liability">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 12</span>
                <h2 class="section-title">Limitation of liability</h2>
                <p>To the extent permitted by law, the Services are provided &ldquo;as is.&rdquo; Our total liability for any claim relating to an order is limited to the amount you paid for that order. We are not liable for indirect or consequential losses such as lost profits, missed events or deadlines, or loss of data.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="privacy">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 13</span>
                <h2 class="section-title">Privacy</h2>
                <p>We handle your personal data in accordance with the Data Privacy Act of 2012 (R.A. 10173). Please read our <a href="privacy.php">Privacy Policy</a> to learn what we collect and how we use it.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="changes">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 14</span>
                <h2 class="section-title">Changes and termination</h2>
                <p>We may update these Terms from time to time. The &ldquo;Last updated&rdquo; date above shows the latest version, and continued use of the Services after an update means you accept it. You may stop using the Services or request closure of your account at any time. We may suspend or terminate access if you breach these Terms.</p>
            </div>
        </div>
    </section>

    <section class="about-section section-tint legal-section hide" id="law">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 15</span>
                <h2 class="section-title">Governing law</h2>
                <p>These Terms are governed by the laws of the Republic of the Philippines. Any dispute that cannot be settled amicably shall be brought before the proper courts of Malolos City, Bulacan, to the exclusion of other venues, unless mandatory law provides otherwise.</p>
            </div>
        </div>
    </section>

    <section class="about-section legal-section hide" id="contact">
        <div class="container">
            <div class="prose-block legal-prose">
                <span class="section-eyebrow"><span class="reg-mark"></span> Section 16</span>
                <h2 class="section-title">Contact</h2>
                <p><?= $h($c['business']) ?><br><?= $h($c['address']) ?><br>Email: <?= $h($c['email']) ?><br>Phone: <?= $h($c['phone']) ?><br>Hours: <?= $h($c['hours']) ?></p>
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