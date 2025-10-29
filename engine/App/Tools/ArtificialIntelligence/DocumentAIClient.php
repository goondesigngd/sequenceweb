<?php

namespace DocumentAIClient;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Exception;


class DocumentAIClient
{
    private $projectId;
    private $location;
    private $processorId;
    private $accessToken;
    private $httpClient;

    public function __construct(string $projectId, string $location, string $processorId, string $token)
    {
        $this->projectId = $projectId;
        $this->location = $location;
        $this->processorId = $processorId;
        $this->accessToken = $token;
        $this->httpClient = new Client([
            'base_uri' => "https://{$this->location}-documentai.googleapis.com/v1/",
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json'
            ],
        ]);
    }

    public function classifyDocument(string $base64, string $mimetype): array
    {

        try {

            $response = $this->httpClient->post("projects/{$this->projectId}/locations/{$this->location}/processors/{$this->processorId}:process", 
            [
                'json'=>
                    ['rawDocument' => [
                        'content' => $base64,
                        'mimeType' => $mimetype
                    ],
                ],
            ]);
            


            $arr_doc = json_decode($response->getBody(), true);

            return $arr_doc;

        } catch (RequestException $e) {
            throw new Exception("Erro na requisição para o Document AI: " . $e->getMessage());
        } catch (Exception $e) {
            throw new Exception("Erro geral ao processar o documento: " . $e->getMessage());
        }
    }

    public function processDocument(string $base64, string $mimetype): array
    {

        try {

            $response = $this->httpClient->post("projects/{$this->projectId}/locations/{$this->location}/processors/{$this->processorId}:process", 
            [
                'json'=>
                    ['rawDocument' => [
                        'content' => $base64,
                        'mimeType' => $mimetype
                    ],
                ],
            ]);
            


            $arr_doc = json_decode($response->getBody(), true);

            return $arr_doc;
            //dd($arr_doc["document"]["entities"]);

        } catch (RequestException $e) {
            throw new Exception("Erro na requisição para o Document AI: " . $e->getMessage());
        } catch (Exception $e) {
            throw new Exception("Erro geral ao processar o documento: " . $e->getMessage());
        }
    }
}