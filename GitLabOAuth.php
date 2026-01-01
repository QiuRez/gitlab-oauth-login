<?php
class GitLabOAuthPlugin extends MantisPlugin
{
    public function register() {
        $this->name = 'GitLab OAuth auto user create';
        $this->description = 'Плагин, для создания пользователей из gitlab';
        $this->page = '';
        $this->version = '1.0';
        $this->requires = array(
            'MantisCore' => '2.0.0',
        );
        $this->author = 'Vasiluk Egor';
        $this->contact = 'qiuopa@gmail.com';
        $this->url = 'https://mantisbt.org';
    }

    public function config()
    {
        global $g_plugin_gitlab_api_token,
            $g_plugin_gitlab_secret_token,
            $g_plugin_redirect_url,
            $g_plugin_gitlab_url;

        return [
            "GITLAB_API_TOKEN" => $g_plugin_gitlab_api_token,
            "GITLAB_SECRET_TOKEN" => $g_plugin_gitlab_secret_token,
            "GITLAB_REDIRECT_URL" => $g_plugin_redirect_url,
            "GITLAB_URL" => $g_plugin_gitlab_url
        ];
    }

    public function hooks()
    {
        return [
            'EVENT_LAYOUT_BODY_END' => 'loginLayout'
        ];
    }

    public function loginLayout()
    {
        include_once('pages/OAuth.php');
    }
}