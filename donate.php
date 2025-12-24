<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Donate – ' . SITE_NAME;
$page_description = 'Support Yuva Samaj Sewa Rautahat\'s mission. Your donation helps us continue educational programs, skill development training, and youth empowerment activities.';

include 'includes/header.php';
?>

<!-- DONATE SECTION -->
<section class="section">
    <div class="container">
        <h2>Support Our Mission</h2>
        <p class="section-intro">
            Your donation helps us continue our social initiatives, educational programs, skill 
            development training, health and hygiene campaigns, and youth empowerment activities 
            throughout Rautahat.  
            <br><br>
            Every contribution — big or small — creates a positive impact and helps us uplift the 
            community. Thank you for supporting our mission.
        </p>

        <br><br>

        <!-- DONATION OPTIONS -->
        <div class="text-center" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; align-items: flex-start;">
            <!-- BANK DETAILS CARD -->
            <div class="card" style="max-width:500px; text-align:left; padding:30px; flex: 1; min-width: 300px;">
                <h2 style="text-align:center; margin-bottom:20px;">Bank Details</h2>
                <div style="font-size:16px; line-height:2;">
                    <p><b>Bank Name:</b> <?php echo sanitize_output(BANK_NAME); ?></p>
                    <p><b>Account Name:</b> <?php echo sanitize_output(ACCOUNT_NAME); ?></p>
                    <p><b>Account Number:</b> <?php echo sanitize_output(ACCOUNT_NUMBER); ?></p>
                    <p><b>Branch:</b> <?php echo sanitize_output(BANK_BRANCH); ?></p>
                </div>

                <br>

                <p style="font-size:15px; line-height:1.8;">
                    After transferring, you may send a screenshot to our email or Facebook page 
                    for record and transparency.  
                    <br><br>
                    Email: <b><a href="mailto:<?php echo sanitize_output(CONTACT_EMAIL); ?>"><?php echo sanitize_output(CONTACT_EMAIL); ?></a></b>
                </p>
            </div>

            <!-- QR CODE CARD -->
            <div class="card" style="max-width:400px; padding:30px; flex: 1; min-width: 300px;">
                <h2 style="text-align:center; margin-bottom:20px;">Scan to Donate</h2>
                <div style="text-align:center;">
                    <img src="assets/images/DonationQR.png" alt="Donation QR Code" loading="lazy" width="300" height="300" style="max-width:100%; height:auto; border-radius:8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                </div>
                <p style="text-align:center; margin-top:15px; font-size:15px;">
                    Scan the QR code with your mobile payment app to make a quick donation.
                </p>
            </div>
        </div>

        <br><br>

        <div class="text-center">
            <a href="contact.php" class="btn btn-primary">Need Help? Contact Us →</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
