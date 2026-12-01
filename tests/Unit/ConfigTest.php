<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    #[DataProvider('canonicalUrlProvider')]
    public function testCanonicalUrlIsAbsoluteAndEndsWithSlash(string $path, string $expected): void
    {
        $page = new class($path) {
            public string $site_url = 'https://librecode.coop';

            public function __construct(private string $path)
            {
            }

            public function getPath(): string
            {
                return $this->path;
            }
        };

        self::assertSame($expected, $this->config()['canonicalUrl']($page));
    }

    public static function canonicalUrlProvider(): iterable
    {
        yield 'home page' => ['', 'https://librecode.coop/'];
        yield 'inner page' => ['/contato', 'https://librecode.coop/contato/'];
        yield 'post' => ['/posts/meu-artigo', 'https://librecode.coop/posts/meu-artigo/'];
        yield 'folder index without leading slash' => ['jobs/exercicios', 'https://librecode.coop/jobs/exercicios/'];
    }

    private function config(): array
    {
        return require __DIR__.'/../../config.php';
    }
}
