<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = SITE_NAME . ' – Official NGO Website';
$page_description = 'Yuva Samaj Sewa Rautahat is a registered youth-led NGO dedicated to community development, education, digital literacy, drug awareness, and social empowerment in Rautahat, Nepal.';
$page_keywords = 'NGO Nepal, Youth Organization, Community Development, Education, Digital Literacy, Rautahat';

$members = read_json_file('members.json');
$featured_members = array_slice($members, 0, 4);

include 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">
    <div>
        <h1><?php echo sanitize_output(SITE_NAME); ?></h1>
        <p><?php echo sanitize_output(SITE_TAGLINE); ?></p>
    </div>
</section>

<!-- ABOUT SHORT -->
<section class="section">
    <div class="container">
        <h2>Who We Are</h2>
        <p>
            Yuva Samaj Sewa Rautahat is a registered youth-led non-governmental organization dedicated to
            community development, education, digital literacy, drug awareness, and social empowerment.
        </p>
        <div class="text-center mt-20">
            <a href="about.php" class="btn btn-primary">Read More →</a>
        </div>
    </div>
</section>

<!-- PROGRAM PREVIEW -->
<section class="section" style="background:var(--bg-light);">
    <div class="container">
        <h2>Our Programs</h2>
        <p class="section-intro">
            We run various social, educational, and awareness-based programs focusing on the holistic development
            of youth and the community.
        </p>

        <div class="text-center">
            <div class="card">
                <img src="assets/images/programs/hygiene-camp.jpg" alt="hygiene camp" loading="lazy" width="320" height="210">
                <h3>Hygiene & Cleanliness Campaign</h3>
                <p>Promoting hygiene and cleanliness practices among youth and communities</p>
            </div>

            <div class="card">
                <img src="assets/images/programs/drug-awareness.jpg" alt="Drug Awareness Campaign" loading="lazy" width="320" height="210">
                <h3>Drug Awareness Campaign</h3>
                <p>Preventing substance abuse through education</p>
            </div>
        </div>

        <div class="text-center mt-20">
            <a href="programs.php" class="btn btn-primary">View All Programs →</a>
        </div>
    </div>
</section>

<?php if (!empty($featured_members)): ?>
<!-- LEADERSHIP PREVIEW -->
<section class="section">
    <div class="container">
        <h2>Leadership Team</h2>
        <p class="section-intro">
            Meet a few of the dedicated members leading Yuva Samaj Sewa Rautahat. Manage the full roster through the admin panel and view the complete committee list on the Members page.
        </p>

        <div class="text-center">
            <?php foreach ($featured_members as $member): ?>
                <div class="card">
                    <?php if (!empty($member['image'])): ?>
                        <img src="<?php echo sanitize_output($member['image']); ?>" alt="<?php echo sanitize_output($member['name'] ?? 'Member'); ?>" loading="lazy" width="320" height="260" style="height:260px; object-fit:cover;">
                    <?php endif; ?>
                    <h3><?php echo sanitize_output($member['name'] ?? 'Member'); ?></h3>
                    <p><strong><?php echo sanitize_output($member['role'] ?? ''); ?></strong></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-20">
            <a href="committee.php" class="btn btn-primary">Meet All Members →</a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
