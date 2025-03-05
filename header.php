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
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary'
        ));
        ?>
    </header>