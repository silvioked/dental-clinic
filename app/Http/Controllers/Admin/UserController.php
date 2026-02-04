<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderByDesc('created_at')->get(['id', 'email', 'full_name', 'phone', 'role', 'created_at']);
        return view('admin.users', compact('users'));
    }
}
