<?php

namespace xoapp\afkzone\object;

class Session
{
    public function __construct(
        private readonly string $xuid,
        private readonly string $name,
        private ?object $zone = null,
        private ?object $process = null
    )
    {
    }

    /**
     * @return string
     */
    public function getXuid(): string
    {
        return $this->xuid;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return object|null
     */
    public function getZone(): ?object
    {
        return $this->zone;
    }

    /**
     * @return object|null
     */
    public function getProcess(): ?object
    {
        return $this->process;
    }

    public function setZone(?object $zone): void
    {
        $this->zone = $zone;
    }

    public function setProcess(?object $process): void
    {
        $this->process = $process;
    }
}