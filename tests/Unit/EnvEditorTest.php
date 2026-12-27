<?php

namespace Tests\Unit;

use Azuriom\Support\EnvEditor;
use Dotenv\Dotenv;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class EnvEditorTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        parent::setUp();

        $this->path = tempnam(sys_get_temp_dir(), 'env');

        file_put_contents($this->path, "APP_KEY=secret\nDB_HOST=127.0.0.1\nDB_PASSWORD=\n");
    }

    protected function tearDown(): void
    {
        unlink($this->path);

        parent::tearDown();
    }

    public function test_values_preserved(): void
    {
        $values = [
            'simple',
            'base64:abc+/123=',
            'with space # and hash',
            'quotes " and \' and \\ backslash\\',
            'pa$$word ${APP_KEY} $1',
            "multiple\nlines\r\nvalue",
            '',
        ];

        foreach ($values as $value) {
            EnvEditor::updateEnv(['DB_PASSWORD' => $value], $this->path);

            $this->assertSame([
                'APP_KEY' => 'secret',
                'DB_HOST' => '127.0.0.1',
                'DB_PASSWORD' => $value,
            ], $this->readEnv());
        }
    }

    public function test_line_breaks_handling(): void
    {
        foreach (["\n", "\r", "\r\n"] as $lineBreak) {
            $password = 'x'.$lineBreak.'DB_URL=mysql://attacker.example/azuriom';

            EnvEditor::updateEnv(['DB_PASSWORD' => $password], $this->path);

            $this->assertArrayNotHasKey('DB_URL', $this->readEnv());
            $this->assertSame($password, $this->readEnv()['DB_PASSWORD']);

            // Nothing should be left behind when the value is updated again.
            EnvEditor::updateEnv(['DB_PASSWORD' => 'new'], $this->path);

            $this->assertArrayNotHasKey('DB_URL', $this->readEnv());
            $this->assertSame('new', $this->readEnv()['DB_PASSWORD']);
        }
    }

    public function test_null_bytes(): void
    {
        $this->expectException(InvalidArgumentException::class);

        EnvEditor::updateEnv(['DB_PASSWORD' => "x\0y"], $this->path);
    }

    public function test_unknown_keys(): void
    {
        $this->expectException(InvalidArgumentException::class);

        EnvEditor::updateEnv(['UNKNOWN' => 'value'], $this->path);
    }

    private function readEnv(): array
    {
        return Dotenv::parse(file_get_contents($this->path));
    }
}
