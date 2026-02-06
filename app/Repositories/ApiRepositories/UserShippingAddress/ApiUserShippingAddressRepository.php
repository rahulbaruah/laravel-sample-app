<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\UserShippingAddress;

use App\Contracts\User\UserShippingAddressRepositoryInterface;
use App\DTO\UserShippingAddressDTO;
use App\Models\UserShippingAddress;
use App\Repositories\ApiRepositories\Cart\ApiCartRepository;
use Illuminate\Support\Facades\Auth;

class ApiUserShippingAddressRepository implements UserShippingAddressRepositoryInterface
{
    private $model;

    public function __construct(UserShippingAddress $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        return $this->model::where('user_id', Auth::user()->id)->latest()->get();
    }

    public function store(object $dto)
    {
        if ($dto instanceof UserShippingAddressDTO) {
            if ($dto->default) {
                $this->model::where('user_id', Auth::user()->id)
                    ->update([
                        'default' => 0,
                    ]);
            }

            return $this->model::create($dto->toArray());
        }

        return false;
    }

    public function storeToCartUserShippingAddress(object $dto)
    {
        $userShippingAddress = $this->store($dto);

        if ($userShippingAddress) {
            (new ApiCartRepository)->addUserAddressToCart(Auth::user()->id, $userShippingAddress->id);

            return $userShippingAddress;
        }

        return false;
    }

    public function view(int $id)
    {
        return $this->model::where('user_id', Auth::user()->id)->find($id);
    }

    public function update(object $dto, int $id)
    {
        if ($dto instanceof UserShippingAddressDTO) {
            return $this->model::where('user_id', Auth::user()->id)
                ->whereId($id)
                ->update($dto->toArray());
        }
    }

    public function updateToCartUserShippingAddress(object $dto, int $userShippingAddressId)
    {
        if ($this->update($dto, $userShippingAddressId)) {
            (new ApiCartRepository)->addUserAddressToCart(Auth::user()->id, $userShippingAddressId);

            return true;
        }

        return false;
    }

    public function destroy(int $id): bool
    {
        $apiCartRepository = new ApiCartRepository;
        // Check if address is linked to cart
        // If linked, clear it from cart
        if ($apiCartRepository->checkIfUserAddressInCart(Auth::user()->id, $id)) {
            $apiCartRepository->clearUserAddressFromCart(Auth::user()->id);
        }

        $this->model::where('user_id', Auth::user()->id)
            ->whereId($id)
            ->delete();

        return true;
    }
}
