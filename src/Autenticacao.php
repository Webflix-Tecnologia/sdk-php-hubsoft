<?php

namespace HubApi;

use HubApi\Core\HubApiController;
use HubApi\Exceptions\HubApiException;
use Exception;
use GuzzleHttp\Exception\RequestException;

class Autenticacao extends HubApiController{
    
    public function oAuth(array $data): Entities\Token{        
        try{
            $response = $this->http->post('oauth/token', [
                "json" => $data,
            ]);

            $body = (string)$response->getBody();
                        
            return new Entities\Token($body, date('Y-m-d H:i:s'));
            
        } catch (RequestException $ex) {
            
            throw HubApiException::fromGuzzleException($ex);
                        
        } catch (Exception $ex) {
            throw new HubApiException($ex);
        }
    }
        
}
