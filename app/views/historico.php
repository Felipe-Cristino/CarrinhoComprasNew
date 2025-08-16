<section id="flex14">
    <?php if ($resultados) : ?>
        <?php foreach ($resultados as $resultado) : ?>
            <?php foreach ($resultado as $result) : ?>
                <?php $flatpickr = true;
                $data = new \DateTime($result->data_hora);
                $data = $data->format('d/m/Y') . " às " . $data->format('H:m:s');
                $result->data_hora = $data; ?>
                <div class="container">
                    <div class="div-produto4">
                        <img class="img" src="<?= $result->endereco_imagem ?>">
                    </div>
                    <div class="div-produto3">
                        <h1><?= $result->nome_produto ?></h1>
                        <p>Preco pago: <strong>R$ <?= $result->preco_pago ?></strong></p>
                        <p>Quantidade: <strong><?= $result->quantidade ?></strong></p>
                        <p>Vendedor: <strong><?= $result->nome_vendedor ?></strong></p>
                        <p>Localização do vendedor: <strong><?= $result->cidade ?> - <?= $result->estado ?></strong></p>
                        <p>Data e hora da compra: <strong><?= $result->data_hora ?></strong></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php else : ?>
        <h1>Você ainda não realizou nenhuma compra.</h1>
    <?php endif; ?>
</section>