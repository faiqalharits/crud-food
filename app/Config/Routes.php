<?php

namespace Config;

$routes = Services::routes();

// Food Routes
$routes->get('/', 'Food::index');
$routes->get('/food', 'Food::index');
$routes->get('/food/detail/(:num)', 'Food::detail/$1');
$routes->get('/food/create', 'Food::create');
$routes->post('/food/save', 'Food::save');
$routes->get('/food/edit/(:num)', 'Food::edit/$1');
$routes->post('/food/update/(:num)', 'Food::update/$1');
$routes->get('/food/delete/(:num)', 'Food::delete/$1');

// Category Routes
$routes->get('/category', 'Category::index');
$routes->get('/category/create', 'Category::create');
$routes->post('/category/save', 'Category::save');
$routes->get('/category/edit/(:num)', 'Category::edit/$1');
$routes->post('/category/update/(:num)', 'Category::update/$1');
$routes->get('/category/delete/(:num)', 'Category::delete/$1');