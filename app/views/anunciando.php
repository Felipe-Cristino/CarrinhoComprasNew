<div id="body2">
    <div id="div-anuncio">
        <form action="?ct=user&mt=anunciar_submit" method="post" enctype="multipart/form-data">

            <h1>Página de Anuncios</h1>
            <hr>

            <div class="dados-form3">
                <label for="nome_produto">Nome do Produto</label>
                <input type="text" name="nome_produto" id="nome_produto" value="<?= isset($nome_produto) ? $nome_produto : '' ?>">
            </div>

            <div class="dados-form3">
                <label for="categoria">Categoria</label>
                <select name="categoria" id="categoria">
                    <?php foreach ($nomes_categoria as $nome_categoria) : ?>
                        <option value="<?= $nome_categoria->nome_categoria ?>"><?= $nome_categoria->nome_categoria ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="dados-form5">
                <label for="preco">Preço</label>
                <input type="number" name="preco" id="preco" value="<?= isset($preco) ? $preco : '' ?>">
            </div>

            <div class="dados-form5">
                <label for="quantidade_disponivel">Quantidade Disponível</label>
                <input type="number" name="quantidade_disponivel" id="quantidade_disponivel" value="<?= isset($quantidade_disponivel) ? $quantidade_disponivel : '' ?>">
            </div>

            <div class="dados-form3">
                <label for="imagem_file"></label>
                <input type="file" name="imagem_file" id="imagem_file" accept="image/*">
            </div>

            <div class="dados-form5">
                <label for="complemento">Complemento</label>
                <textarea name="complemento" id="complemento" rows="6" cols="70"></textarea>
            </div>

            <div class="dados-form4">
                <a class="btn-login" href="?ct=main&mt=index"><i class="fa-solid fa-xmark me-2"></i> Cancelar</a>
                <button class="btn-login" type="submit"><i class="fa-regular fa-floppy-disk me-2"></i> Enviar</button>
            </div>

            <?php if (isset($validation_errors)) : ?>
                <div class="red text-center">
                    <ul>
                        <?php foreach ($validation_errors as $error) : ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (isset($server_error)) : ?>
                <div class="red text-center">
                    <?= $server_error ?>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>