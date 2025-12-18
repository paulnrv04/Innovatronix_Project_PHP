<?php
session_start();

if (isset($_GET['schedule_success']) && $_GET['schedule_success'] == 'true') {
    unset($_SESSION['schedule_form']);
    unset($_SESSION['schedule_errors']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONTACT - Innovatronix, Inc.</title>
    <link rel="icon" href="assets/logo.jpg">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dark.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .thank-you-popup {
            position: fixed;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #4CAF50;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 300px;
            max-width: 500px;
            animation: slideDown 0.5s ease-out;
        }
        
        .thank-you-popup.error {
            background-color: #f44336;
        }
        
        .thank-you-popup .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            margin-left: 15px;
            padding: 0 5px;
        }
        
        .thank-you-popup .close-btn:hover {
            opacity: 0.8;
        }
        
        @keyframes slideDown {
            from {
                top: -50px;
                opacity: 0;
            }
            to {
                top: 80px;
                opacity: 1;
            }
        }
        
        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }
        
        body.has-popup {
            padding-top: 60px;
        }

        .schedule-message {
            margin: 10px 0;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }
        
        .schedule-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .schedule-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body <?php if(isset($_GET['success']) || isset($_GET['error']) || isset($_GET['schedule_success']) || isset($_GET['schedule_error'])) echo 'class="has-popup"'; ?>>
    <!-- Contact Form Thank You Pop-up Message -->
    <?php if(isset($_GET['success']) && $_GET['success'] == 'true'): ?>
    <div class="thank-you-popup" id="contactThankYouPopup">
        <div>
            <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i>
            Thank you for your message! We'll get back to you soon.
        </div>
        <button class="close-btn" onclick="closePopup('contactThankYouPopup')">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <?php elseif(isset($_GET['error'])): ?>
    <div class="thank-you-popup error" id="contactErrorPopup">
        <div>
            <i class="fa-solid fa-circle-exclamation" style="margin-right: 10px;"></i>
            <?php 
                if($_GET['error'] == 'empty') echo 'Please fill in all fields.';
                elseif($_GET['error'] == 'email') echo 'Please enter a valid email address.';
                elseif($_GET['error'] == 'db') echo 'Sorry, there was a database error. Please try again.';
                else echo 'Sorry, something went wrong. Please try again.';
            ?>
        </div>
        <button class="close-btn" onclick="closePopup('contactErrorPopup')">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <?php endif; ?>

    <!-- Schedule Form Thank You Pop-up Message -->
    <?php if(isset($_GET['schedule_success']) && $_GET['schedule_success'] == 'true'): ?>
    <div class="thank-you-popup" id="scheduleThankYouPopup">
        <div>
            <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i>
            Thank you! Your visit request has been submitted. We will contact you soon to confirm.
        </div>
        <button class="close-btn" onclick="closePopup('scheduleThankYouPopup')">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <?php elseif(isset($_GET['schedule_error'])): ?>
    <div class="thank-you-popup error" id="scheduleErrorPopup">
        <div>
            <i class="fa-solid fa-circle-exclamation" style="margin-right: 10px;"></i>
            <?php 
                if(isset($_SESSION['schedule_errors'])) {
                    echo implode('<br>', $_SESSION['schedule_errors']);
                } else {
                    echo 'Sorry, something went wrong. Please try again.';
                }
            ?>
        </div>
        <button class="close-btn" onclick="closePopup('scheduleErrorPopup')">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <?php endif; ?>

    <header>
        <a href="index.html">
            <div class="logo">
                <source media="(orientation: landscape)" srcset="assets/logo.jpg" width="50" height="50">
                <source media="(orientation: portrait)" srcset="assets/logo.jpg" width="50" height="50">
                <img src="assets/logo.jpg" alt="logo" width="50" height="50">
                <h4>Innovatronix</h4>
            </div>
        </a>

        <nav id="navMenu">
            <a href="index.html">Home</a>
            <a href="index.html#products">Products</a>
            <a href="index.html#blogs">Blog</a>
            <a href="index.html#career">Career</a>
            <a href="#"><b>Contact</b></a>
            <a href="about.html">About</a>
            <button id="themeToggle" class="theme-toggle">🌙</button>
        </nav>

        <div class="hamburger" id="hamburger">
            <i class="fa-solid fa-bars"></i>
        </div>
    </header>

    <!-- CONTACT SECTION -->
    <section class="contact-section" id="contact">
        <h1>Contact</h1><br>

        <div class="contact-wrapper">

            <!-- LEFT: MESSAGE FORM -->
            <div class="contact-card">
                <h2>Send us a Message</h2>

                <form action="process_contact.php" method="POST" id="contact-form">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input id="name" type="text" name="name" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input id="email" type="email" name="email" placeholder="sample@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Your Subject</label>
                        <input id="subject" type="text" name="subject" placeholder="Enter Email Subject" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
                    </div>

                    <button type="submit" class="btn">Send Message</button>
                    <button type="reset" class="btn">Reset</button>
                </form>
            </div>

            <!-- RIGHT: CONTACT INFO -->
            <div class="contact-card info-card">
                <h2>Get in Touch</h2>

                <div class="info-block">
                    <h4>Office Hours</h4>
                    <p>Monday – Friday</p>
                    <p>8:00 AM – 5:00 PM</p>
                </div>

                <div class="info-block">
                    <h4>Address</h4>
                    <p>
                        Km 26 Sumulong Highway<br>
                        The Richdale Subdivision<br>
                        Antipolo, Rizal
                    </p>
                </div>

                <div class="info-block">
                    <h4>Email</h4>
                    <p>info@innovatronix.com</p>
                </div>

                <div class="info-block">
                    <h4>Phone</h4>
                    <p>+63 8 661 4108</p>
                    <p>+63 917 667 3864 (Globe)</p>
                    <p>+63 918 271 5950 (Smart)</p>
                </div>
            </div>

        </div>
    </section>


    <section class="visit">
        <h2 class="visit-title">Visit Our Locations</h2><br>

        <div class="visit-card">
            <div class="map-box">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3110.8456513101846!2d121.16966241480871!3d14.606825673699328!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b8f84a1665d9%3A0xf56ed0f3365497e!2sInnovatronix%20Inc.!5e0!3m2!1sen!2sph!4v1765732195753!5m2!1sen!2sph"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    title="Innovatronix Location Map">
                </iframe>
            </div>

            <div class="visit-info">
                <h3>Visit Our Facility</h3>
                <p>
                    Visit our manufacturing facility and showroom in Antipolo to see product demonstrations
                    and discuss custom requirements with our engineering team.
                </p>

                <div class="place">
                    <div class="place-icon">HQ</div>
                    <div class="place-text">
                        <h4>Antipolo Headquarters</h4>
                        <p>Km 26 Sumulong Highway, The Richdale Subdivision, Antipolo, Rizal</p>
                        <p>Mon–Fri 8:00–17:00</p>
                    </div>
                </div>

                <div class="place">
                    <div class="place-icon">T</div>
                    <div class="place-text">
                        <h4>Tronix Imaging Centers</h4>
                        <p>Multiple retail &amp; photo studio locations across Metro Manila</p><br>
                    </div>
                </div>

                <button id="openVisitModal" class="btn btn-primary">Schedule Visit</button>

            </div>

        </div>
    </section>

    <div id="scheduleVisitModal" class="modal">
        <div class="modal-dialog">
            <button id="closeVisitModal" class="modal-close" type="button">&times;</button>
            <div class="modal-left">
                <img src="assets/building.jpeg" alt="innovatronix building">
            </div>
            <div class="modal-right">
                <h2 class="modal-title">Schedule a Visit</h2>
                <p class="modal-desc">Fill out the form below and our team will confirm your visit.</p>
                
                <?php if(isset($_SESSION['schedule_errors']) && !empty($_SESSION['schedule_errors'])): ?>
                <div class="schedule-message schedule-error">
                    <i class="fa-solid fa-circle-exclamation" style="margin-right: 8px;"></i>
                    <?php 
                        foreach($_SESSION['schedule_errors'] as $error) {
                            echo htmlspecialchars($error) . '<br>';
                        }
                    ?>
                </div>
                <?php endif; ?>
                
                <form class="visit-form" action="process_schedule.php" method="POST">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required 
                            value="<?php echo isset($_SESSION['schedule_form']['full_name']) ? htmlspecialchars($_SESSION['schedule_form']['full_name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required
                            value="<?php echo isset($_SESSION['schedule_form']['email']) ? htmlspecialchars($_SESSION['schedule_form']['email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="visit_date">Preferred Date</label>
                        <input type="date" id="visit_date" name="visit_date" required
                            value="<?php echo isset($_SESSION['schedule_form']['visit_date']) ? htmlspecialchars($_SESSION['schedule_form']['visit_date']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="visit_time">Preferred Time</label>
                        <input type="time" id="visit_time" name="visit_time" required
                            value="<?php echo isset($_SESSION['schedule_form']['visit_time']) ? htmlspecialchars($_SESSION['schedule_form']['visit_time']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="purpose">Purpose of Visit</label>
                        <textarea id="purpose" name="purpose" rows="3" required><?php echo isset($_SESSION['schedule_form']['purpose']) ? htmlspecialchars($_SESSION['schedule_form']['purpose']) : ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn">Submit Request</button>
                </form>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="footer-wrap">

            <div class="footer-top">
                <!-- Brand -->
                <div class="footer-brand">
                    <div class="brand-row">
                        <img src="assets/logo.jpg" alt="innovatronix logo" width="40" height="40">
                        <span class="brand-name">Innovatronix</span>
                    </div>

                    <p class="brand-desc">
                        Leading Philippine manufacturer of electronic scoreboards, imaging solutions, and power
                        electronics since 1987.
                    </p>

                    <div class="socials">
                        <a href="https://www.facebook.com/Innovatronix" target="_blank" rel="noopener noreferrer"
                            aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="X">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/company/innovatronix-inc-" target="_blank"
                            rel="noopener noreferrer" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="https://www.youtube.com/user/innovatronix" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <!-- Links -->
                <div class="footer-links">
                    <h4>Products</h4>
                    <a href="product1.html">Electronic Scoreboards</a>
                    <a href="product2.html">Power Solutions</a>
                    <a href="product3.html">Photography Accessories</a>
                    <a href="product4.html">Tronix Imaging</a>
                </div>

                <div class="footer-links">
                    <h4>Solutions</h4>
                    <a href="#">Sports Venues</a>
                    <a href="#">Events</a>
                    <a href="#">Schools &amp; Institutions</a>
                    <a href="#">Export Solutions</a>
                </div>

                <div class="footer-links">
                    <h4>Online Store</h4>
                    <a href="https://www.innovatronix.com/shop/">Shopify</a>
                    <a
                        href="https://www.amazon.com/s?k=Innovatronix%2BInc&fbclid=IwAR2pZZyaT3_jooU_qqUYKgOxwjG9O96bOXOiO9OzBogqBX-oLMH4z9tg8AA&ref=bl_dp_s_web_0">Amazon</a>
                    <a
                        href="https://www.lazada.com.ph/shop/innovatronix-inc?path=index.htm&lang=en&pageTypeId=1">Lazada</a>
                    <a href="https://shopee.ph/innovatronixinc?is_from_login=true">Shoppee</a>
                    <a href="https://www.tiktok.com/@innovatronixincorporated">Tiktok</a>
                </div>

                <!-- Contact -->
                <div class="footer-contact">
                    <h4>Contact</h4>

                    <div class="contact-row">
                        <i class="fa-solid fa-phone"></i>
                        <span>+63 (02) 8640 5888</span>
                    </div>

                    <div class="contact-row">
                        <i class="fa-solid fa-envelope"></i>
                        <span>info@innovatronix.com</span>
                    </div>

                    <div class="contact-row">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>
                            Km 26 Sumulong Highway,<br />
                            The Richdale Subdivision,<br />
                            Antipolo, Rizal, Philippines
                        </span>
                    </div>
                </div>
            </div>

            <!-- Bottom -->
            <div class="footer-bottom">
                <p>© 2025 Innovatronix, Inc. All rights reserved. | Est. 1987</p>

                <div class="bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Shipping Policy</a>
                </div>
            </div>

        </div>
    </footer>

    <script>
    // Function to close pop-up message
    function closePopup(popupId) {
        const popup = document.getElementById(popupId);
        if (popup) {
            popup.style.animation = 'fadeOut 0.5s ease-out';
            setTimeout(() => {
                popup.remove();
                const remainingPopups = document.querySelectorAll('.thank-you-popup');
                if (remainingPopups.length === 0) {
                    document.body.classList.remove('has-popup');
                }
            }, 500);
        }
    }

    // Auto-close popups after 5 seconds
    window.onload = function() {
        setTimeout(() => {
            const popups = document.querySelectorAll('.thank-you-popup');
            popups.forEach(popup => {
                closePopup(popup.id);
            });
        }, 5000);
        
        // Auto-open schedule modal if there are schedule errors
        const urlParams = new URLSearchParams(window.location.search);
        const scheduleError = urlParams.get('schedule_error');
        
        if (scheduleError) {
            const modal = document.getElementById("scheduleVisitModal");
            
            if (modal) {
                setTimeout(() => {
                    modal.classList.add("show");
                    document.body.style.overflow = "hidden";
                }, 100);
            }
        }

        // Debug: Log form data before submission
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            console.log('Contact form submitted with data:');
            console.log('Name:', document.getElementById('name').value);
            console.log('Email:', document.getElementById('email').value);
            console.log('Subject:', document.getElementById('subject').value);
            console.log('Message:', document.getElementById('message').value);
        });

        // Handle schedule modal close button
        const closeVisitBtn = document.getElementById('closeVisitModal');
        if (closeVisitBtn) {
            closeVisitBtn.addEventListener('click', function() {
                const modal = document.getElementById("scheduleVisitModal");
                modal.classList.remove("show");
                document.body.style.overflow = "";
            });
        }

        // Close modal when clicking outside
        const modal = document.getElementById("scheduleVisitModal");
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove("show");
                    document.body.style.overflow = "";
                }
            });
        }
    }
    </script>
    <script src="backend/hamburger.js"></script>
    <script src="backend/visitmodal.js"></script>
</body>

</html>