<?php
namespace Core;

class Request
{
    public function getMethod()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getPath()
    {
        $path = isset($_GET['url']) ? $_GET['url'] : '';
        return '/' . trim($path, '/');
    }

    public function get($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }

    public function post($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? $_POST[$key] : $default;
    }

    public function input($key = null, $default = null)
    {
        $data = array_merge($_GET, $_POST);
        if ($key === null) {
            return $data;
        }
        return isset($data[$key]) ? $data[$key] : $default;
    }

    public function all()
    {
        return array_merge($_GET, $_POST);
    }

    public function files($key = null)
    {
        if ($key === null) {
            return $_FILES;
        }
        return isset($_FILES[$key]) ? $_FILES[$key] : null;
    }

    public function cookie($key = null, $default = null)
    {
        if ($key === null) {
            return $_COOKIE;
        }
        return isset($_COOKIE[$key]) ? $_COOKIE[$key] : $default;
    }

    public function server($key = null, $default = null)
    {
        if ($key === null) {
            return $_SERVER;
        }
        return isset($_SERVER[$key]) ? $_SERVER[$key] : $default;
    }

    public function isAjax()
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    public function isPost()
    {
        return $this->getMethod() === 'POST';
    }

    public function isGet()
    {
        return $this->getMethod() === 'GET';
    }
}