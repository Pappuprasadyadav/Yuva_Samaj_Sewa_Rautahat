<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Our Programs – ' . SITE_NAME;
$page_description = 'Explore our youth-centered programs including computer training, web design, programming, drug awareness, hygiene camps, and quiz competitions.';
$programs = read_json_file('programs.json');

include 'includes/header.php';
?>

<!-- PROGRAMS SECTION -->
<section class="section">
    <h2>Our Programs</h2>
    <p style="max-width:800px;">
        Yuva Samaj Sewa Rautahat conducts multiple youth-centered and community-oriented programs 
        throughout the year. These programs aim to uplift, educate, and empower individuals 
        through skill development, awareness, and active community participation.
    </p>

    <br><br>

    <?php if (!empty($programs)): ?>
        <div class="program-grid" style="display:flex; flex-wrap:wrap; gap:30px; justify-content:center;">
            <?php foreach ($programs as $program): ?>
                <?php
                    $image_path = !empty($program['image']) ? $program['image'] : 'assets/images/programs/hygiene-camp.jpg';
                    if (!file_exists(__DIR__ . '/' . $image_path)) {
                        $image_path = 'assets/images/programs/hygiene-camp.jpg';
                    }

                    $detail_link = '#';
                    $slug = $program['slug'] ?? '';
                    if (!empty($slug)) {
                        $detail_file_rel = 'program-details/' . $slug . '.php';
                        if (file_exists(__DIR__ . '/' . $detail_file_rel)) {
                            $detail_link = $detail_file_rel;
                        }
                    }
                ?>
                <div class="card" style="max-width:320px;">
                    <img src="<?php echo sanitize_output($image_path); ?>" alt="<?php echo sanitize_output($program['title'] ?? 'Program'); ?>" loading="lazy" width="320" height="210">
                    <h3><?php echo sanitize_output($program['title'] ?? 'Program'); ?></h3>
                    <p style="padding:0 15px; font-size:15px;">
                        <?php
                            $raw_description = $program['description'] ?? '';
                            $excerpt = mb_substr($raw_description, 0, 150);
                            if (mb_strlen($raw_description) > 150) {
                                $excerpt .= '...';
                            }
                            echo sanitize_output($excerpt);
                        ?>
                    </p>
                    <div style="padding:0 15px; font-size:14px; color:#555;">
                        <?php if (!empty($program['center'])): ?>
                            <div><strong>Center:</strong> <?php echo sanitize_output($program['center']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($program['location'])): ?>
                            <div><strong>Location:</strong> <?php echo sanitize_output($program['location']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($program['date_organized'])): ?>
                            <div><strong>Date:</strong> <?php echo sanitize_output($program['date_organized']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div style="padding:0 15px 20px;">
                        <?php if ($detail_link !== '#'): ?>
                            <a href="<?php echo sanitize_output($detail_link); ?>" class="btn btn-primary" style="display:inline-block;">View Details →</a>
                        <?php else: ?>
                            <span style="font-size:14px; color:#888;">Detailed page coming soon.</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info" style="text-align:center; margin-top:30px;">
            No programs have been published yet. Please check back soon!
        </div>
    <?php endif; ?>

</section>

<?php include 'includes/footer.php'; ?>

