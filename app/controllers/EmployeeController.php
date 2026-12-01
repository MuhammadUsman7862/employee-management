<?php
/**
 * Employee CRUD.
 *  - Any logged-in user: list, search, filter, edit
 *  - Admin only: create and delete
 */
class EmployeeController extends Controller
{
    private Employee $employees;
    private Department $departments;

    public function __construct()
    {
        $this->employees = new Employee();
        $this->departments = new Department();
    }

    public function index(): void
    {
        $this->requireLogin();

        $filters = [
            'q'             => trim((string) ($_GET['q'] ?? '')),
            'department_id' => (int) ($_GET['department_id'] ?? 0),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->employees->paginate($filters, $page, (int) config('app.per_page', 10));

        $this->view('employees/index', [
            'result'      => $result,
            'filters'     => $filters,
            'departments' => $this->departments->all(),
        ], 'Employees');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->form('employees/form', [], [], 'Add employee', 'employees/store');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $data = $this->cleanInput();
        $errors = $this->validate($data);

        if (!$errors) {
            try {
                $this->employees->create($data);
                Session::flash('success', 'Employee added.');
                $this->redirect('employees');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errors['email'] = 'Another employee already uses this email.';
            }
        }
        $this->form('employees/form', $data, $errors, 'Add employee', 'employees/store');
    }

    public function edit(): void
    {
        $this->requireLogin();
        $employee = $this->findOr404($this->idFromQuery());
        $this->form('employees/form', $employee, [], 'Edit employee', 'employees/update', $employee['id']);
    }

    public function update(): void
    {
        $this->requireLogin();
        $id = (int) ($_POST['id'] ?? 0);
        $this->findOr404($id);

        $data = $this->cleanInput();
        $errors = $this->validate($data, $id);

        if (!$errors) {
            try {
                $this->employees->update($id, $data);
                Session::flash('success', 'Employee updated.');
                $this->redirect('employees');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errors['email'] = 'Another employee already uses this email.';
            }
        }
        $this->form('employees/form', $data, $errors, 'Edit employee', 'employees/update', $id);
    }

    public function destroy(): void
    {
        $this->requireAdmin();
        $id = (int) ($_POST['id'] ?? 0);
        $this->findOr404($id);

        $this->employees->delete($id);
        Session::flash('success', 'Employee deleted.');
        $this->redirect('employees');
    }

    // ---- helpers -----------------------------------------------------------

    private function form(string $view, array $employee, array $errors, string $title, string $action, int $id = 0): void
    {
        $this->view($view, [
            'employee'    => $employee,
            'errors'      => $errors,
            'departments' => $this->departments->all(),
            'action'      => $action,
            'id'          => $id,
            'heading'     => $title,
        ], $title);
    }

    private function findOr404(int $id): array
    {
        $employee = $id > 0 ? $this->employees->find($id) : null;
        if (!$employee) {
            throw new HttpException(404, 'Employee not found.');
        }
        return $employee;
    }

    private function cleanInput(): array
    {
        $out = [];
        foreach (['first_name', 'last_name', 'email', 'phone', 'job_title', 'salary', 'hire_date', 'department_id'] as $f) {
            $out[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        $out['email'] = strtolower($out['email']);
        return $out;
    }

    private function validate(array $d, int $ignoreId = 0): array
    {
        $v = new Validator($d);
        $v->required('first_name', 'First name')->maxLength('first_name', 'First name', 50)
          ->required('last_name', 'Last name')->maxLength('last_name', 'Last name', 50)
          ->required('email', 'Email')->email('email', 'Email')->maxLength('email', 'Email', 150)
          ->pattern('phone', 'Phone', '/^[0-9+\-\s()]{7,20}$/', 'must be 7 to 20 characters: digits, spaces, + - ( ).')
          ->required('job_title', 'Job title')->maxLength('job_title', 'Job title', 100)
          ->required('salary', 'Salary')->number('salary', 'Salary', 0, 99999999.99)
          ->required('hire_date', 'Hire date')->date('hire_date', 'Hire date')
          ->required('department_id', 'Department');

        if ($d['department_id'] !== '' && !$this->departments->find((int) $d['department_id'])) {
            $v->addError('department_id', 'Please choose a valid department.');
        }
        if ($d['email'] !== '' && $this->employees->emailExists($d['email'], $ignoreId)) {
            $v->addError('email', 'Another employee already uses this email.');
        }
        return $v->errors();
    }
}
