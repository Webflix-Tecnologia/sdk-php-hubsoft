<?php

namespace HubApi;

use HubApi\Core\HubApiController;
use HubApi\Exceptions\HubApiException;
use Exception;
use GuzzleHttp\Exception\RequestException;

class Cliente extends HubApiController{
    
    public function consultar(array $query = []){        
        try{
            $response = $this->http->get('api/v1/integracao/cliente', [
                "headers" => [
                    'Authorization' => $this->getToken()->getAuthorization(),
                ],
                "query" => $query,
            ]);

            $body = (string)$response->getBody();
                        
            return json_decode($body);
            
        } catch (RequestException $ex) {
            
            throw HubApiException::fromGuzzleException($ex);
                        
        } catch (Exception $ex) {
            throw new HubApiException($ex);
        }
    }
        
}
