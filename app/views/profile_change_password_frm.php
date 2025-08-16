<div id="body3">
    <form action="?ct=main&mt=change_password_submit" id="flex17" method="post" novalidate>

        <h1>Alterar a password</h1>

        <div class="dados-form3">
            <label for="text_current_password" class="form-label">Password atual</label>
            <input type="password" name="text_current_password" id="text_current_password" class="form-control" required>
        </div>

        <div class="dados-form3">
            <label for="text_new_password" class="form-label">Nova password</label>
            <input type="password" name="text_new_password" id="text_new_password" class="form-control" required>
        </div>

        <div class="dados-form3 ">
            <label for="text_repeat_new_password" class="form-label">Repetir a nova password</label>
            <input type="password" name="text_repeat_new_password" id="text_repeat_new_password" class="form-control" required>
        </div>

        <div id="flex16">
            <a class="btn-alterar" href="?ct=main&mt=index" class="btn btn-secondary px-3"><i class="fa-solid fa-xmark me-2"></i>Cancelar</a>
            <button type="submit" class="btn-alterar"><i class="fa-solid fa-check me-2"></i>Alterar</button>
        </div>

    </form>

    <?php if (isset($validation_errors)) : ?>
        <div class="red text-center">
            <ul>
                <?php foreach ($validation_errors as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (isset($server_errors)) : ?>
        <div class="red text-center">
            <ul>
                <?php foreach ($server_errors as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>