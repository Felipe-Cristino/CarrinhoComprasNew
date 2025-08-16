<div id="div-pai">
    <div class="canto">Publicidade</div>
    <?php if (empty($es) && empty($ci)) : ?>
        <div class="div-mae">
            <p class="p-borda"><strong>Brasil</strong></p>
            <?php $estados = getFullEstados2($busca) ?>
            <div class="caixa-estados">
                <div class="nomes-estados">
                    <?php $a = 0 ?>
                    <?php for ($i = $a; $i < count($estados); $i++) { ?>
                        <?php if ($i < 7) : ?>
                            <p><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $estados[$i]->sigla_estado ?>"><?= $estados[$i]->nome_estado ?>, 
                            <span><?= ($estados[$i]->results != null) ? '(' : "" ?><?= $estados[$i]->results ?><?= ($estados[$i]->results != null) ? ')' : "" ?></span></a></p>
                        <?php endif; ?>
                        <?php ($i == 6) ? 'continue;' : 'break;' ?>
                    <?php } ?>
                </div>
                <?php if (count($estados) > 7) : ?>
                    <div class="nomes-estados">
                        <?php $a = 7 ?>
                        <?php for ($i = $a; $i < count($estados); $i++) { ?>
                            <?php if (($i >= 7) && ($i < 14)) : ?>
                                <p><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $estados[$i]->sigla_estado ?>"><?= $estados[$i]->nome_estado ?>, 
                                <span><?= ($estados[$i]->results != null) ? '(' : "" ?><?= $estados[$i]->results ?><?= ($estados[$i]->results != null) ? ')' : "" ?></span></a></p>
                            <?php endif; ?>
                            <?php ($i == 13) ? 'continue;' : 'break;' ?>
                        <?php } ?>
                    </div>
                <?php endif; ?>
                <?php if (count($estados) >= 14) : ?>
                    <div class="nomes-estados">
                        <?php $a = 14 ?>
                        <?php for ($i = $a; $i < count($estados); $i++) { ?>
                            <?php if (($i >= 14) && ($i < 21)) : ?>
                                <p><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $estados[$i]->sigla_estado ?>"><?= $estados[$i]->nome_estado ?>, 
                                <span><?= ($estados[$i]->results != null) ? '(' : "" ?><?= $estados[$i]->results ?><?= ($estados[$i]->results != null) ? ')' : "" ?></span></a></p>
                            <?php endif; ?>
                            <?php ($i == 20) ? 'continue;' : 'break;' ?>
                        <?php } ?>
                    </div>
                <?php endif; ?>
                <?php if (count($estados) >= 21) : ?>
                    <div class="nomes-estados">
                        <?php $a = 21 ?>
                        <?php for ($i = $a; $i < count($estados); $i++) { ?>
                            <?php if (($i >= 21) && ($i < 28)) : ?>
                                <p><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $estados[$i]->sigla_estado ?>"><?= $estados[$i]->nome_estado ?>, 
                                <span><?= ($estados[$i]->results != null) ? '(' : "" ?><?= $estados[$i]->results ?><?= ($estados[$i]->results != null) ? ')' : "" ?></span></a></p>
                            <?php endif; ?>
                            <?php ($i == 27) ? 'continue;' : 'break;' ?>
                        <?php } ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php elseif (!empty($es) && empty($ci)) : ?>
        <?php $a = getPropriedadesEstados2($es, $busca) ?>
        <?php $cidades = getCidadesFromEstado2($es, $busca) ?>

        <div class="div-mae">
            <div class="linha1">
                <p class="p-borda"><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>">Brasil</a></p>
                <p>></p>
                <p class="p-borda"><strong>DDD <?= $a->DDD ?> - <?= $a->nome_estado ?></strong></p>
            </div>
            <div class="caixa-cidades">
                <div id="coluna2">
                    <div class="caixa-cidades2">
                        <p class="coluna1-1">Capital:</p>
                        <a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $es ?>&ci=<?= $a->capital ?>">
                            <p class="coluna1-2"><?= $a->capital ?>, 
                            <span><?= ($a->results != null) ? '(' : ""?><?= $a->results ?><?= ($a->results != null) ? ')' : "" ?></span></p>
                        </a>
                    </div>
                    <div class="caixa-cidades2">
                        <p class="coluna1-1">Outros:</p>
                        <?php $a = 0 ?>
                        <?php for ($i = $a; $i < count($cidades); $i++) { ?>
                            <?php if ($i < 5) : ?>
                                <a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $es ?>&ci=<?= $cidades[$i]->nome_cidade ?>">
                                    <p class="coluna1-2"><?= $cidades[$i]->nome_cidade ?>, 
                                    <span><?= ($cidades[$i]->results != null) ? '(' : ""?><?= $cidades[$i]->results ?><?= ($cidades[$i]->results != null) ? ')' : "" ?></span></p>
                                </a>
                            <?php endif; ?>
                            <?php ($i == 4) ? 'continue;' : 'break;' ?>
                        <?php } ?>
                    </div>
                    <?php if (count($cidades) > 5) : ?>
                        <div class="caixa-cidades2">
                            <?php $a = 5 ?>
                            <?php for ($i = $a; $i < count($cidades); $i++) { ?>
                                <?php if (($i >= 5) && ($i < 11)) : ?>
                                    <a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $es ?>&ci=<?= $cidades[$i]->nome_cidade ?>">
                                        <p class="coluna1-2"><?= $cidades[$i]->nome_cidade ?>, 
                                        <span><?= ($cidades[$i]->results != null) ? '(' : "" ?><?= $cidades[$i]->results ?><?= ($cidades[$i]->results != null) ? ')' : "" ?></span></p>
                                    </a>
                                <?php endif; ?>
                                <?php ($i == 10) ? 'continue;' : 'break;' ?>
                            <?php } ?>
                        </div>
                    <?php endif; ?>
                    <?php if (count($cidades) > 11) : ?>
                        <div class="caixa-cidades2">
                            <?php $a = 11 ?>
                            <?php for ($i = $a; $i < count($cidades); $i++) { ?>
                                <?php if (($i >= 11) && ($i < 17)) : ?>
                                    <a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $es ?>&ci=<?= $cidades[$i]->nome_cidade ?>">
                                        <p class="coluna1-2"><?= $cidades[$i]->nome_cidade ?>, 
                                        <span><?= ($cidades[$i]->results != null) ? '(' : "" ?><?= $cidades[$i]->results ?><?= ($cidades[$i]->results != null) ? ')' : "" ?></span></p>
                                    </a>
                                <?php endif; ?>
                                <?php ($i == 16) ? 'continue;' : 'break;' ?>
                            <?php } ?>
                        </div>
                    <?php endif; ?>
                    <?php if (count($cidades) > 17) : ?>
                        <div class="caixa-cidades2">
                            <?php $a = 17 ?>
                            <?php for ($i = $a; $i < count($cidades); $i++) { ?>
                                <?php if (($i >= 17) && ($i < 23)) : ?>
                                    <a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $es ?>&ci=<?= $cidades[$i]->nome_cidade ?>">
                                        <p class="coluna1-2"><?= $cidades[$i]->nome_cidade ?>, 
                                        <span><?= ($cidades[$i]->results != null) ? '(' : "" ?><?= $cidades[$i]->results ?><?= ($cidades[$i]->results != null) ? ')' : "" ?></span></p>
                                    </a>
                                <?php endif; ?>
                                <?php ($i == 22) ? 'continue;' : 'break;' ?>
                            <?php } ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php elseif (!empty($es) && !empty($ci)) : ?>
        <?php $a = getPropriedadesEstados2($es, $busca); ?>
        <div class="div-mae">
            <div class="linha1">
                <p class="p-borda"><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>">Brasil</a></p>
                <p>></p>
                <p class="p-borda"><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $es ?>"><?= $es ?></a></p>
                <p>></p>
                <p class="p-borda"><a href="?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>&es=<?= $es ?>"><strong>DDD <?= $a->DDD ?> - <?= $a->nome_estado ?></strong></a></p>
                <p>></p>
                <p class="p-borda"><strong><?= $ci ?></strong></p>
            </div>
            <div class="caixa-cidades"></div>
        </div>
    <?php endif; ?>
    <div class="canto">Publicidade</div>
</div>
<div class="div-mae">
    <div id="linha2">
        <h2><strong><?= getNomeCategoria($busca) ?></strong></h2>
        <p>1 - 100 de <?= empty($resultados) ? 0 : count($resultados) ?> resultados</p>
        <div id="flex">
            <p><strong>Ordenar por</strong></p>
            <select name="select2" id="select2">
                <option value="mais_relevantes">Mais Relevantes</option>
                <option value="ASC">Menor Preço</option>
                <option value="DESC">Maior Preço</option>
            </select>
        </div>
    </div>
</div>
<?php if (empty($resultados)) : ?>
    <p id="mtop">Não existe nenhum resultado referente à essa busca.</p>
<?php else : ?>
    <?php foreach ($resultados as $resultado) : ?>
        <a class="a_resultado" href="?ct=user&mt=pagina_produto&id_produto=<?= $resultado->id ?>">
            <div id="flex2">
                <div class="produto_show1"><img class="imagem_exibir" src="<?= $resultado->endereco_imagem ?>" alt=""></div>
                <div class="produto_show2">
                    <div class="linha3">
                        <p><strong><?= $resultado->nome_produto ?></strong></p>
                        <p class="linha3-2">R$ <?= $resultado->preco ?></p>
                    </div>
                    <div class="linha4">
                        <p><?= $resultado->cidade ?>, <?= $resultado->estado ?></p>
                        <p><i class="icone-margin fa-solid fa-cart-shopping"></i></p>
                    </div>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
<?php endif; ?>

<script>
    const select2 = document.getElementById("select2")

    select2.addEventListener("change", (evt) => {
        if (select2['value'] !== 'mais_relevantes') {
            window.location.replace("?ct=user&mt=buscarCategoriaForm&busca=<?= $busca ?>" +
                "&es=<?= $es ?>&ci=<?= $ci ?>&preco=" + select2['value']);
        }
    })
</script>