<?php
// Establecemos la cabecera para indicar que la respuesta es JSON.
header('Content-Type: application/json');

// --- Configuración de CORS (Cross-Origin Resource Sharing) ---
// Permite que clientes de cualquier origen puedan consumir la API.
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400'); // Cache por 1 día
}

// Los headers de Access-Control se reciben durante las peticiones OPTIONS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
        header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

    exit(0);
}

// --- Datos de Usuarios (Simulación de Base de Datos) ---
// En una aplicación real, estos datos vendrían de una base de datos
// y las contraseñas estarían hasheadas con password_hash().
$users = [
    'admin' => 'password123',
    'usuario' => 'admin'
];

// --- Función Auxiliar para Enviar Respuestas ---
function send_response($statusCode, $data) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

// --- Lógica Principal del Endpoint ---

// 1. Verificar que el método de la petición sea POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(405, ['error' => 'Método no permitido.']);
}

// 2. Obtener los datos JSON del cuerpo de la petición.
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// 3. Validar que los datos de entrada no estén vacíos y contengan lo esperado.
if (!$data || !isset($data['username']) || !isset($data['password'])) {
    send_response(400, ['error' => 'Entrada inválida. Por favor, proporcione "username" y "password".']);
}

$username = $data['username'];
$password = $data['password'];




// 4. Verificar las credenciales.
// NOTA DE SEGURIDAD: ¡Nunca guardes contraseñas en texto plano!
// Usa password_hash() para guardarlas y password_verify() para compararlas.
if (isset($users[$username]) && $users[$username] === $password) {
    // En una aplicación real, aquí generarías un token seguro (ej. JWT).
    $token = base64_encode(random_bytes(32));
    send_response(200, [
        'status' => 'success',
        'message' => 'Login exitoso.',
        'token' => $token
    ]);
} else {
    // Si las credenciales son incorrectas.
    send_response(401, ['error' => 'Credenciales inválidas.']);
}
?>