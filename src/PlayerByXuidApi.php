<?php

declare(strict_types=1);

namespace armorshard\playerbyxuid;

use armorshard\xuidlib\Xuid;
use armorshard\xuidlib\XuidInterface;
use Logger;
use pocketmine\event\EventPriority;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use ReflectionException;

use function sprintf;

final class PlayerByXuidApi {
    /**
     * @var array<int, Player>
     */
    private array $players = [];

    public function getPlayerByXuid(XuidInterface $xuid): ?Player {
        return $this->players[$xuid->toInt()] ?? null;
    }

    /**
     * @internal Do not use in plugins.
     * @throws ReflectionException
     */
    public function __construct(
        PluginBase $plugin,
        private readonly Logger $logger,
    ) {
        //handleCancelled is false by default
        $plugin
            ->getServer()
            ->getPluginManager()
            ->registerEvent(PlayerLoginEvent::class, $this->onLogin(...), EventPriority::MONITOR, $plugin);
        $plugin
            ->getServer()
            ->getPluginManager()
            ->registerEvent(PlayerQuitEvent::class, $this->onQuit(...), EventPriority::MONITOR, $plugin);
    }

    private function onLogin(PlayerLoginEvent $event): void {
        $p = $event->getPlayer();
        if (!$p->isAuthenticated()) {
            $this->logger->alert(sprintf('Player "%s" is not authenticated. Not saved.', $p->getName()));
            return;
        }
        $xuid = Xuid::fromDecString($p->getXuid());
        $this->players[$xuid->toInt()] = $p;
    }

    private function onQuit(PlayerQuitEvent $event): void {
        unset($this->players[Xuid::fromDecString($event->getPlayer()->getXuid())->toInt()]);
    }
}
