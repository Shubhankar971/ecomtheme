<?php
$image = get_field('hero_image');
$heading = get_field('hero_heading');
$sub = get_field('hero_subheading');
$btn_text = get_field('hero_button_text');
$link = get_field('hero_button_link');
?>

<section class="hero">
    <img src="<?php echo $image['url']; ?> - hero.php:10" alt="">
    <div class="hero-content">
        <h1><?php echo $heading; ?></h1>
        <p><?php echo $sub; ?></p>
        <a href="<?php echo $link; ?> - hero.php:14" class="btn">
            <?php echo $btn_text; ?>
        </a>
    </div>
</section>