<?php

declare(strict_types=1);

namespace App\Repositories\Setting;

use App\Contracts\DefaultRepositoryInterface;
use App\DTO\SettingDTO;
use App\Models\Setting;
use App\Observers\SettingObserver;

class SettingRepository implements DefaultRepositoryInterface
{
    const PER_PAGE = 10;

    private $model;

    public function __construct(Setting $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        return $this->model::paginate(perPage: self::PER_PAGE, page: (int) request('page'));
    }

    public function store($settingDto)
    {
        if ($settingDto instanceof SettingDTO) {
            $this->model::create($settingDto->toArray());
        }
    }

    public function view(int $id)
    {
        return $this->model::findOrFail($id);
    }

    public function update($settingDto, int $id)
    {
        if ($settingDto instanceof SettingDTO) {
            $this->model::whereId($id)
                ->update($settingDto->toArray());

            $observer = new SettingObserver;
            $observer->updated($this->model::whereId($id)->first());
        }
    }

    public function destroy(int $id): bool
    {
        $this->model::whereId($id)->first()?->delete();

        return true;
    }

    public function getByKey(string $key): string
    {
        return $this->model::where('key', 'LIKE', $key)->first()?->value('value') ?? '';
    }
}
