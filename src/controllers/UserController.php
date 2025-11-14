<?php
namespace Src\Controllers;

class UserController {

    // Menampilkan daftar semua user
    public function index(): void {
        echo json_encode([
            "success" => true,
            "data" => [
                [
                    "id" => 1,
                    "name" => "Admin",
                    "email" => "admin@example.com"
                ],
                [
                    "id" => 2,
                    "name" => "Novi",
                    "email" => "novi@example.com"
                ]
            ]
        ]);
    }

    // Menampilkan user berdasarkan ID
    public function show(int $id): void {
        echo json_encode([
            "success" => true,
            "data" => [
                "id" => $id,
                "name" => "User $id"
            ]
        ]);
    }
}
