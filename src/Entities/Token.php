<?php

namespace HubApi\Entities;

class Token {
    public $access_token;
    public $expires_in;
    public $refresh_token;
    public $token_type;
    public $createdAt;
    public $expireAt;
    
    public function __construct($tokenString = null, $createdAt = null) {
        if($tokenString){
            $tokenJson = json_decode($tokenString);
            
            if(!$tokenJson?->access_token){
                throw new \Exception('JSON Token inválido!');
            }
            
            if(!$createdAt){
                throw new \Exception('Informe a data de criação');
            }
            
            $this->createdAt = $createdAt;
            
            $this->access_token = $tokenJson?->access_token;
            $this->expires_in = $tokenJson?->expires_in;
            $this->refresh_token = $tokenJson?->refresh_token;
            $this->token_type = $tokenJson?->token_type;
            
            $dateTime = new \DateTime($this->createdAt);
            $dateTime->modify("+{$this->expires_in} seconds");
            
            $this->expireAt = $dateTime->format('Y-m-d H:i:s');
        }
    }
    
    public function isValid(){
        $currentTime = strtotime(date('Y-m-d H:i:s'));
        $expireAt = strtotime($this->expireAt);
        
        return $expireAt >= $currentTime;
    }
    
    public function getAuthorization(){
        return $this->token_type.' '.$this->access_token;
    }
}
