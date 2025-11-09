<?php
require_once __DIR__ . '/includes/header.php';
?>

<style>
    .about-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 40px 0;
        margin: -30px -15px 0 -15px;
    }
    .about-header {
        text-align: center;
        margin-bottom: 50px;
        padding: 30px 0;
    }
    .about-header h1 {
        font-size: 3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 15px;
    }
    .about-header p {
        font-size: 1.2rem;
        color: #666;
    }
    .feature-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
        overflow: hidden;
        background: white;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
    }
    .feature-card .card-body {
        padding: 30px;
    }
    .feature-card h4 {
        color: #667eea;
        font-weight: 600;
        margin-bottom: 15px;
    }
    .feature-card i {
        font-size: 2.5rem;
        color: #667eea;
        margin-bottom: 15px;
    }
    .mission-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        margin-bottom: 40px;
    }
    .mission-card .card-body {
        padding: 40px;
    }
    .mission-card h3 {
        font-weight: 700;
        margin-bottom: 20px;
    }
    .mission-card p {
        font-size: 1.1rem;
        line-height: 1.8;
    }
    .offer-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
    }
    .offer-card .card-body {
        padding: 40px;
    }
    .offer-card h3 {
        color: #667eea;
        font-weight: 700;
        margin-bottom: 25px;
    }
    .offer-card ul {
        list-style: none;
        padding: 0;
    }
    .offer-card li {
        padding: 10px 0;
        font-size: 1rem;
        border-bottom: 1px solid #dee2e6;
    }
    .offer-card li:last-child {
        border-bottom: none;
    }
    .offer-card i {
        color: #20bf6b;
        font-size: 1.2rem;
        margin-right: 10px;
    }
    .why-choose {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }
    .why-choose h3 {
        color: #667eea;
        font-weight: 700;
        margin-bottom: 25px;
    }
    .why-choose ul {
        list-style: none;
        padding: 0;
    }
    .why-choose li {
        padding: 15px 0;
        font-size: 1.05rem;
        border-left: 4px solid #667eea;
        padding-left: 20px;
        margin-bottom: 10px;
        background: #f8f9fa;
        border-radius: 5px;
    }
    .why-choose strong {
        color: #667eea;
    }
    .contact-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
    }
    .contact-card .card-body {
        padding: 40px;
    }
    .contact-card h3 {
        font-weight: 700;
        margin-bottom: 20px;
    }
    .contact-card p {
        font-size: 1.05rem;
        margin-bottom: 20px;
    }
    .contact-card i {
        font-size: 1.3rem;
        margin-right: 10px;
    }
    .cta-section {
        text-align: center;
        padding: 50px 0;
    }
    .cta-btn {
        padding: 18px 50px;
        font-size: 1.2rem;
        font-weight: 600;
        border-radius: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        transition: all 0.3s ease;
    }
    .cta-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
    }
    .icon-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<div class="about-page">
    <div class="container">
        <div class="about-header">
            <h1><i class="bi bi-heart-pulse-fill icon-gradient"></i> About MedicoShop</h1>
            <p>Your trusted partner in healthcare delivery</p>
        </div>
        
        <div class="card mission-card">
            <div class="card-body">
                <h3><i class="bi bi-heart-pulse"></i> Our Mission</h3>
                <p>
                    MedicoShop is dedicated to providing convenient and reliable access to quality medical products 
                    and healthcare essentials. We understand that health is wealth, and our mission is to make 
                    healthcare products easily accessible to everyone, delivered right to your doorstep.
                </p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history"></i>
                        <h4>24/7 Availability</h4>
                        <p>
                            Shop anytime, anywhere. Our online platform is available round the clock, ensuring 
                            you can order essential medical supplies whenever you need them.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <i class="bi bi-truck"></i>
                        <h4>Fast Delivery</h4>
                        <p>
                            We prioritize quick and safe delivery of your orders. Our efficient logistics network 
                            ensures your medical products reach you in perfect condition and on time.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-check"></i>
                        <h4>Quality Assured</h4>
                        <p>
                            All products on MedicoShop are sourced from trusted manufacturers and suppliers. 
                            We verify authenticity and quality to ensure you receive genuine medical products.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <i class="bi bi-cash-coin"></i>
                        <h4>Affordable Pricing</h4>
                        <p>
                            We believe healthcare should be accessible to all. Our competitive pricing ensures 
                            you get the best value for essential medical supplies and healthcare products.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card offer-card">
            <div class="card-body">
                <h3><i class="bi bi-bag-check"></i> What We Offer</h3>
                <div class="row">
                    <div class="col-md-4">
                        <ul>
                            <li><i class="bi bi-check-circle-fill"></i> Prescription Medicines</li>
                            <li><i class="bi bi-check-circle-fill"></i> Over-the-Counter Drugs</li>
                            <li><i class="bi bi-check-circle-fill"></i> Medical Equipment</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <ul>
                            <li><i class="bi bi-check-circle-fill"></i> Personal Care Products</li>
                            <li><i class="bi bi-check-circle-fill"></i> Women & Baby Care</li>
                            <li><i class="bi bi-check-circle-fill"></i> Health Supplements</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <ul>
                            <li><i class="bi bi-check-circle-fill"></i> First Aid Supplies</li>
                            <li><i class="bi bi-check-circle-fill"></i> Surgical Items</li>
                            <li><i class="bi bi-check-circle-fill"></i> Wellness Products</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="why-choose">
            <h3><i class="bi bi-people"></i> Why Choose MedicoShop?</h3>
            <ul>
                <li><strong>Convenience:</strong> Browse and order from the comfort of your home</li>
                <li><strong>Wide Selection:</strong> Extensive range of medical and healthcare products</li>
                <li><strong>Secure Payments:</strong> Multiple payment options with secure transactions</li>
                <li><strong>Expert Support:</strong> Customer service team ready to assist you</li>
                <li><strong>Privacy:</strong> Discreet packaging and secure handling of your orders</li>
                <li><strong>Easy Returns:</strong> Hassle-free return policy for your peace of mind</li>
            </ul>
        </div>

        <div class="card contact-card">
            <div class="card-body">
                <h3><i class="bi bi-envelope"></i> Contact Us</h3>
                <p>
                    Have questions or need assistance? Our customer support team is here to help!
                </p>
                <p class="mb-2"><i class="bi bi-telephone-fill"></i> <strong>Mobile:</strong> +91-98765-43210</p>
                <p class="mb-2"><i class="bi bi-phone-fill"></i> <strong>Landline:</strong> 011-2847-5631</p>
                <p class="mb-2"><i class="bi bi-envelope-at-fill"></i> <strong>Email:</strong> support@medicoshop.com</p>
                <p class="mb-0"><i class="bi bi-geo-alt-fill"></i> <strong>Address:</strong> Shop No. 12, First Floor, Medical Plaza, Green Park Main Market, New Delhi - 110016, India</p>
            </div>
        </div>

        <div class="cta-section">
            <a href="products.php" class="btn btn-primary cta-btn">
                <i class="bi bi-cart-fill"></i> Start Shopping
            </a>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</div>
<footer class="footer mt-0 bg-dark text-white">
    <div class="text-center p-4">
        <p class="mb-0">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></p>
        <p class="mb-0"><small>Your Health, Our Priority</small></p>
    </div>
</footer>
</body>
</html>