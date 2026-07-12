<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(
            User::all()->map(fn ($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'roles' => $u->getRoleNames()->toArray(),
            ])
        );
    }

    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);

        if ($user->hasRole('admin')) {
            $user->removeRole('admin');
        } else {
            $user->assignRole('admin');
        }

        return response()->json([
            'id' => $user->id,
            'roles' => $user->getRoleNames()->toArray(),
        ]);
    }
}
