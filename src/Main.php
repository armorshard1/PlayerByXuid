<?php

declare(strict_types=1);

namespace armorshard\playerbyxuid;

use Override;
use pocketmine\plugin\DisablePluginException;
use pocketmine\plugin\PluginBase;
use pocketmine\ServerProperties;
use ReflectionException;

use function sprintf;

final class Main extends PluginBase {
    private PlayerByXuidApi $api;

    /**
     * @throws ReflectionException
     * @throws DisablePluginException
     */
    #[Override]
    protected function onEnable(): void {
        if (!$this->getServer()->requiresAuthentication()) {
            $this->getLogger()->emergency(sprintf('Server property "%s" is disabled', ServerProperties::XBOX_AUTH));
            $this->getLogger()->emergency(sprintf('%s assumes all players are authenticated', $this->getName()));
            throw new DisablePluginException();
        }
        $this->api = new PlayerByXuidApi($this, $this->getLogger());
    }

    public function getApi(): PlayerByXuidApi {
        return $this->api;
    }
}
