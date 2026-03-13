<?php

namespace App\Services;

use App\Models\Server;
use Illuminate\Support\Facades\Http;

class PanelService
{
    protected $server;

    public function __construct(Server $server)
    {
        $this->server = $server;
    }

    /**
     * Generate API Token for aaPanel
     */
    protected function getToken($time)
    {
        return md5($time . md5($this->server->api_key));
    }

    /**
     * Send Request to aaPanel API
     */
    protected function request($path, $params = [])
    {
        $time = time();
        $params['request_time'] = $time;
        $params['request_token'] = $this->getToken($time);

        $url = rtrim($this->server->panel_url, '/') . '/' . ltrim($path, '/');

        $response = Http::asForm()->post($url, $params);

        return $response->json();
    }

    /**
     * Get system status (Check Connection)
     */
    public function getStatus()
    {
        return $this->request('/system?action=GetSystemTotal');
    }

    /**
     * Create a new website
     */
    public function addSite($domain, $phpVersion = '82')
    {
        return $this->request('/site?action=AddSite', [
            'webname' => json_encode(['domain' => $domain, 'domainlist' => [], 'count' => 0]),
            'path' => '/www/wwwroot/' . $domain,
            'type' => 'php',
            'version' => $phpVersion,
            'port' => '80',
            'ps' => 'Created via Mini WHMCS',
            'ftp' => 'false',
            'sql' => 'false',
        ]);
    }
}
