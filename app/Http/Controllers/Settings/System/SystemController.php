<?php

namespace App\Http\Controllers\Settings\System;

use App\Actions\Utility\Setting\GetSystemSettingMenu;
use App\Http\Controllers\AdminBaseController;
use App\Http\Resources\Settings\Systems\GetGeneralSystemResource;
use App\Services\Settings\Systems\AuthenticationService;
use App\Services\Settings\Systems\GeneralSystemService;
use App\Services\Settings\Systems\ProjectService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SystemController extends AdminBaseController
{
    public function __construct(
        GetSystemSettingMenu $getSystemSettingMenu,
        AuthenticationService $authenticationService,
        ProjectService $projectService
    ) {
        $this->getSystemSettingMenu = $getSystemSettingMenu;
        $this->authenticationService = $authenticationService;
        $this->projectService = $projectService;
    }

    // public function SystemSettingIndex()
    // {
    //     return Inertia::render($this->source . 'settings/systems/general/Index', [
    //         "title" => 'ERP ABB | Setting System General',
    //         "additional" => [
    //             'menu' => $this->getSystemSettingMenu->handle(),
    //             'data' => $this->generalSystemService->getGeneralSystemSettings()
    //         ]
    //     ]);
    // }

    public function AuthenticationSettingIndex()
    {
        return Inertia::render($this->source . 'settings/systems/authentication/Index', [
            "title" => 'ERP ABB | Setting System Authentication',
            "additional" => [
                'menu' => $this->getSystemSettingMenu->handle(),
                'data' => $this->authenticationService->getData()
            ]
        ]);
    }

    public function projectSettingIndex()
    {
        return Inertia::render($this->source . 'settings/systems/project/Index', [
            "title" => 'ERP ABB | Project Management',
            "additional" => [
                'menu' => $this->getSystemSettingMenu->handle(),
                'data' => $this->projectService->getData()
            ]
        ]);
    }
    public function roleSettingIndex()
    {
        return Inertia::render($this->source . 'settings/systems/role/Index', [
            "title" => 'ERP ABB | Setting System Authentication',
            "additional" => [
                'menu' => $this->getSystemSettingMenu->handle(),
                'data' => $this->authenticationService->getData()
            ]
        ]);
    }
}
