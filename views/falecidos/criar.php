<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar Novo Falecido</h3>
        </div>

        <?php if (isset($erro)): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        
        <form action="/lp3_projeto/falecidos/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="falecido">Nome do Falecido:</label>
                <input type="text" id="falecido" name="falecido" required class="form-control" placeholder="Ex: Eletrônicos">
            </div>
            <div class="form-group">
                <label for="descricao">Descrição do Falecido:</label>
                <textarea name="descricao" id="descricao" class="form-control" rows="4" placeholder="Ex: Produtos eletrônicos"></textarea>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/falecidos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
