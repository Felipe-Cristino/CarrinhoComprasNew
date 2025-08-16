<div id="flex21">
    <div id="flex22">
        <img src="assets/images/logo_64.png" class="img-fluid me-3">
        <h1><strong><?= APP_NAME ?></strong></h1>
    </div>

    <form id="form1" action="?ct=main&mt=reset_define_password_submit&id=<?= aes_encrypt($id) ?>" method="post">

        <p class="text-center">Introduza os dados da <strong>nova password</strong>.</p>

        <div class="dados-form3">
            <label for="text_new_password" class="form-label">Nova password</label>
            <input type="password" name="text_new_password" id="text_new_password" class="form-control" required>
        </div>

        <div class="dados-form3">
            <label for="text_repeat_new_password" class="form-label">Repetir a nova password</label>
            <input type="password" name="text_repeat_new_password" id="text_repeat_new_password" class="form-control" required>
        </div>

        <div class="dados-form3 text-center">
            <button type="submit" id="btn-definir-pass"><i class="fa-solid fa-key me-2"></i>Definir password</button>
        </div>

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

    </form>
</div>