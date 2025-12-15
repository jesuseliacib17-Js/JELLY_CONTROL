<?php
class Mailer {
  private array $cfg;
  public function __construct() {
    $this->cfg = require __DIR__ . '/../config/config.php';
  }
  public function send(string $to, string $subject, string $body): bool {
    $from = $this->cfg['mail']['from'] ?? 'no-reply@localhost';
    $fromName = $this->cfg['mail']['from_name'] ?? 'JELLY CONTROL';
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/plain; charset=utf-8';
    $headers[] = 'From: ' . $fromName . ' <' . $from . '>';
    $ok = @mail($to, $subject, $body, implode("\r\n", $headers));
    if (!$ok) {
      $dir = __DIR__ . '/../storage';
      if (!is_dir($dir)) @mkdir($dir, 0775, true);
      file_put_contents($dir . '/mails.log', '[' . date('Y-m-d H:i:s') . '] ' . $to . ' ' . $subject . ' ' . $body . "\n", FILE_APPEND);
    }
    return $ok;
  }
}
