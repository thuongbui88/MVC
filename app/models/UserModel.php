<?php
// app/models/UserModel.php

class UserModel {
    // Giả lập dữ liệu trong Database
    private $users = [
        1 => [  'id' => 1, 'name' => 'Nguyễn Văn A', 'role' => 'Admin', 
                'phone' => '0901234567', 'address' => 'Hà Nội'],
        2 => [  'id' => 2, 'name' => 'Trần Thị B', 'role' => 'Editor', 
                'phone' => '0908887776', 'address' => 'Đà Nẵng'],
        3 => [  'id' => 3, 'name' => 'Lê Văn C',  'role' => 'User', 
                'phone' => '0905554443', 'address' => 'TP.HCM']
    ];

    public function getAllUsers() {
        return $this->users;
    }

    public function findUserById($id) {
        // Trong thực tế: SELECT * FROM users WHERE id = $id
        return $this->users[$id] ?? null;
    }
}