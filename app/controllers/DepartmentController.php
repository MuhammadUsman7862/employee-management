<?php
/**
 * Department CRUD.
 *  - Any logged-in user: view the list
 *  - Admin only: create, edit, delete
 */
class DepartmentController extends Controller
{
    private Department $departments;

    public function __construct()
    {
        $this->departments = new Department();
    }

    public function index(): void
    {
        $this->requireLogin();
        $this->view('departments/index', ['departments' => $this->departments->allWithCounts()], 'Departments');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->form([], [], 'Add department', 'departments/store');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $data = $this->cleanInput();
        $errors = $this->validate($data);

        if (!$errors) {
            try {
                $this->departments->create($data['name'], $data['description'] ?: null);
                Session::flash('success', 'Department added.');
                $this->redirect('departments');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errors['name'] = 'A department with this name already exists.';
            }
        }
        $this->form($data, $errors, 'Add department', 'departments/store');
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $department = $this->findOr404($this->idFromQuery());
        $this->form($department, [], 'Edit department', 'departments/update', $department['id']);
    }

    public function update(): void
    {
        $this->requireAdmin();
        $id = (int) ($_POST['id'] ?? 0);
        $this->findOr404($id);

        $data = $this->cleanInput();
        $errors = $this->validate($data, $id);

        if (!$errors) {
            try {
                $this->departments->update($id, $data['name'], $data['description'] ?: null);
                Session::flash('success', 'Department updated.');
                $this->redirect('departments');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errors['name'] = 'A department with this name already exists.';
            }
        }
        $this->form($data, $errors, 'Edit department', 'departments/update', $id);
    }

    public function destroy(): void
    {
        $this->requireAdmin();
        $id = (int) ($_POST['id'] ?? 0);
        $this->findOr404($id);

        if ($this->departments->employeeCount($id) > 0) {
            Session::flash('error', 'This department still has employees. Move or delete them first.');
            $this->redirect('departments');
        }

        $this->departments->delete($id);
        Session::flash('success', 'Department deleted.');
        $this->redirect('departments');
    }

    // ---- helpers -----------------------------------------------------------

    private function form(array $department, array $errors, string $title, string $action, int $id = 0): void
    {
        $this->view('departments/form', [
            'department' => $department,
            'errors'     => $errors,
            'action'     => $action,
            'id'         => $id,
            'heading'    => $title,
        ], $title);
    }

    private function findOr404(int $id): array
    {
        $department = $id > 0 ? $this->departments->find($id) : null;
        if (!$department) {
            throw new HttpException(404, 'Department not found.');
        }
        return $department;
    }

    private function cleanInput(): array
    {
        return [
            'name'        => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
    }

    private function validate(array $d, int $ignoreId = 0): array
    {
        $v = new Validator($d);
        $v->required('name', 'Name')->minLength('name', 'Name', 2)->maxLength('name', 'Name', 100)
          ->maxLength('description', 'Description', 255);

        if ($d['name'] !== '' && $this->departments->nameExists($d['name'], $ignoreId)) {
            $v->addError('name', 'A department with this name already exists.');
        }
        return $v->errors();
    }
}
