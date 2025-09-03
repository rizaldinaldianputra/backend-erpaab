<?php

namespace App\Services\Settings\Systems;

use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function getData()
    {
        return DB::table('branches')
            ->whereNull('branches.deleted_at')
            ->join('users', 'users.id', '=', 'branches.manager')
            ->select('branches.*', 'users.id as iduser', 'users.name as nameuser')
            ->paginate(10);
    }
}
