<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('dashboard', function () {
    return view('dashboard', [
        'title' => 'Dashboard'
    ]);
});

$routes->get('profil', function () {
    return view('profil', [
        'title' => 'Profil Mahasiswa'
    ]);
});
