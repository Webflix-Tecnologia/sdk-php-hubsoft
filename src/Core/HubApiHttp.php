<?php

namespace HubApi\Core;

use GuzzleHttp\Client;

class HubApiHttp {
    protected Client $http;
    protected $config;
           
    public function __construct(array $config = []) {    
        if(!isset($config['baseUrl'])){
            throw new \Exception('Informe a URL base da API');
        }
        
        $defaultConfig = array(
            'base_uri' => $config['baseUrl'],
            'timeout' => 30,
            'headers' => array(
                'content-type' => 'application/json'
            )
        );
        
        $this->config = array_merge($defaultConfig, $config);
                
        $this->http = new Client($this->config);
    }
}
