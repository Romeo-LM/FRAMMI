<?php
/* Template Name: Inscription */
ob_start();
get_header();

$errors = array();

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
            $errors[] = 'Erreur : Nom d’utilisateur ou email déjà utilisé.';
        } elseif ($password !== $confPassword) {
            $errors[] = 'Erreur : vos mots de passe ne sont pas identiques.';
        } else {
            $user_id = wp_create_user($username, $password, $email);

            if (is_wp_error($user_id)) {
                $errors[] = 'Erreur lors de l’inscription.';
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
                    $errors[] = 'Connexion automatique échouée.';
                }
            }
        }
    }
}
?>

<main class="form">
    <div class="formcontent">
        <h2 class="title">Inscription</h2>

        <!-- Affichage des erreurs -->
        <?php if (!empty($errors)) : ?>
            <div class="error-messages">
                <?php foreach ($errors as $error) : ?>
                    <p class="error"><?php echo esc_html($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="inputGroup">
                <input type="text" name="username" id="username" placeholder=" " required>
                <label for="username">Nom d'utilisateur</label>
            </div>

            <div class="inputGroup">
                <input type="email" name="email" placeholder=" " required>
                <label for="email">Email universitaire</label>
            </div>
            
            <div class="inputGroup">
                <input type="password" name="password" placeholder=" " required>
                <label for="password">Mot de passe</label>
            </div>

            <div class="inputGroup">
                <input type="password" name="confPassword" placeholder=" " required>
                <label for="confPassword">Confirmation du mdp</label>
            </div>
            
            <div class="inputGroup">
                <select name="level" required>
                    <option value="">--Sélectionner votre année--</option>
                    <option value="MMI1">MMI1</option>
                    <option value="MMI2">MMI2</option>
                    <option value="MMI3">MMI3</option>
                </select>
            </div>

            <button type="submit"><p>S'inscrire</p></button>
        </form>

        <p>Déjà un compte ? <a href="<?php echo home_url('/connexion/'); ?>">Connectez-vous ici</a>.</p>
    </div>
</main>

<?php
ob_end_flush();
get_footer(); 
