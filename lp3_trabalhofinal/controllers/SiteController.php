<?php
class SiteController {
    private $produtoModel;
    private $categoriaModel;

    public function __construct() {
        $this->produtoModel = new Produto();
        $this->categoriaModel = new Categoria();
    }

    public function index() {
        $produtos = array_slice($this->produtoModel->listar(), 0, 4);
        $categorias = $this->categoriaModel->listar();
        require __DIR__ . '/../views/site/home.php';
    }

    public function catalogo() {
        $categoriaId = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT);
        $categorias = $this->categoriaModel->listar();
        $produtos = $categoriaId ? $this->produtoModel->listarPorCategoria($categoriaId) : $this->produtoModel->listar();
        require __DIR__ . '/../views/site/catalogo.php';
    }

    public function detalhes() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_trabalhofinal/catalogo');
            exit();
        }
        $produto = $this->produtoModel->buscarPorId($id);
        if (!$produto) {
            http_response_code(404);
            require __DIR__ . '/../views/404.php';
            exit();
        }
        require __DIR__ . '/../views/site/detalhes.php';
    }
}