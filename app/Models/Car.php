<?php

namespace App\Models;

use App\Enums\CarTypeEnum;
use App\Enums\Enums\FuelTypeEnum;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Guarded('id', 'updated_at', 'created_at')]
class Car extends Model
{
    public function casts(): array
    {
        return [
            'fuel_type' => FuelTypeEnum::class,
            'car_type' => CarTypeEnum::class,
        ];
    }

    public function history(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_car', 'car_id', 'user_id');
    }
}
