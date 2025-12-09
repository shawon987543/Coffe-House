<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="bg-primary text-white py-5 mb-5 text-center"
    style="background: linear-gradient(135deg, #6F4E37 0%, #3E2723 100%);">
    <div class="container">
        <h1 class="display-4 fw-bold">Privacy Policy</h1>
        <p class="lead">Last updated: <?php echo date('F d, Y'); ?></p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h3 class="mb-4">1. Information We Collect</h3>
                    <p>We collect information that you provide directly to us, including:</p>
                    <ul>
                        <li>Name, email address, and contact information</li>
                        <li>Billing and shipping addresses</li>
                        <li>Payment information (processed securely through third-party providers)</li>
                        <li>Order history and preferences</li>
                        <li>Communications with our customer service team</li>
                    </ul>

                    <h3 class="mb-4 mt-5">2. How We Use Your Information</h3>
                    <p>We use the information we collect to:</p>
                    <ul>
                        <li>Process and fulfill your orders</li>
                        <li>Send order confirmations and shipping updates</li>
                        <li>Respond to your questions and provide customer support</li>
                        <li>Send promotional emails (with your consent)</li>
                        <li>Improve our products and services</li>
                        <li>Prevent fraud and enhance security</li>
                    </ul>

                    <h3 class="mb-4 mt-5">3. Information Sharing</h3>
                    <p>We do not sell, trade, or rent your personal information to third parties. We may share your
                        information with:</p>
                    <ul>
                        <li>Service providers who assist in our operations (shipping, payment processing)</li>
                        <li>Law enforcement when required by law</li>
                        <li>Business partners with your explicit consent</li>
                    </ul>

                    <h3 class="mb-4 mt-5">4. Data Security</h3>
                    <p>We implement appropriate technical and organizational measures to protect your personal
                        information against unauthorized access, alteration, disclosure, or destruction. However, no
                        method of transmission over the Internet is 100% secure.</p>

                    <h3 class="mb-4 mt-5">5. Cookies and Tracking</h3>
                    <p>We use cookies and similar tracking technologies to enhance your browsing experience, analyze
                        site traffic, and understand user preferences. You can control cookie settings through your
                        browser.</p>

                    <h3 class="mb-4 mt-5">6. Your Rights</h3>
                    <p>You have the right to:</p>
                    <ul>
                        <li>Access and receive a copy of your personal data</li>
                        <li>Correct inaccurate or incomplete information</li>
                        <li>Request deletion of your personal data</li>
                        <li>Opt-out of marketing communications</li>
                        <li>Object to processing of your personal data</li>
                    </ul>

                    <h3 class="mb-4 mt-5">7. Children's Privacy</h3>
                    <p>Our services are not directed to children under 13. We do not knowingly collect personal
                        information from children under 13. If you believe we have collected such information, please
                        contact us immediately.</p>

                    <h3 class="mb-4 mt-5">8. Changes to Privacy Policy</h3>
                    <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting
                        the new Privacy Policy on this page and updating the "Last updated" date.</p>

                    <h3 class="mb-4 mt-5">9. Contact Us</h3>
                    <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                    <p>
                        <strong>Email:</strong> privacy@coffeehouse.com<br>
                        <strong>Phone:</strong> +1 (555) 123-4567<br>
                        <strong>Address:</strong> 123 Coffee Street, Brewing District, NY 10012
                    </p>

                    <div class="alert alert-info mt-4">
                        <i class="fas fa-shield-alt me-2"></i>
                        <strong>Your privacy matters to us.</strong> We are committed to protecting your personal
                        information and being transparent about our data practices.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>