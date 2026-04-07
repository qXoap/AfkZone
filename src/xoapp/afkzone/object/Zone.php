<?php

namespace xoapp\afkzone\zone;

use pocketmine\world\Position;

class Zone
{
    public function __construct(
        private readonly string $name,
        private ?Position $firstPosition = null,
        private ?Position $secondPosition = null,
        private array $rewards = []
    )
    {
    }
}