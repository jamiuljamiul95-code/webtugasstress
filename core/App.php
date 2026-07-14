<?php
namespace Core;

class App
{
    protected $router;
    protected $request;
    protected $response;

    public function __construct()
    {
        $this->request = new Request();
        $this->response = new Response();
        $this->router = $this->loadRoutes();
    }

    /**
     * routes/web.php mendaftarkan route lewat variabel $router.
     * require di sini membuat file itu berbagi scope lokal method ini,
     * jadi $router yang dipakai routes/web.php adalah objek yang sama
     * dengan yang dipakai dispatch() di bawah (bukan instance terpisah).
     */
    private function loadRoutes()
    {
        $router = new Router();
        require ROOT_PATH . '/routes/web.php';
        return $router;
    }

    public function run()
    {
        try {
            $url = $this->getUrl();
            $this->router->dispatch($url, $this->request, $this->response);
        } catch (\Exception $e) {
            $this->handleError($e);
        }
    }

    private function getUrl()
    {
        $url = isset($_GET['url']) ? $_GET['url'] : 'home/index';
        return rtrim($url, '/');
    }

    private function handleError(\Exception $e)
    {
        $code = $e->getCode() ?: 500;
        $message = $e->getMessage();

        $errorFile = VIEWS_PATH . '/errors/' . $code . '.php';

        if (file_exists($errorFile)) {
            $this->response->setStatusCode($code);
            include $errorFile;
        } else {
            // Fallback error
            $this->response->setStatusCode(500);
            echo "<h1>Error {$code}</h1>";
            echo "<p>{$message}</p>";
            if (getenv('APP_DEBUG') === 'true') {
                echo "<pre>" . $e->getTraceAsString() . "</pre>";
            }
        }
    }
}