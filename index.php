<?php
get_header();
?>
<main>
    <section class="hero">
        <h2><?php echo acf_esc_html(get_field('heroSubTitle')); ?></h2>

        <div class="animation" data-lottie-path="<?php echo esc_url(get_field('heroLogoAnim')); ?>"></div>

        <a href="<?php echo esc_url(home_url() . "#" . get_field('section1Nav')); ?>">
            <svg version="1.1" id="Calque_1" x="0px" y="0px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 314 512">
                <rect id="rectangle" class="st0" width="314" height="512" />
                <path id="arrowone" class="st1" d="M245.6,71.4H68.4c-11.7,0-18.5,13.2-11.6,22.7l93.9,130.1h0c1.4,2,3.7,3.4,6.3,3.4s5-1.3,6.3-3.4 h0l93.9-130.1C264.1,84.6,257.3,71.4,245.6,71.4z" />
                <path id="arrowtwo" class="st1" d="M245.6,284.4H68.4c-11.7,0-18.5,13.2-11.6,22.7l93.9,130.1h0c1.4,2,3.7,3.4,6.3,3.4 s5-1.3,6.3-3.4h0l93.9-130.1C264.1,297.6,257.3,284.4,245.6,284.4z" />
            </svg>
        </a>

    </section>

    <section class="one" id="<?php echo get_field('section1Nav'); ?>" data-url-paralax="<?php echo esc_url(get_field('section1Paralax')); ?>">

        <div class="title">
            <h2><?php echo acf_esc_html(get_field('section1Title')); ?></h2>
            <h3><?php echo acf_esc_html(get_field('section1Subtitle')); ?></h3>
        </div>

        <p><?php echo acf_esc_html(get_field('section1Text')); ?></p>

    </section>

    <section class="two" id="<?php echo get_field('section2Nav'); ?>">
        <div class="transition" data-url-el="<?php echo esc_url(get_field('sectionTransition')); ?>"></div>

    </section>
</main>

<?php
get_footer();
