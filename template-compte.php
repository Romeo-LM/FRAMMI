<?php
/* Template Name: Compte Utilisateur */
get_header();
?>

<h2>Connexion / Inscription</h2>

<?php
// Si l'utilisateur est déjà connecté, afficher son compte
if (is_user_logged_in()) {
    $current_user = wp_get_current_user();
    echo "<p>Bienvenue, " . esc_html($current_user->display_name) . "!</p>";
    echo '<a href="' . wp_logout_url(home_url()) . '">Se déconnecter</a>';

    // Afficher la vidéo de l'utilisateur
    $video_url = get_user_meta($current_user->ID, 'video_url', true);
    $video_title = get_user_meta($current_user->ID, 'video_title', true);
    if ($video_url) {
        echo '<h3>' . esc_html($video_title) . '</h3>';
        echo '<video width="500" controls><source src="' . esc_url($video_url) . '" type="video/mp4"></video>';
    } else {
        echo '<p>Aucune vidéo trouvée.</p>';
    }


    // Formulaire d'upload
?>
    <h3>Uploader une vidéo</h3>
<form method="post" enctype="multipart/form-data">
    <label for="video_title">Titre de la vidéo :</label>
    <input type="text" name="video_title" required>

    <label for="video_category">Catégorie :</label>
    <select name="video_category" required>
        <option value="Documentaire">Documentaire</option>
        <option value="Clip">Clip</option>
        <option value="CourtMetrage">Court Metrage</option>
        <option value="Pub">Pub</option>
        <option value="Animation">Animation</option>
        <option value="OVNI">Expérimental</option>
    </select>

    <input type="file" name="video" required>
    <button type="submit" name="upload_video">Envoyer</button>
</form>


<?php

    // Gérer l'upload de vidéo
    if (isset($_POST['upload_video']) && !empty($_FILES['video']) && !empty($_POST['video_category'])) {
        if (!function_exists('wp_handle_upload')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }
    
        $file = $_FILES['video'];
        $upload_overrides = array('test_form' => false);
        $movefile = wp_handle_upload($file, $upload_overrides);
    
        if ($movefile && !isset($movefile['error'])) {
            $video_url = $movefile['url'];
            $video_title = sanitize_text_field($_POST['video_title']);
            $video_category = sanitize_text_field($_POST['video_category']);
    
            update_user_meta($current_user->ID, 'video_url', $video_url);
            update_user_meta($current_user->ID, 'video_title', $video_title);
            update_user_meta($current_user->ID, 'video_category', $video_category);
    
            echo '<p>Vidéo uploadée avec succès !</p>';
            echo '<meta http-equiv="refresh" content="0">'; // Rafraîchit la page
        } else {
            echo '<p>Erreur : ' . esc_html($movefile['error']) . '</p>';
        }
    }
    
} else {
    wp_redirect(home_url('/inscription/'));
    exit;
}

get_footer();
?>