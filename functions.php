<?php

add_action('wp_enqueue_scripts', 'load_scripts_and_style');


function load_scripts_and_style()
{
  $template_directory_uri = get_template_directory_uri();
  wp_enqueue_style('theme-style', $template_directory_uri . '/style.css', [], filemtime(get_template_directory() . '/style.css'));

  if (file_exists(get_template_directory() . '/dist/main.css')) {
    wp_enqueue_style('styles-bundle', $template_directory_uri . '/dist/main.css', [], filemtime(get_template_directory() . '/dist/main.css'));
  }

  if (file_exists(get_template_directory() . '/dist/main.js')) {
    wp_enqueue_script('js-bundle', $template_directory_uri . '/dist/main.js', [], filemtime(get_template_directory() . '/dist/main.js'), true);
  }

  wp_localize_script('js-bundle', 'WP', array(
    'root' => esc_url_raw(rest_url()),
    'nonce' => wp_create_nonce(),
    'base' => get_site_url(),
    'publicPath' => $template_directory_uri . "/dist/",
  ));
}

function frammi_redirect_after_login($redirect_to, $request, $user)
{
  if (!is_wp_error($user)) {
    return home_url('/compte/');
  }
  return $redirect_to;
}
add_filter('login_redirect', 'frammi_redirect_after_login', 10, 3);

function frammi_register_menus()
{
  register_nav_menus(array(
    'primary' => __('Menu principal', 'text-domain'),
  ));
}
add_action('after_setup_theme', 'frammi_register_menus');

function frammi_add_account_menu($items, $args)
{
  if ($args->theme_location == 'primary') {
    $items .= '<a href="' . home_url() . '">Home</a>';
    if (is_user_logged_in()) {
      $items .= '<a href="' . home_url('/compte/') . '">Mon compte</a>';
    } else {
      $items .= '<a href="' . home_url('/connexion/') . '">Connexion</a>';
      $items .= '<a href="' . home_url('/inscription/') . '">Inscription</a>';
    }
  }
  return $items;
}
add_filter('wp_nav_menu_items', 'frammi_add_account_menu', 10, 2);


function register_videos_admin_page()
{
  add_menu_page(
    'Vidéos des utilisateurs',
    'Vidéos FRAMMI',
    'manage_options',
    'user-videos',
    'display_user_videos',
    'dashicons-video-alt2',
    20
  );
}
add_action('admin_menu', 'register_videos_admin_page');

function display_user_videos()
{
  $users = get_users();
  echo '<div class="wrap"><h1>Vidéos des utilisateurs</h1>';

  // Vérifie si une vidéo doit être supprimée
  if (isset($_POST['delete_video']) && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
    delete_user_meta($user_id, 'video_url');
    delete_user_meta($user_id, 'video_title');
    echo '<div class="updated notice"><p>Vidéo supprimée avec succès.</p></div>';
  }

  // Suppression des utilisateurs de tous les niveaux (MM1, MM2, MM3)
  if (isset($_POST['delete_all_subscribers']) && current_user_can('administrator')) {
    $levels_to_delete = ['MMI1', 'MMI2', 'MMI3'];

    foreach ($levels_to_delete as $level) {
      $args = array(
        'meta_key'   => 'user_level',
        'meta_value' => $level,
        'fields'     => 'ids'
      );
      $users_to_delete = get_users($args);

      foreach ($users_to_delete as $user_id) {
        wp_delete_user($user_id);
      }
    }

    echo '<div class="updated notice"><p>Tous les abonnés ont été supprimés avec succès.</p></div>';
  }

  // Filtrage par catégorie
  $filter_category = isset($_GET['filter_category']) ? sanitize_text_field($_GET['filter_category']) : '';

  echo '<form method="get" style="margin-bottom: 20px;">
          <input type="hidden" name="page" value="user-videos">
          <label for="filter_category">Filtrer par catégorie :</label>
          <select name="filter_category">
              <option value="">Toutes</option>
              <option value="Documentaire" ' . selected($filter_category, "Documentaire", false) . '>Documentaire</option>
              <option value="CourtMetrage" ' . selected($filter_category, "CourtMetrage", false) . '>Court Metrage</option>
              <option value="Clip" ' . selected($filter_category, "Clip", false) . '>Clip</option>
              <option value="Pub" ' . selected($filter_category, "Pub", false) . '>Pub</option>
              <option value="Animation" ' . selected($filter_category, "Animation", false) . '>Animation</option>
              <option value="OVNI" ' . selected($filter_category, "OVNI", false) . '>OVNI</option>
          </select>
          <button type="submit" class="button">Filtrer</button>
        </form>';

  echo '<table class="widefat"><thead><tr>
        <th>Utilisateur</th>
        <th>Niveau</th>
        <th>Catégorie</th>
        <th>Titre</th>
        <th>Vidéo</th>
        <th>Actions</th>
    </tr></thead><tbody>';

  foreach ($users as $user) {
    $video_url = get_user_meta($user->ID, 'video_url', true);
    $video_title = get_user_meta($user->ID, 'video_title', true);
    $user_level = get_user_meta($user->ID, 'user_level', true);
    $video_category = get_user_meta($user->ID, 'video_category', true);

    // Vérifie si la vidéo correspond au filtre sélectionné
    if ($video_url && ($filter_category == '' || $video_category == $filter_category)) {
      echo '<tr>';
      echo '<td>' . esc_html($user->display_name) . '</td>';
      echo '<td>' . esc_html($user_level) . '</td>';
      echo '<td>' . esc_html($video_category) . '</td>';
      echo '<td>' . esc_html($video_title) . '</td>';
      echo '<td><video width="200" controls><source src="' . esc_url($video_url) . '" type="video/mp4"></video></td>';
      echo '<td>
                  <a href="' . esc_url($video_url) . '" download class="button button-primary">Télécharger</a>
                  <form method="post" style="display:inline;">
                      <input type="hidden" name="user_id" value="' . esc_attr($user->ID) . '">
                      <button type="submit" name="delete_video" class="button button-danger" onclick="return confirm(\'Supprimer cette vidéo ?\')">Supprimer</button>
                  </form>
                </td>';
      echo '</tr>';
    }
  }

  echo '</tbody></table></div>';

  // Affichage du bouton de suppression des utilisateurs abonnés
  if (current_user_can('administrator')) {
    echo '<form method="post" style="margin-top: 20px;">
          <button type="submit" name="delete_all_subscribers" class="button button-danger" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer tous les utilisateurs abonnés ?\')">Supprimer tous les abonnés</button>
        </form>';
  }
}

if (function_exists('acf_add_options_page')) {
  acf_add_options_page(array(
    'page_title' => 'Paramètres du site',
    'menu_title' => 'Personnalisation du site',
    'menu_slug' => 'site-options',
    'capability' => 'edit_posts',
    'redirect' => false
  ));
}

function custom_acf_css_variables() {
  $primary_color = get_field('primaryColor', 'option') ?: '#000';
  $secondary_color = get_field('secondaryColor', 'option') ?: '#fff';
  $third_color = get_field('thirdColor', 'option') ?: '#214492';
  $title_font = get_field('titleFont', 'option') ?: 'Arial, sans-serif';
  $text_font = get_field('textFont', 'option') ?: 'Arial, sans-serif';

  echo "<style>:root {
      --primary-color: $primary_color;
      --secondary-color: $secondary_color;
      --third-color: $third_color;
      --title-font: $title_font;
      --text-font: $text_font;
  }</style>";
}
add_action('wp_head', 'custom_acf_css_variables');
