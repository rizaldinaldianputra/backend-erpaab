<?php

namespace App\Actions\Options;

use App\Models\Role;
use Illuminate\Support\Facades\Log;

class GetRoleOptions
{
    public function handle($isSuperadmin = false)
    {
        $query = Role::query();

        // Jika user bukan superadmin, sembunyikan role superadmin
        if (!$isSuperadmin) {
            $query->where('name', '!=', 'superadmin');
        }

        return $query->get()->map(function ($role) {
            return [
                'value' => $role->id,
                'label' => $role->name,
            ];
        })->values();
    }


}
