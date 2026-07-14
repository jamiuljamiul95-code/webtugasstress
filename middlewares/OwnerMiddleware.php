<?php
namespace Middlewares;

use Core\Middleware;
use Core\Request;
use Core\Response;
use Core\Auth;

class OwnerMiddleware extends Middleware
{
    public function handle(Request $request, Response $response)
    {
        $auth = new Auth();
        if (!$auth->check() || !$auth->isOwner()) {
            $response->redirect('/auth/login');
            exit;
        }
    }
}