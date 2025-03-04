<?php
/* Template Name: Compte Utilisateur */
get_header();

// Si l'utilisateur est déjà connecté, afficher son compte
if (is_user_logged_in()) {
    $current_user = wp_get_current_user();
    echo "<p>Bienvenue, " . esc_html($current_user->display_name) . "!</p>";
    echo '<a href="' . wp_logout_url(home_url()) . '">Se déconnecter</a>';

    // Récupérer les catégories disponibles
    $video_categories = get_terms(array(
        'taxonomy'   => 'video_category',
        'hide_empty' => false, // On récupère toutes les catégories, même vides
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
            }
        } else {
            echo '<p>Erreur : ' . esc_html($movefile['error']) . '</p>';
        }
    }
?>

    <h3>Uploader une vidéo</h3>
    <form method="post" enctype="multipart/form-data">
        <label for="video_title">Titre de la vidéo :</label>
        <input type="text" name="video_title" required>

        <label for="video_category">Catégorie :</label>
        <select name="video_category" required>
            <?php
            if (!empty($video_categories) && !is_wp_error($video_categories)) {
                foreach ($video_categories as $category) {
                    echo '<option value="' . esc_attr($category->slug) . '">' . esc_html($category->name) . '</option>';
                }
            } else {
                echo '<option value="">Aucune catégorie disponible</option>';
            }
            ?>
        </select>

        <input type="file" name="video_file" required>
        <button type="submit" name="submit_video">Envoyer</button>
    </form>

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
            echo "<video width='300' controls>
                    <source src='" . esc_url($video_url) . "' type='video/mp4'>
                </video>";
        }
    } else {
        echo '<p>Aucune vidéo trouvée.</p>';
    }
    ?>

<?php
    get_footer();
} else {
    wp_redirect(home_url('/inscription/'));
    exit;
}
?>