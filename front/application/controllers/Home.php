<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Home extends MY_Controller {

        public function __construct()
        {
            parent::__construct();
        }

        public function index()
        {
            $params['script'] = 'home/scripts/home_script';
            $dados['params'] = $params;
            $this->template->load('template', 'home/home', $dados);
        }
    }