<?php

namespace App\Http\Controllers\Settings\System;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminBaseController;
use App\Http\Requests\Settings\Systems\CreateRoleRequest;
use App\Http\Requests\Settings\Systems\UpdateRoleRequest;
use App\Http\Resources\Settings\Systems\ProjectManagementListResource;
use App\Http\Resources\Settings\Systems\SubmitRoleResource;
use App\Services\Settings\Systems\ProjectService;

class ProjectController extends AdminBaseController
{
    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function getProjectList(Request $request)
    {
        try {
            $data = $this->projectService->getData($request);

            $result = new ProjectManagementListResource($data);
            return $this->respond($result);
        } catch (\Exception $e) {
            return $this->exceptionError($e->getMessage());
        }
    }

    public function createRolePage(Request $request)
    {
        return Inertia::render($this->source . 'settings/systems/role/create', [
            "title" => 'ERP ABB | Setting System Authentication',
            "additional" => [
                'permission_list' => $this->roleManagementService->getPermissionList()
            ]
        ]);
    }

    public function editRolePage($id, Request $request)
    {
        return Inertia::render($this->source . 'settings/systems/role/edit', [
            "title" => 'ERP ABB | Setting System Authentication',
            "additional" => [
                'permission_list' => $this->roleManagementService->getPermissionList(),
                'role' => $this->roleManagementService->findRoleById($id),
                'role_has_permissions' => $this->roleManagementService->getRoleHasPermissions($id)
            ]
        ]);
    }

    public function storeNewRole(CreateRoleRequest $request)
    {
        try {
            $data = $this->roleManagementService->storeData($request);

            $result = new SubmitRoleResource($data, 'Success Create New Role');
            return $this->respond($result);
        } catch (\Exception $e) {
            return $this->exceptionError($e->getMessage());
        }
    }

    public function updateRole($id, UpdateRoleRequest $request)
    {
        try {
            $data = $this->roleManagementService->updateData($id, $request);

            $result = new SubmitRoleResource($data, 'Success Update Role');
            return $this->respond($result);
        } catch (\Exception $e) {
            return $this->exceptionError($e->getMessage());
        }
    }

    public function deleteRole($id)
    {
        try {
            $data = $this->roleManagementService->deleteData($id);

            $result = new SubmitRoleResource($data, 'Success Delete Role');
            return $this->respond($result);
        } catch (\Exception $e) {
            return $this->exceptionError($e->getMessage());
        }
    }
}
