<?php

    function render($view, $vars = []) {
        extract($vars);
        require __DIR__.'/partials/header.php';
        require __DIR__."/views/{$view}.php";
        require __DIR__.'/partials/footer.php';
    }