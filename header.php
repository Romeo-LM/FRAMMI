<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <header>
        <a href="<?php echo esc_url(home_url()); ?>">
            <img src="<?php echo esc_url(get_field('logoDark', 'option')); ?>" alt="logo">
        </a>

        <nav>
            <?php
            for ($i = 1; $i <= 5; $i++) {
                if (get_field('section' . $i . 'Nav')) {
            ?>
                    <a href="<?php echo esc_url(home_url() . "#" . get_field('section' . $i . 'Nav')); ?>"><?php echo esc_textarea(get_field('section' . $i . 'Nav')); ?></a>
            <?php
                }
            }
            ?>
        </nav>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary'
        ));
        ?>
    </header>