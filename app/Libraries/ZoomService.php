<?php

namespace App\Libraries;

use GuzzleHttp\Client;

class ZoomService
{
    private Client $http;

    public function __construct()
    {
        $this->http = new Client(['timeout' => 20]);
    }

    public function getAccessToken(): string
    {
        $accountId = env('ZOOM_ACCOUNT_ID');
        $clientId  = env('ZOOM_CLIENT_ID');
        $   = env('ZOOM_CLIENT_SECRET');

        $tokenUrl = 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id=' . rawurlencode($accountId);

        $resp = $this->http->post($tokenUrl, [
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($clientId . ':' . $secret),
                'Content-Type'  => 'application/x-www-form-urlencoded',
            ],
        ]);

        $json = json_decode((string) $resp->getBody(), true);

        if (!isset($json['access_token'])) {
            throw new \RuntimeException('Gagal mendapatkan access_token dari Zoom.');
        }

        return $json['access_token'];
    }

    public function createMeeting(array $payload, string $hostUserIdOrEmail): array
    {
        $token = $this->getAccessToken();

        $url = 'https://api.zoom.us/v2/users/' . rawurlencode($hostUserIdOrEmail) . '/meetings';

        $resp = $this->http->post($url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json',
            ],
            'json' => $payload,
        ]);

        return json_decode((string) $resp->getBody(), true);
    }

    /**
     * Delete a Meeting
     */
    public function deleteMeeting(string $meetingId): bool
    {
        $token = $this->getAccessToken();

        $url = 'https://api.zoom.us/v2/meetings/' . rawurlencode($meetingId);

        try {
            $resp = $this->http->delete($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                ],
            ]);

            return $resp->getStatusCode() === 204;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            // Return false if meeting doesn't exist or any other error
            return false;
        }
    }
}
