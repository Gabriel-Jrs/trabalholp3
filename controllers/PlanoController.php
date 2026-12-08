<?php
class PlanoController {
    private $model;
    private $planoModel;

    public function __construct() {
        $this->model = new Plano();
        $this->planoModel = new Plano();
    }

    public function index() {
        $planos = $this->model->listar();
        require __DIR__ . '/../views/planos/index.php';
    }

    public function adicionar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $plano = filter_input(INPUT_POST, 'plano', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $plano_id = filter_input(INPUT_POST, 'plano', FILTER_VALIDATE_INT);

            if ($plano && $valor !== false && $plano_id !== false) {
                $this->model->salvar($plano, $valor, $plano_id, $descricao);
                header('Location: /lp3_projeto/planos');
                exit();
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }
        $planos = $this->planoModel->listar();
        require __DIR__ . '/../views/planos/criar.php';
    }

    public function editar() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /lp3_projeto/planos');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
            $nomePlano = filter_input(INPUT_POST, 'plano', FILTER_SANITIZE_SPECIAL_CHARS);
            $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
            $plano_id = filter_input(INPUT_POST, 'plano', FILTER_VALIDATE_INT);

            if ($nomePlano && $valor !== false && $plano_id !== false) {
                $this->model->atualizar($id, $nomePlano, $valor, $plano_id, $descricao);
                header('Location: /lp3_projeto/planos');
                exit();
            } else {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            }
        }

        $dado = $this->model->buscarPorId($id);
                $dado = $this->model->buscarPorId($id);
        if (!$dado) {
            header('Location: /lp3_projeto/planos');
            exit();
        }
        $planos = $this->planoModel->listar();   
        require __DIR__ . '/../views/planos/editar.php';
    }

    public function excluir() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
        }
        header('Location: /lp3_projeto/planos');
        exit();
    }
}