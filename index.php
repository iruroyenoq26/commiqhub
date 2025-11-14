<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CommiqHub Florist - Fresh Flowers & Arrangements | Local Flower Delivery</title>
    <meta name="description" content="CommiqHub Florist offers beautiful fresh flower arrangements, bouquets, and floral designs for all occasions. Professional flower delivery service with expert florists creating stunning arrangements for weddings, birthdays, and special events.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #fefefe;
        }

        .nav-container-x9k2 {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-m4p7 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section-b8n3 {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .nav-menu-r5t1 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-item-q7w9 a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-item-q7w9 a:hover {
            color: #f1c40f;
        }

        .hero-section-d3f6 {
            background: linear-gradient(rgba(46, 204, 113, 0.8), rgba(39, 174, 96, 0.8)), url('https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero-content-k8l2 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-v6n4 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle-j9m1 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-z2x8 {
            background: #f39c12;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-z2x8:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }

        .services-section-a4h7 {
            padding: 80px 0;
            background: #ecf0f1;
        }

        .container-p1s5 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title-u3y6 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .services-grid-e7r9 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service-card-w5t2 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .service-card-w5t2:hover {
            transform: translateY(-5px);
        }

        .service-icon-n8k4 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .about-section-l6m9 {
            padding: 80px 0;
            background: white;
        }

        .about-grid-c2v7 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text-f9h3 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-x4j8 {
            border-radius: 15px;
            overflow: hidden;
        }

        .about-image-x4j8 img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .history-section-g1p4 {
            padding: 80px 0;
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            color: white;
        }

        .timeline-container-s7q2 {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-h5k9 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .timeline-year-m3n6 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #f1c40f;
            margin-bottom: 0.5rem;
        }

        .specialties-section-r8t5 {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .specialties-grid-d4w1 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .specialty-card-y7u3 {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            border-left: 5px solid #27ae60;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .reviews-section-k9l6 {
            padding: 80px 0;
            background: #2c3e50;
            color: white;
        }

        .reviews-grid-b3v8 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review-card-i5x2 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
        }

        .review-stars-o6z4 {
            color: #f1c40f;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .reviewer-name-q8m7 {
            font-weight: bold;
            margin-top: 1rem;
            color: #f39c12;
        }

        .process-section-a2c9 {
            padding: 80px 0;
            background: white;
        }

        .process-steps-n4h1 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .process-step-e7j5 {
            text-align: center;
            padding: 2rem;
        }

        .step-number-t9k3 {
            background: #27ae60;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .footer-section-p7s1 {
            background: #34495e;
            color: white;
            padding: 60px 0 20px;
        }

        .footer-grid-v5n8 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column-x1m4 h3 {
            color: #f39c12;
            margin-bottom: 1rem;
        }

        .contact-info-z6q2 a {
            color: white;
            text-decoration: none;
        }

        .contact-info-z6q2 a:hover {
            color: #f39c12;
        }

        .footer-bottom-l8r3 {
            border-top: 1px solid #7f8c8d;
            padding-top: 2rem;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .popup-overlay-j4k7 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .popup-content-m9n2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .popup-close-b5t8 {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        .care-section-f3g6 {
            padding: 80px 0;
            background: linear-gradient(135deg, #ff7675, #fd79a8);
            color: white;
        }

        .care-tips-h7j2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .care-tip-k4l9 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        @media (max-width: 768px) {
            .nav-menu-r5t1 {
                display: none;
            }
            
            .hero-title-v6n4 {
                font-size: 2.5rem;
            }
            
            .about-grid-c2v7 {
                grid-template-columns: 1fr;
            }
            
            .footer-bottom-l8r3 {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-x9k2">
        <div class="nav-wrapper-m4p7">
            <a href="#home" class="logo-section-b8n3">CommiqHub Florist</a>
            <ul class="nav-menu-r5t1">
                <li class="nav-item-q7w9"><a href="#home">Home</a></li>
                <li class="nav-item-q7w9"><a href="#services">Services</a></li>
                <li class="nav-item-q7w9"><a href="#about">About</a></li>
                <li class="nav-item-q7w9"><a href="#history">History</a></li>
                <li class="nav-item-q7w9"><a href="#specialties">Specialties</a></li>
                <li class="nav-item-q7w9"><a href="#process">Process</a></li>
                <li class="nav-item-q7w9"><a href="#care">Care Tips</a></li>
                <li class="nav-item-q7w9"><a href="#reviews">Reviews</a></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section-d3f6">
        <div class="hero-content-k8l2">
            <h1 class="hero-title-v6n4">Beautiful Flowers for Every Occasion</h1>
            <p class="hero-subtitle-j9m1">Creating stunning floral arrangements that bring joy and beauty to your special moments</p>
            <a href="#services" class="cta-button-z2x8">Explore Our Services</a>
        </div>
    </section>

    <section id="services" class="services-section-a4h7">
        <div class="container-p1s5">
            <h2 class="section-title-u3y6">Our Floral Services</h2>
            <div class="services-grid-e7r9">
                <div class="service-card-w5t2">
                    <div class="service-icon-n8k4">🌹</div>
                    <h3>Wedding Arrangements</h3>
                    <p>Create magical moments with our exquisite wedding flower arrangements. From bridal bouquets to ceremony decorations, we craft each piece with love and attention to detail.</p>
                </div>
                <div class="service-card-w5t2">
                    <div class="service-icon-n8k4">🎂</div>
                    <h3>Birthday Bouquets</h3>
                    <p>Celebrate special birthdays with vibrant and cheerful flower arrangements. Our colorful bouquets are perfect for making someone's day extra special.</p>
                </div>
                <div class="service-card-w5t2">
                    <div class="service-icon-n8k4">🏢</div>
                    <h3>Corporate Events</h3>
                    <p>Enhance your business events with professional floral arrangements. We provide elegant centerpieces and decorative displays for conferences and corporate gatherings.</p>
                </div>
                <div class="service-card-w5t2">
                    <div class="service-icon-n8k4">🚚</div>
                    <h3>Same Day Delivery</h3>
                    <p>Need flowers urgently? Our same-day delivery service ensures your fresh arrangements reach their destination on time, every time.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section-l6m9">
        <div class="container-p1s5">
            <h2 class="section-title-u3y6">About CommiqHub Florist</h2>
            <div class="about-grid-c2v7">
                <div class="about-text-f9h3">
                    <p>At CommiqHub Florist, we believe that flowers have the power to transform any space and touch hearts in the most meaningful ways. Our team of skilled florists combines traditional techniques with modern creativity to produce arrangements that exceed expectations.</p>
                    
                    <p>We source our flowers from trusted local growers and international suppliers, ensuring that every bloom is fresh, vibrant, and long-lasting. Our commitment to quality extends beyond just the flowers – we take pride in our customer service and attention to every detail.</p>
                    
                    <p>Whether you're celebrating a milestone, expressing sympathy, or simply brightening someone's day, we're here to help you convey your emotions through the natural beauty of flowers.</p>
                </div>
                <div class="about-image-x4j8">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Florist arranging flowers">
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-section-g1p4">
        <div class="container-p1s5">
            <h2 class="section-title-u3y6">Our Journey Through Time</h2>
            <div class="timeline-container-s7q2">
                <div class="timeline-item-h5k9">
                    <div class="timeline-year-m3n6">2018</div>
                    <h3>The Beginning</h3>
                    <p>CommiqHub Florist was founded by Sarah Martinez, a passionate florist with over 15 years of experience. Starting from a small studio, we began serving our local community with handcrafted arrangements.</p>
                </div>
                <div class="timeline-item-h5k9">
                    <div class="timeline-year-m3n6">2019</div>
                    <h3>Growing Recognition</h3>
                    <p>Our dedication to quality earned us recognition in the local business community. We expanded our team and began offering specialized services for weddings and corporate events.</p>
                </div>
                <div class="timeline-item-h5k9">
                    <div class="timeline-year-m3n6">2021</div>
                    <h3>Digital Expansion</h3>
                    <p>Adapting to changing times, we launched our online ordering system and contactless delivery service, making it easier for customers to enjoy our beautiful arrangements safely.</p>
                </div>
                <div class="timeline-item-h5k9">
                    <div class="timeline-year-m3n6">2024</div>
                    <h3>Community Leader</h3>
                    <p>Today, we're proud to be one of the most trusted florists in the area, serving hundreds of satisfied customers and continuing to innovate in floral design.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties" class="specialties-section-r8t5">
        <div class="container-p1s5">
            <h2 class="section-title-u3y6">Our Specialties</h2>
            <div class="specialties-grid-d4w1">
                <div class="specialty-card-y7u3">
                    <h3>Seasonal Collections</h3>
                    <p>We create unique arrangements that celebrate each season, incorporating the freshest blooms and natural elements that reflect the beauty of spring, summer, fall, and winter.</p>
                </div>
                <div class="specialty-card-y7u3">
                    <h3>Custom Designs</h3>
                    <p>Our talented designers work closely with you to create personalized arrangements that match your vision, color preferences, and the specific message you want to convey.</p>
                </div>
                <div class="specialty-card-y7u3">
                    <h3>Sympathy Arrangements</h3>
                    <p>During difficult times, we provide compassionate service and create respectful, beautiful arrangements that offer comfort and express your heartfelt condolences.</p>
                </div>
                <div class="specialty-card-y7u3">
                    <h3>Holiday Decorations</h3>
                    <p>Transform your space for holidays with our festive floral decorations. From Valentine's Day to Christmas, we create arrangements that capture the spirit of celebration.</p>
                </div>
                <div class="specialty-card-y7u3">
                    <h3>Plant Care Services</h3>
                    <p>Beyond cut flowers, we offer a selection of potted plants and provide expert advice on plant care to help you maintain a thriving indoor garden.</p>
                </div>
                <div class="specialty-card-y7u3">
                    <h3>Event Styling</h3>
                    <p>Our comprehensive event styling services include consultation, design, setup, and coordination to ensure your special event is beautifully decorated from start to finish.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-a2c9">
        <div class="container-p1s5">
            <h2 class="section-title-u3y6">How We Work</h2>
            <div class="process-steps-n4h1">
                <div class="process-step-e7j5">
                    <div class="step-number-t9k3">1</div>
                    <h3>Consultation</h3>
                    <p>We listen to your needs, preferences, and budget to understand exactly what you're looking for in your floral arrangement.</p>
                </div>
                <div class="process-step-e7j5">
                    <div class="step-number-t9k3">2</div>
                    <h3>Design</h3>
                    <p>Our expert florists create a custom design plan, selecting the perfect flowers, colors, and style to match your vision.</p>
                </div>
                <div class="process-step-e7j5">
                    <div class="step-number-t9k3">3</div>
                    <h3>Creation</h3>
                    <p>Using only the freshest flowers, we carefully craft your arrangement with attention to every detail and artistic element.</p>
                </div>
                <div class="process-step-e7j5">
                    <div class="step-number-t9k3">4</div>
                    <h3>Delivery</h3>
                    <p>We ensure your beautiful arrangement is delivered fresh and on time, whether it's for pickup or our reliable delivery service.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="care" class="care-section-f3g6">
        <div class="container-p1s5">
            <h2 class="section-title-u3y6">Flower Care Tips</h2>
            <div class="care-tips-h7j2">
                <div class="care-tip-k4l9">
                    <h3>🌡️ Temperature Control</h3>
                    <p>Keep your flowers in a cool environment away from direct sunlight, heating vents, and drafts. Room temperature water is ideal for most flower types.</p>
                </div>
                <div class="care-tip-k4l9">
                    <h3>✂️ Regular Trimming</h3>
                    <p>Trim stems at an angle under running water every 2-3 days. This helps flowers absorb water more effectively and extends their lifespan.</p>
                </div>
                <div class="care-tip-k4l9">
                    <h3>💧 Fresh Water</h3>
                    <p>Change the water completely every few days and clean the vase to prevent bacteria buildup that can shorten flower life.</p>
                </div>
                <div class="care-tip-k4l9">
                    <h3>🍃 Remove Wilted Parts</h3>
                    <p>Remove any wilted or dead leaves and flowers promptly to prevent them from affecting the healthy parts of your arrangement.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section-k9l6">
        <div class="container-p1s5">
            <h2 class="section-title-u3y6">What Our Customers Say</h2>
            <div class="reviews-grid-b3v8">
                <div class="review-card-i5x2">
                    <div class="review-stars-o6z4">★★★★★</div>
                    <p>"The wedding arrangements were absolutely stunning! Sarah and her team exceeded all our expectations. Every detail was perfect, and our guests couldn't stop complimenting the beautiful flowers."</p>
                    <div class="reviewer-name-q8m7">- Emily Johnson</div>
                </div>
                <div class="review-card-i5x2">
                    <div class="review-stars-o6z4">★★★★★</div>
                    <p>"I've been ordering from CommiqHub Florist for years, and they never disappoint. The quality is consistently excellent, and their customer service is outstanding. Highly recommended!"</p>
                    <div class="reviewer-name-q8m7">- Michael Chen</div>
                </div>
                <div class="review-card-i5x2">
                    <div class="review-stars-o6z4">★★★★★</div>
                    <p>"The sympathy arrangement they created for my grandmother's service was beautiful and respectful. They handled everything with such care and compassion during a difficult time."</p>
                    <div class="reviewer-name-q8m7">- Lisa Rodriguez</div>
                </div>
                <div class="review-card-i5x2">
                    <div class="review-stars-o6z4">★★★★★</div>
                    <p>"Same-day delivery saved the day when I forgot my anniversary! The bouquet was gorgeous and arrived exactly when promised. My wife was thrilled!"</p>
                    <div class="reviewer-name-q8m7">- David Thompson</div>
                </div>
                <div class="review-card-i5x2">
                    <div class="review-stars-o6z4">★★★★★</div>
                    <p>"The corporate event arrangements were professional and elegant. They really enhanced the atmosphere of our conference. Great attention to detail and reliable service."</p>
                    <div class="reviewer-name-q8m7">- Amanda Foster</div>
                </div>
                <div class="review-card-i5x2">
                    <div class="review-stars-o6z4">★★★★★</div>
                    <p>"I love their seasonal collections! Each arrangement tells a story and captures the essence of the season perfectly. The creativity and artistry are remarkable."</p>
                    <div class="reviewer-name-q8m7">- Robert Kim</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section-p7s1">
        <div class="container-p1s5">
            <div class="footer-grid-v5n8">
                <div class="footer-column-x1m4">
                    <h3>Contact Information</h3>
                    <div class="contact-info-z6q2">
                        <p>📍 1247 Blossom Street, Garden District</p>
                        <p>📞 <a href="tel:+15559876543">(555) 987-6543</a></p>
                        <p>✉️ <a href="mailto:info@commiqhub.com">info@commiqhub.com</a></p>
                        <p>🕒 Mon-Sat: 8AM-7PM, Sun: 10AM-5PM</p>
                    </div>
                </div>
                <div class="footer-column-x1m4">
                    <h3>Our Services</h3>
                    <ul style="list-style: none;">
                        <li>Wedding Arrangements</li>
                        <li>Birthday Bouquets</li>
                        <li>Corporate Events</li>
                        <li>Same Day Delivery</li>
                        <li>Custom Designs</li>
                    </ul>
                </div>
                <div class="footer-column-x1m4">
                    <h3>About Us</h3>
                    <p>CommiqHub Florist has been creating beautiful floral arrangements for over 6 years. We're committed to quality, creativity, and exceptional customer service.</p>
                </div>
                <div class="footer-column-x1m4">
                    <h3>Follow Us</h3>
                    <p>Stay connected for the latest floral trends, seasonal collections, and special offers.</p>
                </div>
            </div>
            <div class="footer-bottom-l8r3">
                <p>© 2024 CommiqHub Florist. All rights reserved.</p>
                <div>
                    <a href="#" onclick="showPrivacyPolicy()" style="color: white; margin-right: 1rem;">Privacy Policy</a>
                    <a href="#" onclick="showTermsOfService()" style="color: white;">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy Popup -->
    <div id="privacyPopup" class="popup-overlay-j4k7">
        <div class="popup-content-m9n2">
            <button class="popup-close-b5t8" onclick="closePopup('privacyPopup')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Last updated: December 2024</strong></p>
            
            <h3>Information We Collect</h3>
            <p>We collect information you provide directly to us, such as when you place an order, contact us, or sign up for our newsletter. This may include your name, email address, phone number, delivery address, and payment information.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to process your orders, communicate with you about your purchases, provide customer support, and improve our services. We may also use your information to send you promotional materials if you have opted in to receive them.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties except as described in this policy. We may share your information with service providers who assist us in operating our business, such as payment processors and delivery services.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at info@commiqhub.com or (555) 987-6543.</p>
        </div>
    </div>

    <!-- Terms of Service Popup -->
    <div id="termsPopup" class="popup-overlay-j4k7">
        <div class="popup-content-m9n2">
            <button class="popup-close-b5t8" onclick="closePopup('termsPopup')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Last updated: December 2024</strong></p>
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using CommiqHub Florist services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Order and Payment Terms</h3>
            <p>All orders are subject to availability and confirmation of the order price. Payment must be made in full at the time of ordering. We accept major credit cards and electronic payments. Orders may be cancelled up to 2 hours before scheduled delivery time.</p>
            
            <h3>Delivery Policy</h3>
            <p>We make every effort to deliver orders on the requested date and time. However, delivery times are estimates and may vary due to weather conditions, traffic, or other unforeseen circumstances. Same-day delivery orders must be placed before 2:00 PM.</p>
            
            <h3>Product Quality</h3>
            <p>We guarantee the freshness and quality of our flowers at the time of delivery. Due to the natural characteristics of flowers, slight variations in color and appearance may occur. We reserve the right to make substitutions of equal or greater value when necessary.</p>
            
            <h3>Refund and Return Policy</h3>
            <p>If you are not satisfied with your order, please contact us within 24 hours of delivery. We will work with you to resolve any issues. Refunds or replacements will be provided at our discretion based on the circumstances.</p>
            
            <h3>Limitation of Liability</h3>
            <p>CommiqHub Florist shall not be liable for any indirect, incidental, special, or consequential damages arising from the use of our services or products.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these terms, please contact us at info@commiqhub.com or (555) 987-6543.</p>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Show Privacy Policy popup
        function showPrivacyPolicy() {
            document.getElementById('privacyPopup').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // Show Terms of Service popup
        function showTermsOfService() {
            document.getElementById('termsPopup').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // Close popup function
        function closePopup(popupId) {
            document.getElementById(popupId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close popup when clicking outside
        window.addEventListener('click', function(event) {
            const privacyPopup = document.getElementById('privacyPopup');
            const termsPopup = document.getElementById('termsPopup');
            
            if (event.target === privacyPopup) {
                closePopup('privacyPopup');
            }
            if (event.target === termsPopup) {
                closePopup('termsPopup');
            }
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.service-card-w5t2, .specialty-card-y7u3, .review-card-i5x2, .care-tip-k4l9, .process-step-e7j5');
            
            animateElements.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });
        });

        // Mobile menu toggle (basic implementation)
        function toggleMobileMenu() {
            const menu = document.querySelector('.nav-menu-r5t1');
            menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
        }

        // Add mobile menu button for smaller screens
        if (window.innerWidth <= 768) {
            const navWrapper = document.querySelector('.nav-wrapper-m4p7');
            const mobileMenuBtn = document.createElement('button');
            mobileMenuBtn.innerHTML = '☰';
            mobileMenuBtn.style.cssText = `
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
                display: block;
            `;
            mobileMenuBtn.onclick = toggleMobileMenu;
            navWrapper.appendChild(mobileMenuBtn);
        }

        // Form validation and interaction enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to cards
            const cards = document.querySelectorAll('.service-card-w5t2, .specialty-card-y7u3, .review-card-i5x2');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Add click tracking for analytics (placeholder)
            const ctaButton = document.querySelector('.cta-button-z2x8');
            if (ctaButton) {
                ctaButton.addEventListener('click', function() {
                    // Analytics tracking code would go here
                    console.log('CTA button clicked');
                });
            }
        });

        // Lazy loading for images
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        // Performance optimization
        window.addEventListener('load', function() {
            // Remove loading states
            document.body.classList.add('loaded');
            
            // Initialize any additional features after page load
            console.log('CommiqHub Florist website loaded successfully');
        });

        // Add scroll-to-top functionality
        let scrollToTopBtn = document.createElement('button');
        scrollToTopBtn.innerHTML = '↑';
        scrollToTopBtn.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
            cursor: pointer;
            display: none;
            z-index: 1000;
            transition: all 0.3s ease;
        `;

        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        document.body.appendChild(scrollToTopBtn);

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.style.display = 'block';
            } else {
                scrollToTopBtn.style.display = 'none';
            }
        });

        // Add keyboard navigation support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePopup('privacyPopup');
                closePopup('termsPopup');
            }
        });

        // Add focus management for accessibility
        const focusableElements = 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])';

        function trapFocus(element) {
            const focusableContent = element.querySelectorAll(focusableElements);
            const firstFocusableElement = focusableContent[0];
            const lastFocusableElement = focusableContent[focusableContent.length - 1];

            document.addEventListener('keydown', function(e) {
                let isTabPressed = e.key === 'Tab' || e.keyCode === 9;

                if (!isTabPressed) {
                    return;
                }

                if (e.shiftKey) {
                    if (document.activeElement === firstFocusableElement) {
                        lastFocusableElement.focus();
                        e.preventDefault();
                    }
                } else {
                    if (document.activeElement === lastFocusableElement) {
                        firstFocusableElement.focus();
                        e.preventDefault();
                    }
                }
            });
        }
    </script>

    <!-- Schema.org structured data for SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Florist",
        "name": "CommiqHub Florist",
        "description": "Professional florist offering fresh flower arrangements, bouquets, and floral designs for all occasions including weddings, birthdays, and corporate events.",
        "url": "https://commiqhub.com",
        "telephone": "+15559876543",
        "email": "info@commiqhub.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "1247 Blossom Street",
            "addressLocality": "Garden District",
            "addressCountry": "US"
        },
        "openingHours": [
            "Mo-Sa 08:00-19:00",
            "Su 10:00-17:00"
        ],
        "priceRange": "$$",
        "serviceArea": {
            "@type": "GeoCircle",
            "geoMidpoint": {
                "@type": "GeoCoordinates",
                "latitude": "40.7128",
                "longitude": "-74.0060"
            },
            "geoRadius": "25000"
        },
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Floral Services",
            "itemListElement": [
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Wedding Arrangements",
                        "description": "Custom wedding flower arrangements and bridal bouquets"
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Birthday Bouquets",
                        "description": "Colorful birthday flower arrangements and bouquets"
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Corporate Events",
                        "description": "Professional floral arrangements for business events"
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Same Day Delivery",
                        "description": "Fast flower delivery service within the same day"
                    }
                }
            ]
        },
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "4.9",
            "reviewCount": "127"
        },
        "founder": {
            "@type": "Person",
            "name": "Sarah Martinez"
        },
        "foundingDate": "2018"
    }
    </script>
</body>
</html>
