<?php
class AuthController {
    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function login() {
        if (isset($_SESSION['usuario_id'])) {
            header('Location: /lp3_trabalhofinal/produtos');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = $_POST['senha'] ?? '';

            if ($email && !empty($senha)) {
                $usuario = $this->model->buscarPorEmail($email);

                if ($usuario && password_verify($senha, $usuario['senha'])) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    header('Location: /lp3_trabalhofinal/produtos');
                    exit();
                } else {
                    $erro = "E-mail ou senha inválidos.";
                }
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: /lp3_trabalhofinal/login');
        exit();
    }
}