<?php

require __DIR__.'/template.php';
require __DIR__.'/lib.php';

$data = get_current_poll();

render('home', [
    'title' => 'Home',
    'hero' => 'Bem-vindo!',
    'herolead' => 'Site de notícias, leia o que quiser',
    'data' => $data,
    'withWidget' => true
]);