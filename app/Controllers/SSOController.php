<?php

namespace App\Controllers;

use App\Models\UserModel;
use Exception;

class SSOController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Redirect to SSO login page.
     */
    public function redirectToSSO()
    {
        // Check if jkd-sso library is installed
        if (!class_exists('JKD\SSO\Client\Provider\Keycloak')) {
            return redirect()->to('/login')->with('error', 'Library JKD-SSO belum terinstall. Silakan install dengan: composer require irsadarief/jkd-sso');
        }

        // Get configuration from .env
        $authServerUrl = env('SSO_AUTH_SERVER_URL', 'https://sso.bps.go.id');
        $realm = env('SSO_REALM');
        $clientId = env('SSO_CLIENT_ID');
        $clientSecret = env('SSO_CLIENT_SECRET');
        $redirectUri = env('SSO_REDIRECT_URI', base_url('/auth/sso/callback'));

        if (empty($realm) || empty($clientId) || empty($clientSecret)) {
            return redirect()->to('/login')->with('error', 'Konfigurasi SSO belum lengkap. Silakan hubungi administrator.');
        }

        try {
            // Initialize Keycloak Provider
            $provider = new \JKD\SSO\Client\Provider\Keycloak([
                'authServerUrl' => $authServerUrl,
                'realm' => $realm,
                'clientId' => $clientId,
                'clientSecret' => $clientSecret,
                'redirectUri' => $redirectUri,
                'scopes' => ['profile-pegawai', 'email'],
            ]);

            // Check if this is a callback from SSO
            if (!isset($_GET['code'])) {
                // Redirect to SSO login
                $authUrl = $provider->getAuthorizationUrl();
                session()->set('oauth2state', $provider->getState());
                return redirect()->to($authUrl);
            }

            // Validate state
            if (empty($_GET['state']) || ($_GET['state'] !== session()->get('oauth2state'))) {
                session()->remove('oauth2state');
                return redirect()->to('/login')->with('error', 'Invalid state - kemungkinan serangan CSRF terdeteksi.');
            }

            // Get access token
            $token = $provider->getAccessToken('authorization_code', [
                'code' => $_GET['code']
            ]);

            // Get user details
            $user = $provider->getResourceOwner($token);
            $userData = $user->toArray();

            // Map SSO data to our user fields
            $mappedData = [
                'sso_id'            => $userData['sub'] ?? null,
                'nama'              => $userData['name'] ?? $userData['preferred_username'] ?? '',
                'email'             => $userData['email'] ?? '',
                'nip'               => $userData['nip'] ?? null,
                'nip_baru'          => $userData['nip'] ?? null, // Using nip as nip_baru since nip-lama is the old one
                'kode_organisasi'   => $userData['organisasi'] ?? null,
                'kode_provinsi'     => null, // Not available in SSO response
                'kode_kabupaten'    => null, // Not available in SSO response
                'alamat_kantor'     => $userData['alamat-kantor'] ?? null,
                'provinsi'          => $userData['provinsi'] ?? null,
                'kabupaten'         => $userData['kabupaten'] ?? null,
                'golongan'          => $userData['golongan'] ?? null,
                'jabatan'           => $userData['jabatan'] ?? null,
                'eselon'            => $userData['eselon'] ?? null,
                'avatar'            => $userData['foto'] ?? null,
            ];

            // Filter: Only allow users with organization code starting with '31'
            if (!str_starts_with($mappedData['kode_organisasi'], '31')) {
                return redirect()->to('/login')->with(
                    'error',
                    'Maaf, Anda tidak memiliki akses ke aplikasi ini. Hanya pengguna dari organisasi tertentu yang diizinkan.'
                );
            }

            // Find or create user
            $localUser = $this->userModel->where('sso_id', $mappedData['sso_id'])->first();

            if (!$localUser) {
                $localUser = $this->userModel->findByEmail($mappedData['email']);
            }

            if ($localUser) {
                // Update existing user
                $this->userModel->update($localUser['id'], [
                    'sso_id'            => $mappedData['sso_id'],
                    'nama'              => $mappedData['nama'],
                    'avatar'            => $mappedData['avatar'],
                    'nip'               => $mappedData['nip'],
                    'nip_baru'          => $mappedData['nip_baru'],
                    'kode_organisasi'   => $mappedData['kode_organisasi'],
                    'kode_provinsi'     => $mappedData['kode_provinsi'],
                    'kode_kabupaten'    => $mappedData['kode_kabupaten'],
                    'alamat_kantor'     => $mappedData['alamat_kantor'],
                    'provinsi'          => $mappedData['provinsi'],
                    'kabupaten'         => $mappedData['kabupaten'],
                    'golongan'          => $mappedData['golongan'],
                    'jabatan'           => $mappedData['jabatan'],
                    'eselon'            => $mappedData['eselon'],
                ]);
                $localUser = $this->userModel->find($localUser['id']);
            } else {
                // Create new user
                $userId = $this->userModel->insert([
                    'sso_id'            => $mappedData['sso_id'],
                    'nama'              => $mappedData['nama'],
                    'email'             => $mappedData['email'],
                    'avatar'            => $mappedData['avatar'],
                    'nip'               => $mappedData['nip'],
                    'nip_baru'          => $mappedData['nip_baru'],
                    'kode_organisasi'   => $mappedData['kode_organisasi'],
                    'kode_provinsi'     => $mappedData['kode_provinsi'],
                    'kode_kabupaten'    => $mappedData['kode_kabupaten'],
                    'alamat_kantor'     => $mappedData['alamat_kantor'],
                    'provinsi'          => $mappedData['provinsi'],
                    'kabupaten'         => $mappedData['kabupaten'],
                    'golongan'          => $mappedData['golongan'],
                    'jabatan'           => $mappedData['jabatan'],
                    'eselon'            => $mappedData['eselon'],
                    'role'              => 'user',
                    'password'          => password_hash('KalenderJakarta2026', PASSWORD_DEFAULT),
                    'aktif'             => 1,
                ]);
                $localUser = $this->userModel->find($userId);
            }

            // Login the user
            session()->set([
                'user_id'    => $localUser['id'],
                'user_nama'  => $localUser['nama'],
                'user_email' => $localUser['email'],
                'user_role'  => $localUser['role'],
                'sso_id'     => $localUser['sso_id'],
                'logged_in'  => true,
            ]);

            return redirect()->to('/');

        } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
            return redirect()->to('/login')->with('error', 'Gagal autentikasi SSO: ' . $e->getMessage());
        } catch (Exception $e) {
            return redirect()->to('/login')->with('error', 'Gagal mendapatkan data pengguna: ' . $e->getMessage());
        }
    }

    /**
     * Handle SSO logout.
     */
    public function logout()
    {
        $authServerUrl = env('SSO_AUTH_SERVER_URL', 'https://sso.bps.go.id');
        $realm = env('SSO_REALM');
        $clientId = env('SSO_CLIENT_ID');
        $redirectUri = env('SSO_REDIRECT_URI', base_url('/auth/sso/callback'));

        if ($realm && $clientId && session()->get('sso_id')) {
            try {
                // Initialize Keycloak Provider
                $provider = new \JKD\SSO\Client\Provider\Keycloak([
                    'authServerUrl' => $authServerUrl,
                    'realm' => $realm,
                    'clientId' => $clientId,
                    'clientSecret' => env('SSO_CLIENT_SECRET'),
                    'redirectUri' => $redirectUri,
                ]);

                // Get logout URL
                $logoutUrl = $provider->getLogoutUrl([
                    'redirect_uri' => $redirectUri,
                ]);
            } catch (Exception $e) {
                // Fallback to local login if SSO service fails
                $logoutUrl = base_url('/login');
            }
        } else {
            $logoutUrl = base_url('/login');
        }

        // Logout from CodeIgniter session
        session()->destroy();

        return redirect()->to($logoutUrl);
    }
}