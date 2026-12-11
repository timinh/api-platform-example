<?php

namespace App\State\RickAndMorty;

use ApiPlatform\Metadata\CollectionOperationInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class RickAndMortyRestProvider implements ProviderInterface
{
    public function __construct(
        private HttpClientInterface $client,
        private SerializerInterface $serializer,
        #[Autowire('%env(API_ENDPOINT)%')]
        private string $endpoint
    )
    {        
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $shortname =\strtolower($operation->getShortName());
        $classname = $operation->getClass();
        $base_url = $this->endpoint . '/' . $shortname;
        
        if($operation instanceof CollectionOperationInterface) {

            $params = $context['filters'] ? '?' . \http_build_query($context['filters']): '';
            $response = $this->client->request('GET', $base_url . $params)->toArray();
            return new RickAndMortyPaginator(
                $this->serializer->deserialize(\json_encode($response['results']), $classname. '[]', 'json'),
                20,
                $context['filtesr']['page'] ?? 1,
                $response['info']['count']
            );
        }
        $response = $this->client->request('GET', $base_url . '/' . $uriVariables['id'])->toArray();
        return $this->serializer->deserialize(\json_encode($response), $classname, 'json');
    }
}