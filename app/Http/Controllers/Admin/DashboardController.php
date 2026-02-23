<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FriendCharacter;
use App\Models\FriendCategory;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalFriends = FriendCharacter::count();
        $totalCategories = FriendCategory::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalFriends',
            'totalCategories'
        ));
    }
}