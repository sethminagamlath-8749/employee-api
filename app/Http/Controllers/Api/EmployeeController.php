<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Services\EmployeeService;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;

class EmployeeController extends Controller
{
    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index(Request $request)
    {
        $employees = $this->employeeService->getAllEmployees(
            $request->search
        );

        return ApiResponse::success(
            $employees,
            'Employees fetched successfully'
        );
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = $this->employeeService->createEmployee($request->validated());

        return ApiResponse::success(
            $employee,
            'Employee created successfully',
            201
        );
    }

    public function show($id)
    {
        $employee = $this->employeeService->getEmployeeById($id);

        return new EmployeeResource($employee);
    }

    public function update(UpdateEmployeeRequest $request, $id)
    {
        $employee = $this->employeeService->updateEmployee($id, $request->validated());

        return ApiResponse::success(
            $employee,
            'Employee updated successfully'
        );
    }

    public function destroy($id)
    {
        $this->employeeService->deleteEmployee($id);

        return ApiResponse::success(
            null,
            'Employee deleted successfully'
        );
    }
}
