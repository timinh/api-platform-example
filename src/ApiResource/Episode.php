<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\State\RickAndMorty\RickAndMortyRestProvider;


#[ApiResource(
    operations: [
        new Get(provider: RickAndMortyRestProvider::class),
        new GetCollection(
            provider: RickAndMortyRestProvider::class,
            parameters: [
                'name' => new QueryParameter(description: 'Filter Episodes by name'),
                'episode' => new QueryParameter(description: 'Filter Episodes by episode'),
            ],
        ),
    ]
)]
// DTO for Episodes from rickandmortyapi.com
class Episode
{
    public int $id;
    public string $name;
    public string $air_date;
    public string $episode;
    public array $characters;
    public string $url;
    public string $created;
}