<?php

namespace App\Controllers;

class GuideController extends Controller
{
    public function index(): void
    {
        $this->render('guide/index', [
            'title' => 'Hướng dẫn sử dụng',
            'role' => $_SESSION['user']['role'] ?? 'staff'
        ]);
    }
}
