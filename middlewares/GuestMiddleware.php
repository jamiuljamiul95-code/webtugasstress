<?php
namespace Middlewares;

use Core\Middleware;
use Core\Request;
use Core\Response;
use Core\Auth;

class GuestMiddleware extends Middleware
{
    public function handle(Request $request, Response $response)
    {
        $auth = new Auth();
        if ($auth->check()) {
            $response->redirect('/');
            exit;
        }
    }
}