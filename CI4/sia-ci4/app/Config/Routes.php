<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::login');
$routes->get('/beranda', 'Home::index');
$routes->get('/tentang', 'Home::tentang');
$routes->get('/login', 'Auth::login');
$routes->post('/proses-login', 'Auth::prosesLogin');
$routes->get('/logout', 'Auth::logout');

// CRUD Mahasiswa
$routes->group('mahasiswa', ['filter' => 'auth'], function($routes) {

    $routes->get('/', 'Mahasiswa::index');

    $routes->get('create', 'Mahasiswa::create');

    $routes->post('store', 'Mahasiswa::store');

    $routes->get('edit/(:num)', 'Mahasiswa::edit/$1');

    $routes->post('update/(:num)', 'Mahasiswa::update/$1');

    $routes->post('delete/(:num)', 'Mahasiswa::delete/$1');

});

// CRUD Dosen
$routes->get('dosen', 'Dosen::index');
$routes->get('dosen/create', 'Dosen::create');
$routes->post('dosen/store', 'Dosen::store');
$routes->get('dosen/edit/(:segment)', 'Dosen::edit/$1');
$routes->post('dosen/update/(:segment)', 'Dosen::update/$1');
$routes->post('dosen/delete/(:segment)', 'Dosen::delete/$1');

// CRUD Mata Kuliah
$routes->get('mata-kuliah', 'Matakuliah::index');
$routes->get('mata-kuliah/create', 'Matakuliah::create');
$routes->post('mata-kuliah/store', 'Matakuliah::store');
$routes->get('mata-kuliah/edit/(:segment)', 'Matakuliah::edit/$1');
$routes->post('mata-kuliah/update/(:segment)', 'Matakuliah::update/$1');
$routes->post('mata-kuliah/delete/(:segment)', 'Matakuliah::delete/$1');
