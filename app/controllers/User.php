<?php
// app/controllers/User.php

class User extends Controller {
    
    public function index() {
        $userModel = $this->model('UserModel');
        $listUsers = $userModel->getAllUsers();
        $this->view('user_list', [
            'page_title' => 'Danh sách thành viên',
            'users' => $listUsers
        ]);
    }

    // Phương thức chi tiết người dùng
    public function detail($id = 0) {
        // 1. Khởi tạo Model
        $userModel = $this->model('UserModel');

        // 2. Lấy dữ liệu người dùng theo ID
        $user = $userModel->findUserById($id);

        // 3. Kiểm tra dữ liệu
        if (!$user) {
            // Nếu không tìm thấy, có thể hiển thị trang lỗi 404
            die("Người dùng không tồn tại!");
        }

        // 4. Đẩy dữ liệu ra view chi tiết
        $this->view('user_detail', [
            'page_title' => 'Hồ sơ cá nhân: ' . $user['name'],
            'user' => $user
        ]);
    }
}