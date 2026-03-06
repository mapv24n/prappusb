<?php
// Uso: php tools/hash.php "MiClaveSegura"
if ($argc < 2) { echo "Uso: php tools/hash.php \"MiClave\"\n"; exit(1); }
echo password_hash($argv[1], PASSWORD_DEFAULT) . PHP_EOL;
