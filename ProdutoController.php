<?php
class ProdutoController {
    private $model;
    private $categoriaModel;

    public function __construct() {
        $this->model = new Produto();
        $this->categoriaModel = new Categoria();
    }

    public function index() {
        $produtos = $this->model->listar();
        require __DIR__ . '/../views/produtos/index.php';
    }

    private function uploadImagem($imagemAtual = null) {
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $pasta = __DIR__ . '/../uploads/produtos/';
            if (!is_dir($pasta)) {
                mkdir($pasta, 0777, true);
            }
            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $nomeArquivo = time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta . $nomeArquivo)) {
                return $nomeArquivo;
            }
        }
        return $imagemAtual;
    }

    public function adicionar() {
        $categorias = $this->categoriaModel->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descricao   = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $nomeProduto = filter_input(INPUT_POST, 'produto', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor       = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $categoriaId = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
            $imagem      = $this->uploadImagem();

            if ($nomeProduto && $valor !== false && $categoriaId) {
                $this->model->salvar($nomeProduto, $valor, $descricao, $categoriaId, $imagem);
                $_SESSION['sucesso'] = "Artefato mágico cadastrado com sucesso!";
                header('Location: /lp3_trabalhofinal/produtos');
                exit();
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }
        require __DIR__ . '/../views/produtos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_trabalhofinal/produtos');
            exit();
        }

        $dado = $this->model->buscarPorId($id);
        if (!$dado) {
            header('Location: /lp3_trabalhofinal/produtos');
            exit();
        }

        $categorias = $this->categoriaModel->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descricao   = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $nomeProduto = filter_input(INPUT_POST, 'produto', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor       = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $categoriaId = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
            $imagem      = $this->uploadImagem($dado['imagem']);

            if ($nomeProduto && $valor !== false && $categoriaId) {
                $this->model->atualizar($id, $nomeProduto, $valor, $descricao, $categoriaId, $imagem);
                $_SESSION['sucesso'] = "Artefato mágico atualizado com sucesso!";
                header('Location: /lp3_trabalhofinal/produtos');
                exit();
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }

        require __DIR__ . '/../views/produtos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
            $_SESSION['sucesso'] = "Artefato excluído com sucesso!";
        }
        header('Location: /lp3_trabalhofinal/produtos');
        exit();
    }
}