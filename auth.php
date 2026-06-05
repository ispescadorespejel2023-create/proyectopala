<?php
session_start();

if (!file_exists('conexion.php')) {
    header('Content-Type: application/json', true, 500);
    echo json_encode(['success' => false, 'message' => 'Falta el archivo de conexión.']);
    exit;
}

require_once 'conexion.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'registrar':
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($nombre) || empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'El correo ya está registrado.']);
            exit;
        }

        $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
        
        if ($stmt->execute([$nombre, $email, $hashed_pass])) {
            echo json_encode(['success' => true, 'message' => 'Registro exitoso. ¡Ya puedes iniciar sesión!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al registrar usuario.']);
        }
        exit;

    case 'login':
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            echo json_encode(['success' => true, 'nombre' => $usuario['nombre']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Correo o contraseña incorrectos.']);
        }
        exit;

    case 'logout':
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        echo json_encode(['success' => true]);
        exit;

    case 'comprar':
        if (!isset($_SESSION['usuario_id'])) {
            echo json_encode(['success' => false, 'message' => 'No has iniciado sesión.']);
            exit;
        }

        $auto = trim($_POST['auto'] ?? '');
        $usuario_id = $_SESSION['usuario_id'];

        if (empty($auto)) {
            echo json_encode(['success' => false, 'message' => 'No se especificó ningún vehículo.']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO compras (usuario_id, auto) VALUES (?, ?)");
        if ($stmt->execute([$usuario_id, $auto])) {
            echo json_encode(['success' => true, 'nombre_usuario' => $_SESSION['usuario_nombre']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al procesar la compra.']);
        }
        exit;

    default:
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
        exit;
}
?>
