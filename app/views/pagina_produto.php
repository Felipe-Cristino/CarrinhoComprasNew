<div id="div-pai">
    <div class="canto">Publicidade</div>
    <div class="div-mae2">
        <div id="div-mae3">
            <div id="produto-nome">
                <h1 id="nome_produt"><?= $resultado->nome_produto ?></h1>
                <p id="created_at">Publicado em <?= $p_created_at ?></p>
            </div>
            <div class="div-produto">
                <img class="imagem-produto" src="<?= $resultado->endereco_imagem ?>" alt="">
            </div>
            <div id="dados-vendedor">Localização do vendedor: <br><?= $resultado->cidade ?> - <?= $resultado->estado ?></div>
            <div class="complemento"><?= $resultado->complemento ?></div>
        </div>
        <div id="div_mae4">
            <div id="flex4">
                <div id="bico"></div>
                <div id="produto-preco">R$ <?= $resultado->preco ?></div>
            </div>
            <div class="div-produto2">
                <p id="produto-preco2">R$ <?= $resultado->preco ?></p>
                <div class="horizontal-row"></div>
                <button id="chat-rosa"><i class="fa-regular fa-comment"></i> Chat</button>
                <ul id="dropdown2">
                    <div><?= $resultado->phone ?></div>
                </ul>
            </div>
            <div class="div-produto2">
                <p class="nome"><?= $resultado->name ?></p>
                <p>Na OLX desde <?= $uk_created_at ?></p>
                <p class="p-carrinho">Colocar no carrinho <a href="?ct=user&mt=carrinho&id_produto=<?= $resultado->id ?>"><i class="fa-solid fa-cart-shopping"></i></a></p>
            </div>
        </div>
    </div>
    <div class="canto">Publicidade</div>
</div>

<button id="button1">TESTE</button>

<script>
    const chat_rosa = document.getElementById("chat-rosa")
    const dropdown2 = document.getElementById("dropdown2")

    chat_rosa.addEventListener("click", (evt) => {
        dropdown2.classList.toggle('show2')
    })

    function contarLinhas(elemento) {
        const estilo = window.getComputedStyle(elemento);
        const alturaLinha = parseFloat(estilo.lineHeight);
        const alturaTotal = elemento.clientHeight;
        const numLines = Math.round(alturaTotal / alturaLinha);
        return numLines;
    }

    const nome_produt = document.getElementById("nome_produt")
    const linhas = contarLinhas(nome_produt)

    if (linhas >= 2) {
        console.log("Ola mundo")
        div_mae4.setAttribute("id", "div_mae5")
    }
</script>