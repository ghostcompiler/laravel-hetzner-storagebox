<?php

use GhostCompiler\Hetzner\StorageBox\Http\Client\HetznerClient;
use GhostCompiler\Hetzner\StorageBox\Managers\HetznerStorageBoxManager;

if (! function_exists('HetznerStorageBox')) {
    /**
     * Get the Hetzner Storage Box manager instance, optionally authenticated with a custom token.
     *
     * @return HetznerStorageBoxManager
     */
    function HetznerStorageBox(?string $token = null)
    {
        /** @var HetznerStorageBoxManager $manager */
        $manager = app('hetzner-storagebox');

        if ($token !== null) {
            $config = config('hetzner-storagebox') ?: [];
            $client = new HetznerClient($token, $config);

            return new HetznerStorageBoxManager($client);
        }

        return $manager;
    }
}
