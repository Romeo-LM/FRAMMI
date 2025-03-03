<?php
/* Template Name: Inscription */
get_header();

if (is_user_logged_in()) {
    wp_redirect(home_url('/compte/'));
    exit;
} else {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['username']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['confPassword']) && !empty($_POST['level'])) {
        $username = sanitize_user($_POST['username']);
        $email = sanitize_email($_POST['email']);
        $password = $_POST['password'];
        $confPassword = $_POST['confPassword'];
        $level = sanitize_text_field($_POST['level']);

        if (username_exists($username) || email_exists($email)) {
            echo '<p>Erreur : Nom d’utilisateur ou email déjà utilisé.</p>';
        } elseif ($password !== $confPassword) {
            echo '<p>Erreur : vos mots de passe ne sont pas identique.</p>';
        } else {
            $user_id = wp_create_user($username, $password, $email);

            if (is_wp_error($user_id)) {
                echo '<p>Erreur lors de l’inscription.</p>';
            } else {
                update_user_meta($user_id, 'user_level', $level);

                $creds = array(
                    'user_login'    => $username,
                    'user_password' => $password,
                    'remember'      => true,
                );
                $user = wp_signon($creds, false);

                if (!is_wp_error($user)) {
                    wp_redirect(home_url('/compte/'));
                    exit;
                } else {
                    echo '<p>Connexion automatique échouée.</p>';
                }
            }
        }
    }

?>
    <form method="post">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" name="username" required>

        <label for="email">Email universitaire</label>
        <input type="email" name="email" required>

        <label for="password">Mot de passe</label>
        <input type="password" name="password" required>

        <label for="confPassword">Confirmation du mdp</label>
        <input type="password" name="confPassword" required>

        <label for="level">Niveau</label>
        <select name="level" required>
            <option value="MMI1">MMI1</option>
            <option value="MMI2">MMI2</option>
            <option value="MMI3">MMI3</option>
        </select>

        <button type="submit">S'inscrire</button>
    </form>
    <p>Déjà un compte ? <a href="<?php echo home_url('/connexion/'); ?>">Connectez-vous ici</a>.</p>

<?php }
get_footer(); ?>