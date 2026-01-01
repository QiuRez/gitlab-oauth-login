<?php


if ($_GET['state'] !== $_SESSION['oauth_state']) {
    die();  // CSRF danger
}

require_api('user_api.php');
require_api('authentication_api.php');

$tokenResponse = file_get_contents(plugin_config_get('GITLAB_URL') . '/oauth/token', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-type: application/x-www-form-urlencoded",
        'content' => http_build_query([
            'client_id' => plugin_config_get('GITLAB_API_TOKEN'),
            'client_secret' => plugin_config_get('GITLAB_SECRET_TOKEN'),
            'code' => $_GET['code'],
            'grant_type' => 'authorization_code',
            'redirect_uri' => plugin_config_get('GITLAB_REDIRECT_URL')
        ])
    ]
]));

$tokenData = json_decode($tokenResponse, true);

if (!empty($tokenData)) {
    $userResponse = file_get_contents(plugin_config_get('GITLAB_URL') . '/api/v4/user', false, stream_context_create([
        'http' => [
            'header' => "Authorization: Bearer " . $tokenData['access_token']
        ]
    ]));

    $userData = json_decode($userResponse, true);

    if (!empty($userData) && $userData['state'] === 'active') {

        $userId = user_get_id_by_email($userData['email']);
        if ($userId) {
            auth_login_user($userId, true);
        } else {
            $password = auth_generate_random_password();

            $cookieString = user_create(
                $userData['username'],
                $password,
                $userData['email'] ?? '',
                constant('DEVELOPER'),
                false,
                true,
                $userData['name']
            );
            if ($cookieString !== false) {
                $userId = user_get_id_by_email($userData['email']);
                auth_login_user($userId, true);
            }
        }

        print_header_redirect($g_default_home_page);
    }

}

