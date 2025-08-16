<div id="body2">
    <div id="criarUsuario">
        <h1 class="text-center"><strong>Criar seu cadastro</strong></h1>
        <hr>
        <form action="?ct=main&mt=criar_usuario_submit" id="flex1" method="post" novalidate>
            
            <div id="dados-form7">
                <div class="dados-form3">
                    <label for="select_estado">Estado</label>
                    <select name="select_estado" id="select_estado" required>
                        <option value="<?= !empty($select_estado) ? $select_estado : 'brasil' ?>"><?= !empty($select_estado) ? $select_estado : 'Brasil' ?></option>
                        <?php foreach ($sigla_estados as $sigla_estado) : ?>
                            <option value="<?= $sigla_estado->sigla_estado ?>"><?= $sigla_estado->sigla_estado ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="dados-form3">
                    <label for="text_cidade">Cidade</label>
                    <select name="text_cidade" id="text_cidade" required>
                        <option value="<?= 'cidade' ?>"><?= "Cidade" ?></option>
                        <?php foreach ($text_cidade as $cidade) : ?>
                            <option value="<?= $cidade->nome_cidade ?>"><?= $cidade->nome_cidade ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="dados-form3">
                <label for="text_name">Nome</label>
                <input type="text" name="text_name" id="text_name" value="<?= isset($text_name) ? $text_name : '' ?>" required>
            </div>

            <div class="dados-form3">
                <div>Sexo</div>
                <div id="radios">
                    <div class="form-check">
                        <input type="radio" name="radio_gender" id="radio_m" value="m" <?= (isset($radio_gender) && ($radio_gender == "m")) ? "checked" : "" ?>>
                        <label for="radio_m">Masculino</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="radio_gender" id="radio_f" value="f" <?= (isset($radio_gender) && ($radio_gender == "f")) ? "checked" : "" ?>>
                        <label for="radio_f">Feminino</label>
                    </div>
                </div>
            </div>

            <div class="dados-form3">
                <label for="email">Email do Usuario</label>
                <input type="email" name="email" id="email" value="<?= isset($email) ? $email : '' ?>" class="form-control" required>
            </div>

            <div class="dados-form3">
                <label for="text_birthdate">Data de nascimento (dd-mm-aaaa)</label>
                <input type="text" name="text_birthdate" id="text_birthdate" value="<?= isset($text_birthdate) ? $text_birthdate : '' ?>" required>
            </div>

            <div class="dados-form3">
                <label for="text_phone">Telefone</label>
                <input type="text" name="text_phone" id="text_phone" value="<?= isset($text_phone) ? $text_phone : '' ?>" required>
            </div>

            <div class="dados-form3">
                <label for="select_profile" class="form-label">Perfil</label>
                <select name="select_profile" id="select_profile" required>
                    <option value="admin">Administrador</option>
                    <option value="agent">Agente</option>
                </select>
            </div>

            <div class="dados-form4">
                <a class="btn-login" href="?ct=main&mt=index"><i class="fa-solid fa-xmark me-2"></i> Cancelar</a>
                <button type="submit" class="btn-login"><i class="fa-regular fa-floppy-disk me-2"></i>Guardar</button>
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

<script>
    const select_estado = document.getElementById("select_estado")

    select_estado.addEventListener("change", (evt) => {
        if (select_estado['value'] !== 'brasil') {
            window.location.replace("?ct=main&mt=criar_usuario_submit&select_estado=" + select_estado['value']);
        }
    })

    flatpickr("#text_birthdate", {
        dateFormat: "d-m-Y"
    })
</script>