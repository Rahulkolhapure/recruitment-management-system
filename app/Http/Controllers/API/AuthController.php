<?php

namespace App\Http\Controllers\API;

use App\DTO\Auth\LoginData;
use App\DTO\Auth\RegisterData;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\DTO\ProfileData;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService,
        private UserService $userService
    ) {}

    /**
     * Register User
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register(
            RegisterData::fromArray($request->validated())
        );

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'data' => $user,
        ], 201);
    }

    /**
     * Login User
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(
            LoginData::fromArray($request->validated())
        );

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data' => $result,
        ]);
    }

    /**
     * Logout User
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return response()->json([
            'success' => true,
            'message' => 'Logout successful.',
        ]);
    }

    /**
     * Logged-in User Profile
     */
    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    }

    /**
     * Update Logged-in User Profile
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse {

            $user = $request->user();

            $dto = ProfileData::fromArray(
                $request->validated()
            );

            $user = $this->userService->updateProfile(
                $user,
                $dto
            );

            return $this->successResponse(
                new UserResource($user),
                'Profile updated successfully.'
            );
        }
}