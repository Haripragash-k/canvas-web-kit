<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Redirect to login if not logged in
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
?>

<style>
.help-page {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 40px 0;
}
.help-header {
    text-align: center;
    margin-bottom: 40px;
}
.help-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}
.help-header p {
    color: #666;
    font-size: 1.1rem;
}
.help-section {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}
.help-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}
.help-section h3 {
    color: #667eea;
    font-weight: 600;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
}
.help-section h3 i {
    margin-right: 12px;
    font-size: 1.5rem;
}
.faq-item {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
}
.faq-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}
.faq-question {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 1.05rem;
}
.faq-answer {
    color: #666;
    line-height: 1.6;
}
.contact-support {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
}
.contact-support h3 {
    color: white;
    margin-bottom: 15px;
}
.contact-support p {
    margin-bottom: 20px;
    opacity: 0.95;
}
.contact-support .btn {
    background: white;
    color: #667eea;
    font-weight: 600;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    transition: all 0.3s ease;
}
.contact-support .btn:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
}
</style>

<div class="help-page">
    <div class="container">
        <div class="help-header">
            <h1>Help Center</h1>
            <p>Find answers to frequently asked questions</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="help-section">
                    <h3><i class="bi bi-cart-check"></i> Ordering</h3>
                    <div class="faq-item">
                        <div class="faq-question">How do I place an order?</div>
                        <div class="faq-answer">Browse our products, click "Add to Cart", then proceed to checkout. You'll need to be logged in to complete your purchase.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Can I modify my order after placing it?</div>
                        <div class="faq-answer">You can cancel or modify your order within 1 hour of placing it. Contact our support team immediately for assistance.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">What payment methods do you accept?</div>
                        <div class="faq-answer">We accept all major credit/debit cards, net banking, UPI, and cash on delivery for eligible orders.</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="help-section">
                    <h3><i class="bi bi-truck"></i> Shipping & Delivery</h3>
                    <div class="faq-item">
                        <div class="faq-question">How long does delivery take?</div>
                        <div class="faq-answer">Standard delivery takes 3-5 business days. Express delivery is available for metro cities (1-2 days).</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Do you deliver nationwide?</div>
                        <div class="faq-answer">Yes, we deliver across India. Shipping charges may vary based on your location.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">How can I track my order?</div>
                        <div class="faq-answer">Visit "My Orders" page to see your order status and tracking information.</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="help-section">
                    <h3><i class="bi bi-arrow-repeat"></i> Returns & Refunds</h3>
                    <div class="faq-item">
                        <div class="faq-question">What is your return policy?</div>
                        <div class="faq-answer">We accept returns within 7 days of delivery for unopened and unused products (excluding medicines and health supplements).</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">How do I initiate a return?</div>
                        <div class="faq-answer">Contact our support team with your order number and reason for return. We'll guide you through the process.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">When will I receive my refund?</div>
                        <div class="faq-answer">Refunds are processed within 5-7 business days after we receive the returned product.</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="help-section">
                    <h3><i class="bi bi-shield-check"></i> Account & Security</h3>
                    <div class="faq-item">
                        <div class="faq-question">How do I reset my password?</div>
                        <div class="faq-answer">Click on "Forgot Password" on the login page and follow the instructions sent to your registered email.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Is my personal information secure?</div>
                        <div class="faq-answer">Yes, we use industry-standard encryption to protect your personal and payment information.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Can I change my registered email?</div>
                        <div class="faq-answer">Yes, you can update your email by contacting our support team with verification details.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-support mt-4">
            <h3><i class="bi bi-headset"></i> Still Need Help?</h3>
            <p>Our support team is here to assist you 24/7</p>
            <a href="feedback.php" class="btn">Contact Support</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
