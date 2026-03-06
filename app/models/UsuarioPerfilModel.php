<?php
require_once __DIR__ . '/../core/Database.php';

class UsuarioPerfilModel {
  public static function getPerfil(int $usuarioId): ?array {
    $pdo = Database::pdo();
    // Compatibilidad:
    // - Antes: usuario_perfil(usuario_id, tipo, cedula)
    // - Ahora: el rol vive en usuarios.rol y la cédula en usuarios.cedula
    // Si el usuario no tiene cedula asignada, se devuelve null para que los
    // controladores puedan mostrar un mensaje de vinculación.
    $st = $pdo->prepare("SELECT id AS usuario_id, rol AS tipo, cedula AS cedula FROM usuarios WHERE id=? LIMIT 1");
    $st->execute([$usuarioId]);
    $r = $st->fetch();

    if (!$r) return null;
    if (empty($r['tipo'])) return null;
    // cedula puede ser null si aún no está vinculado a una persona
    return $r;
  }

  // Alias para compatibilidad con controladores antiguos
  public static function getByUsuarioId(int $usuarioId): ?array {
    return self::getPerfil($usuarioId);
  }
}