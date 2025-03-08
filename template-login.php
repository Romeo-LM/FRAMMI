<?php
/* Template Name: Connexion */
ob_start();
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
}
?>

<main class="form">
    <div class="formcontent">
        <h2 class="title">Connexion</h2>

        <form method="post">
            <div class="inputGroup">
                <input type="text" name="username" id="username" placeholder=" " required>
                <label for="username">Nom d'utilisateur</label>
            </div>

            <div class="inputGroup">
                <input type="password" name="password" id="password" placeholder=" " required>
                <label for="password">Mot de passe</label>

            </div>

            <label><input type="checkbox" name="remember"> Se souvenir de moi</label>

            <button type="submit">
                <p>Se connecter</p>
            </button>
        </form>
        <p>Pas encore de compte ? <a href="<?php echo home_url('/inscription/'); ?>">Inscrivez-vous ici</a>.</p>
    </div>
</main>

<?php
ob_end_flush();
get_footer();