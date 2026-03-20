<?php
$category = get_field('new_arrivals_category');

$args = array(
    'post_type' => 'product',
    'posts_per_page' => 2,
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'term_id',
            'terms' => $category
        )
    )
);

$query = new WP_Query($args);
?>

<section class="new-arrivals">
    <h2>New Arrivals</h2>

    <div class="products">
        <?php while($query->have_posts()): $query->the_post(); global $product; ?>
            <div class="product-card">
                <img src="<?php echo get_the_post_thumbnail_url(); ?> - newarrivals.php:25">
                <h3><?php the_title(); ?></h3>
                <p><?php echo $product->get_price_html(); ?></p>
            </div>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</section>