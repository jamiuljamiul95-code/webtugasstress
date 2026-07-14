<?php
namespace Core;

class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
        return $this;
    }

    public function get($key, $default = null)
    {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    public function has($key)
    {
        return isset($_SESSION[$key]);
    }

    public function remove($key)
    {
        unset($_SESSION[$key]);
        return $this;
    }

    public function flash($key, $value = null)
    {
        if ($value === null) {
            $flash = $this->get($key);
            $this->remove($key);
            return $flash;
        }
        return $this->set($key, $value);
    }

    public function destroy()
    {
        $_SESSION = [];
        session_destroy();
        return $this;
    }
}