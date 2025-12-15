<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../models/Incident.php';

class IncidentController extends Controller {
  private PDO $db;
  public function __construct() { Session::start(); $this->db = Database::getConnection(); }
  public function createForm(): void {
    Auth::requireConductor();
    $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
    $insurers = $this->db->query('SELECT id,name FROM insurers ORDER BY name ASC')->fetchAll();
    $workshops = $this->db->query('SELECT id,name FROM workshops ORDER BY name ASC')->fetchAll();
    $this->render('incidents/create', compact('routes','vehicles','insurers','workshops'));
  }
  public function create(): void {
    Auth::requireConductor();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $userId = (int)Session::get('user_id');
    $data = [
      'reporter_user_id' => $userId,
      'conductor_license_text' => trim((string)$this->input('conductor_license_text','')) ?: null,
      'date_time' => date('Y-m-d H:i:s', strtotime((string)$this->input('date_time', date('Y-m-d H:i')))),
      'vehicle_id' => $this->input('vehicle_id') ? (int)$this->input('vehicle_id') : null,
      'vehicle_label_text' => trim((string)$this->input('vehicle_label_text','')) ?: null,
      'route_id' => $this->input('route_id') ? (int)$this->input('route_id') : null,
      'other_vehicle_plate' => trim((string)$this->input('other_vehicle_plate','')),
      'other_vehicle_driver_name' => trim((string)$this->input('other_vehicle_driver_name','')),
      'other_vehicle_model' => trim((string)$this->input('other_vehicle_model','')),
      'other_vehicle_phone' => trim((string)$this->input('other_vehicle_phone','')),
      'other_vehicle_insurer_id' => null,
      'other_vehicle_insurer_name' => trim((string)$this->input('other_vehicle_insurer_name','')) ?: null,
      'other_vehicle_policy_number' => trim((string)$this->input('other_vehicle_policy_number','')),
      'facts' => trim((string)$this->input('facts','')),
      'location' => trim((string)$this->input('location','')),
      'injured_details' => trim((string)$this->input('injured_details','')),
      'clinic_transfer_name' => trim((string)$this->input('clinic_transfer_name','')),
      'dispatched_vehicle_text' => trim((string)$this->input('dispatched_vehicle_text','')),
      'quoted_at_text' => trim((string)$this->input('quoted_at_text','')),
      'vehicle_responsible_name' => trim((string)$this->input('vehicle_responsible_name','')),
      'injured_count' => (int)$this->input('injured_count',0),
      'damages_details' => trim((string)$this->input('damages_details','')),
      'workshop_id' => null,
      'workshop_name_text' => trim((string)$this->input('workshop_name_text','')) ?: null,
      'insurance_intervention' => $this->input('insurance_intervention') ? 1 : 0,
    ];
    $newRoute = trim((string)$this->input('new_route_name',''));
    if ($newRoute) {
      $st = $this->db->prepare('INSERT INTO routes (name,created_at,updated_at) VALUES (?,NOW(),NOW())');
      $st->execute([$newRoute]);
      $data['route_id'] = (int)$this->db->lastInsertId();
    }
    if (!$data['facts']) { $error='Describe los hechos'; $routes=$this->db->query('SELECT id,name FROM routes')->fetchAll(); $vehicles=$this->db->query('SELECT id,unit_label FROM vehicles')->fetchAll(); $insurers=$this->db->query('SELECT id,name FROM insurers')->fetchAll(); $workshops=$this->db->query('SELECT id,name FROM workshops')->fetchAll(); $this->render('incidents/create', compact('error','routes','vehicles','insurers','workshops')); return; }
    $model = new Incident($this->db);
    $incidentId = $model->create($data);
    if (!is_dir(__DIR__ . '/../../public/uploads')) { @mkdir(__DIR__ . '/../../public/uploads', 0775, true); }
    $sig = (string)$this->input('signature_data','');
    if ($sig && preg_match('/^data:image\\/(png|jpeg);base64,/', $sig)) {
      $b64 = preg_replace('/^data:image\\/(png|jpeg);base64,/', '', $sig);
      $raw = base64_decode($b64);
      $path = '/uploads/sign_' . $incidentId . '_' . uniqid() . '.png';
      file_put_contents(__DIR__ . '/../../public' . $path, $raw);
      $this->db->prepare('UPDATE incidents SET digital_signature_path=? WHERE id=?')->execute([$path, $incidentId]);
    }
    if (!empty($_FILES['photos']['name'][0])) {
      $count = count($_FILES['photos']['name']);
      for ($i=0; $i<$count; $i++) {
        if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
          $tmp = $_FILES['photos']['tmp_name'][$i];
          $fn = basename($_FILES['photos']['name'][$i]);
          $ext = pathinfo($fn, PATHINFO_EXTENSION);
          $safe = 'inc_' . $incidentId . '_' . uniqid() . '.' . strtolower($ext);
          $dest = __DIR__ . '/../../public/uploads/' . $safe;
          if (move_uploaded_file($tmp, $dest)) $model->addPhoto($incidentId, $userId, '/uploads/' . $safe);
        }
      }
    }
    $this->redirect('/incidents');
  }
  public function listMine(): void {
    Auth::requireConductor();
    $model = new Incident($this->db);
    $items = $model->listByReporter((int)Session::get('user_id'));
    $this->render('incidents/index', ['items' => $items]);
  }
  public function adminCreateForm(): void {
    Auth::requireAdmin();
    $users = $this->db->query('SELECT id,full_name FROM users WHERE role_id=2 AND is_active=1 ORDER BY full_name ASC')->fetchAll();
    $routes = $this->db->query('SELECT id,name FROM routes ORDER BY name ASC')->fetchAll();
    $vehicles = $this->db->query('SELECT id,unit_label FROM vehicles ORDER BY unit_label ASC')->fetchAll();
    $insurers = $this->db->query('SELECT id,name FROM insurers ORDER BY name ASC')->fetchAll();
    $workshops = $this->db->query('SELECT id,name FROM workshops ORDER BY name ASC')->fetchAll();
    $this->render('admin/incidents_new', compact('users','routes','vehicles','insurers','workshops'));
  }
  public function adminCreate(): void {
    Auth::requireAdmin();
    if (!Session::verifyCsrf($this->input('_csrf',''))) { http_response_code(400); echo 'Bad Request'; return; }
    $data = [
      'reporter_user_id' => (int)$this->input('reporter_user_id',0),
      'conductor_license_text' => trim((string)$this->input('conductor_license_text','')) ?: null,
      'date_time' => date('Y-m-d H:i:s', strtotime((string)$this->input('date_time', date('Y-m-d H:i')))),
      'vehicle_id' => $this->input('vehicle_id') ? (int)$this->input('vehicle_id') : null,
      'vehicle_label_text' => trim((string)$this->input('vehicle_label_text','')) ?: null,
      'route_id' => $this->input('route_id') ? (int)$this->input('route_id') : null,
      'other_vehicle_plate' => trim((string)$this->input('other_vehicle_plate','')),
      'other_vehicle_driver_name' => trim((string)$this->input('other_vehicle_driver_name','')),
      'other_vehicle_model' => trim((string)$this->input('other_vehicle_model','')),
      'other_vehicle_phone' => trim((string)$this->input('other_vehicle_phone','')),
      'other_vehicle_insurer_id' => null,
      'other_vehicle_insurer_name' => trim((string)$this->input('other_vehicle_insurer_name','')) ?: null,
      'other_vehicle_policy_number' => trim((string)$this->input('other_vehicle_policy_number','')),
      'facts' => trim((string)$this->input('facts','')),
      'location' => trim((string)$this->input('location','')),
      'injured_details' => trim((string)$this->input('injured_details','')),
      'clinic_transfer_name' => trim((string)$this->input('clinic_transfer_name','')),
      'dispatched_vehicle_text' => trim((string)$this->input('dispatched_vehicle_text','')),
      'quoted_at_text' => trim((string)$this->input('quoted_at_text','')),
      'vehicle_responsible_name' => trim((string)$this->input('vehicle_responsible_name','')),
      'injured_count' => (int)$this->input('injured_count',0),
      'damages_details' => trim((string)$this->input('damages_details','')),
      'workshop_id' => null,
      'workshop_name_text' => trim((string)$this->input('workshop_name_text','')) ?: null,
      'insurance_intervention' => $this->input('insurance_intervention') ? 1 : 0,
    ];
    $newRoute = trim((string)$this->input('new_route_name',''));
    if ($newRoute) {
      $st = $this->db->prepare('INSERT INTO routes (name,created_at,updated_at) VALUES (?,NOW(),NOW())');
      $st->execute([$newRoute]);
      $data['route_id'] = (int)$this->db->lastInsertId();
    }
    if (!$data['facts'] || !$data['reporter_user_id']) { $error='Selecciona conductor y describe los hechos'; $users=$this->db->query('SELECT id,full_name FROM users WHERE role_id=2 AND is_active=1 ORDER BY full_name ASC')->fetchAll(); $routes=$this->db->query('SELECT id,name FROM routes')->fetchAll(); $vehicles=$this->db->query('SELECT id,unit_label FROM vehicles')->fetchAll(); $insurers=$this->db->query('SELECT id,name FROM insurers')->fetchAll(); $workshops=$this->db->query('SELECT id,name FROM workshops')->fetchAll(); $this->render('admin/incidents_new', compact('error','users','routes','vehicles','insurers','workshops')); return; }
    $model = new Incident($this->db);
    $incidentId = $model->create($data);
    if (!is_dir(__DIR__ . '/../../public/uploads')) { @mkdir(__DIR__ . '/../../public/uploads', 0775, true); }
    $sig = (string)$this->input('signature_data','');
    if ($sig && preg_match('/^data:image\\/(png|jpeg);base64,/', $sig)) {
      $b64 = preg_replace('/^data:image\\/(png|jpeg);base64,/', '', $sig);
      $raw = base64_decode($b64);
      $path = '/uploads/sign_' . $incidentId . '_' . uniqid() . '.png';
      file_put_contents(__DIR__ . '/../../public' . $path, $raw);
      $this->db->prepare('UPDATE incidents SET digital_signature_path=? WHERE id=?')->execute([$path, $incidentId]);
    }
    if (!empty($_FILES['photos']['name'][0])) {
      $count = count($_FILES['photos']['name']);
      for ($i=0; $i<$count; $i++) {
        if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
          $tmp = $_FILES['photos']['tmp_name'][$i];
          $fn = basename($_FILES['photos']['name'][$i]);
          $ext = pathinfo($fn, PATHINFO_EXTENSION);
          $safe = 'inc_' . $incidentId . '_' . uniqid() . '.' . strtolower($ext);
          $dest = __DIR__ . '/../../public/uploads/' . $safe;
          if (move_uploaded_file($tmp, $dest)) (new Incident($this->db))->addPhoto($incidentId, (int)$data['reporter_user_id'], '/uploads/' . $safe);
        }
      }
    }
    $this->redirect('/admin/incidents');
  }
  public function adminPrint(): void {
    Auth::requireAdmin();
    $id = (int)$this->input('id',0);
    $model = new Incident($this->db);
    $item = $model->get($id);
    if (!$item) { http_response_code(404); echo 'No encontrado'; return; }
    $photos = $model->listPhotos($id);
    extract(['item' => $item, 'photos' => $photos]);
    require __DIR__ . '/../views/admin/incident_print.php';
  }
}
