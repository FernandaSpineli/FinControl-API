<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(
    'company_id',
    'user_id',
    'role'
)]
class CompanyUser extends Pivot
{
    protected $table = 'company_user';

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
        ];
    }
}
