<?php
get_header();
?>
<main>
    <section class="hero">
        <h2><?php echo get_field('heroSubTitle') ?></h2>
        <div class="animation" data-lottie-path="<?php echo esc_url(get_field('heroLogoAnim')); ?>"></div>

    </section>
</main>

<?php
get_footer();
