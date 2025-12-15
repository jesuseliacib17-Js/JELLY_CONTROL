<?php
spl_autoload_register(function($class){
  $paths = [__DIR__ . '/../core/' . $class . '.php', __DIR__ . '/../app/controllers/' . $class . '.php', __DIR__ . '/../app/models/' . $class . '.php'];
  foreach ($paths as $p) if (is_file($p)) { require_once $p; return; }
});
$config = require __DIR__ . '/../config/config.php';
Session::start();
$router = new Router();
$router->get('/', function(){
  $ctrl = new class extends Controller {
    public function __invoke(): void { $this->render('home', []); }
  };
  $ctrl();
});
$router->get('/login', function(){ (new AuthController())->showLogin(); });
$router->post('/login', function(){ (new AuthController())->login(); });
$router->get('/register', function(){ (new AuthController())->showRegister(); });
$router->post('/register', function(){ (new AuthController())->register(); });
$router->get('/logout', function(){ (new AuthController())->logout(); });
$router->get('/password/forgot', function(){ (new PasswordResetController())->showRequest(); });
$router->post('/password/forgot', function(){ (new PasswordResetController())->request(); });
$router->get('/password/reset', function(){ (new PasswordResetController())->showReset(); });
$router->post('/password/reset', function(){ (new PasswordResetController())->reset(); });
$router->get('/incidents', function(){ (new IncidentController())->listMine(); });
$router->get('/incidents/new', function(){ (new IncidentController())->createForm(); });
$router->post('/incidents/new', function(){ (new IncidentController())->create(); });
$router->get('/admin/dashboard', function(){ (new AdminController())->dashboard(); });
$router->get('/admin/incidents', function(){ (new AdminController())->incidents(); });
$router->get('/admin/incidents/new', function(){ (new IncidentController())->adminCreateForm(); });
$router->post('/admin/incidents/new', function(){ (new IncidentController())->adminCreate(); });
$router->post('/admin/incidents/delete', function(){ (new AdminController())->incidentDelete(); });
$router->get('/admin/incidents/print', function(){ (new IncidentController())->adminPrint(); });
$router->get('/admin/drivers', function(){ (new AdminController())->drivers(); });
$router->get('/admin/drivers/view', function(){ (new AdminController())->driverView(); });
$router->post('/admin/drivers/photo', function(){ (new AdminController())->driverPhoto(); });
$router->post('/admin/drivers/toggle', function(){ (new AdminController())->driverToggle(); });
$router->get('/admin/users', function(){ (new AdminController())->usersIndex(); });
$router->get('/admin/users/new', function(){ (new AdminController())->usersNew(); });
$router->post('/admin/users/create', function(){ (new AdminController())->usersCreate(); });
$router->get('/admin/users/edit', function(){ (new AdminController())->usersEdit(); });
$router->post('/admin/users/update', function(){ (new AdminController())->usersUpdate(); });
$router->post('/admin/users/delete', function(){ (new AdminController())->usersDelete(); });
$router->get('/admin/seed/drivers', function(){ (new AdminController())->seedDrivers(); });
$router->get('/admin/reports/csv', function(){ (new ReportController())->csv(); });
$router->get('/admin/reports/doc', function(){ (new ReportController())->doc(); });
$router->get('/admin/reports/print', function(){ (new ReportController())->print(); });
$router->get('/profile', function(){ (new ProfileController())->show(); });
$router->post('/profile/update', function(){ (new ProfileController())->update(); });
$router->post('/profile/photo', function(){ (new ProfileController())->photo(); });
$router->post('/profile/password', function(){ (new ProfileController())->password(); });
$router->get('/password/forgot', function(){ (new PasswordResetController())->showRequest(); });
$router->post('/password/forgot', function(){ (new PasswordResetController())->request(); });
$router->get('/password/reset', function(){ (new PasswordResetController())->showReset(); });
$router->post('/password/reset', function(){ (new PasswordResetController())->reset(); });
$router->dispatch($config['app']['base_url']);
