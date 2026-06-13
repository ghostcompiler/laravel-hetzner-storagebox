<?php

namespace GhostCompiler\Hetzner\StorageBox\Managers;

use GhostCompiler\Hetzner\StorageBox\Collections\LocationCollection;
use GhostCompiler\Hetzner\StorageBox\DTOs\Location;
use GuzzleHttp\Promise\PromiseInterface;

class LocationManager extends AbstractManager
{
    /**
     * Get all locations.
     *
     * @return LocationCollection|PromiseInterface
     */
    public function all()
    {
        $response = $this->getRequest('locations', $this->buildQueryParams());

        return $this->hydrate($response, function (array $data) {
            $locs = array_map(fn (array $item) => Location::fromArray($item), $data['locations'] ?? []);

            return new LocationCollection($locs);
        });
    }

    /**
     * Alias for all().
     *
     * @return LocationCollection|PromiseInterface
     */
    public function get()
    {
        return $this->all();
    }

    /**
     * Find a location by ID.
     *
     * @return Location|PromiseInterface
     */
    public function find(int $id)
    {
        $response = $this->getRequest("locations/{$id}");

        return $this->hydrate($response, function (array $data) {
            return Location::fromArray($data['location'] ?? []);
        });
    }
}
