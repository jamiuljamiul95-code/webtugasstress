<?php
namespace Controllers;

use Core\Controller;

class AboutController extends Controller
{
    public function index()
    {
        return $this->render('about/index', [
            'title' => 'About Us - Jinsei Clothing'
        ]);
    }
}