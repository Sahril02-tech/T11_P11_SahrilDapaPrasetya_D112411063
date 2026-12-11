<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilesController extends Controller
{
    /**
     * POST /profile
     * Membuat atau memperbarui profile milik user yang sedang login
     */
    public function storeOrUpdate(Request $request)
    {
        $userId = Auth::user()->id;

        $profile = Profile::updateOrCreate(
            ['user_id' => $userId],
            [
                'bio'     => $request->input('bio'),
                'phone'   => $request->input('phone'),
                'address' => $request->input('address'),
            ]
        );

        // Kembalikan data User beserta relasi One-to-One profile-nya
        $userWithProfile = User::with('profile')->find($userId);

        return response()->json($userWithProfile, 200);
    }

    /**
     * GET /profile
     * Menampilkan data user beserta profile-nya (One-to-One)
     */
    public function show()
    {
        $userWithProfile = User::with('profile')->find(Auth::user()->id);
        return response()->json($userWithProfile, 200);
    }
}