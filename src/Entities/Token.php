<?php

namespace HubApi\Entities;

class Token {
    public $access_token;
    public $expires_in;
    public $refresh_token;
    public $token_type;
    public $expireAt;
    
    public function __construct($tokenString = null) {
        if($tokenString){
            $tokenJson = json_decode($tokenString);
            
            if(!$tokenJson?->access_token){
                throw new \Exception('JSON Token inválido!');
            }
            
            $this->access_token = $tokenJson?->access_token;
            $this->expires_in = $tokenJson?->expires_in;
            $this->refresh_token = $tokenJson?->refresh_token;
            $this->token_type = $tokenJson?->token_type;
            
            $dateTime = new \DateTime();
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
