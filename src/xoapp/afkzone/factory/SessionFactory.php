<?php

namespace xoapp\afkzone\session;

use pocketmine\player\Player;
use xoapp\afkzone\object\Session;

class SessionFactory
{
    private static array $sessions = [];

    public static function register(Player $player): void
    {
        self::$sessions[$player->getName()] = new Session($player->getXuid(), $player->getName());
    }

    public static function get(string $name): ?Session
    {
        return self::$sessions[$name] ?? null;
    }

    public static function delete(string $name): void
    {
        if (isset(self::$sessions[$name])) {
            unset(self::$sessions[$name]);
        }
    }

    public static function getAll(): array
    {
        return self::$sessions;
    }
}