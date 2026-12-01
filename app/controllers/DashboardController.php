<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $employees = new Employee();
        $this->view('dashboard/index', [
            'employeeCount'   => $employees->count(),
            'departmentCount' => (new Department())->count(),
            'recent'          => $employees->recent(5),
        ], 'Dashboard');
    }
}
