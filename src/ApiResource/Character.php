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
                'name' => new QueryParameter(description: 'Filter Characters by name'),
                'status' => new QueryParameter(description: 'Filter Characters by status'),
                'species' => new QueryParameter(description: 'Filter Characters by species'),
                'gender' => new QueryParameter(description: 'Filter Characters by gender'),
            ],
        ),
    ]
)]
// DTO for Characters from rickandmortyapi.com
class Character
{
    public int $id;
    public string $name;
    public string $status;
    public string $species;
    public string $type;
    public string $gender;
    public array $origin;
    public array $location;
    public string $image;
    public array $episode;
    public string $url;
    public string $created;

    public function getNameAndOrigin(): string
    {
        return $this->name . ' from ' . $this->origin['name'];
    }
}