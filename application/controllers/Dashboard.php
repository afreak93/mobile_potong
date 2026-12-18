<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    private $currentUser = null;
    private $currentJwt  = null;

    public function __construct()
    {
        parent::__construct();

        $jwtKey = $this->config->item('jwt_key');
        $token  = $this->session->userdata($jwtKey);

        if (empty($token)) {
            redirect('auth/login', 'refresh');
            return;
        }

        try {
            $jwt = JWT::decode($token, $jwtKey);
        } catch (Exception $e) {
            redirect('auth/login', 'refresh');
            return;
        }

        $expectedHash = $this->config->item('session_hash', 'ion_auth');
        if (empty($jwt->user_id) || (!empty($expectedHash) && ($jwt->ion_auth_session_hash ?? '') !== $expectedHash)) {
            redirect('auth/login', 'refresh');
            return;
        }

        $user = $this->ion_auth->user($jwt->user_id)->row();
        if (!$user) {
            redirect('auth/login', 'refresh');
            return;
        }

        $this->currentJwt  = $jwt;
        $this->currentUser = $user;
    }

    public function index()
    {
        $user  = $this->currentUser;
        $group = $this->ion_auth->get_users_groups($user->id)->row();

        $fullName    = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        $displayName = $fullName !== '' ? $fullName : ($user->username ?? $user->email ?? 'Petugas RPA');

        $parts    = preg_split('/\s+/', trim($displayName));
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));

        $data = [
            'title'        => 'Dashboard | Chicken APP',
            'user_name'    => $displayName,
            'user_email'   => $user->email ?? '',
            'user_role'    => $group ? ucfirst($group->name) : 'Operasional',
            'user_initial' => $initials ?: 'CA',
        ];

        $this->load->view('mobile_dashboard', $data);
    }
}
