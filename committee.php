<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Executive Committee Members – ' . SITE_NAME;
$page_description = 'Meet the leadership team of Yuva Samaj Sewa Rautahat - committed individuals dedicated to youth empowerment and community development.';

$members = read_json_file('members.json');

include 'includes/header.php';
?>

<!-- COMMITTEE SECTION -->
<section class="section">
    <div class="container">
        <h2>Executive Committee Members</h2>
        <p class="section-intro">
            The leadership team of Yuva Samaj Sewa Rautahat consists of committed, energetic, and 
            socially driven individuals dedicated to creating change in their community. These passionate 
            leaders work tirelessly to empower youth, promote education, and drive social development 
            initiatives throughout Rautahat.
        </p>

        <br>

        <!-- TEAM MEMBERS -->
        <?php if (!empty($members)): ?>
            <div class="text-center">
                <?php foreach ($members as $member): ?>
                    <div class="card">
                        <?php if (!empty($member['image'])): ?>
                            <img src="<?php echo sanitize_output($member['image']); ?>" alt="<?php echo sanitize_output($member['name'] ?? 'Member'); ?>" style="height:260px; object-fit:cover;" loading="lazy" width="320" height="260">
                        <?php endif; ?>
                        <h3 style="text-align: center;"><?php echo sanitize_output($member['name'] ?? ''); ?></h3>
                        <p style="text-align: center;"><b><?php echo sanitize_output($member['role'] ?? ''); ?></b></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info" style="text-align: center; margin-top: 30px;">
                No committee members have been added yet. Please use the admin panel to add members.
            </div>
        <?php endif; ?>

        <br><br>

        <div class="text-center">
            <a href="about.php" class="btn btn-primary">← Back to About Us</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

