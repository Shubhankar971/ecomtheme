<?php $text = get_field('announcement_text'); ?>

<?php if($text): ?>
<div class="announcement-bar">
    <p><?php echo esc_html($text); ?></p>
</div>
<?php endif; ?>