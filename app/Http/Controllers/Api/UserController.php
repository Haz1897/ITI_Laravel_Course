<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['posts', 'image'])->paginate(15);
        $response = ['success' => true, 'message' => 'Users fetched', 'data' => UserResource::collection($users)];
        return $response;
    }
    public function show(string $id)
    {
        $user = User::with(['posts', 'image'])->findOrFail($id);
        if (!$user) {
            $response = ['success' => false, 'message' => 'Post not found'];
        } else {
            $response = ['success' => true, 'message' => 'User found', 'data' => new UserResource($user)];
        }

        return $response;
    }
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
            'name' => 'required|min:3',
        ]);

        $user = User::create([
            'name' => $request->input("name"),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password'))
        ]);

        $response = ['success' => true, 'message' => 'Added user'];
        return $response;
    }
}
