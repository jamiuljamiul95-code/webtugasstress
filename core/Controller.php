<?php
namespace Core;

abstract class Controller
{
    protected $request;
    protected $response;
    protected $view;
    protected $db;

    public function __construct()
    {
        $this->request = new Request();
        $this->response = new Response();
        $this->view = new View();
        $this->db = Database::getInstance()->getConnection();
    }

    protected function render($view, $data = [])
    {
        return $this->view->render($view, $data);
    }

    protected function json($data, $statusCode = 200)
    {
        $this->response->setStatusCode($statusCode);
        $this->response->setHeader('Content-Type', 'application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    protected function validate($data, $rules)
    {
        $validator = new Validator();
        return $validator->validate($data, $rules);
    }
}