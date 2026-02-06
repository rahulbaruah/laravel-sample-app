<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Contracts\ApiAuth\AuthCheckRepositoryInterface;
use App\Contracts\User\UserRepositoryInterface;
use App\DTO\UserDTO;
use App\Enums\RolesEnum;
use App\Exceptions\Api\Auth\ApiLoginException;
use Exception;
use Laravel\Socialite\Facades\Socialite;

class GenerateUserAuthTokenAction
{
    const TOKEN_NAME = 'web-app';

    public function __construct(
        private AuthCheckRepositoryInterface $authCheckRepository,
        private UserRepositoryInterface $userRepository) {}

    public function execute(string $phone): string|bool
    {
        $user = $this->authCheckRepository->getUserFromPhone($phone);

        if ($user) {
            // Revoke all tokens...
            // $user->tokens()->delete();

            return $user->createToken(self::TOKEN_NAME)->plainTextToken;
        }

        throw ApiLoginException::invalidPhone();
    }

    public function generateFromEmail(string $email): string|bool
    {
        $user = $this->authCheckRepository->getUserFromEmail($email);

        if ($user) {
            return $user->createToken(self::TOKEN_NAME)->plainTextToken;
        }

        throw ApiLoginException::invalidEmail();
    }

    public function generateFromOAuthToken(
        string $accessToken,
        string $provider,
    ): string|bool {
        // @phpstan-ignore-next-line
        $oauthUser = Socialite::driver($provider)->userFromToken($accessToken);

        $name = $oauthUser->getName();
        $email = $oauthUser->getEmail();

        /* $oauthData = json_encode([
            'id' => $oauthUser->getId(),
            'nickname' => $oauthUser->getNickname(),
            'name' => $name,
            'email' => $email,
            'avatar' => $oauthUser->getAvatar(),
        ]); */

        try {
            return $this->generateFromEmail($email);
        } catch (Exception $e) {
            $userData = [
                'name' => $name,
                'email' => $email,
                'password' => generateRandomPassword(),
                'phone' => null,
                'role' => RolesEnum::CUSTOMER_SIMPLE->value,
            ];
            $this->userRepository->store(new UserDTO($userData));
            $this->userRepository->storeOauth($email, $provider);

            return $this->generateFromEmail($email);
        }
    }
}
