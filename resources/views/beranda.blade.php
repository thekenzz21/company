<!DOCTYPE html>
<html lang="in">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AletraSoft</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>
<body>
    <header id="mainHeader">
        <div class="container">
            <nav>
                <div class="logo"><i class="fas fa-cube"></i> AletraSoft</div>
                <div class="nav-toggle" id="navToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <ul id="navMenu">
                    <li><a href="#about">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#timeline">Timeline</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#properties">Properties</a></li>
                    <li><a href="#testimonials">Testimonial</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>The Future is <br> Coded</h1>
            <p>Visionary coding, real impact.</p>
            <a href="#about" class="hero-btn">Learn More</a>
        </div>
        <div class="scroll-down" onclick="window.scrollTo({top: window.innerHeight-80, behavior:'smooth'})">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <section class="about-us" id="about">
        <div class="container">
            <h2>About Us</h2>
            <p>AletraSoft is a human-driven software studio committed to building powerful, modern, and scalable digital solutions. We combine creativity with technology to empower businesses and individuals in the digital era.</p>
        </div>
    </section>

    <section class="features-section" id="features">
        <div class="container">
            <div class="feature-card">
                <i class="fas fa-bolt"></i>
                <h4>Fast & Reliable</h4>
                <p>Our solutions are built for speed, reliability, and scalability to support your business growth.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h4>Secure by Design</h4>
                <p>Security is our priority. We implement best practices to keep your data and systems safe.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-mobile-alt"></i>
                <h4>Mobile Ready</h4>
                <p>All our products are optimized for mobile, ensuring a seamless experience on any device.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-users"></i>
                <h4>Dedicated Support</h4>
                <p>Our support team is always ready to help you, from onboarding to post-launch.</p>
            </div>
        </div>
    </section>

    <section class="timeline-section" id="timeline">
        <div class="container">
            <h2>Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <strong>2019</strong><br>
                        AletraSoft founded by passionate developers.
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-content">
                        <strong>2020</strong><br>
                        Launched our first SaaS product for SMEs.
                    </div>
                </div>
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <strong>2022</strong><br>
                        Expanded to mobile app and cloud solutions.
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-content">
                        <strong>2024</strong><br>
                        Serving clients internationally with innovative tech.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-properties" id="services">
        <div class="container">
            <div class="our-services">
                <h2>Our Services</h2>
                <ul>
                    <li>Custom Software Development</li>
                    <li>Mobile App Development</li>
                    <li>Website Development</li>
                    <li>Cloud Integrations</li>
                    <li>Cybersecurity Solutions</li>
                </ul>
            </div>
            <div class="service-images">
                <img src="{{ asset('images/Rectangle 7.jpg') }}" alt="Custom Software Development">
                <img src="{{ asset('images/Rectangle 6.jpg') }}" alt="Mobile App Development">
                <img src="{{ asset('images/Rectangle 8.jpg') }}" alt="Website Development">
            </div>
        </div>
    </section>

    <section class="properties-section" id="properties">
        <div class="container">
            <h2>Properties</h2>
            <p>Explore our exclusive collection of modern, smart, and sustainable properties—each thoughtfully designed to elevate your living and working experience. From sleek apartments to innovative commercial spaces, discover environments where design, technology, and sustainability come together seamlessly.</p>
            <div class="property-images">
                <div class="property-card">
                    <img src="{{ asset('images/Rectangle 7.2.jpg') }}" alt="Modern Apartment">
                    <div class="property-info">
                        <h4>Modern Apartment</h4>
                        <p>Smart, stylish, and energy-efficient living spaces for urban professionals.</p>
                    </div>
                </div>
                <div class="property-card">
                    <img src="{{ asset('images/Rectangle 6.2.jpg') }}" alt="Smart Office">
                    <div class="property-info">
                        <h4>Smart Office</h4>
                        <p>Innovative workspaces with IoT integration and collaborative design.</p>
                    </div>
                </div>
                <div class="property-card">
                    <img src="{{ asset('images/Rectangle 8.2.jpg') }}" alt="Sustainable Workspace">
                    <div class="property-info">
                        <h4>Sustainable Workspace</h4>
                        <p>Eco-friendly environments for productivity and well-being.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonial-section" id="testimonials">
        <div class="container">
            <h2>What Our Clients Say</h2>
            <div class="testimonials">
                <div class="testimonial-card">
                    <div class="quote"><i class="fas fa-quote-left"></i></div>
                    <p>"AletraSoft delivered our project on time and exceeded our expectations. Their team is creative and professional!"</p>
                    <div class="author">Rina S.</div>
                    <div class="role">CEO, FinTech Startup</div>
                </div>
                <div class="testimonial-card">
                    <div class="quote"><i class="fas fa-quote-left"></i></div>
                    <p>"The mobile app they built for us is fast, secure, and user-friendly. Highly recommended!"</p>
                    <div class="author">Budi P.</div>
                    <div class="role">Product Manager</div>
                </div>
                <div class="testimonial-card">
                    <div class="quote"><i class="fas fa-quote-left"></i></div>
                    <p>"Support after launch is excellent. AletraSoft always responds quickly and solves our issues."</p>
                    <div class="author">Sarah L.</div>
                    <div class="role">Business Owner</div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section" id="faq">
        <div class="container">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        What industries do you serve?
                        <i class="fas fa-chevron-right"></i>
                    </div>
                    <div class="faq-answer">
                        We serve a wide range of industries including finance, healthcare, education, retail, and more. Our solutions are tailored to each client's unique needs.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        How do I start a project with AletraSoft?
                        <i class="fas fa-chevron-right"></i>
                    </div>
                    <div class="faq-answer">
                        Simply contact us via email or our social media channels. We'll schedule a consultation to discuss your requirements and propose the best solution.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        Do you offer post-launch support?
                        <i class="fas fa-chevron-right"></i>
                    </div>
                    <div class="faq-answer">
                        Yes, we provide comprehensive post-launch support and maintenance to ensure your solution runs smoothly and stays up-to-date.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="newsletter-section" id="newsletter">
        <div class="container">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get the latest updates, tips, and exclusive offers from AletraSoft.</p>
            <form class="newsletter-form" id="newsletterForm" autocomplete="off">
                <input type="email" id="newsletterEmail" placeholder="Your email address" required>
                <button type="submit"><i class="fas fa-paper-plane"></i> Subscribe</button>
            </form>
            <div class="newsletter-success" id="newsletterSuccess">Thank you for subscribing!</div>
        </div>
    </section>

    <button id="backToTop" title="Back to Top"><i class="fas fa-arrow-up"></i></button>

    <footer>
        <div class="container">
            <div class="footer-col">
                <h3>AletraSoft</h3>
                <p>AletraSoft is a human-driven software studio committed to building powerful, modern, and scalable digital solutions. We combine creativity with technology to empower businesses and individuals in the digital era.</p>
            </div>
            <div class="footer-col">
                <h3>Services</h3>
                <ul>
                    <li>Custom Software Development</li>
                    <li>Mobile App Development</li>
                    <li>Website Development</li>
                    <li>Cloud Integrations</li>
                    <li>Cybersecurity Solutions</li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <ul>
                    <li><a href="mailto:support@aletrasoft.com">support@aletrasoft.com</a></li>
                    <li>Telp: +62 823 XXXX XXXX</li>
                    <li>Alamat: Jember, Jawa Timur, Indonesia</li>
                </ul>
                <div class="social-icons">
                    <a href="https://web.facebook.com/profile.php?id=100084230001929"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/kenz_haqi/"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/feed/"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 AletraSoft. All rights reserved.
        </div>
    </footer>
    
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>