<?php

add_action('wp_enqueue_scripts', 'load_scripts_and_style');


function load_scripts_and_style()
{
  $template_directory_uri = get_template_directory_uri();
  wp_enqueue_style('theme-style', $template_directory_uri . '/style.css', [], filemtime(get_template_directory() . '/style.css'));
  wp_enqueue_style('FA-font', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');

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

function authorise_extention($mime_types)
{
  $mime_types['ttf'] = 'font/ttf';
  $mime_types['otf'] = 'font/otf';
  $mime_types['json'] = 'application/json';
  $mime_types['svg'] = 'image/svg+xml'; 
  return $mime_types;
}
add_filter('upload_mimes', 'authorise_extention');

function dynamic_favicon()
{
  $favicon_light = get_field('logoLight', 'option');
  $favicon_dark = get_field('logoDark', 'option');

  if ($favicon_light && $favicon_dark) {
?>
    <script>
      function updateFavicon() {
        const darkMode = window.matchMedia("(prefers-color-scheme: dark)").matches;
        const favicon = document.querySelector("link[rel='icon']");
        if (!favicon) {
          const newFavicon = document.createElement("link");
          newFavicon.rel = "icon";
          document.head.appendChild(newFavicon);
        }
        document.querySelector("link[rel='icon']").href = darkMode ?
          "<?php echo esc_url($favicon_dark); ?>" :
          "<?php echo esc_url($favicon_light); ?>";
      }

      updateFavicon();
      window.matchMedia("(prefers-color-scheme: dark)").addEventListener("change", updateFavicon);
    </script>
<?php
  }
}

add_action('wp_head', 'dynamic_favicon');
add_action('admin_head', 'dynamic_favicon');


function frammi_redirect_after_login($redirect_to, $request, $user)
{
  if (!is_wp_error($user)) {
    return home_url('/compte/');
  }
  return $redirect_to;
}
add_filter('login_redirect', 'frammi_redirect_after_login', 10, 3);

add_action('after_setup_theme', 'hide_admin_bar_for_subscribers');

function hide_admin_bar_for_subscribers()
{
  if (current_user_can('subscriber') && !is_admin()) {
    show_admin_bar(false);
  }
}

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
    if (is_user_logged_in()) {
      $items .= '<li><a href="' . home_url('/compte/') . '"><p>Mon compte</p></a></li>';
    } else {
      $items .= '<a href="' . home_url('/connexion/') . '"><p>Connexion</p></a>';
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

function create_video_category_taxonomy()
{
  register_taxonomy(
    'video_category',
    'video',
    array(
      'label' => 'Catégories de vidéos',
      'rewrite' => array('slug' => 'video-category'),
      'hierarchical' => true,
    )
  );
}
add_action('init', 'create_video_category_taxonomy');

// Suppression de toutes les catégories
function reset_and_sync_video_categories()
{
  if (isset($_POST['reset_video_categories']) && current_user_can('administrator')) {
    //supprime toutes les catégories
    $terms = get_terms(array(
      'taxonomy'   => 'video_category',
      'hide_empty' => false,
    ));

    if (!empty($terms) && !is_wp_error($terms)) {
      foreach ($terms as $term) {
        wp_delete_term($term->term_id, 'video_category');
      }
    }

    //Récupére les nouvelles 
    $categories_list = array();
    $categories = get_field('categories', 'option');

    if (!empty($categories) && is_array($categories)) {
      foreach ($categories as $category) {
        if (!empty($category['categorie'])) {
          $categories_list[] = sanitize_text_field($category['categorie']);
        }
      }
    } else {
      echo '<div class="notice notice-error"><p>Erreur : Aucune catégorie trouvée dans ACF.</p></div>';
      return;
    }

    //Ajouter les nouvelles catégories
    foreach ($categories_list as $category) {
      if (!term_exists($category, 'video_category')) {
        wp_insert_term($category, 'video_category');
      }
    }

    echo '<div class="updated notice"><p>Les catégories ont été mises à jour avec succès.</p></div>';
  }
}
add_action('admin_init', 'reset_and_sync_video_categories');

function display_user_videos()
{
  echo '<div class="wrap"><h1>Vidéos des utilisateurs</h1>';

  // Récupérer les catégories de vidéos
  $categories = get_terms(array(
    'taxonomy' => 'video_category',
    'hide_empty' => false,
  ));

  // Vérifier s'il y a un filtre actif
  $filter_category = isset($_GET['filter_category']) ? sanitize_text_field($_GET['filter_category']) : '';

  // Formulaire de filtrage
  echo '<form method="get" style="margin-bottom: 20px;">
            <input type="hidden" name="page" value="user-videos">
            <label for="filter_category">Filtrer par catégorie :</label>
            <select name="filter_category">
                <option value="">Toutes</option>';

  foreach ($categories as $category) {
    echo '<option value="' . esc_attr($category->slug) . '" ' . selected($filter_category, $category->slug, false) . '>' . esc_html($category->name) . '</option>';
  }

  echo '</select>
            <button type="submit" class="button">Filtrer</button>
        </form>';

  // Construire la requête WP_Query avec le filtre
  $args = array(
    'post_type' => 'video',
    'posts_per_page' => -1,
  );

  if (!empty($filter_category)) {
    $args['tax_query'] = array(
      array(
        'taxonomy' => 'video_category',
        'field'    => 'slug',
        'terms'    => $filter_category,
      ),
    );
  }

  $videos_query = new WP_Query($args);

  echo '<table class="widefat">
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Niveau</th>
                <th>Catégorie</th>
                <th>Titre</th>
                <th>Vidéo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>';

  if ($videos_query->have_posts()) {
    while ($videos_query->have_posts()) {
      $videos_query->the_post();
      $video_url = get_field('video_url');
      $video_title = get_the_title();
      $user_level = get_field('user_level');
      $video_category = get_the_terms(get_the_ID(), 'video_category'); // Récupération de la taxonomie
      $author_id = get_the_author_meta('ID');
      $author_name = get_the_author();

      // Affichage des catégories
      $category_names = [];
      if ($video_category && !is_wp_error($video_category)) {
        foreach ($video_category as $cat) {
          $category_names[] = esc_html($cat->name);
        }
      }
      $category_display = !empty($category_names) ? implode(', ', $category_names) : 'Non défini';

      echo '<tr>
                <td>' . esc_html($author_name) . '</td>
                <td>' . esc_html($user_level) . '</td>
                <td>' . $category_display . '</td>
                <td>' . esc_html($video_title) . '</td>
                <td><video width="200" controls><source src="' . esc_url($video_url) . '" type="video/mp4"></video></td>
                <td>
                    <a href="' . esc_url($video_url) . '" download class="button button-primary">Télécharger</a>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="video_id" value="' . get_the_ID() . '">
                        <button type="submit" name="delete_video" class="button button-danger" onclick="return confirm(\'Supprimer cette vidéo ?\')">Supprimer</button>
                    </form>
                </td>
            </tr>';
    }
  } else {
    echo '<tr><td colspan="6">Aucune vidéo trouvée.</td></tr>';
  }

  echo '</tbody></table></div>';

  // Affichage du bouton de suppression des utilisateurs abonnés
  if (current_user_can('administrator')) {
    echo '<form method="post" style="margin-top: 20px;">
            <button type="submit" name="delete_all_subscribers" class="button button-danger" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer tous les utilisateurs abonnés ?\')">Supprimer tous les abonnés</button>
          </form>';
  }

  if (current_user_can('administrator')) {
    echo '<form method="post" style="margin-top: 20px;">
            <button type="submit" name="reset_video_categories" class="button button-danger" onclick="return confirm(\'Êtes-vous sûr de vouloir rénitialiser les catégories ?\')">Rénitialiser les catégories</button>
          </form>';
  }
  wp_reset_postdata();
}


// Suppression d'une vidéo
if (isset($_POST['delete_video']) && isset($_POST['video_id'])) {
  $video_id = intval($_POST['video_id']);
  wp_delete_post($video_id, true);
  echo '<div class="updated notice"><p>Vidéo supprimée avec succès.</p></div>';
}

add_action('admin_init', 'delete_all_subscribers_if_requested');

function delete_all_subscribers_if_requested()
{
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
        $videos = get_posts(array(
          'post_type'   => 'video',
          'author'      => $user_id,
          'numberposts' => -1
        ));

        foreach ($videos as $video) {
          wp_delete_post($video->ID, true);
        }

        wp_delete_user($user_id);
      }
    }

    echo '<div class="updated notice"><p>Tous les abonnés et leurs vidéos ont été supprimés avec succès.</p></div>';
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

function custom_acf_css_variables()
{
  $primary_color = get_field('primaryColor', 'option') ?: '#000';
  $secondary_color = get_field('secondaryColor', 'option') ?: '#fff';
  $third_color = get_field('thirdColor', 'option') ?: '#214492';
  $title_font = get_field('titleFont', 'option') ?: 'Arial, sans-serif';
  $text_font = get_field('textFont', 'option') ?: 'Arial, sans-serif';

  echo "<style>:root {
      --primary-color: $primary_color;
      --secondary-color: $secondary_color;
      --third-color: $third_color;
  }";

  if ($title_font) {
    echo "@font-face {
        font-family: 'title';
        src: url('$title_font');
    }";
  };

  if ($text_font) {
    echo "@font-face {
        font-family: 'text';
        src: url('$text_font');
    }";
  };

  echo "</style>";
}
add_action('wp_head', 'custom_acf_css_variables');