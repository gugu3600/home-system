<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Http\Resources\RegisterResource;
use App\Http\Resources\UserResource;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\JWT;


class AuthController extends BaseController
{

    protected $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }
    
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $password = Hash::make($data["password"]);
        $data["password"] = $password;
        // dd($data);
        $user = $this->userRepo->create($data);
        $user->assignRole("admin");
        // dd($user);
        return $this->success(new RegisterResource($user),"Register Successfully",200);
    }
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if(! $token = JWTAuth::attempt($credentials))
            {
                return $this->error("Wrong Username or Password",null,422);
            }
        
            $user = JWTAuth::user();

            // Set JWT token as HTTP-only cookie
            $cookie = cookie(
                'token', 
                $token, 
                config('jwt.ttl'), // Token expiration in minutes
                null, // path
                null, // domain
                false, // secure (false for localhost)
                true, // httpOnly
                false, // raw
                'Lax' // sameSite
            );

            return $this->success([
                "token" => $token,
                "user" => new UserResource($user)
            ],"User Login Successfully",200)->withCookie($cookie);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());
        
        $cookie = cookie()->forget('token');

        return $this->success(null, "Logged out successfully")->withCookie($cookie);
    }
    public function verify()
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return $this->error("User not found", null, 404);
            }
            return $this->success(new UserResource($user), "User fetched successfully",200);
        } catch (\Exception $e) {
            return $this->error("Invalid token", null, 401);
        }
    }
}
