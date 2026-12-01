<?php
/** Registration, login and logout. */
class AuthController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }
        $this->view('auth/register', ['old' => [], 'errors' => []], 'Register');
    }

    public function register(): void
    {
        $old = [
            'username' => trim($_POST['username'] ?? ''),
            'email'    => strtolower(trim($_POST['email'] ?? '')),
        ];

        $v = new Validator($_POST);
        $v->required('username', 'Username')
          ->minLength('username', 'Username', 3)
          ->maxLength('username', 'Username', 50)
          ->pattern('username', 'Username', '/^[A-Za-z0-9_.-]+$/', 'can only contain letters, numbers, dot, dash and underscore.')
          ->required('email', 'Email')
          ->email('email', 'Email')
          ->maxLength('email', 'Email', 150)
          ->required('password', 'Password')
          ->password('password', 'Password')
          ->matches('password_confirm', 'password', 'Passwords do not match.');

        if (!$v->fails()) {
            if ($this->users->usernameExists($old['username'])) {
                $v->addError('username', 'This username is already taken.');
            }
            if ($this->users->emailExists($old['email'])) {
                $v->addError('email', 'This email is already registered.');
            }
        }

        if ($v->fails()) {
            $this->view('auth/register', ['old' => $old, 'errors' => $v->errors()], 'Register');
            return;
        }

        // The very first account becomes the admin. Everyone after that is a regular user.
        $role = $this->users->count() === 0 ? 'admin' : 'user';

        try {
            $id = $this->users->create($old['username'], $old['email'], $_POST['password'], $role);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // duplicate (two people registering at the same time)
                $this->view('auth/register', ['old' => $old, 'errors' => ['email' => 'This username or email is already registered.']], 'Register');
                return;
            }
            throw $e;
        }

        Auth::login(['id' => $id, 'username' => $old['username'], 'role' => $role]);
        Session::flash('success', $role === 'admin'
            ? 'Welcome! You are the first user, so your account is the Admin.'
            : 'Account created. Welcome!');
        $this->redirect('dashboard');
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }
        $this->view('auth/login', ['old' => [], 'error' => ''], 'Login');
    }

    public function login(): void
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $v = new Validator($_POST);
        $v->required('email', 'Email')->email('email', 'Email')->required('password', 'Password');
        if ($v->fails()) {
            $this->view('auth/login', ['old' => ['email' => $email], 'error' => implode(' ', $v->errors())], 'Login');
            return;
        }

        $user = $this->users->authenticate($email, $password);
        if (!$user) {
            // Same message for "no such email" and "wrong password" on purpose.
            $this->view('auth/login', ['old' => ['email' => $email], 'error' => 'Email or password is incorrect.'], 'Login');
            return;
        }

        Auth::login($user);
        Session::flash('success', 'Welcome back, ' . $user['username'] . '!');
        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        Session::start();
        Session::flash('success', 'You have been logged out.');
        $this->redirect('login');
    }
}
