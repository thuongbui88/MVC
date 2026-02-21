<?php
class App {
    // Các biến mặc định
    protected $controller = "Home"; // Controller mặc định
    protected $method = "index";    // Method mặc định
    protected $params = [];         // Tham số mặc định

    // Hàm khởi tạo
    public function __construct() {
        $url = $this->parseUrl();

        // 1. Kiểm tra sự tồn tại của Controller
        if (isset($url[0]) && file_exists('../app/controllers/' . ucfirst($url[0]) . '.php')) {
            $this->controller = ucfirst($url[0]);
            unset($url[0]);
        }
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Kiểm tra sự tồn tại của Method trong Controller
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 3. Xử lý tham số còn lại
        $this->params = $url ? array_values($url) : [];

        // 4. Thực thi Controller và Method với tham số truyền vào
        call_user_func_array([$this->controller, $this->method], $this->params);
    }
    // Phương thức phân tích URL
    private function parseUrl() {
        // URL sẽ có dạng: /Controller/Method/Param1/Param2/...
        if (isset($_GET['url'])) {
            // Loại bỏ dấu gạch chéo ở đầu và cuối, sau đó phân tách thành mảng
            return explode('/', filter_var(trim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
    }
}