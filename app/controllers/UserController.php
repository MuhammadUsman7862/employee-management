<?php
/** Admin-only page to see users and change their role. */
class UserController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->view('users/index', ['users' => $this->users->all()], 'Users');
    }

    public function updateRole(): void
    {
        $this->requireAdmin();
        $id = (int) ($_POST['id'] ?? 0);
        $role = (string) ($_POST['role'] ?? '');

        if (!in_array($role, ['admin', 'user'], true) || !$this->users->findById($id)) {
            throw new HttpException(404, 'User not found.');
        }
        if ($id === Auth::id()) {
            Session::flash('error', 'You cannot change your own role. Ask another admin.');
            $this->redirect('users');
        }

        $this->users->updateRole($id, $role);
        Session::flash('success', 'Role updated.');
        $this->redirect('users');
    }
}
