<?php
class CategoriaController {
    private $model;

    public function __construct() {
        $this->model = new Categoria();
    }

    public function index() {
        $categorias = $this->model->listar();
        require __DIR__ . '/../views/categorias/index.php';
    }

    public function adicionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            if ($nome) {
                $this->model->salvar($nome);
                $_SESSION['sucesso'] = "Categoria criada com sucesso!";
                header('Location: /lp3_trabalhofinal/categorias');
                exit();
            } else {
                $erro = "Informe o nome da categoria.";
            }
        }
        require __DIR__ . '/../views/categorias/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_trabalhofinal/categorias');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            if ($nome) {
                $this->model->atualizar($id, $nome);
                $_SESSION['sucesso'] = "Categoria atualizada com sucesso!";
                header('Location: /lp3_trabalhofinal/categorias');
                exit();
            } else {
                $erro = "Informe o nome da categoria.";
            }
        }

        $categoria = $this->model->buscarPorId($id);
        if (!$categoria) {
            header('Location: /lp3_trabalhofinal/categorias');
            exit();
        }
        require __DIR__ . '/../views/categorias/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try {
                $this->model->excluir($id);
                $_SESSION['sucesso'] = "Categoria excluída com sucesso!";
            } catch (PDOException $e) {
                $_SESSION['erro'] = "Não é possível excluir: existem produtos vinculados a esta categoria.";
            }
        }
        header('Location: /lp3_trabalhofinal/categorias');
        exit();
    }
}