<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="bg-dark text-white py-5 mb-5 text-center"
    style="background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);">
    <div class="container">
        <h1 class="display-4 fw-bold">Terms of Service</h1>
        <p class="lead">Last updated: <?php echo date('F d, Y'); ?></p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h3 class="mb-4">1. Acceptance of Terms</h3>
                    <p>By accessing and using Coffee House's website and services, you accept and agree to be bound by
                        the terms and provision of this agreement.</p>

                    <h3 class="mb-4 mt-5">2. Use License</h3>
                    <p>Permission is granted to temporarily download one copy of the materials on Coffee House's website
                        for personal, non-commercial transitory viewing only. This is the grant of a license, not a
                        transfer of title, and under this license you may not:</p>
                    <ul>
                        <li>Modify or copy the materials</li>
                        <li>Use the materials for any commercial purpose or for any public display</li>
                        <li>Attempt to reverse engineer any software contained on Coffee House's website</li>
                        <li>Remove any copyright or other proprietary notations from the materials</li>
                    </ul>

                    <h3 class="mb-4 mt-5">3. Product Information</h3>
                    <p>We strive to provide accurate product descriptions and pricing. However, we do not warrant that
                        product descriptions, pricing, or other content is accurate, complete, reliable, current, or
                        error-free.</p>

                    <h3 class="mb-4 mt-5">4. Orders and Payment</h3>
                    <p>All orders are subject to acceptance and availability. We reserve the right to refuse or cancel
                        any order for any reason. Payment must be received in full before orders are processed.</p>

                    <h3 class="mb-4 mt-5">5. Shipping and Delivery</h3>
                    <p>We aim to ship orders within 1-2 business days. Delivery times may vary based on location and
                        shipping method selected. Coffee House is not responsible for delays caused by shipping
                        carriers.</p>

                    <h3 class="mb-4 mt-5">6. Returns and Refunds</h3>
                    <p>We offer a 30-day satisfaction guarantee on unopened products. Refunds will be processed within
                        5-7 business days of receiving the returned item.</p>

                    <h3 class="mb-4 mt-5">7. Limitation of Liability</h3>
                    <p>Coffee House shall not be liable for any damages arising out of the use or inability to use our
                        products or services, even if we have been notified of the possibility of such damages.</p>

                    <h3 class="mb-4 mt-5">8. Privacy</h3>
                    <p>Your use of Coffee House's website is also governed by our Privacy Policy. Please review our
                        Privacy Policy to understand our practices.</p>

                    <h3 class="mb-4 mt-5">9. Changes to Terms</h3>
                    <p>We reserve the right to modify these terms at any time. Changes will be effective immediately
                        upon posting to the website. Your continued use of the service constitutes acceptance of the
                        modified terms.</p>

                    <h3 class="mb-4 mt-5">10. Contact Information</h3>
                    <p>If you have any questions about these Terms of Service, please contact us at:</p>
                    <p>
                        <strong>Email:</strong> hello@coffeehouse.com<br>
                        <strong>Phone:</strong> +1 (555) 123-4567
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>