<?php

namespace Azuriom\Listeners;

use Azuriom\Models\Server;
use Azuriom\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Throwable;

class SendRegistrationServerCommands
{
    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        $configuration = $this->loadConfiguration();

        if (! $this->commandsEnabled($configuration)) {
            return;
        }

        $configuration = $this->validateConfiguration($configuration);

        if ($configuration === null) {
            return;
        }

        /** @var \Azuriom\Models\User $user */
        $user = $event->user;

        $this->executeSafely($configuration, $user);
    }

    /**
     * Load the registration command configuration.
     */
    private function loadConfiguration(): array
    {
        $configuration = setting('registration.commands', []);

        return is_array($configuration) ? $configuration : [];
    }

    /**
     * Determine whether registration command execution is enabled.
     */
    private function commandsEnabled(array $configuration): bool
    {
        return filter_var($configuration['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Validate the configured server and commands.
     *
     * @return array{server_id: int, commands: string[]}|null
     */
    private function validateConfiguration(array $configuration): ?array
    {
        $serverId = filter_var($configuration['server_id'] ?? null, FILTER_VALIDATE_INT);
        $commands = $configuration['commands'] ?? null;

        if ($serverId === false || $serverId < 1 || ! is_array($commands) || $commands === []) {
            report(new RuntimeException('Invalid automatic registration command settings.'));

            return null;
        }

        foreach ($commands as $command) {
            if (! is_string($command) || trim($command) === '' || preg_match('/[\x00-\x1F\x7F]/', $command)) {
                report(new RuntimeException('Invalid automatic registration command settings.'));

                return null;
            }
        }

        return [
            'server_id' => $serverId,
            'commands' => $commands,
        ];
    }

    /**
     * Execute registration commands without interrupting registration on failure.
     *
     * @param  array{server_id: int, commands: string[]}  $configuration
     */
    private function executeSafely(array $configuration, User $user): void
    {
        try {
            if (! $this->claimExecution($user)) {
                return;
            }

            $this->executeCommands($configuration, $user);
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function claimExecution(User $user): bool
    {
        return Cache::add('registration-server-commands.'.$user->getKey(), true, now()->addYear());
    }

    /**
     * @param  array{server_id: int, commands: string[]}  $configuration
     */
    private function executeCommands(array $configuration, User $user): void
    {
        $commands = $configuration['commands'];

        if ($this->commandsUseUsername($commands) && preg_match('/^[\p{L}\p{N}_.*-]+$/uD', $user->name) !== 1) {
            throw new RuntimeException('Cannot execute registration commands with an unsafe username.');
        }

        if ($this->commandsUseGameId($commands) && preg_match('/^[\p{L}\p{N}_.:-]+$/uD', $user->game_id ?? '') !== 1) {
            throw new RuntimeException('Cannot execute registration commands with an unsafe game ID.');
        }

        $bridge = Server::find($configuration['server_id'])?->bridge();

        if ($bridge === null || ! $bridge->canExecuteCommand()) {
            throw new RuntimeException('The configured registration command server cannot execute commands.');
        }

        $bridge->sendCommands($commands, $user);
    }

    /**
     * Determine if any configured command will interpolate the user's username.
     *
     * @param  string[]  $commands
     */
    private function commandsUseUsername(array $commands): bool
    {
        foreach ($commands as $command) {
            if (str_contains($command, '{username}') || str_contains($command, '{player}') || str_contains($command, '{name}')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine if any configured command will interpolate the user's game ID.
     *
     * @param  string[]  $commands
     */
    private function commandsUseGameId(array $commands): bool
    {
        foreach ($commands as $command) {
            foreach (['{uuid}', '{xuid}', '{game_id}', '{steam_id}', '{steam_hex}', '{steam_id_32}'] as $placeholder) {
                if (str_contains($command, $placeholder)) {
                    return true;
                }
            }
        }

        return false;
    }
}
