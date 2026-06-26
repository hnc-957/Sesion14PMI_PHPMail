<?php
class CorreoController {
    
    public function __construct() {
        require_once __DIR__ . '/../models/CorreoModel.php';
    }
    
    public function index() {
        $mensaje = $_GET['mensaje'] ?? null;
        $error = $_GET['error'] ?? null;
        require_once __DIR__ . '/../views/index.php';
    }
    
    public function enviar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('');
            return;
        }
        
        // El campo "from"  campo oculto
        $datos = [
            'from' => trim($_POST['from'] ?? ''),
            'to' => trim($_POST['to'] ?? ''),
            'subject' => trim($_POST['subject'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
            'adjunto' => $_FILES['adjunto'] ?? null
        ];
        
        // Validar campos obligatorios
        if (empty($datos['to']) || empty($datos['subject']) || empty($datos['message'])) {
            $this->redirigir('error=' . urlencode('Todos los campos son obligatorios'));
            return;
        }
        
        if (!filter_var($datos['to'], FILTER_VALIDATE_EMAIL)) {
            $this->redirigir('error=' . urlencode('El correo del destinatario no es válido'));
            return;
        }
        
        if (!isset($datos['adjunto']) || $datos['adjunto']['error'] !== UPLOAD_ERR_OK) {
            $this->redirigir('error=' . urlencode('Debes seleccionar un archivo para adjuntar'));
            return;
        }
        
        if ($datos['adjunto']['size'] > 10 * 1024 * 1024) {
            $this->redirigir('error=' . urlencode('El archivo excede el tamaño máximo de 10MB'));
            return;
        }
        
        $extensiones_permitidas = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'zip', 'txt'];
        $extension = strtolower(pathinfo($datos['adjunto']['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $extensiones_permitidas)) {
            $this->redirigir('error=' . urlencode('Formato no permitido. Usa: ' . implode(', ', $extensiones_permitidas)));
            return;
        }
        
        $model = new CorreoModel();
        $resultado = $model->enviar($datos);
        
        if ($resultado['success']) {
            $this->redirigir('mensaje=' . urlencode($resultado['message'] . ' - Archivo: ' . $datos['adjunto']['name']));
        } else {
            $this->redirigir('error=' . urlencode($resultado['message']));
        }
    }
    
    private function redirigir($url) {
        header('Location: index.php' . ($url ? '?' . $url : ''));
        exit;
    }
}
?>