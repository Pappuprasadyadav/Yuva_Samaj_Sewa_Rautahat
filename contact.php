<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Contact Us – ' . SITE_NAME;
$page_description = 'Get in touch with Yuva Samaj Sewa Rautahat. Contact us for collaboration, volunteering, donations, or any inquiries.';
$success_message = $_SESSION['contact_success'] ?? '';
$error_message = $_SESSION['contact_error'] ?? '';
$form_data = $_SESSION['contact_form_data'] ?? [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => ''
];
unset($_SESSION['contact_success'], $_SESSION['contact_error'], $_SESSION['contact_form_data']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error_message = 'Security verification failed. Please try again.';
    } else {
        // Sanitize and validate input
        $name = sanitize_input($_POST['name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $subject = sanitize_input($_POST['subject'] ?? '');
        $message = sanitize_input($_POST['message'] ?? '');
        $form_data = compact('name', 'email', 'subject', 'message');
        
        // Validation
        $errors = [];
        
        if (empty($name) || strlen($name) < 2) {
            $errors[] = 'Name must be at least 2 characters long.';
        }
        
        if (empty($email) || !validate_email($email)) {
            $errors[] = 'Please provide a valid email address.';
        }
        
        if (empty($subject) || strlen($subject) < 5) {
            $errors[] = 'Subject must be at least 5 characters long.';
        }
        
        if (empty($message) || strlen($message) < 10) {
            $errors[] = 'Message must be at least 10 characters long.';
        }
        
        if (empty($errors)) {
            // Prepare email
            $email_subject = 'Contact Form: ' . $subject;
            $email_message = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #F4D03F; padding: 20px; text-align: center; }
                        .content { padding: 20px; background: #f9f9f9; }
                        .field { margin-bottom: 15px; }
                        .label { font-weight: bold; color: #333; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>New Contact Form Submission</h2>
                        </div>
                        <div class='content'>
                            <div class='field'>
                                <span class='label'>Name:</span> " . sanitize_output($name) . "
                            </div>
                            <div class='field'>
                                <span class='label'>Email:</span> " . sanitize_output($email) . "
                            </div>
                            <div class='field'>
                                <span class='label'>Subject:</span> " . sanitize_output($subject) . "
                            </div>
                            <div class='field'>
                                <span class='label'>Message:</span><br>
                                " . nl2br(sanitize_output($message)) . "
                            </div>
                        </div>
                    </div>
                </body>
                </html>
            ";
            
            // Send email
            if (send_email(CONTACT_EMAIL, $email_subject, $email_message, $email)) {
                $success_message = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
                $form_data = [
                    'name' => '',
                    'email' => '',
                    'subject' => '',
                    'message' => ''
                ];

                if (!headers_sent()) {
                    $_SESSION['contact_success'] = $success_message;
                    unset($_SESSION['contact_form_data']);
                    header('Location: contact.php?status=success');
                    exit;
                }
            } else {
                $error_message = 'Sorry, there was an error sending your message. Please try again or contact us directly at ' . CONTACT_EMAIL;

                if (!headers_sent()) {
                    $_SESSION['contact_error'] = $error_message;
                    $_SESSION['contact_form_data'] = $form_data;
                    header('Location: contact.php?status=error');
                    exit;
                }
            }
        } else {
            $error_message = implode('<br>', $errors);

            if (!headers_sent()) {
                $_SESSION['contact_error'] = $error_message;
                $_SESSION['contact_form_data'] = $form_data;
                header('Location: contact.php?status=error');
                exit;
            }
        }
    }
}

$csrf_token = generate_csrf_token();
include 'includes/header.php';
?>

<!-- CONTACT SECTION -->
<section class="section">
    <div class="container">
        <h2>Contact Us</h2>
        <p class="section-intro">
            We are always happy to hear from you. Whether you want to collaborate, volunteer, 
            support our programs, or ask questions, feel free to reach out using the form below 
            or contact details provided.
        </p>

        <?php if ($success_message): ?>
            <div class="alert alert-success" role="alert">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="contact-wrapper">
            <!-- Contact Form -->
            <div class="contact-form-container">
                <h3>Send Us a Message</h3>
                <form method="POST" action="" class="contact-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo sanitize_output($form_data['name'] ?? ''); ?>"
                               minlength="2" maxlength="100">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo sanitize_output($form_data['email'] ?? ''); ?>"
                               maxlength="255">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject <span class="required">*</span></label>
                        <input type="text" id="subject" name="subject" required 
                               value="<?php echo sanitize_output($form_data['subject'] ?? ''); ?>"
                               minlength="5" maxlength="200">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="6" required 
                                  minlength="10" maxlength="2000"><?php echo sanitize_output($form_data['message'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info-container">
                <h3>Get in Touch</h3>
                
                <div class="contact-card">
                    <div class="contact-icon"></div>
                    <h4>Address</h4>
                    <p><?php echo sanitize_output(CONTACT_ADDRESS); ?></p>
                </div>

                <div class="contact-card">
                    <div class="contact-icon"></div>
                    <h4>Email</h4>
                    <p><a href="mailto:<?php echo sanitize_output(CONTACT_EMAIL); ?>"><?php echo sanitize_output(CONTACT_EMAIL); ?></a></p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon"></div>
                    <h4>Phone</h4>
                    <p>
                        <a href="tel:<?php echo sanitize_output(CONTACT_PHONE); ?>">
                            <?php echo sanitize_output(CONTACT_PHONE); ?>
                        </a>
                    </p>
                </div>

                <div class="contact-card">
                    <div class="contact-icon" style="display: flex; align-items: center; justify-content: center; height: 40px;">
                        <img src="https://www.facebook.com/favicon.ico" alt="Facebook" style="width:20px;height:20px;">
                    </div>
                    <h4>Facebook</h4>
                    <p>
                        <a href="<?php echo sanitize_output(FACEBOOK_URL); ?>" target="_blank" rel="noopener noreferrer">
                            Visit Our Page
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Google Map -->
        <div class="map-container">
            <h3>Find Us on Map</h3>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.830124862611!2d85.35879097527143!3d26.908885876649464!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ec91000be49b07%3A0xd7b96c9d80ebba6d!2sYuva%20Samaj%20Sewa%20Rautahat!5e0!3m2!1sne!2snp!4v1763285475579!5m2!1sne!2snp"
                width="100%"
                height="350" 
                style="border:0; border-radius:10px; box-shadow:0px 3px 12px rgba(0,0,0,0.2);" 
                allowfullscreen="" 
                loading="lazy"
                title="Location Map">
            </iframe>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
