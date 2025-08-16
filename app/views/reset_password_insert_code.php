<div id="flex19">
    <div id="flex16">
        <img src="assets/images/logo_64.png" class="img-fluid me-3">
        <h2><strong><?= APP_NAME ?></strong></h2>
    </div>

    <p class="text-center">Introduza o código que lhe enviámos por email.</p>

    <form action="?ct=main&mt=insert_code_submit&id=<?= aes_encrypt($id) ?>" method="post">

        <h3 class="text-center">Código</h3>
        <input type="text" name="text_code" id="text_code" value="" class="form-control form-control-lg fw-bold text-center" required>

        <div class="dados-form6">
            <a href="?ct=main&mt=index" class="btn2"><i class="fa-solid fa-chevron-left me-2"></i>Voltar</a>
            <button type="submit" class="btn2">Avançar<i class="fa-solid fa-chevron-right ms-2"></i></button>
        </div>

    </form>

    <?php if (!empty($validation_error)) : ?>
        <div class="red text-center">
            <?= $validation_error ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($server_error)) : ?>
        <div class="red text-center">
            <?= $server_error ?>
        </div>
    <?php endif; ?>
</div>