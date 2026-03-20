<?php if(have_rows('brand_logos')): ?>
<div class="brands">
    <?php while(have_rows('brand_logos')): the_row(); 
        $img = get_sub_field('brand_image');
    ?>
        <img src="<?php echo $img['url']; ?> - brands.php:6" alt="">
    <?php endwhile; ?>
</div>
<?php endif; ?>