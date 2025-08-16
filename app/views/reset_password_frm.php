<div id="body3">
    <div id="flex23">
        <div id="flex20">
            <img src="assets/images/logo_64.png" class="img-fluid me-3">
            <h1><strong><?= APP_NAME ?></strong></h1>
        </div>

        <p id="font1">Indique o seu endereço de email. Vamos enviar um email com um <strong>código</strong> para recuperar a password.</p>

        <form action="?ct=main&mt=reset_password_submit" method="post" novalidate>

            <div class="dados-form3">
                <label for="text_username" class="form-label">Email</label>
                <input type="email" name="user_email" id="user_email" value="" class="form-control" required>
            </div>
            <div class="dados-form6">
                <a href="?ct=main&mt=index" class="btn1"><i class="fa-solid fa-caret-left me-2"></i>Voltar</a>
                <button type="submit" class="btn1">Enviar código<i class="fa-regular fa-paper-plane ms-2"></i></button>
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
</div>