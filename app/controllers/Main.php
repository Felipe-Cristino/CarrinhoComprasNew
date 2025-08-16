<?php

namespace Controllers;

use Controllers\BaseController;
use Models\Users;
use System\SendEmail;

class Main extends BaseController
{
    public function index()
    {
        // check if there is no active user in session

        $data = [];

        if (check_session()) {
            $data['user'] = $_SESSION['user'];
        }

        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('homepage', $data);
        $this->view('layouts/html_footer');
    }

    public function login_frm()
    {
        //check if there is already a user in the session
        if (check_session()) {
            $this->index();
            return;
        }

        // check if there are errors (after login_submit)
        $data = [];

        if (!empty($_SESSION['validation_errors'])) {
            $data['validation_errors'] = $_SESSION['validation_errors'];
            unset($_SESSION['validation_errors']);
        }

        // check if there was an invalid login
        if (!empty($_SESSION['server_error'])) {
            $data['server_error'] = $_SESSION['server_error'];
            unset($_SESSION['server_error']);
        }

        //display login form
        $this->view('layouts/html_header');
        $this->view('login_frm', $data);
        $this->view('layouts/html_footer');
    }

    public function login_submit()
    {

        //check if there is already a user in the session
        if (check_session()) {
            $this->index();
            return;
        }

        // check if there was a post request
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // form validation
        $validation_errors = [];
        if (empty($_POST['email']) || empty($_POST['text_password'])) {
            $validation_errors[] = "Username e password são obrigatório.";
        }


        // check if there are validation errors
        if (!empty($validation_errors)) {
            $_SESSION['validation_errors'] = $validation_errors;
            $this->login_frm();
            return;
        }

        // get form data
        $username = $_POST['email'];
        $password = $_POST['text_password'];

        // check if username is valid email and between 5 and 50 chars
        if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $validation_errors[] = 'O username tem que ser um email válido.';
        }

        // check if username is between 5 and 50 chars
        if (strlen($username) < 5 || strlen($username) > 50) {
            $validation_errors[] = 'O username deve ter entre 5 e 50 caracteres.';
        }

        // check if password is valid
        if (strlen($password) < 6 || strlen($password) > 12) {
            $validation_errors[] = 'O password deve ter entre 6 e 12 caracteres.';
        }

        // check if there are validation errors
        if (!empty($validation_errors)) {
            $_SESSION['validation_errors'] = $validation_errors;
            $this->login_frm();
            return;
        }

        $model = new Users();
        $result = $model->check_login($username, $password);
        if (!$result['status']) {
            // logger
            logger("$username - login inválido", 'error');

            $_SESSION['server_error'] = 'Login inválido';
            $this->login_frm();
            return;
        }

        // logger
        logger("$username - login com sucesso");

        // load user information to the session
        $results = $model->get_user_data($username);

        //add user to session
        $_SESSION['user'] = $results['data'];
        // update the last login
        $model->set_user_last_login($_SESSION['user']->id);

        // go to main page
        $this->index();
    }

    public function logout()
    {
        // disable direct access to logout
        if (!check_session()) {
            $this->index();
            return;
        }

        // logger
        logger($_SESSION['user']->email . ' - fez logout');

        // clear user from session
        unset($_SESSION['user']);

        // go to index (login form)
        $this->index();
    }

    public function change_password_frm()
    {
        if (!check_session()) {
            $this->index();
            return;
        }

        $data = [];

        $data['user'] = $_SESSION['user'];

        // check for validation_errors
        if (!empty($_SESSION['validation_errors'])) {
            $data['validation_errors'] = $_SESSION['validation_errors'];
            unset($_SESSION['validation_errors']);
        }

        // check for server errors
        if (!empty($_SESSION['server_errors'])) {
            $data['server_errors'] = $_SESSION['server_errors'];
            unset($_SESSION['server_errors']);
        }

        $this->view('layouts/html_header');
        $this->view('profile_change_password_frm', $data);
        $this->view('layouts/html_footer');
    }

    // =======================================================
    public function change_password_submit()
    {
        if (!check_session()) {
            $this->index();
            return;
        }

        // check if there was a post request
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // validation errors
        $validation_errors = [];

        // check if the input fields are filled
        if (empty($_POST['text_current_password'])) {
            $validation_errors[] = "Password atual é de preenchimento obrigatório.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }
        if (empty($_POST['text_new_password'])) {
            $validation_errors[] = "A nova password é de preenchimento obrigatório.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }
        if (empty($_POST['text_repeat_new_password'])) {
            $validation_errors[] = "A repetição da nova password é de preenchimento obrigatório.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }

        // get the input values
        $current_password = $_POST['text_current_password'];
        $new_password = $_POST['text_new_password'];
        $repeat_new_password = $_POST['text_repeat_new_password'];

        // check if all passwords have more than 6 and less than 12 characters
        if (strlen($current_password) < 6 || strlen($current_password) > 12) {
            $validation_errors[] = "A password atual deve ter entre 6 e 12 caracteres.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }

        if (strlen($new_password < 6) || strlen($new_password) > 12) {
            $validation_errors[] = "A nova password deve ter entre 6 e 12 caracteres.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }

        if (strlen($repeat_new_password) < 6 || strlen($repeat_new_password) > 12) {
            $validation_errors[] = "A repetição da nova password deve ter entre 6 e 12 caracteres.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }

        // check if all password have, at least one upper, one lower and one digit

        // use positive look ahead
        if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/", $current_password)) {
            $validation_errors[] = "A password atual deve ter, pelo menos, uma maiúscula, uma minúscula e um dígito.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }
        if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/", $new_password)) {
            $validation_errors[] = "A nova password deve ter, pelo menos, uma maiúscula, uma minúscula e um dígito.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }
        if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/", $repeat_new_password)) {
            $validation_errors[] = "A repetição da nova password deve ter, pelo menos, uma maiúscula, uma minúscula e um dígito.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }

        // check if the new password and repeat new password are equal values
        if ($new_password != $repeat_new_password) {
            $validation_errors[] = "A nova password e a sua repetição não são iguais.";
            $_SESSION['validation_errors'] = $validation_errors;
            $this->change_password_frm();
            return;
        }

        // check if the current password is equal to the database
        $model = new Users();
        $results = $model->check_current_password($current_password);

        // check if the current password is correct
        if (!$results['status']) {

            // current password does not match the one existing in the database
            $server_errors[] = "A password atual não está correta.";
            $_SESSION['server_errors'] = $server_errors;
            $this->change_password_frm();
            return;
        }

        // form data is ok. Updates the password in the database
        $model->update_user_password($new_password);

        // logger
        $username = $_SESSION['user']->email;
        logger("$username - password alterada com sucesso no perfil de utilizador.");
        $data = [];
        // show view with success information
        $data['user'] = $_SESSION['user'];
        $this->view('layouts/html_header');
        $this->view('navbar', $data);
        $this->view('profile_change_password_success');
        $this->view('layouts/html_footer');
    }
    // =======================================================
    public function reset_password()
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        $data = [];

        // check validation errors
        if (isset($_SESSION['validation_error'])) {
            $data['validation_error'] = $_SESSION['validation_error'];
            unset($_SESSION['validation_error']);
        }

        // check server error
        if (isset($_SESSION['server_error'])) {
            $data['server_error'] = $_SESSION['server_error'];
            unset($_SESSION['server_error']);
        }

        // display the view with success page
        $this->view('layouts/html_header');
        $this->view('reset_password_frm', $data);
        $this->view('layouts/html_footer');
    }

    // =======================================================
    public function reset_password_submit()
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        // check if there was a post
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // form validation
        if (empty($_POST['user_email'])) {
            $_SESSION['validation_error'] = "Utilizador é de preenchimento obrigatório.";
            $this->reset_password();
            return;
        }
        if (!filter_var($_POST['user_email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['validation_error'] = "Utilizador tem que ser um email válido.";
            $this->reset_password();
            return;
        }

        $username = $_POST['user_email'];
        
        // set a code to recover password, send an email and display the code page
        $model = new Users();
        $results = $model->set_code_for_recover_password($username);

        if ($results['status'] == 'error') {

            // logger
            logger("Aconteceu um erro na criação do código de recuperação da password. User: $username", 'error');

            $_SESSION['validation_error'] = "Aconteceu um erro inesperado. Por favor tente novamente.";
            $this->reset_password();
            return;
        }

        $id = $results['id'];
        $code = $results['code'];

        // code is stored. Send email with the code
        $email = new SendEmail();
        $results = $email->send_email(APP_NAME . ' Código para recuperar a password', 'codigo_recuperar_password', ['to' => $username, 'code' => $results['code']]);

        if ($results['status'] == 'error') {
            // logger
            logger("Aconteceu um erro no envio do email com o código de recuperação da password. User: $username", 'error');

            $_SESSION['validation_error'] = "Aconteceu um erro inesperado. Por favor tente novamente.";
            $this->reset_password();
            return;
        }

        // logger
        logger("Email com código de recuperação de password enviado com sucesso. User: $username | Code: $code");

        // the email was sent. Show the next view
        $this->insert_code(aes_encrypt($id));
    }

    // =======================================================
    public function insert_code($id = '')
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        // check if id is valid
        if (empty($id)) {
            $this->index();
            return;
        }

        $id = aes_decrypt($id);
        if (!$id) {
            $this->index();
            return;
        }

        $data = [];
        $data['id'] = $id;

        // check for validation errors or server errors
        if (isset($_SESSION['validation_error'])) {
            $data['validation_error'] = $_SESSION['validation_error'];
            unset($_SESSION['validation_error']);
        }

        if (isset($_SESSION['server_error'])) {
            $data['server_error'] = $_SESSION['server_error'];
            unset($_SESSION['server_error']);
        }

        // display the view
        $this->view('layouts/html_header');
        $this->view('reset_password_insert_code', $data);
        $this->view('layouts/html_footer');
    }

    // =======================================================
    public function insert_code_submit($id = '')
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        // check if id is valid
        if (empty($id)) {
            $this->index();
            return;
        }

        $id = aes_decrypt($id);
        if (!$id) {
            $this->index();
            return;
        }

        // check if his a post
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // form validation
        if (empty($_POST['text_code'])) {
            $_SESSION['validation_error'] = "Código é de preenchimento obrigatório.";
            $this->insert_code(aes_encrypt($id));
            return;
        }

        $code = $_POST['text_code'];

        if (!preg_match("/^\d{6}$/", $code)) {
            $_SESSION['validation_error'] = "O código é constituído por 6 algarismos.";
            $this->insert_code(aes_encrypt($id));
            return;
        }

        // check if the code is the same that is stored in the database
        $model = new Users();
        $results = $model->check_if_reset_code_is_correct($id, $code);

        if (!$results['status']) {

            $_SESSION['server_error'] = "Código incorreto.";
            $this->insert_code(aes_encrypt($id));
            return;
        }

        // the code is correct. Let's define the password
        $this->reset_define_password(aes_encrypt($id));
    }

    // =======================================================
    public function reset_define_password($id = '')
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        // check if id is valid
        if (empty($id)) {
            $this->index();
            return;
        }

        $id = aes_decrypt($id);
        if (!$id) {
            $this->index();
            return;
        }
        $data = [];
        $data['id'] = $id;

        // check for validation error
        if (isset($_SESSION['validation_error'])) {
            $data['validation_error'] = $_SESSION['validation_error'];
            unset($_SESSION['validation_error']);
        }

        // check for server error
        if (isset($_SESSION['server_error'])) {
            $data['server_error'] = $_SESSION['server_error'];
            unset($_SESSION['server_error']);
        }

        // display the form to define de new password
        $this->view('layouts/html_header');
        $this->view('reset_password_define_password_frm', $data);
        $this->view('layouts/html_footer');
    }

    // =======================================================
    public function reset_define_password_submit($id = '')
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        // check if id is valid
        if (empty($id)) {
            $this->index();
            return;
        }

        $id = aes_decrypt($id);
        if (!$id) {
            $this->index();
            return;
        }

        // check if there was a post
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // form validation
        if (empty($_POST['text_new_password'])) {
            $_SESSION['validation_error'] = "Nova password é de preenchimento obrigatório.";
            $this->reset_define_password(aes_encrypt($id));
            return;
        }
        if (empty($_POST['text_repeat_new_password'])) {
            $_SESSION['validation_error'] = "A repetição da nova password é de preenchimento obrigatório.";
            $this->reset_define_password(aes_encrypt($id));
            return;
        }

        // get the input values
        $new_password = $_POST['text_new_password'];
        $repeat_new_password = $_POST['text_repeat_new_password'];

        // check if all passwords have more than 6 and less than 12 characters
        if (strlen($new_password) < 6 || strlen($new_password) > 12) {
            $_SESSION['validation_error'] = "A nova password deve ter entre 6 e 12 caracteres.";
            $this->reset_define_password(aes_encrypt($id));
            return;
        }
        if (strlen($repeat_new_password) < 6 || strlen($repeat_new_password) > 12) {
            $_SESSION['validation_error'] = "A repeição da nova password deve ter entre 6 e 12 caracteres.";
            $this->reset_define_password(aes_encrypt($id));
            return;
        }

        // check if all password have, at least one upper, one lower and one digit

        // use positive look ahead
        if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/", $new_password)) {
            $_SESSION['validation_error'] = "A nova password deve ter, pelo menos, uma maiúscula, uma minúscula e um dígito.";
            $this->reset_define_password(aes_encrypt($id));
            return;
        }
        if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/", $repeat_new_password)) {
            $_SESSION['validation_error'] = "A repetição da nova password deve ter, pelo menos, uma maiúscula, uma minúscula e um dígito.";
            $this->reset_define_password(aes_encrypt($id));
            return;
        }

        // check if both passwords are equal
        if ($new_password != $repeat_new_password) {
            $_SESSION['validation_error'] = "As nova password e a sua repetição devem ser iguais.";
            $this->reset_define_password(aes_encrypt($id));
            return;
        }

        // updates the agent's password in the database
        $model = new Users();
        $model->change_user_password($id, $new_password);

        // logger
        logger("Foi alterada com sucesso a password do user ID: $id após pedido de reset da password.");

        // display success page
        $this->view('layouts/html_header');
        $this->view('reset_password_define_password_success');
        $this->view('layouts/html_footer');
    }

    public function criar_usuario_frm($data = [])
    {
        if (check_session()) {
            $this->index();
            return;
        }

        if (isset($_SESSION['user'])) {
            $data['user'] = $_SESSION['user'];
        }

        $data['flatpickr'] = true;
        $data['sigla_estados'] = getEstadosSelect();

        // check for validation error
        if (isset($_SESSION['validation_errors'])) {
            $data['validation_errors'] = $_SESSION['validation_errors'];
            unset($_SESSION['validation_errors']);
        }

        // check for server error
        if (isset($_SESSION['server_error'])) {
            $data['server_error'] = $_SESSION['server_error'];
            unset($_SESSION['server_error']);
        }

        $this->view('layouts/html_header');
        $this->view('usuario_add_new_frm', $data);
        $this->view('layouts/html_footer');
    }

    public function criar_usuario_submit($select_estado = "Brasil")
    {
        // check if session has a user with admin profile
        if (check_session()) {
            $this->index();
            return;
        }
        // form validation
        $validation_errors = [];
        $data = [];

        if ($select_estado != 'Brasil') {
            $data['text_cidade'] = getCidadesEstadoSelect($select_estado);
            $data['select_estado'] = $select_estado;
            $this->criar_usuario_frm($data);
            return;
        }

        if (!empty($_POST['text_name'])) {
            $data['text_name'] = $_POST['text_name'];
        }

        if (!empty($_POST['text_phone'])) {
            $data['text_phone'] = $_POST['text_phone'];
        }

        if (!empty($_POST['text_birthdate'])) {
            $data['text_birthdate'] = $_POST['text_birthdate'];
        }

        if (!empty($_POST['radio_gender'])) {
            $data['radio_gender'] = $_POST['radio_gender'];
        }

        if (!empty($_POST['email'])) {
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
            $this->criar_usuario_frm($data);
            return;
        }

        // gender
        if (empty($_POST['radio_gender'])) {
            $validation_errors[] = "É obrigatório definir o género.";
        }

        // check if user is a valid email
        if (empty($_POST['email'])) {
            $validation_errors[] = "O email do usuario deve estar preenchido.";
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
            $this->criar_usuario_frm($data);
            return;
        }

        // phone
        if (empty($_POST['text_phone'])) {
            $validation_errors[] = "Telefone é de preenchimento obrigatório.";
        } else {
            if (!preg_match("/^\d{11}$/", $_POST['text_phone'])) {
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
            $this->criar_usuario_frm($data);
            return;
        }

        // check if there is already a user with the same username
        $model = new Users();
        $results = $model->check_if_user_exists_with_same_email($_POST['email']);

        if ($results) {

            // there is an agent with that name (email)
            $_SESSION['server_error'] = "Já existe um usuario com o mesmo email.";
            $this->criar_usuario_frm($data);
            return;
        }

        // add new agent to the database
        $results = $model->add_new_user($_POST);

        if ($results['status'] == 'error') {

            // logger
            logger("Aconteceu um erro na criação de novo registo de agente: " . $_POST['text_name']);
            header('Location: index.php');
        }

        // send email with purl
        $url = explode('?', $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI']);
        $url = $url[0] . '?ct=main&mt=define_password&purl=' . $results['purl'] . '&email=' . $_POST['email'];
        $email = new SendEmail();
        $data = [
            'to' => $_POST['email'],
            'link' => $url
        ];

        $results2 = $email->send_email(APP_NAME . ' Conclusão do registo de agente', 'email_body_new_agent', $data);
        if ($results2['status'] == 'error') {

            // logger
            logger("Não foi possível enviar o email para conclusão do registro: " . $_POST['email'] . ' - erro: ' . $results['message'], 'error');
            die($results2['message']);
        }
        // logger
        logger("Enviado com sucesso email para conclusão do registro: " . $_POST['email']);

        // add the usuario_kit to the database
        $model->add_new_usuarios_kit($_POST, $results['purl']);
        // display the success page
        $data['email'] = $_POST['email'];

        $this->view('layouts/html_header');
        $this->view('user_email_sent', $data);
        $this->view('layouts/html_footer');
    }

    // =======================================================
    public function define_password($purl = '', $email = '')
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        // check if the purl is valid
        if (empty($purl) || strlen($purl) != 20) {
            die('Erro nas credenciais de acesso.');
        }

        // check if there is a new agent with this purl
        $model = new Users();
        $results = $model->check_new_user_purl($purl);

        if (!$results['status']) {
            die('Erro nas credenciais de acesso.');
        }

        // check for validation error
        if (isset($_SESSION['validation_error'])) {
            $data['validation_error'] = $_SESSION['validation_error'];
            unset($_SESSION['validation_error']);
        }
        $data = [];
        $data['purl'] = $purl;
        $data['id'] = $results['id'];
        $data['email'] = $email;

        // display the define password view
        $this->view('layouts/html_header');
        $this->view('new_user_define_password', $data);
        $this->view('layouts/html_footer');
    }

    // =======================================================
    public function define_password_submit()
    {
        // if there is a open session, gets out!
        if (check_session()) {
            $this->index();
            return;
        }

        // check if there was a post
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // form validation - check for hidden fields
        if (empty($_POST['purl']) || empty($_POST['id']) || strlen($_POST['purl']) != 20) {
            $this->index();
            return;
        }

        // get hidden fields
        $id = aes_decrypt($_POST['id']);
        $purl = $_POST['purl'];
        $email = $_POST['email'];

        // check if id is valid
        if (!$id) {
            $this->index();
            return;
        }

        // form validation - check password's structure
        if (empty($_POST['text_password'])) {
            $_SESSION['validation_error'] = "Password é de preenchimento obrigatório.";
            $this->define_password($purl, $email);
            return;
        }
        if (empty($_POST['text_repeat_password'])) {
            $_SESSION['validation_error'] = "Repetir a password é de preenchimento obrigatório.";
            $this->define_password($purl, $email);
            return;
        }

        // get the input values
        $password = $_POST['text_password'];
        $repeat_password = $_POST['text_repeat_password'];

        if (strlen($password) < 6 || strlen($password) > 12) {
            $_SESSION['validation_error'] = "A password deve ter entre 6 e 12 caracteres.";
            $this->define_password($purl, $email);
            return;
        }
        if (strlen($repeat_password < 6 || strlen($repeat_password) > 12)) {
            $_SESSION['validation_error'] = "A repetição da password deve ter entre 6 e 12 caracteres.";
            $this->define_password($purl, $email);
            return;
        }

        // check if all password have, at least one upper, one lower and one digit

        // use positive look ahead
        if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/", $password)) {
            $_SESSION['validation_error'] = "A password deve ter, pelo menos, uma maiúscula, uma minúscula e um dígito.";
            $this->define_password($purl, $email);
            return;
        }
        if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/", $repeat_password)) {
            $_SESSION['validation_error'] = "A repetição da password deve ter, pelo menos, uma maiúscula, uma minúscula e um dígito.";
            $this->define_password($purl, $email);
            return;
        }

        // check if the password and repeat password are equal values
        if ($password != $repeat_password) {
            $_SESSION['validation_error'] = "A password e a sua repetição não são iguais.";
            $this->define_password($purl, $email);
            return;
        }

        // updates the database with the agent's password
        $model = new Users();
        $model->set_user_password($id, $password, $email);
        // logger
        logger("Foi definida com sucesso a password para o agente ID = $id (purl: $purl)");

        // display the view with success page
        $this->view('layouts/html_header');
        $this->view('reset_password_define_password_success');
        $this->view('layouts/html_footer');
    }
}
