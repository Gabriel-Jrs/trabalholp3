<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar Usuário</h3>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="/lp3_projeto/usuarios/editar?id=<?= $usuario['id'] ?>" method="POST" class="card-form">
            <div class="form-group">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required class="form-control">
            </div>

            <div class="form-group">
                <label for="senha">Nova senha (deixe em branco para manter a atual):</label>
                <input type="password" id="senha" name="senha" class="form-control">
            </div>

            <div class="form-group">
                <label for="confirmar_senha">Confirmar nova senha:</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="ativo" <?= $usuario['ativo'] ? 'checked' : '' ?>> Usuário ativo
                </label>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/lp3_projeto/usuarios" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>