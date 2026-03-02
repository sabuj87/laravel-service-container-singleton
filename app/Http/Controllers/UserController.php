<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Contracts\UserServiceInterface;
use App\Services\UserService;

class UserController extends Controller
{
    protected $userService;

    // ✅ Constructor Injection (interface)
    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    // Using constructor-injected service
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
        ]);

      $user =  app(UserServiceInterface::class)->register($data);
      $last_user = app(UserServiceInterface::class)->getLastUser();

        return response()->json([
            'message' => 'User registered via constructor injection',
            'user' => $user,
            'last_user' => $last_user
        ]);
    }

    // Using method injection (concrete class)
    public function registerMethod(Request $request, UserService $userService)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
        ]);

        $user = $userService->register($data);

        return response()->json([
            'message' => 'User registered via method injection',
            'user' => $user
        ]);
    }

    // Show last registered user (constructor service)
    public function lastRegistered()
    {
        return response()->json([
            'last_user' => $this->userService->getLastUser()
        ]);
    }
}
