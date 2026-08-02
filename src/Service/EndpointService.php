<?php

namespace Drupal\esn_activities_api\Service;

use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\esn_activities_api\Objects\ActivityDTO;
use Exception;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\Serializer\SerializerInterface;

class EndpointService
{
    protected ClientInterface $httpClient;
    protected SerializerInterface $serializer;
    protected LoggerChannelInterface $logger;
    protected ?string $apiKey = null;

    public function __construct(
        ClientInterface               $httpClient,
        SerializerInterface           $serializer,
        LoggerChannelFactoryInterface $loggerFactory,
    )
    {
        $this->httpClient = $httpClient;
        $this->serializer = $serializer;
        $this->logger = $loggerFactory->get('esn_activities_api');
    }

    public function setAPIKey(string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }

    /**
     * @return ActivityDTO[]
     * @throws Exception
     */
    public function fetchActivities(int $page = 0, string $countryCode = ''): ?array
    {
        if (empty($this->apiKey)) {
            throw new Exception('The API Key has not been set. Use the setAPIKey() function.');
        }

        $queryParameters = [
            'limit' => 50,
            'sort' => 'DESC',
            'page' => $page,
        ];

        if (!empty($countryCode)) {
            $queryParameters['country'] = $countryCode;
        }

        try {
            $response = $this->httpClient->request('GET', 'https://api.erasmusgeneration.org/api/v1/activities',
                [
                    'headers' => [
                        'Accept' => 'application/json',
                        'X-Api-Key' => $this->apiKey,
                    ],
                    'query' => $queryParameters
                ]
            );
        } catch (GuzzleException $e) {
            $this->logger->error('Failed to fetch activities from API (Page @page). Error: @message', [
                '@page' => $page,
                '@message' => $e->getMessage(),
            ]);
            return null;
        }

        $jsonString = $response->getBody()->getContents();
        $decodedData = json_decode($jsonString, true);
        $activitiesArray = $decodedData['data'] ?? [];
        try {
            return $this->serializer->denormalize(
                $activitiesArray,
                ActivityDTO::class . '[]',
                'json'
            );
        } catch (Exception $e) {
            $this->logger->error('Failed to parse or denormalize API response on page @page. Error: @message', [
                '@page' => $page,
                '@message' => $e->getMessage(),
            ]);
            return null;
        }
    }
}