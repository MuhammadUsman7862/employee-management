<?php
/** Base class: shared helpers for every controller. */
abstract class Controller
{
    protected function view(string $view, array $data = [], string $title = ''): void
    {
        View::render($view, $data, $title);
    }

    protected function redirect(string $route, array $params = []): never
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    protected function requireLogin(): void
    {
        if (!Auth::check()) {
            Session::flash('error', 'Please log in to continue.');
            $this->redirect('login');
        }
    }

    /** Only admins may continue. */
    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!Auth::isAdmin()) {
            throw new HttpException(403, 'You do not have permission to do that.');
        }
    }

    /** Positive integer from the query string, or 0. */
    protected function idFromQuery(string $key = 'id'): int
    {
        $id = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT);
        return $id && $id > 0 ? $id : 0;
    }
}
