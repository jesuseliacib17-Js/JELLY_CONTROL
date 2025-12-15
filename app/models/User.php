<?php
class User {
  private PDO $db;
  public function __construct(PDO $db) {
    $this->db = $db;
  }
  public function findByIdentity(string $identity): ?array {
    $st = $this->db->prepare('SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1');
    $st->execute([$identity, $identity]);
    $row = $st->fetch();
    return $row ?: null;
  }
  public function findByEmail(string $email): ?array {
    $st = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $st->execute([$email]);
    $row = $st->fetch();
    return $row ?: null;
  }
  public function create(array $data): int {
    $st = $this->db->prepare('INSERT INTO users (role_id,email,username,password_hash,full_name,age,driver_license_number,assigned_route_id,vehicle_id,vehicle_label_text,vehicle_plate_text,vehicle_model_text,phone,profile_photo_path,is_active,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,NOW(),NOW())');
    $st->execute([
      $data['role_id'],
      $data['email'],
      $data['username'],
      $data['password_hash'],
      $data['full_name'],
      $data['age'] ?? null,
      $data['driver_license_number'] ?? null,
      $data['assigned_route_id'] ?? null,
      $data['vehicle_id'] ?? null,
      $data['vehicle_label_text'] ?? null,
      $data['vehicle_plate_text'] ?? null,
      $data['vehicle_model_text'] ?? null,
      $data['phone'] ?? null,
      $data['profile_photo_path'] ?? null,
    ]);
    return (int)$this->db->lastInsertId();
  }
}
