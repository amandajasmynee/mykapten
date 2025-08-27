<?php
use Bramus\Router\Router;
use Controllers\UnitController;

// Base path:
// - Kalau akses via subfolder (mis: /mykapten/backend/unit-service/public), set manual.
// - Kalau pakai virtual host (units.test), cukup '/'.
$basePath = $_ENV['APP_BASE'] ?? null;
if ($basePath === null) {
  // auto-detect base path dari lokasi script
  $basePath = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
  if ($basePath === '') $basePath = '/';
}

$router = new Router();
$router->setBasePath($basePath);

// Endpoints Units
$router->get   ('/api/units',          fn()        => UnitController::index());
$router->get   ('/api/units/all',      fn()        => UnitController::all());
$router->post  ('/api/units',          fn()        => UnitController::store());
$router->patch ('/api/units/(\d+)',    fn($id)     => UnitController::update((int)$id));
$router->delete('/api/units/(\d+)',    fn($id)     => UnitController::destroy((int)$id));

// 404 JSON
$router->set404(fn() => (function () {
  http_response_code(404);
  echo json_encode(['status'=>'error','message'=>'Not Found']);
})());

// Run!
$router->run();
