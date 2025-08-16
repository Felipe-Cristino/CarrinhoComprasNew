<form action="?ct=main&mt=define_password_submit" id="flex18" method="post" novalidate>

    <div id="flex24">
        <img src="assets/images/logo_64.png" class="img-fluid me-3">
        <h1><strong><?= APP_NAME ?></strong></h1>
    </div>

    <input type="hidden" name="purl" value="<?= $purl ?>">
    <input type="hidden" name="email" value="<?= $email ?>">
    <input type="hidden" name="id" value="<?= aes_encrypt($id) ?>">

    <p class="p-form">Para concluir o registro conclua a sua <strong>password</strong>.</p>

    <div class="dados-form3">
        <label for="text_password" class="form-label">Nova password</label>
        <input type="password" name="text_password" id="text_password" class="form-control" required>
    </div>

    <div class="dados-form3">
        <label for="text_repeat_password" class="form-label">Repetir a nova password</label>
        <input type="password" name="text_repeat_password" id="text_repeat_password" class="form-control" required>
    </div>

    <div id="dados-form8">
        <button type="submit" id="btn-1"><i class="fa-solid fa-key me-2"></i> Definir password</button>
    </div>

    <?php if (!empty($validation_error)) : ?>
        <div class="red text-center">
            <?= $validation_error ?>
        </div>
    <?php endif; ?>

</form>