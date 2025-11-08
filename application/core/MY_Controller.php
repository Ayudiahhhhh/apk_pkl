<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class MY_Controller
 * Base controller to enforce authentication and (optional) role-based access
 *
 * @property CI_Session $session
 * @property CI_URI $uri
 * @property CI_Router $router
 */
class MY_Controller extends CI_Controller
{
    /** @var array|null list of allowed roles for this controller (null = allow any logged-in user) */
    protected $allowed_roles = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('M_squrity');

        // Enforce authentication via security model
        $this->M_squrity->getsqurity();

        // Enforce role if configured
        if (is_array($this->allowed_roles) && !empty($this->allowed_roles)) {
            $level = $this->session->userdata('level');
            if (!in_array($level, $this->allowed_roles, true)) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman tersebut');
                redirect('dashboard');
            }
        }
    }
}
