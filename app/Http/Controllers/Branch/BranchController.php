<?php

namespace App\Http\Controllers\Branch;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\Approval\ApprovalService;
use App\Http\Controllers\AdminBaseController;
use App\Http\Requests\Approval\RejectApprovalRequest;
use App\Http\Resources\Approval\ApprovalListResource;
use App\Http\Resources\Approval\SubmitApprovalResource;
use App\Services\Attendance\Attendance\AttendanceOverviewService;

class BranchController extends AdminBaseController
{
    public function __construct(
        ApprovalService $approvalService,
        AttendanceOverviewService $attendanceOverviewService
    ) {
        $this->approvalService = $approvalService;
        $this->attendanceOverviewService = $attendanceOverviewService;

        $this->title = "ERP ABB | Branch Project";
        $this->path = "branch/index";
        $this->data = [];
    }

    public function getData(Request $request)
{
    try {
        $projects = DB::table('projects')->paginate(10);

        return response()->json([
            'data' => $projects->items(), // ambil array data saja
            'meta' => [
                'pagination' => [
                    'total' => $projects->total(),
                    'count' => $projects->count(),
                    'per_page' => $projects->perPage(),
                    'current_page' => $projects->currentPage(),
                    'total_pages' => $projects->lastPage(), // ubah dari last_page ke total_pages
                ],
            ],
        ]);
    } catch (\Exception $e) {
        return $this->exceptionError($e->getMessage());
    }
}



    public function getAllData()
{
    try {
        $projects = DB::table('projects')
            ->where('status', '=', 'Aktif')
            ->whereNull('deleted_at')
            ->get();

        $projectFilter = [];

        foreach ($projects as $itemProject) {
            $request = app(Request::class);
            $request->filter_branch = $itemProject->id;

            // Ambil data kehadiran dari service
            $data = $this->attendanceOverviewService->getAttendanceListTodayDashboard($request);

            $dataFilter = [];

            foreach ($data as $item) {
                if (in_array($item['attendances'][date('j')]['status'], ['late', 'absent'])) {
                    $item['attendances'] = $item['attendances'][date('j')]['status'];
                    $dataFilter[] = $item;
                }
            }

            $itemProject->attendances = $dataFilter;

            $projectFilter[] = $itemProject;
        }

        return $this->respond($projectFilter);
    } catch (\Exception $e) {
        return $this->exceptionError($e->getMessage());
    }
}


    //get data area by branch id and pleton by id area
    public function getDataArea(Request $request)
    {
        try {
            $project = DB::table('area')->select('area.*')->where('area.id_branch', $request->id)->whereNull('area.deleted_at')->paginate(10);
            //foreach project
            foreach ($project as $key => $value) {
                $pleton = DB::table('pleton')->select('pleton.*')->where('pleton.id_area', $value->id)->whereNull('pleton.deleted_at')->get();
                $project[$key]->pleton = $pleton;
            }
            return $this->respond($project);
        } catch (\Exception $e) {
            return $this->exceptionError($e->getMessage());
        }
    }
    public function getDataEmploy(Request $request)
    {
        try {
            $project = DB::table('users')->select('users.name', 'users.id')->get();

            return $this->respond($project);
        } catch (\Exception $e) {
            return $this->exceptionError($e->getMessage());
        }
    }
}
