<?php

require 'vendor/autoload.php';


use App\Routes\Bridge\RouteCombiner;
use App\Routes\Bridge\Routes;

use App\Routes\RoutesAdmin\BaseAdministrator;



$baseAdmin = new BaseAdministrator();

$routeCombiner = new RouteCombiner($baseAdmin);

$combinedRoutes = $routeCombiner->getCombinedRoutes();

$routeAdmin = new Routes([$baseAdmin]);

$routeAdmin->run();
