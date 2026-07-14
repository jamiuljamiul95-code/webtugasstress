<?php
namespace Core;

class View
{
    protected $layout = 'main';
    protected $data = [];

    public function render($view, $data = [])
    {
        $this->data = array_merge($this->data, $data);
        extract($this->data);

        $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            throw new \Exception("View {$view} not found", 404);
        }

        ob_start();
        require_once $viewFile;
        $content = ob_get_clean();

        // Check for layout
        if (isset($this->data['layout'])) {
            $layoutFile = VIEWS_PATH . '/layouts/' . $this->data['layout'] . '.php';
            if (file_exists($layoutFile)) {
                require_once $layoutFile;
                return;
            }
        }

        echo $content;
    }

    public function setLayout($layout)
    {
        $this->layout = $layout;
        return $this;
    }

    public function partial($partial, $data = [])
    {
        extract($data);
        $partialFile = VIEWS_PATH . '/partials/' . $partial . '.php';
        if (file_exists($partialFile)) {
            require_once $partialFile;
        }
    }

    public function escape($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}