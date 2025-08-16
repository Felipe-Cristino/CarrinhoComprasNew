<?php

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Controllers\BaseController;
use Controllers\User;
use Models\Users2;

// =======================================================
function check_session()
{
    // check if there is an active session
    return isset($_SESSION['user']);
}

// =======================================================
function logger($message = '', $level = 'info')
{
    // create log channel
    $log = new Logger('app_logs');
    $log->pushHandler(new StreamHandler(LOGS_PATH));

    // add log message
    switch ($level) {
        case 'info':
            $log->info($message);
            break;
        case 'notice':
            $log->notice($message);
            break;
        case 'warning':
            $log->warning($message);
            break;
        case 'error':
            $log->error($message);
            break;
        case 'critical':
            $log->critical($message);
            break;
        case 'alert':
            $log->alert($message);
            break;
        case 'emergency':
            $log->emergency($message);
            break;

        default:
            $log->info($message);
            break;
    }
}

// =======================================================
function aes_encrypt($value)
{
    // encrypt $value
    return bin2hex(openssl_encrypt($value, 'aes-256-cbc', OPENSSL_KEY, OPENSSL_RAW_DATA, OPENSSL_IV));
}

// =======================================================
function aes_decrypt($value)
{
    // decrypt $value
    if (strlen($value) % 2 != 0) {
        return false;
    }

    return openssl_decrypt(hex2bin($value), 'aes-256-cbc', OPENSSL_KEY, OPENSSL_RAW_DATA, OPENSSL_IV);
}

// =======================================================
function get_active_user_name()
{
    return $_SESSION['user']->name;

}

// =======================================================
function printData($data, $die = true)
{
    echo '<pre>';
    if (is_object($data) || is_array($data)) {
        print_r($data);
    } else {
        echo $data;
    }

    if ($die) {
        die('<br>FIM</br>');
    }
}

function getFullEstados($cat) {

    $model = new Users2();
    $results = $model->getTodosEstados($cat);

    return $results;
}

function getPropriedadesEstados($es, $cat) {

    $model = new Users2();
    $results = $model->getPropriedadesDosEstados($es, $cat);

    return $results;
}

function getCidadesFromEstado($es, $cat) {

    //LEMBRAR DE TIRAR O NUMERO 2 DO NOME DA FUNÇÃO
    $model = new Users2();
    $results = $model->getCidadesDosEstados($es, $cat);

    return $results;
}

//===================BUSCA====================

function getFullEstados2($busca) {

    $model = new Users2();
    $results = $model->getTodosEstados2($busca);

    return $results;
}

function getPropriedadesEstados2($es, $busca) {

    $model = new Users2();
    $results = $model->getPropriedadesDosEstados2($es, $busca);

    return $results;
}

function getCidadesFromEstado2($es, $busca) {

    //LEMBRAR DE TIRAR O NUMERO 2 DO NOME DA FUNÇÃO
    $model = new Users2();
    $results = $model->getCidadesDosEstados2($es, $busca);

    return $results;
}

function getCidadesEstadoSelect($es) {

    $model = new Users2();
    $results = $model->getCidadesDosEstadosSelect($es);

    return $results;
}

function getEstadosSelect() {

    $model = new Users2();
    $results = $model->getEstadosFromSelect();

    return $results;
}

function getNomeCategorias() {

    $model = new Users2();
    $results = $model->getTodosNomesCategoria();

    return $results;
}

function getNomeCategoria($cat){

    $model = new Users2();
    $results = $model->getUmNomeCategoria($cat);

    return $results;
}