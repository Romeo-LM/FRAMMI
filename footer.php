<?php
wp_footer();
?>

<footer>
    <?php
    if (get_field('footerTitle', 'option') || get_field('footerSubtitle', 'option')) {
    ?>
        <div class="title">
            <?php
            if (get_field('footerTitle', 'option')) {
            ?>
                <h2><?php echo acf_esc_html(get_field('footerTitle', 'option')); ?></h2>
            <?php
            }
            if (get_field('footerSubtitle', 'option')) {
            ?>
                <h3><?php echo acf_esc_html(get_field('footerSubtitle', 'option')); ?></h3>
            <?php
            }
            ?>
        </div>
    <?php
    }
    ?>

    <div class="content">
        <nav>
            <?php
            $homepage_id = get_option('page_on_front');

            for ($i = 1; $i <= 5; $i++) {
                $field_value = get_field('section' . $i . 'Nav', $homepage_id);
                if ($field_value) {
            ?>
                    <a href="<?php echo esc_url(home_url() . "#" . $field_value); ?>">
                        <?php echo esc_html($field_value); ?>
                    </a>
            <?php
                }
            }
            ?>
        </nav>
        <div class="logo">
            <div class="mail">
                <a href="mailto:frammi.awards@gmail.com">
                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- fill="" -->
                        <path d="M4 20.5C3.45 20.5 2.97933 20.3043 2.588 19.913C2.19667 19.5217 2.00067 19.0507 2 18.5V6.5C2 5.95 2.196 5.47933 2.588 5.088C2.98 4.69667 3.45067 4.50067 4 4.5H20C20.55 4.5 21.021 4.696 21.413 5.088C21.805 5.48 22.0007 5.95067 22 6.5V18.5C22 19.05 21.8043 19.521 21.413 19.913C21.0217 20.305 20.5507 20.5007 20 20.5H4ZM12 13.5L4 8.5V18.5H20V8.5L12 13.5ZM12 11.5L20 6.5H4L12 11.5ZM4 8.5V6.5V18.5V8.5Z" />
                    </svg>
                    <p>Contactez nous !</p>
                </a>
            </div>
            <img src="<?php echo esc_url(get_field('logoDark', 'option')); ?>" alt="logo">
        </div>
        <div class="links">
            <?php
            $links = get_field('reseaux_sociaux', 'option');
            if ($links) {
                foreach ($links as $link) {
            ?>
                    <a href="<?php echo esc_url($link['rs_url']); ?>">
                        <img src="<?php echo esc_url($link['rs_icone']); ?>" alt="lien vers un réseau social">
                    </a>
                <?php
                }
                ?>
            <?php
            }
            ?>
        </div>
    </div>

</footer>
</body>

</html>