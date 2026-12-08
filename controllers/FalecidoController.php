<?php
class FalecidoController {
    private $model;

    public function __construct() {
        $this->model = new Falecido();
    }

    public function index() {
        $falecidos = $this->model->listar();
        require __DIR__ . '/../views/falecidos/index.php';
    }

    public function adicionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $falecido = filter_input(INPUT_POST, 'falecido', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($falecido) {
                $this->model->salvar($falecido, $descricao);
                header('Location: /lp3_projeto/falecidos');
                exit();
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }
        require __DIR__ . '/../views/falecidos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/falecidos');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $falecido = filter_input(INPUT_POST, 'falecido', FILTER_SANITIZE_SPECIAL_CHARS);

            if ($falecido) {
                $this->model->atualizar($id, $falecido, $descricao);
                header('Location: /lp3_projeto/falecidos');
                exit();
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }

        $dado = $this->model->buscarPorId($id);
        if (!$dado) {
            header('Location: /lp3_projeto/falecidos');
            exit();
        }
        require __DIR__ . '/../views/falecidos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
        }
        header('Location: /lp3_projeto/falecidos');
        exit();
    }
}