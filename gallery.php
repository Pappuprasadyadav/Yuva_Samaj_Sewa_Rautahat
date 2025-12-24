<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Gallery – ' . SITE_NAME;
$page_description = 'Photo gallery showcasing our programs, events, awareness campaigns, training sessions, and community services.';
include 'includes/header.php';
?>

<!-- GALLERY SECTION -->
<section class="section">
    <h2>Photo Gallery</h2>
    <p style="max-width:800px;">
        Explore the highlights of our programs, events, awareness campaigns, training sessions, 
        community services, and activities conducted by Yuva Samaj Sewa Rautahat.
    </p>

    <br><br>

    <center>
        <!-- Image Row 1 -->
        <img src="assets/images/gallery/gallery1.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 1">
        <img src="assets/images/gallery/gallery2.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 2">
        <img src="assets/images/gallery/gallery3.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 3">

        <!-- Image Row 2 -->
        <img src="assets/images/gallery/gallery4.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 4">
        <img src="assets/images/gallery/gallery5.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 5">
        <img src="assets/images/gallery/gallery6.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 6">

        <!-- Image Row 3 -->
        <img src="assets/images/gallery/gallery7.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 7">
        <img src="assets/images/gallery/gallery8.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 8">
        <img src="assets/images/gallery/gallery9.jpg" class="card" style="width:300px;" loading="lazy" width="300" height="200" alt="Gallery Image 9">
    </center>

</section>

<?php include 'includes/footer.php'; ?>

