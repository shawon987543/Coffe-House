<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="bg-primary text-white py-5 mb-5 text-center"
    style="background: linear-gradient(135deg, #6F4E37 0%, #3E2723 100%);">
    <div class="container">
        <h1 class="display-4 fw-bold">Frequently Asked Questions</h1>
        <p class="lead">Find answers to common questions</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
                <!-- Question 1 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-mdb-toggle="collapse"
                            data-mdb-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            What types of coffee do you offer?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                        data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            We offer a wide variety of premium coffee including single-origin beans, signature blends,
                            espresso, cold brew, and specialty drinks. All our coffee is freshly roasted and sourced
                            from sustainable farms.
                        </div>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                            data-mdb-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            How do I place an order?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                        data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            Simply browse our products, add items to your cart, and proceed to checkout. You'll need to
                            create an account or log in to complete your purchase. We accept various payment methods
                            including credit cards, PayPal, and Razorpay.
                        </div>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                            data-mdb-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            What is your shipping policy?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                        data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            We offer free shipping on orders over $50. Standard shipping takes 3-5 business days.
                            Express shipping is available for an additional fee and delivers within 1-2 business days.
                        </div>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                            data-mdb-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            How do I store my coffee beans?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                        data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            Store your coffee beans in an airtight container in a cool, dark place. Avoid exposure to
                            heat, light, and moisture. For best flavor, use within 2-3 weeks of opening.
                        </div>
                    </div>
                </div>

                <!-- Question 5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                            data-mdb-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            What is your return policy?
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                        data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            We offer a 30-day satisfaction guarantee. If you're not completely satisfied with your
                            purchase, contact us for a full refund or exchange. Coffee must be unopened for returns.
                        </div>
                    </div>
                </div>

                <!-- Question 6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                            data-mdb-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                            Do you offer subscriptions?
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                        data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes! We offer monthly subscription plans where you can receive your favorite coffee
                            delivered automatically. Subscribers enjoy 10% off all orders and free shipping.
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <p class="text-muted">Still have questions?</p>
                <a href="contact.php" class="btn btn-primary btn-rounded">Contact Us</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>