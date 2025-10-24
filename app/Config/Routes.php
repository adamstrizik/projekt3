<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::index');
$routes->get("page2", "Main::page2");
$routes->get("page3", "Main::page3");
$routes->get("page4", "Main::page4");
// šipečka v php získává informace z objektu 
// / je adresa nepíše nic
// když otevřu web tak se to přesměruje do home pak přes něj do indexu
// controler ovládá řídí celý systém -> zeptá se na data
//


