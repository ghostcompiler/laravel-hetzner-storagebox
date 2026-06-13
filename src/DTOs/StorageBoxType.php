<?php

namespace GhostCompiler\Hetzner\StorageBox\DTOs;

class StorageBoxType
{
    public int $id;

    public string $name;

    public string $description;

    public int $subaccountLimit;

    public int $snapshotLimit;

    public array $prices = [];

    /**
     * Create a new DTO instance from array data.
     */
    public static function fromArray(array $data): self
    {
        $type = new self;
        $type->id = (int) ($data['id'] ?? 0);
        $type->name = (string) ($data['name'] ?? '');
        $type->description = (string) ($data['description'] ?? '');
        $type->subaccountLimit = (int) ($data['subaccount_limit'] ?? 0);
        $type->snapshotLimit = (int) ($data['snapshot_limit'] ?? 0);
        $type->prices = (array) ($data['prices'] ?? []);

        return $type;
    }
}
