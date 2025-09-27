<?php
/**
 * Script de logout de usuário
 */

// Headers para permitir CORS
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Inicializar sessão
session_start();

// Verificar se é uma requisição POST ou GET
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // Verificar se havia uma sessão ativa
    $tinha_sessao = isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
    
    // Destruir todas as variáveis de sessão
    $_SESSION = array();
    
    // Se houver cookies de sessão, destruí-los também
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destruir a sessão
    session_destroy();
    
    // Resposta de sucesso
    http_response_code(200);
    echo json_encode(array(
        "success" => true,
        "message" => $tinha_sessao ? "Logout realizado com sucesso!" : "Nenhuma sessão ativa encontrada.",
        "redirect" => "index.html"
    ));
    
} else {
    http_response_code(405);
    echo json_encode(array("success" => false, "message" => "Método não permitido."));
}
?>

