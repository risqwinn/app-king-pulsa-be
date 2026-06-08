<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */

    public function register()
    {
        $validator = Validator::make(request()->all(), [
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|unique:users,phone',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $avatarPath = null;

        if (request()->hasFile('avatar')) {
            $avatarPath = request()->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name'     => request('name'),
            'email'    => request('email'),
            'phone'    => request('phone'),
            'password' => Hash::make(request('password')),
            'avatar'   => $avatarPath,
            'role'     => 'user',
            'status'   => 'active',
        ]);

        if ($user) {
            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
            ]);
            return response()->json(['message' => 'Pendaftaran Berhasil'], 201);
        }

        return response()->json(['message' => 'Pendaftaran Gagal'], 500);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login()
    {
        $credentials = request(['email', 'password']);

        if (! $token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth()->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'name'     => 'sometimes|string',
            'phone'    => 'sometimes|unique:users,phone,' . $user->id,
            'password' => 'sometimes|min:6',
            'avatar'   => 'sometimes|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        if ($request->name)     $user->name     = $request->name;
        if ($request->phone)    $user->phone    = $request->phone;
        if ($request->password) $user->password = Hash::make($request->password);

        $user->save();

        return response()->json($user);
    }
}
