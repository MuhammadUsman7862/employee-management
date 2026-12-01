<?php
/** Loads a view file inside the main layout. Views only display data. */
class View
{
    public static function render(string $view, array $data = [], string $title = ''): void
    {
        $content = self::capture(BASE_PATH . '/app/views/' . $view . '.php', $data);
        $flashMessages = Session::pullFlash();
        $pageTitle = $title;
        require BASE_PATH . '/app/views/layout/main.php';
    }

    public static function partial(string $partial, array $data = []): void
    {
        echo self::capture(BASE_PATH . '/app/views/partials/' . $partial . '.php', $data);
    }

    private static function capture(string $file, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
