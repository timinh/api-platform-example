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
                'name' => new QueryParameter(description: 'Filter Location by name'),
                'type' => new QueryParameter(description: 'Filter Location by type'),
                'dimension' => new QueryParameter(description: 'Filter Location by dimension'),
            ],
        ),
    ]
)]
// DTO for Locations from rickandmortyapi.com
class Location
{
    public int $id;
    public string $name;
    public string $type;
    public string $dimension;
    public array $residents;
    public string $url;
    public string $created;
}