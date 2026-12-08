<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar Novo Plano</h3>
        </div>

        <?php if (isset($erro)): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        
        <form action="/lp3_projeto/planos/adicionar" method="POST" class="card-form">
            <div class="form-group">
                <label for="plano">Nome do Plano:</label>
                <input type="text" id="plano" name="plano" required class="form-control" placeholder="Ex: Eletrônicos">
            </div>
            <div class="form-group">
                <label for="valor">Valor:</label>
                <input type="number" id="valor" name="valor" step="0.01" required class="form-control" placeholder="Ex: 100.00">
            </div>
            <div class="form-group">
                <label for="tipo">Tipo:</label>
                <select name="tipo" id="tipo" required class="form-control" required>
                    <option value="">Selecione um tipo</option>
                    <?php foreach ($tipos as $tipo){ ?>
                        <option value="<?= $tipo['id'] ?>"><?= $tipo['tipo'] ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="descricao">Descrição do Plano:</label>
                <textarea name="descricao" id="descricao" class="form-control" rows="4" placeholder="Ex: Planos eletrônicos"></textarea>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="/lp3_projeto/planos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
