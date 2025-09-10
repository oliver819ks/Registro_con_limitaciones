<?php
include_once "limit.php";

$result = limitar_peticiones("registro_estudiantes", 4, 30); // 5 registros cada 60 seg

if ($result["status"] === "blocked") {
    header("Location: index.php?error=Demasiadas peticiones&wait={$result['wait']}&count={$result['count']}&limit={$result['limit']}");
    exit;
}

// ⚡ Simulación de registro
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$course = $_POST['course'] ?? '';

// Aquí iría la lógica real de inserción en BD
// ...

header("Location: index.php?success=Estudiante registrado correctamente&count={$result['count']}&limit={$result['limit']}");
exit;
