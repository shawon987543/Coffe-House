<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$msg_sent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    // In a real app, you'd send an email here using mail() or PHPMailer
    $msg_sent = true;
}

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="bg-dark text-white py-5 mb-5 text-center hero-section"
    style="background-image: linear-gradient(rgba(111, 78, 55, 0.8), rgba(62, 39, 35, 0.9)), url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=1500&q=80');">
    <div class="container">
        <h1 class="display-4 fw-bold">Contact Us</h1>
        <p class="lead">We'd love to hear from you.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-0 border h-100">
                <div class="card-body p-4">
                    <h4 class="mb-4">Send us a message</h4>

                    <?php if ($msg_sent): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i> Thank you! Your message has been sent. We'll get back
                            to you shortly.
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div class="form-outline">
                                    <input type="text" id="formName" name="name" class="form-control" required />
                                    <label class="form-label" for="formName">Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="email" id="formEmail" name="email" class="form-control" required />
                                    <label class="form-label" for="formEmail">Email</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-outline mb-4">
                            <input type="text" id="formSubject" name="subject" class="form-control" required />
                            <label class="form-label" for="formSubject">Subject</label>
                        </div>

                        <div class="form-outline mb-4">
                            <textarea class="form-control" id="formMessage" name="message" rows="4" required></textarea>
                            <label class="form-label" for="formMessage">Message</label>
                        </div>

                        <button type="submit" name="send_message" class="btn btn-primary btn-block">Send
                            Message</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-5 mb-4">
            <div class="card text-white h-100 shadow-3-strong"
                style="background: linear-gradient(135deg, #6F4E37 0%, #3E2723 100%);">
                <div class="card-body p-4">
                    <h4 class="mb-4 text-white">Contact Information</h4>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fas fa-map-marker-alt fa-fw me-3 mt-1 fa-lg"></i>
                        <div>
                            <h6 class="fw-bold text-white mb-1">Our Location</h6>
                            <p class="mb-0 opacity-90">123 Coffee Street<br>Brewing District, NY 10012</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fas fa-phone fa-fw me-3 mt-1 fa-lg"></i>
                        <div>
                            <h6 class="fw-bold text-white mb-1">Phone Number</h6>
                            <p class="mb-0 opacity-90">+1 (555) 123-4567</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fas fa-envelope fa-fw me-3 mt-1 fa-lg"></i>
                        <div>
                            <h6 class="fw-bold text-white mb-1">Email Address</h6>
                            <p class="mb-0 opacity-90">hello@coffeehouse.com</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fas fa-clock fa-fw me-3 mt-1 fa-lg"></i>
                        <div>
                            <h6 class="fw-bold text-white mb-1">Opening Hours</h6>
                            <p class="mb-0 opacity-90">Mon - Fri: 7am - 8pm<br>Sat - Sun: 8am - 9pm</p>
                        </div>
                    </div>

                    <!-- Placeholder Map -->
                    <div class="bg-white rounded overflow-hidden" style="height: 200px;">
                        <img src="https://via.placeholder.com/600x400?text=Google+Maps+Placeholder"
                            class="w-100 h-100 object-cover" alt="Map">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>