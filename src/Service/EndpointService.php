<?php

namespace Drupal\esn_activities_api\Service;

use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\esn_activities_api\Objects\ActivityDTO;
use Exception;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\PropertyInfo\Extractor\PhpDocExtractor;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyInfoExtractor;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\NameConverter\CamelCaseToSnakeCaseNameConverter;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

class EndpointService
{
    protected ClientInterface $httpClient;
    protected LoggerChannelInterface $logger;
    protected ?string $apiKey = null;

    public function __construct(
        ClientInterface               $httpClient,
        LoggerChannelFactoryInterface $loggerFactory,
    )
    {
        $this->httpClient = $httpClient;
        $this->logger = $loggerFactory->get('esn_activities_api');
    }

    public function setAPIKey(string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Fetches a paginated list of activities from the ESN API.
     *
     * Sends an HTTP GET request to the API, decodes the JSON response, and uses the custom serializer to convert the
     * data array into strictly typed ActivityDTO objects.
     *
     * @param int $page The pagination page number (starts at 0).
     * @param string $countryCode An optional country code (e.g. 'CY') to filter the activities.
     * @param bool $isFullSync Indicates whether this request is
     *
     * @return ActivityDTO[]|null An array of instantiated ActivityDTO objects, `null` if an error occured.
     *
     * @throws Exception
     */
    public function fetchActivities(int $page = 0, string $countryCode = '', bool $isFullSync = false): ?array
    {
        if (empty($this->apiKey)) {
            throw new Exception('The API Key has not been set. Use the setAPIKey() function.');
        }

        $queryParameters = [
            'limit' => 50,
            'sort' => $isFullSync ? 'ASC' : 'DESC',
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
            return $this->getCustomSerializer()->denormalize(
                $activitiesArray,
                ActivityDTO::class . '[]'
            );
        } catch (Exception $e) {
            $this->logger->error('Failed to parse or denormalize API response on page @page. Error: @message', [
                '@page' => $page,
                '@message' => $e->getMessage(),
            ]);
            return null;
        }
    }

    private function getCustomSerializer(): Serializer
    {
        $reflectionExtractor = new ReflectionExtractor();
        $phpDocExtractor = new PhpDocExtractor();

        $typeExtractor = new PropertyInfoExtractor(
            [$reflectionExtractor],
            [$phpDocExtractor, $reflectionExtractor],
            [$phpDocExtractor],
            [$reflectionExtractor],
            [$reflectionExtractor]
        );

        $normalizers = [
            new ArrayDenormalizer(),
            new ObjectNormalizer(null, new CamelCaseToSnakeCaseNameConverter(), null, $typeExtractor),
        ];
        return new Serializer($normalizers, [new JsonEncoder()]);
    }
}