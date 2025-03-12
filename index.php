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

    <div class="transition" data-url-el="<?php echo esc_url(get_field('sectionTransition')); ?>"></div>

    <section class="two" id="<?php echo get_field('section2Nav'); ?>">

        <div class="content">

            <img src="<?php echo esc_url(get_field('section2IconeG')); ?>" alt="illustration">

            <div class="title">
                <h2><?php echo acf_esc_html(get_field('section2Title')); ?></h2>
                <h3><?php echo acf_esc_html(get_field('section2Subtitle')); ?></h3>

                <a href="<?php echo esc_url(home_url('/compte/')); ?>" class="button">
                    <p><?php echo get_field('section2Nav'); ?></p>
                </a>
            </div>


            <img src="<?php echo esc_url(get_field('section2IconeD')); ?>" alt="illustration">


        </div>

    </section>

    <section class="three" id="<?php echo get_field('section3Nav'); ?>">

        <div class="title">
            <h2><?php echo acf_esc_html(get_field('section3Title')); ?></h2>
            <h3><?php echo acf_esc_html(get_field('section3Subtitle')); ?></h3>
        </div>

        <div class="categories">
            <?php
            $categories = get_field('section3categories');

            foreach ($categories as $i => $cat) {
            ?>
                <div class="category">
                    <img src="<?php echo esc_url($cat['section3CategoryIcone']); ?>" alt="<?php echo esc_textarea($cat['section3CategoryName']); ?>">
                    <p><?php echo esc_textarea($cat['section3CategoryName']); ?></p>
                </div>
            <?php
            }
            ?>
        </div>
    </section>

    <section class="prix" id="<?php echo get_field('section6Nav'); ?>">

        <div class="title">
            <h2><?php echo acf_esc_html(get_field('section6Title')); ?></h2>
            <h3><?php echo acf_esc_html(get_field('section6Subtitle')); ?></h3>
        </div>

        <div class="content">
            <?php
            $prizesCategorie = get_field('section6Categories');
            foreach ($prizesCategorie as $categorie) {
                $prizes = $categorie['section6CategoriePrizes'];
            ?>
                <div class="categorie">
                    <p><?php echo acf_esc_html($categorie['section6Categorie']); ?></p>
                    <div class="prizes">

                        <?php
                        foreach ($prizes as $prize) {
                        ?>
                            <div class="prize">
                                <?php
                                if ($prize['section6CategoriePrizeIcone']) {
                                ?>
                                    <img src="<?php echo esc_url($prize['section6CategoriePrizeIcone']); ?>" alt="<?php echo acf_esc_html($prize['section6CategoriePrize']); ?>">
                                <?php
                                }
                                ?>
                                <p><?php echo acf_esc_html($prize['section6CategoriePrize']); ?></p>
                            </div>

                        <?php
                        }
                        ?>
                    </div>
                </div>

            <?php
            }
            ?>
        </div>

        <?php
        if (get_field('section6More')) {
        ?>
            <div class="shape" data-url-clip-path="<?php echo esc_url(get_field('section6MoreForm')); ?>">
                <p><?php echo acf_esc_html(get_field('section6MoreText')); ?></p>
            </div>
        <?php
        }
        ?>

    </section>

    <div class="transition" data-url-el="<?php echo esc_url(get_field('sectionTransition')); ?>"></div>

    <section class="jurys" id="<?php echo get_field('section4Nav'); ?>">

        <div class="title">
            <h2><?php echo acf_esc_html(get_field('section4Title')); ?></h2>
            <h3><?php echo acf_esc_html(get_field('section4Subtitle')); ?></h3>
        </div>

        <div class="jurys">
            <?php
            if (get_field('juryInComming')) {
                for ($i = 0; $i < 3; $i++) {
            ?>
                    <div class="jury none"></div>
                <?php
                }
                ?>
                <?php
            } else {
                $jurys = get_field('jurys');
                $nbjury = count($jurys);
                foreach ($jurys as $i => $jury) {
                ?>
                    <a class="jury" href="<?php if ($jury['section4JuryLink']) echo esc_url($jury['section4JuryLink']); ?>">
                        <?php
                        if ($jury['juryType'] == 'Photo') {
                        ?>
                            <img src="<?php echo esc_url($jury['section4JuryImg']); ?>" alt="<?php echo esc_textarea($jury['section4JuryName']); ?>">
                        <?php
                        } else {
                        ?>
                            <video autoplay loop src="<?php echo esc_url($jury['section4JuryVideo']); ?>"></video>
                        <?php
                        }
                        ?>
                        <p><?php echo esc_textarea($jury['section4JuryName']); ?></p>
                    </a>
                    <?php
                };

                if ($nbjury <= 3) {
                    for ($i = $nbjury; $i < 3; $i++) {
                    ?>
                        <div class="jury none"></div>
            <?php
                    }
                }
            }
            ?>
        </div>

        <?php
        if (get_field('juryInComming')) {
        ?>
            <p>ARRIVE PROCHAINEMENT !</p>
        <?php
        }
        ?>

    </section>

    <section class="infoPratique" id="<?php echo get_field('section5Nav'); ?>">

        <div class="title">
            <h2><?php echo acf_esc_html(get_field('section5Title')); ?></h2>
            <h3><?php echo acf_esc_html(get_field('section5Subtitle')); ?></h3>
        </div>

        <div class="content">
            <?php echo get_field('section5Map') ?>

            <div class="infos">
                <?php
                $infos = get_field('section5Infos');

                foreach ($infos as $i => $info) {
                ?>
                    <div class="info">
                        <?php
                        if ($info['section5InfoIcone']) {
                        ?>
                            <img src="<?php echo esc_url($info['section5InfoIcone']); ?>" alt="<?php echo esc_html($info['section5Info']); ?>;?>">
                        <?php
                        }
                        ?>
                        <p><?php echo acf_esc_html($info['section5Info']); ?></p>

                    </div>
                <?php
                }
                ?>
            </div>
        </div>

    </section>
</main>

<?php
get_footer();
