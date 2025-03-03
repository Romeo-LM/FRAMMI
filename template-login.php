<?php
/* Template Name: Connexion */
get_header();

if (is_user_logged_in()) {
    wp_redirect(home_url('/compte/'));
    exit;
} else {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $creds = array(
            'user_login'    => $_POST['username'],
            'user_password' => $_POST['password'],
            'remember'      => isset($_POST['remember'])
        );

        $user = wp_signon($creds, false);
        if (is_wp_error($user)) {
            echo '<p>Erreur : Identifiants incorrects.</p>';
        } else {
            wp_redirect(home_url('/compte/'));
            exit;
        }
    }
?>
    <form method="post">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" name="username" required>

        <label for="password">Mot de passe</label>
        <input type="password" name="password" required>

        <label><input type="checkbox" name="remember"> Se souvenir de moi</label>

        <button type="submit">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="<?php echo home_url('/inscription/'); ?>">Inscrivez-vous ici</a>.</p>
<?php }
get_footer(); ?>