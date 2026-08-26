<?php

namespace HubApi\Core;

class HubApiController extends HubApiHttp{
    protected ?\HubApi\Entities\Token $token;

    public function __construct(array $config = []) {        
        parent::__construct($config);
    }
    
    public function getToken(): \HubApi\Entities\Token{
        return $this->token;
    }

    public function setToken(\HubApi\Entities\Token $token) {
        $this->token = $token;
        return $this;
    }
}
