<?php

namespace GhostCompiler\Hetzner\StorageBox\DTOs;

class StorageBoxSubaccount
{
    public int $id;

    public string $name;

    public string $username;

    public ?string $description = null;

    public ?string $server = null;

    public string $homeDirectory;

    public array $accessSettings = [];

    public array $labels = [];

    public string $created;

    /**
     * Create a new DTO instance from array data.
     */
    public static function fromArray(array $data): self
    {
        $sub = new self;
        $sub->id = (int) ($data['id'] ?? 0);
        $sub->name = (string) ($data['name'] ?? '');
        $sub->username = (string) ($data['username'] ?? '');
        $sub->description = isset($data['description']) ? (string) $data['description'] : null;
        $sub->server = isset($data['server']) ? (string) $data['server'] : null;
        $sub->homeDirectory = (string) ($data['home_directory'] ?? '');
        $sub->accessSettings = (array) ($data['access_settings'] ?? []);
        $sub->labels = (array) ($data['labels'] ?? []);
        $sub->created = (string) ($data['created'] ?? '');

        return $sub;
    }
}
