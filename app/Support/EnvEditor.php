<?php

namespace Azuriom\Support;

use Illuminate\Support\Facades\App;
use InvalidArgumentException;
use RuntimeException;

class EnvEditor
{
    /**
     * Edit values in the environment file
     * Based on https://github.com/imliam/laravel-env-set-command, under MIT license.
     */
    public static function updateEnv(array $values, ?string $path = null): void
    {
        $envPath = $path ?? App::environmentFilePath();
        $content = file_get_contents($envPath);

        if ($content === false) {
            throw new RuntimeException('Unable to read .env file: '.$envPath);
        }

        foreach ($values as $key => $value) {
            $line = $key.'='.self::formatValue($key, (string) $value);

            // Only match whole lines, and use a callback so that '$' and '\'
            // in the value are not interpreted as replacement references.
            $content = preg_replace_callback(
                '/^'.preg_quote($key, '/').'=[^\r\n]*/m',
                fn () => $line,
                $content,
                -1,
                $count
            );

            if ($content === null) {
                throw new RuntimeException("Unable to update the key '{$key}' in .env file: ".preg_last_error_msg());
            }

            if ($count === 0) {
                throw new InvalidArgumentException("No value match the key '{$key}'");
            }
        }

        if (file_put_contents($envPath, $content) === false) {
            throw new RuntimeException('Unable to write .env file: '.$envPath);
        }
    }

    /**
     * Format a value so that it always stays on a single line,
     * and is read back by dotenv exactly as it was given.
     */
    protected static function formatValue(string $key, string $value): string
    {
        // The value is not included in the message as it may be a secret.
        if (str_contains($value, "\0")) {
            throw new InvalidArgumentException("The value for the .env key '{$key}' contains a null byte (\\0), which is not allowed in environment variables");
        }

        // Simple values can safely be written without quotes.
        if (preg_match('/\A[A-Za-z0-9_.:\/+=@,-]*\z/', $value)) {
            return $value;
        }

        return '"'.strtr($value, [
            '\\' => '\\\\',
            '"' => '\\"',
            '$' => '\\$',
            "\r" => '\\r',
            "\n" => '\\n',
        ]).'"';
    }
}
