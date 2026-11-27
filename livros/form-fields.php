<div class="form-section-title">Informações do livro</div>
<div class="form-grid">
    <label class="field field-wide">Título do livro <span>*</span><input name="titulo" required maxlength="180" value="<?= e($livro['titulo']) ?>" placeholder="Ex.: O Pequeno Príncipe"></label>
    <label class="field">Autor <span>*</span><input name="autor" required maxlength="120" value="<?= e($livro['autor']) ?>" placeholder="Nome do autor"></label>
    <label class="field">Editora<input name="editora" maxlength="120" value="<?= e($livro['editora']) ?>" placeholder="Nome da editora"></label>
    <label class="field">ISBN<input name="isbn" maxlength="20" value="<?= e($livro['isbn']) ?>" placeholder="Código ISBN"></label>
    <label class="field">Categoria<input name="categoria" maxlength="80" value="<?= e($livro['categoria']) ?>" placeholder="Ex.: Romance"></label>
    <label class="field">Ano de publicação<input name="ano_publicacao" type="number" min="0" max="2100" value="<?= e((string)$livro['ano_publicacao']) ?>" placeholder="Ex.: 2024"></label>
</div>
<div class="form-section-title second-title">Estoque e preço</div>
<div class="form-grid">
    <label class="field">Quantidade <span>*</span><input name="quantidade" type="number" min="0" required value="<?= e((string)$livro['quantidade']) ?>"></label>
    <label class="field">Preço unitário (R$) <span>*</span><input name="preco" type="number" min="0" step="0.01" required value="<?= e((string)$livro['preco']) ?>" placeholder="0,00"></label>
</div>
<p class="form-note">* Campos obrigatórios.</p>
