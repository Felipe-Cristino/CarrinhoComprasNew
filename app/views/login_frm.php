<form action="?ct=main&mt=login_submit" id="login-corpo" method="post" novalidate>

    <div id="login-appname">
        <img src="assets/images/logo_64.png">
        <h1><strong><?= APP_NAME ?></strong></h1>
    </div>

    <div>
        <label for="text_username" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" required>
    </div>
    <div>
        <label for="text_password" class="form-label">Password</label>
        <input type="password" name="text_password" id="text_password" class="form-control" required>
    </div>

    <button type="submit" class="btn-login">Entrar<i class="fa-solid fa-right-to-bracket ms-2"></i></button>

    <a id="btn-criar-usuario" href="?ct=main&mt=criar_usuario_frm">Criar Usuário</a>

    <a href="?ct=main&mt=reset_password">Esqueci-me da password!</a>


    <?php if (!empty($validation_errors)) : ?>
        <div class="red text-center">
            <?php foreach ($validation_errors as $error) : ?>
                <div><?= $error ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($server_error)) : ?>
        <div class="red text-center">
            <div><?= $server_error ?></div>
        </div>
    <?php endif; ?>

    <div id="dados2">
        <a href="?ct=main&mt=index">Entrar como visitante<i class="fa-solid fa-right-to-bracket ms-2"></i></a>
    </div>
</form>