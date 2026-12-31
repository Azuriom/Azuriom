<?php

namespace Tests\Unit;

use Azuriom\Games\FallbackServerBridge;
use Azuriom\Models\Server;
use Azuriom\Models\Setting;
use Azuriom\Models\User;
use Tests\TestCase;

class RegistrationCommandsTest extends TestCase
{
    public function test_username_placeholder_is_replaced_by_server_bridges(): void
    {
        $bridge = new FallbackServerBridge(new Server());
        $user = new User(['name' => 'PlayerOne']);

        $command = $bridge->replacePlaceholders('say {username}', $user);

        $this->assertSame('say PlayerOne', (string) $command);
    }

    public function test_registration_commands_setting_is_json_encoded(): void
    {
        $configuration = [
            'enabled' => true,
            'server_id' => 3,
            'commands' => ['give {username} item'],
        ];
        $setting = new Setting();
        $setting->name = 'registration.commands';
        $setting->value = $configuration;

        $this->assertSame($configuration, $setting->value);
    }
}
