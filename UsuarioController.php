<?php
class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function index() {
        $usuarios = $this->model->listar();
        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function adicionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome  = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = $_POST['senha'] ?? '';

            if ($nome && $email && !empty($senha)) {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $this->model->salvar($nome, $email, $senhaHash);
                $_SESSION['sucesso'] = "Usuário cadastrado com sucesso!";
                header('Location: /lp3_trabalhofinal/usuarios');
                exit();
            } else {
                $erro = "Dados inválidos. Preencha todos os campos.";
            }
        }
        require __DIR__ . '/../views/usuarios/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_trabalhofinal/usuarios');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome  = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = $_POST['senha'] ?? '';

            if ($nome && $email) {
                $senhaHash = !empty($senha) ? password_hash($senha, PASSWORD_DEFAULT) : null;
                $this->model->atualizar($id, $nome, $email, $senhaHash);
                $_SESSION['sucesso'] = "Usuário atualizado com sucesso!";
                header('Location: /lp3_trabalhofinal/usuarios');
                exit();
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }

        $usuario = $this->model->buscarPorId($id);
        if (!$usuario) {
            header('Location: /lp3_trabalhofinal/usuarios');
            exit();
        }
        require __DIR__ . '/../views/usuarios/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
            $_SESSION['sucesso'] = "Usuário excluído com sucesso!";
        }
        header('Location: /lp3_trabalhofinal/usuarios');
        exit();
    }
}