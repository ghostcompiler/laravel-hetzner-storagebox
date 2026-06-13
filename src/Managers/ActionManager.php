<?php

namespace GhostCompiler\Hetzner\StorageBox\Managers;

use GhostCompiler\Hetzner\StorageBox\Collections\ActionCollection;
use GhostCompiler\Hetzner\StorageBox\DTOs\Action;
use GhostCompiler\Hetzner\StorageBox\DTOs\PaginationMeta;
use GhostCompiler\Hetzner\StorageBox\Responses\PaginatedResponse;
use GuzzleHttp\Promise\PromiseInterface;

class ActionManager extends AbstractManager
{
    /**
     * Get all storage box actions.
     *
     * @return ActionCollection|PromiseInterface
     */
    public function all()
    {
        $response = $this->getRequest('storage_boxes/actions', $this->buildQueryParams());

        return $this->hydrate($response, function (array $data) {
            $actions = array_map(fn (array $item) => Action::fromArray($item), $data['actions'] ?? []);

            return new ActionCollection($actions);
        });
    }

    /**
     * Alias for all().
     *
     * @return ActionCollection|PromiseInterface
     */
    public function get()
    {
        return $this->all();
    }

    /**
     * Paginate storage box actions.
     *
     * @return PaginatedResponse|PromiseInterface
     */
    public function paginate(int $perPage = 25, int $page = 1)
    {
        $this->perPage($perPage)->page($page);
        $response = $this->getRequest('storage_boxes/actions', $this->buildQueryParams());

        return $this->hydrate($response, function (array $data) {
            $actions = array_map(fn (array $item) => Action::fromArray($item), $data['actions'] ?? []);
            $meta = PaginationMeta::fromArray($data['meta']['pagination'] ?? []);

            return new PaginatedResponse(new ActionCollection($actions), $meta);
        });
    }

    /**
     * Find a storage box action by ID.
     *
     * @return Action|PromiseInterface
     */
    public function find(int $id)
    {
        $response = $this->getRequest("storage_boxes/actions/{$id}");

        return $this->hydrate($response, function (array $data) {
            return Action::fromArray($data['action'] ?? []);
        });
    }
}
