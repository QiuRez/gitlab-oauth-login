<?php
$currentUrl = $_SERVER['REQUEST_URI'];
$authPages = [defined('AUTH_PAGE_USERNAME'), 'signup_page.php'];

if (in_array(basename($currentUrl), $authPages)) :
?>

<?php
$state = bin2hex(random_bytes(16));
$_SESSION['oauth_state'] = $state;

$params = [
    'client_id' => plugin_config_get('GITLAB_API_TOKEN'),
    'redirect_uri' => plugin_config_get('GITLAB_REDIRECT_URL'),
    'response_type' => 'code',
    'state' => $state,
    'scope' => 'profile api'
];

$authUrl = plugin_config_get('GITLAB_URL') . '/oauth/authorize?' . http_build_query($params);
?>


<link rel="stylesheet" href="<?= plugin_file('gitlab-styles.css') ?>">

<div class="center-container">
    <a href="<?= $authUrl ?>"
        class="gitlab-btn">
        <!-- SVG иконка GitLab -->
        <svg class="gitlab-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M22.65 14.39L12 22.13 1.35 14.39a.84.84 0 0 1-.3-.94l1.22-3.78 2.44-7.51A.42.42 0 0 1 4.82 2a.43.43 0 0 1 .58 0 .42.42 0 0 1 .11.18l2.44 7.49h8.1l2.44-7.51A.42.42 0 0 1 18.6 2a.43.43 0 0 1 .58 0 .42.42 0 0 1 .11.18l2.44 7.51L23 13.45a.84.84 0 0 1-.35.94z"/>
        </svg>
        <span class="gitlab-text">Sign in with GitLab</span>
    </a>
</div>

<?php endif;?>