<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Velvet Screen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="contact-section">
    <div class="container">
        <h2 class="section-title">Get In Touch</h2>
        <p class="text-center mb-3">Have questions? We're here to help!</p>

        <div class="contact-container">

            <!-- Contact Information -->
            <div class="contact-info">
                <h3>Contact Information</h3>

                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <h4>Address</h4>
                        <p>123 Theatre Street<br>Dublin 2, Ireland</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <h4>Phone</h4>
                        <p>+353 1 234 5678<br>Mon-Sun: 9:00 AM - 10:00 PM</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div>
                        <h4>Email</h4>
                        <p>info@velvetscreen.com<br>support@velvetscreen.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">🌐</div>
                    <div>
                        <h4>Follow Us</h4>
                        <div class="social-links" style="margin-top: 0.5rem;">
                            <a href="#">FB</a>
                            <a href="#">TW</a>
                            <a href="#">IG</a>
                            <a href="#">LI</a>
                        </div>
                    </div>
                </div>

                <!-- Hours -->
                <div class="business-hours">
                    <h4>Business Hours</h4>
                    <div class="summary-item">
                        <span>Monday - Friday:</span> <span>9:00 AM - 10:00 PM</span>
                    </div>
                    <div class="summary-item">
                        <span>Saturday - Sunday:</span> <span>10:00 AM - 11:00 PM</span>
                    </div>
                    <div class="summary-item">
                        <span>Public Holidays:</span> <span>11:00 AM - 9:00 PM</span>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form action="../actions/process_contact.php" method="POST">

                    <div class="form-group">
                        <label for="contactName">Full Name *</label>
                        <input type="text" name="name" id="contactName" required>
                    </div>

                    <div class="form-group">
                        <label for="contactEmail">Email Address *</label>
                        <input type="email" name="email" id="contactEmail" required>
                    </div>

                    <div class="form-group">
                        <label for="contactPhone">Phone Number</label>
                        <input type="tel" name="phone" id="contactPhone">
                    </div>

                    <div class="form-group">
                        <label for="contactSubject">Subject *</label>
                        <select name="subject" id="contactSubject" required>
                            <option value="">Select a subject</option>
                            <option value="booking">Booking Inquiry</option>
                            <option value="support">Technical Support</option>
                            <option value="feedback">Feedback</option>
                            <option value="complaint">Complaint</option>
                            <option value="partnership">Partnership Opportunity</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="contactMessage">Message *</label>
                        <textarea name="message" id="contactMessage" rows="6" required
                            placeholder="Tell us how we can help you..."></textarea>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>

        </div>

        <!-- FAQ -->
        <div class="booking-container mt-3">
            <h2 class="section-title">Frequently Asked Questions</h2>

            <div class="faq">

                <div class="faq-item">
                    <h4>How far in advance should I book?</h4>
                    <p>We recommend booking at least 2 weeks in advance, especially for weekends.</p>
                </div>

                <div class="faq-item">
                    <h4>What is your cancellation policy?</h4>
                    <p>Cancellations made 48 hours before the event receive a full refund.</p>
                </div>

                <div class="faq-item">
                    <h4>Can I bring my own food and drinks?</h4>
                    <p>Outside food is not permitted. We offer catering packages.</p>
                </div>

                <div class="faq-item">
                    <h4>Do you provide AV equipment?</h4>
                    <p>Yes, all theatres include modern AV systems and support staff.</p>
                </div>

                <div class="faq-item">
                    <h4>How do reward points work?</h4>
                    <p>You earn 10 points for every €1 spent. Points never expire.</p>
                </div>

                <div class="faq-item">
                    <h4>Can I modify my booking?</h4>
                    <p>Modifications can be made up to 72 hours before the event.</p>
                </div>

            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>
