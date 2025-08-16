<?php $nomes_categoria = getNomeCategorias() ?>
<?php $sigla_estados = getEstadosSelect() ?>
<div class="container-nav">

    <div class="app-name">
        <a href="?ct=main&mt=index">
            <h3><?= APP_NAME ?></h3>
        </a>
    </div>

    <form action="?ct=user&mt=buscarCategoriaForm" id="nav-form" method="post">
        <div id="nav-busca">
            <input type="text" name="input-busca" id="input-busca" placeholder="Buscar">
            <div class="mx-3" id="vertical-row"></div>
            <select name="select-busca" id="select-busca">
                <option value="brasil">Brasil</option>
                <?php foreach ($sigla_estados as $sigla_estado) : ?>
                    <option value="<?= $sigla_estado->sigla_estado ?>"><?= $sigla_estado->sigla_estado ?></option>
                <?php endforeach; ?>
            </select>
            <button id="btn-submit-navbar" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
    </form>

    <div id="login-nav">
        <?php if (check_session()) : ?>
            <button id="btn-dropdown" class="btn-nav" type="button">
                <i class="fa-regular fa-user me-2"></i><?= $user->email ?>
            </button>
            <ul id="dropdown-menu">
                <div><a href="?ct=main&mt=change_password_frm"><i class="fa-solid fa-key me-2"></i>Alterar password</a></div>
                <hr class="dropdown-divider">
                <div><a href="?ct=user&mt=alterar_perfil_frm"><i class="fa-regular fa-user me-2"></i>Alterar Perfil</a></div>
                <hr class="dropdown-divider">
                <div><a href="?ct=main&mt=logout"><i class="fa-solid fa-right-from-bracket me-2"></i>Sair</a></div>
            </ul>
        <?php else : ?>
            <a href="?ct=main&mt=login_frm"><button class="btn-nav" type="button">
                    <i class="fa-regular fa-user me-2"></i>Faça o login
                </button>
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="container-nav" id="container2">
    <div class="cont-nav"></div>
    <div id="itens">
        <select name="select1" id="select1">
            <option value="categorias">Categorias <i class="fa-solid fa-angle-down"></i></option>
            <?php foreach ($nomes_categoria as $nome_categoria) : ?>
                <option value="<?= $nome_categoria->nome_categoria ?>"><?= $nome_categoria->nome_categoria ?></option>
            <?php endforeach; ?>
        </select>

        <div class="nav-item"><a href="?ct=user&mt=historico">Histórico</a></div>
        <div class="nav-item"><a href="?ct=user&mt=contato">Contato</a></div>
        <div class="nav-item"><a href="?ct=user&mt=anunciar_frm">Anunciar</a></div>
    </div>

    <div class="cont-nav">
        <div class="nav-item"><a href="?ct=main&mt=criar_usuario_frm">Crie a sua conta</a></div>
        <div class="nav-item"><a href="?ct=main&mt=login_frm">Entre</a></div>
        <div class="nav-item"><a href="?ct=user&mt=carrinho"><i class="fa-solid fa-cart-shopping"></i></a></div>
    </div>
</div>
<hr>

<script>
    const nav_busca = document.getElementById("nav-busca");
    document.addEventListener("click", (evt) => {
        if ((evt.target.id !== "nav-busca") && (evt.target.id !== "input-busca") && (evt.target.id !== "select-busca") && (evt.target.id !== "icone")) {
            nav_busca.style.border = "2px solid gray"
        } else {
            nav_busca.style.border = "2px solid blue"
        }

    })

    const select1 = document.getElementById("select1")

    select1.addEventListener("change", (evt) => {
        if (select1['value'] !== 'categorias') {
            window.location.replace("?ct=user&mt=buscarCategoria&cat=" + select1['value']);
        }
    })

    const btn_dropdown = document.getElementById("btn-dropdown")
    const dropdown_menu = document.getElementById("dropdown-menu")

    btn_dropdown.addEventListener("click", (evt) => {
        dropdown_menu.classList.toggle('show')
    })
</script>