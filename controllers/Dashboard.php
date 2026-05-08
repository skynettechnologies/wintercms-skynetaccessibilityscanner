<?php namespace Skynettechnologies\Skynetaccessibilityscanner\Controllers;

use Backend\Classes\Controller;
use Backend\Facades\BackendMenu;
use BackendAuth;

class Dashboard extends Controller
{
    public function __construct()
    {
        parent::__construct();

        // Sets the backend menu context so the correct menu highlights
        BackendMenu::setContext('Skynettechnologies.Skynetaccessibilityscanner', 'skynetaccessibilityscanner');
    }

    public function index()
    {
        $this->pageTitle = 'Accessibility Dashboard';
        // $user = BackendAuth::getUser();

        // // 👇 Pass to view
        // $this->vars['name'] = $user ? $user->full_name : 'Guest';
        // $this->vars['email'] = $user ? $user->email : '';
    }
     public function scanner()
    {
        $user = BackendAuth::getUser();

        return view('skynettechnologies.skynetaccessibilityscanner::scanner', [
            'username' => $user ? $user->full_name : 'Guest',
            'email'    => $user ? $user->email : ''
        ]);
    }
}

