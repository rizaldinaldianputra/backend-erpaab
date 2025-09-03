<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Controllers\Controller;

class ApiBaseController extends Controller
{
    /**
     * Return error response
     *
     * @param mixed $exception
     * @param int $status
     * @return \Illuminate\Http\JsonResponse
     */
    public function exceptionError($exception, $status = 400)
    {
        // Pastikan status code valid
        if ($status < 100 || $status > 599) {
            $status = 400; // fallback
        }

        return response()->json([
            'meta' => [
                'success' => false,
                'error'   => is_array($exception) ? $exception : (string) $exception,
            ]
        ], $status);
    }

    /**
     * Return success message
     */
    public function messageSuccess($message = "Success", $status = 200)
    {
        return response()->json([
            'meta' => [
                'success' => true,
                'message' => $message,
            ]
        ], $status);
    }

    /**
     * Return success response with empty data
     */
    public function emptyDataSuccess($message = "Success", $status = 200)
    {
        return response()->json([
            'data' => (object) [],
            'meta' => [
                'success'    => true,
                'message'    => $message,
                'pagination' => (object) [],
            ],
        ], $status);
    }

    /**
     * Return generic response
     */
    public function respond($data, $status = 200)
    {
        return response()->json($data, $status);
    }

    /**
     * Paginate from array or collection
     */
    public function paginate($data, $perPage = 5, $options = [])
    {
        // Get current page from query param
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        // Convert to collection if not already
        $collection = $data instanceof Collection ? $data : new Collection($data);

        // Slice the collection to get items for the current page
        $currentPageResults = $collection->slice(($currentPage - 1) * $perPage, $perPage)->values();

        // Create paginator
        $paginator = new LengthAwarePaginator(
            $currentPageResults,
            $collection->count(),
            $perPage,
            $currentPage,
            $options
        );

        return $paginator->setPath(url()->current())->appends(['per_page' => $perPage]);
    }
}
