<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'About Us – ' . SITE_NAME;
$page_description = 'Learn about Yuva Samaj Sewa Rautahat - our mission, vision, objectives, and the dedicated team working for youth empowerment and community development.';

include 'includes/header.php';
?>

<!-- ABOUT SECTION -->
<section class="section">
    <div class="container">
        <h2>About <?php echo sanitize_output(SITE_NAME); ?></h2>
        <p>
            Yuva Samaj Sewa Rautahat is a non-governmental, non-political, and non-profit youth 
            organization established to empower the youth, uplift marginalized communities, and 
            promote social development through education, awareness, and service-based programs.

            Founded with the vision of creating a responsible, skilled, and socially aware youth 
            community, the organization works in areas such as digital literacy, health awareness, 
            community cleaning campaigns, educational support, youth leadership, and drug prevention.
        </p>

        <br><br>

        <h2>Our Mission</h2>
        <p>
            Our mission is to inspire, educate, and empower the youth of Rautahat through quality 
            training, awareness campaigns, and community engagement. We believe that educated and 
            empowered youth can transform society and contribute to sustainable development.
        </p>

        <br><br>

        <h2>Our Vision</h2>
        <p>
            To create a progressive society where young people are educated, confident, socially 
            responsible, and actively contributing to nation-building. We envision a future where 
            every youth has the opportunity to learn, grow, and lead.
        </p>

        <br><br>

        <h2>Our Objectives</h2>
        <p>
            ✔ Increase access to education and skill development  
            ✔ Promote digital literacy among youth and students  
            ✔ Conduct awareness programs on health, hygiene, and drug prevention  
            ✔ Organize leadership and personality development sessions  
            ✔ Engage youth in community service and volunteering  
            ✔ Promote equality, empowerment, and positive social change  
        </p>

        <br><br>

        <div class="text-center">
            <h2>Our Leadership Team</h2>
            <p class="section-intro">
                Our organization is led by a dedicated team of committed individuals who work tirelessly 
                to empower youth and drive community development. Meet our Executive Committee Members 
                who are the driving force behind our initiatives.
            </p>
            <br>
            <a href="committee.php" class="btn btn-primary">Meet Our Committee Members →</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
