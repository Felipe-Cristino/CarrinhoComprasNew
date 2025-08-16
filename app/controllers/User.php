<?php

namespace Controllers;

use Controllers\BaseController;
use Controllers\Main;
use Models\Users2;

class User extends BaseController
{

    public function alterar_perfil_frm($data = [], $select_estado = "", $text_cidade = [])
    {
        if (!check_session()) {
            header('Location: index.php');
        }

        // loads the model to get the client's data
        $model = new Users2();
        $results = $model->get_user_full_data($_SESSION['user']->id);

        // check if the client data exists
        if ($results['status'] == 'error') {

            // invalid client data
            header('Location: index.php');
        }
        // display the edit client form
        $data = get_object_vars($results['data']);
        $data['flatpickr'] = true;
        $data['user'] = $_SESSION['user'];
        $birthdate = new \DateTime($data['birthdate']);
        $birthdate = $birthdate->format('d-m-Y');
        $data['birthdate'] = $birthdate;
        $data['sigla_estados'] = getEstadosSelect();
        $data['select_estado'] = $select_estado;
        $data['text_cidade'] = $text_cidade;
        
        // check if there are validation errors
        if (!empty($_SESSION['validation_errors'])) {
            $data['validation_errors'] = $_SESSION['validation_errors'];
            unset($_SESSION['validation_errors']);
        }

        // check if there is a server erro
        if (!empty($_SESSION['server_error'])) {
            $data['server_error'] = $_SESSION['server_error'];
            unset($_SESSION['server_error']);
        }

        $this->view('layouts/html_header');
        $this->view('edit_user_frm', $data);
        $this->view('layouts/html_footer');
    }

    public function alterar_perfil_submit($select_estado = "")
    {
        if (!check_session()) {
            header('Location: index.php');
        }
       
        // form validation
        $validation_errors = [];
        $data = [];

        if ($select_estado != 'Brasil') {
            $text_cidade = getCidadesEstadoSelect($select_estado);
            $this->alterar_perfil_frm($data, $select_estado, $text_cidade );
            return;
        }

        if(!empty($_POST['text_name'])){
            $data['text_name'] = $_POST['text_name'];
        }

        if(!empty($_POST['text_phone'])){
            $data['text_phone'] = $_POST['text_phone'];
        }
        
        if(!empty($_POST['text_birthdate'])){
            $data['text_birthdate'] = $_POST['text_birthdate'];
        }
       
        if(!empty($_POST['radio_gender'])){
            $data['radio_gender'] = $_POST['radio_gender'];
        }

        if(!empty($_POST['email'])){
            $data['email'] = $_POST['email'];
        }

        if ($_POST['select_estado'] == 'brasil') {
            $validation_errors[] = "É obrigatório escolher o estado onde você mora.";
        }

        if ($_POST['text_cidade'] == 'cidade') {
            $validation_errors[] = "É obrigatório escolher a cidade onde você mora.";
        }

        // text_name
        if (empty($_POST['text_name'])) {
            $validation_errors[] = "Nome é de preenchimento obrigatório.";
        } else {
            if (strlen($_POST['text_name']) < 3 || strlen($_POST['text_name']) > 50) {
                $validation_errors[] = "O nome deve ter entre 3 e 50 caracteres.";
            }
        }

        if (!empty($validation_errors)) {
            $_SESSION['validation_errors'] = $validation_errors;
            $this->alterar_perfil_frm($data);
            return;
        }

        // gender
        if (empty($_POST['radio_gender'])) {
            $validation_errors[] = "É obrigatório definir o género.";
        }

        // text_birthdate
        if (empty($_POST['text_birthdate'])) {
            $validation_errors[] = "Data de nascimento é obrigatória.";
        } else {
            // check if birthdate is valid and is older than today
            $birthdate = \DateTime::createFromFormat('d-m-Y', $_POST['text_birthdate']);
            if (!$birthdate) {
                $validation_errors[] = "A data de nascimento não está no formato correto.";
            } else {
                $today = new \DateTime();
                if ($birthdate >= $today) {
                    $validation_errors[] = "A data de nascimento tem que ser anterior ao dia atual.";
                }
            }
        }

        if (!empty($validation_errors)) {
            $_SESSION['validation_errors'] = $validation_errors;
            $this->alterar_perfil_frm($data);
            return;
        }

        // phone
        if (empty($_POST['text_phone'])) {
            $validation_errors[] = "Telefone é de preenchimento obrigatório.";
        } else {
            if(!preg_match("/^\d{11}$/", $_POST['text_phone'])){
                $validation_errors[] = "O telefone deve ter 11 algarismos no total.";
            }
        }

        // check if profile is valid
        $valid_profiles = ['admin', 'agent'];
        if (empty($_POST['select_profile']) || !in_array($_POST['select_profile'], $valid_profiles)) {
            $validation_errors = "O perfil selecionado é inválido.";
        }

        if (!empty($validation_errors)) {
            $_SESSION['validation_errors'] = $validation_errors;
            $this->alterar_perfil_frm($data);
            return;
        }

        $id = $_SESSION['user']->id;
        $email = $_SESSION['user']->email;

        // check if there is another agent's client with the same name
        $model = new Users2();
        $results = $model->check_if_user_exists($id, $email);

        // check if there is...
        if ($results['status']) {
            $_SESSION['server_error'] = "Já existe outro cliente com o mesmo nome.";
            $this->alterar_perfil_frm();
            return;
        }
        // updates the agent's client data in the database
        $model->update_user_data($id, $_POST);
        // logger
        logger(get_active_user_name() . " - atualizou dados do cliente ID: " . $id);

        // return to the main clients page
        header('Location: index.php');
    }

    public function buscarCategoria($cat, $es = "", $ci = "", $preco = "")
    {

        $model = new Users2();
        $results = $model->get_all_produtos($cat, $es, $ci, $preco);

        //preco se refere ao botao select onde o usuario filtra os preços por menor ou maior
        $data = [];
        if (check_session()) {
            $data['user'] = $_SESSION['user'];
        }
        $data['resultados'] = $results->results;
        $data['cat'] = $cat;
        $data['es'] = $es;
        $data['ci'] = $ci;

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('exibir_resultados_categoria', $data);
        $this->view('layouts/html_footer');
    }

    public function buscarCategoriaForm($busca = "", $es = "", $ci = "", $preco = "")
    {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $busca = !empty($_POST['input-busca']) ? $_POST['input-busca'] : "";

            $es = (!empty($_POST['select-busca']) &&
                $_POST['select-busca'] != 'brasil') ? $_POST['select-busca'] : "";
        }

        $model = new Users2();
        $results = $model->get_all_produtos_Form($busca, $es, $ci, $preco);

        //preco se refere ao botao select onde o usuario filtra os preços por menor ou maior
        $data = [];
        if (check_session()) {
            $data['user'] = $_SESSION['user'];
        }

        $data['resultados'] = $results->results;
        $data['busca'] = $busca;
        $data['es'] = $es;
        $data['ci'] = $ci;

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('exibir_resultados_busca', $data);
        $this->view('layouts/html_footer');
    }

    public function contato()
    {

        $data = [];
        if (check_session()) {
            $data['user'] = $_SESSION['user'];
        }

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('pagina_contato');
        $this->view('layouts/html_footer');
    }

    public function pagina_produto($id_produto)
    {

        $model = new Users2();
        $results = $model->get_produto($id_produto);

        $data = [];
        if (check_session()) {
            $data['user'] = $_SESSION['user'];
        }
        $data['resultado'] = $results->results[0];
        $data['flatpickr'] = true;
        $data['data'] = get_object_vars($data['resultado']);
        $p_created_at = new \DateTime($data['data']['p_created_at']);
        $p_created_at = $p_created_at->format('d/m/Y') . " às " . $p_created_at->format('H:m:s');
        $data['p_created_at'] = $p_created_at;
        $uk_created_at = new \DateTime($data['data']['uk_created_at']);
        $uk_created_at = $uk_created_at->format('d/m/Y') . " às " . $uk_created_at->format('H:m:s');
        $data['uk_created_at'] = $uk_created_at;

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('pagina_produto', $data);
        $this->view('layouts/html_footer');
    }

    public function carrinho($id_produto = "")
    {

        if (!check_session()) {
            $main = new Main();
            $main->login_frm();
            return;
        }

        $data = [];
        $data['user'] = $_SESSION['user'];
        $model = new Users2();

        $model->verificar_disponibilidade_produtos($data['user']->id);

        $results = $model->car_encomendas_produtos_show($data['user']->id);
        if ($results->affected_rows != 0) {
            $data['resultados'] = $results->results;
        }

        // Query para calcular o total dos preços do carrinho
        $results2 = $model->car_encomendas_produtos_show_total($data['user']->id);
        if ($results2->affected_rows != 0) {
            $data['preco_total'] = $results2->results[0]->preco_total;
        }
        // printData($data['preco_total']);
        // Query para adicionar o item novo no carrinho
        if (!empty($id_produto)) {
            $results3 = $model->car_encomendas_show_propriedades_produto($id_produto);
            $data['propriedades_produto'] = $results3->results[0];
        } else {
            $data['propriedades_produto'] = "";
        }

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('carrinho', $data);
        $this->view('layouts/html_footer');
    }

    public function deseja_adicionar_carrinho($id_produto)
    {

        $data['id_produto'] = $id_produto;

        $this->view('layouts/html_header');
        $this->view('deseja_adicionar', $data);
        $this->view('layouts/html_footer');
    }

    public function add_carrinho($id_produto)
    {

        if (!check_session()) {
            $main = new Main();
            $main->login_frm();
            return;
        }

        $model = new Users2();
        $results = $model->add_carrinho_query($id_produto, $_SESSION['user']->id);

        if ($results->status != "success") {

            $data['err_message'] = "O produto não foi adicionado porque está indisponível.";

            $this->view('layouts/html_header');
            $this->view('navbar', $data);
            $this->view('car_err_message', $data);
            $this->view('layouts/html_footer');
            return;
        }

        header("Location: ?ct=user&mt=carrinho");
        return;
    }

    public function remover_carrinho($id_produto)
    {

        if (!check_session()) {
            $main = new Main();
            $main->login_frm();
            return;
        }


        $model = new Users2();
        $model->remover_carrinho_query($id_produto, $_SESSION['user']->id);

        header("Location: ?ct=user&mt=carrinho");
        return;
    }

    public function deseja_pagar($preco)
    {

        $data = [];
        $data['user'] = $_SESSION['user'];
        $data['preco'] = $preco;

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('deseja_pagar', $data);
        $this->view('layouts/html_footer');
    }

    public function finalizar_compra()
    {
        if (!check_session()) {
            $main = new Main();
            $main->login_frm();
            return;
        }

        $data = [];
        $data['user'] = $_SESSION['user'];
        $model = new Users2();

        $model->verificar_disponibilidade_produtos($data['user']->id);

        $model->salvando_compra_banco_dados($_SESSION['user']->id);

        $model->diminuindo_quantidade_disponivel($_SESSION['user']->id);

        $model->limpar_carrinho($_SESSION['user']->id);

        $main = new Main();
        $main->index();
        return;
    }

    public function historico()
    {

        if (!check_session()) {
            $main = new Main();
            $main->login_frm();
            return;
        }

        $data = [];
        $data['user'] = $_SESSION['user'];
        $model = new Users2();

        $results = $model->carregar_historico($_SESSION['user']->id);
        $data['resultados'] = $results;

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('historico', $data);
        $this->view('layouts/html_footer');
    }

    public function anunciar_frm($data = [])
    {
        if (!check_session()) {
            $main = new Main();
            $main->login_frm();
            return;
        }

        $nomes_categoria = getNomeCategorias();
        $data['nomes_categoria'] = $nomes_categoria;

        // check if there are validation errors
        if (!empty($_SESSION['validation_errors'])) {
            $data['validation_errors'] = $_SESSION['validation_errors'];
            unset($_SESSION['validation_errors']);
        }

        // check if there is a server erro
        if (!empty($_SESSION['server_error'])) {
            $data['server_error'] = $_SESSION['server_error'];
            unset($_SESSION['server_error']);
        }

        $this->view('layouts/html_header');
        $this->view('anunciando', $data);
        $this->view('layouts/html_footer');
    }

    public function anunciar_submit()
    {
        if (!check_session() || $_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: index.php');
        }

        if (!empty($_POST['nome_produto'])) {
            $data['nome_produto'] = $_POST['nome_produto'];
        }

        if (!empty($_POST['preco'])) {
            $data['preco'] = $_POST['preco'];
        }

        if (!empty($_POST['quantidade_disponivel'])) {
            $data['quantidade_disponivel'] = $_POST['quantidade_disponivel'];
        }

        // nome produto
        if (empty($_POST['nome_produto'])) {
            $validation_errors[] = "Nome do produto é de preenchimento obrigatório.";
        }

        // preco
        if (empty($_POST['preco'])) {
            $validation_errors[] = "Preço é de preenchimento obrigatório.";
        }

        // check if there are validation errors to return to the form
        if (!empty($validation_errors)) {
            $_SESSION['validation_errors'] = $validation_errors;
            $this->anunciar_frm($data);
            return;
        }

        // quantidade disponivel
        if (empty($_POST['quantidade_disponivel'])) {
            $validation_errors[] = "Quantidade disponível é de preenchimento obrigatório.";
        }
       
        //imagem
        if (empty($_FILES['imagem_file'])) {
            $validation_errors[] = "Você precisa inserir uma imagem.";
        }

        // complemento
        if (empty($_POST['complemento'])) {
            $validation_errors[] = "Complemento é de preenchimento obrigatório.";
        }

        // check if there are validation errors to return to the form
        if (!empty($validation_errors)) {
            $_SESSION['validation_errors'] = $validation_errors;
            $this->anunciar_frm($data);
            return;
        }

        if (isset($_FILES['imagem_file']) && !empty($_FILES['imagem_file'])) {
            $imagem = "./assets/images/" . $_FILES['imagem_file']['name'];
            move_uploaded_file($_FILES['imagem_file']['tmp_name'], $imagem);
        } else {
            $imagem = "";
        }

        $model = new Users2();
        $model->guardando_anuncio_nabd($_POST, $imagem);

        $this->view('layouts/html_header');
        $this->view('anuncio_publicado');
        $this->view('layouts/html_footer');
    }
}
