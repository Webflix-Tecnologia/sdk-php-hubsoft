<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../vendor/autoload.php";

$config = [
    'baseUrl' => 'https://api.rostelecom.hubsoft.com.br/',
];

$hubApiAutenticacao = new \HubApi\Autenticacao($config);

$hubApiCliente = new \HubApi\Cliente($config);

try{
    
    $hubApiToken = $hubApiAutenticacao->oAuth([
        'client_id' => '',
        'client_secret' => '',
        'username' => '',
        'password' => '',
        'grant_type' => 'password',
    ]);
    
    $hubApiCliente->setToken($hubApiToken);

    $hubApiClienteConsultarResponse = $hubApiCliente->consultar([
        'busca' => 'cpf_cnpj',
        'termo_busca' => 'XXX.XXX.XXX-XX',
    ]);
    
    HubApi\Helper\HubApiHelper::dump($hubApiClienteConsultarResponse);
    
} catch (Telcom\Exceptions\TelcomException $ex) {

    HubApi\Helper\HubApiHelper::dump($ex);
    
}

