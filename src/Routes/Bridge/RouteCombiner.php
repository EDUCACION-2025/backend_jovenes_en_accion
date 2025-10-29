<?php 
namespace App\Routes\Bridge;

use App\Routes\RoutesAdmin\BaseAdministrator;


class RouteCombiner {

    private $baseAdministrator;

    public function __construct(BaseAdministrator $baseAdministrator) {
        $this->baseAdministrator = $baseAdministrator;
    }

    public function getCombinedRoutes() {
        $routesAdmin = $this->baseAdministrator->rutas__compuestas();
        return array_merge($routesAdmin);
    }
    
}
