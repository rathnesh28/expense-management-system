<?php

class Core_View
{
    public static function render($view, $data = array(), $layout = 'main')
    {
        $viewFile = VIEW_PATH . '/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($viewFile)) throw new RuntimeException('View not found: ' . $view);

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = VIEW_PATH . '/layouts/' . $layout . '.php';
        if (is_file($layoutFile)) { require $layoutFile; return; }

        echo $content;
    }
}
