<?php
// app/controllers/Home.php

class Home extends Controller {
    
    public function index($name = "Khách") {
        // Chuẩn bị mảng dữ liệu để truyền sang View
        $data = [
            'name' => $name
        ];

        // Gọi phương thức view() từ lớp cha (Controller.php)
        // Tham số 1: Tên file view (không cần đuôi .php)
        // Tham số 2: Mảng dữ liệu
        $this->view('home_index', $data);
    }
}