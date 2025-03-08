<?php
/* Template Name: Compte Utilisateur */
ob_start();
get_header();

if (is_user_logged_in()) {
    $current_user = wp_get_current_user();


    // Récupérer les catégories disponibles
    $all_video_categories = get_terms(array(
        'taxonomy'   => 'video_category',
        'hide_empty' => false,
    ));

    if (isset($_POST['submit_video']) && !empty($_FILES['video_file'])) {
        $video_title = sanitize_text_field($_POST['video_title']);
        $video_category = sanitize_text_field($_POST['video_category']);

        if (!function_exists('wp_handle_upload')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }

        $file = $_FILES['video_file'];
        $upload_overrides = array('test_form' => false);
        $movefile = wp_handle_upload($file, $upload_overrides);

        if ($movefile && !isset($movefile['error'])) {
            // Créer un nouveau post de type "vidéo"
            $video_post = array(
                'post_title'  => $video_title,
                'post_type'   => 'video',
                'post_status' => 'publish',
                'post_author' => $current_user->ID,
            );
            $post_id = wp_insert_post($video_post);

            // Assigner les métadonnées et taxonomies
            if ($post_id) {
                update_field('video_url', $movefile['url'], $post_id);
                update_field('user_level', get_user_meta($current_user->ID, 'user_level', true), $post_id);

                // Assigner la catégorie en tant que taxonomie
                wp_set_object_terms($post_id, $video_category, 'video_category');

                echo '<p>Vidéo uploadée avec succès !</p>';
                wp_safe_redirect(add_query_arg('uploaded', 'true', $_SERVER['REQUEST_URI']));
                exit;
            }
        } else {
            echo '<p>Erreur : ' . esc_html($movefile['error']) . '</p>';
        }
    }
?>
    <main class="account">
        <div class="title">
            <h1 class="hidden">page compte</h1>
            <h2>Bienvenue, <?php echo esc_textarea($current_user->display_name) ?> !</h2>
            <?php
            if (isset($_GET['uploaded']) && $_GET['uploaded'] === 'true') {
                echo '<p>Vidéo uploadée avec succès !</p>';
            }
            ?>
        </div>

        <div class="row">
            <div class="videoBox">
                <h2>vos vidéos</h2>
                <?php
                // Afficher les vidéos de l'utilisateur
                $user_videos = get_posts(array(
                    'post_type'   => 'video',
                    'author'      => $current_user->ID,
                    'post_status' => 'publish',
                ));

                if ($user_videos) {
                    foreach ($user_videos as $video) {
                        $video_url = get_field('video_url', $video->ID);
                        $video_categories = get_the_terms($video->ID, 'video_category'); // Récupération des catégories
                        $category_names = [];

                        if (!empty($video_categories) && !is_wp_error($video_categories)) {
                            foreach ($video_categories as $category) {
                                $category_names[] = esc_html($category->name);
                            }
                        }

                        $categories_list = !empty($category_names) ? implode(', ', $category_names) : 'Non classé';

                        echo "<p><strong>{$video->post_title}</strong> ({$categories_list})</p>";
                        echo "<video width='80%' controls>
                    <source src='" . esc_url($video_url) . "' type='video/mp4'>
                </video>";
                    }
                } else {
                    echo '<p>Aucune vidéo trouvée.</p>';
                }
                ?>
            </div>
            <div class="formBox">
                <div class="formcontent">
                    <h2 class="title">Uploader une vidéo</h2>
                    <form method="post" enctype="multipart/form-data">

                        <div class="inputGroup">
                            <input type="text" name="video_title" id="video_title" placeholder=" " required>
                            <label for="video_title">Titre de la vidéo</label>
                        </div>

                        <div class="inputGroup">
                            <select name="video_category" required>
                                <option value="">-- Sélectionner une catégorie --</option>
                                <?php
                                if (!empty($all_video_categories) && !is_wp_error($all_video_categories)) {
                                    foreach ($all_video_categories as $category) {
                                        echo '<option value="' . esc_attr($category->slug) . '">' . esc_html($category->name) . '</option>';
                                    }
                                } else {
                                    echo '<option value="">Aucune catégorie disponible</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="inputGroup">
                            <label class="video_file" for="video_file">Votre vidéo</label>
                            <input class="hidden video_file" type="file" id="video_file" name="video_file" accept="video/mp4" required>
                            <span class="file-name hidden">Aucun fichier sélectionné</span>
                        </div>

                        <button type="submit" name="submit_video">
                            <p>Envoyer</p>
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <a class="button" href="<?php echo wp_logout_url(home_url()) ?>"><p>Se déconnecter</p></a>
    </main>

<?php
    ob_end_flush();
    get_footer();
} else {
    wp_redirect(home_url('/inscription/'));
    exit;
}
