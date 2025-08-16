<section id="flex9">
    <div id="flex5">
        <?php if (empty($resultados)) : ?>
            <p class="p-center">Não existe nenhum produto no seu carrinho.</p>
        <?php else : ?>
            <div id="flex12">
                <?php foreach ($resultados as $resultado) : ?>
                    <div class="flex10">
                        <div class="flex6">
                            <div class="div-imagem2"><img class="imagem-produto2" src="<?= $resultado->endereco_imagem ?>" alt=""></div>
                            <div class="detalhes_carrinho">
                                <div class="detalhes_div2">
                                    <p>Nome do produto: <strong><?= $resultado->nome_produto ?></strong></p>
                                    <p>Quantidade adicionada: <strong><?= $resultado->quantidade ?></strong></p>
                                    <p>Preço: <strong>R$ <?= $resultado->preco ?></strong></p>
                                </div>
                            </div>
                        </div>
                        <div class="flex11">
                            <a class="btn-a3 btn-blue" href="?ct=user&mt=add_carrinho&id_produto=<?= $resultado->id_produto ?>">Add +1</a>
                            <a class="btn-a3 btn-red2" href="?ct=user&mt=remover_carrinho&id_produto=<?= $resultado->id_produto ?>">Remover</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if ($preco_total != null) : ?>
            <a class="btn_preco_total" href="?ct=user&mt=deseja_pagar&preco=<?= $preco_total ?>">PREÇO TOTAL: <?= $preco_total ?></a>
        <?php endif; ?>
    </div>
    <?php if (!empty($propriedades_produto)) : ?>
        <div id="flex7">
            <div id="flex8">
                <div class="div-imagem"><img class="imagem-produto2" src="<?= $propriedades_produto->endereco_imagem ?>"></div>
                <div class="detalhes_carrinho2">
                    <div class="detalhes_div">
                        <p>Nome produto: <strong><?= $propriedades_produto->nome_produto ?></strong></p>
                        <p>Quantidade disponível: <strong><?= $propriedades_produto->quantidade_disponivel ?></strong></p>
                        <p>Preço: <strong>R$ <?= $propriedades_produto->preco ?></strong></p>
                        <p>Nome do vendedor: <strong><?= $propriedades_produto->name ?></strong></p>
                    </div>
                </div>
            </div>
            <div class="btns">
                <a id="btn-green" class="btn-a" href="?ct=user&mt=add_carrinho&id_produto=<?= $propriedades_produto->id ?>">Adicionar</a>
                <a id="btn-red" class="btn-a" href="?ct=user&mt=carrinho">Remover</a>
            </div>
        </div>
    <?php endif; ?>
</section>