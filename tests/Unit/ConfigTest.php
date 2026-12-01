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

    public function testComparisonsAreReadFromPostContent(): void
    {
        $post = $this->postWithContent(<<<'HTML'
            <p>Introdução com acentuação.</p>
            <div class="lc-comparison">
            <details name="lc-comparison">
            <summary>
            <span class="lc-comparison__area">Reuniões</span>
            <span class="lc-comparison__swap">
            <span class="lc-comparison__from">Microsoft Teams / Zoom</span>
            <strong class="lc-comparison__to">Nextcloud Talk / Jitsi</strong>
            </span>
            </summary>
            <p>Videoconferências em servidor próprio.</p>
            </details>
            </div>
            HTML);

        self::assertSame([
            [
                'proprietary' => 'Microsoft Teams / Zoom',
                'free' => 'Nextcloud Talk / Jitsi',
                'description' => 'Videoconferências em servidor próprio.',
            ],
        ], $this->config()['collections']['posts']['comparisons']($post));
    }

    public function testPostWithoutComparisonReturnsEmptyList(): void
    {
        $post = $this->postWithContent('<p>Somente texto.</p>');

        self::assertSame([], $this->config()['collections']['posts']['comparisons']($post));
    }

    private function config(): array
    {
        return require __DIR__.'/../../config.php';
    }

    private function postWithContent(string $content): object
    {
        return new class($content) {
            public function __construct(private string $content)
            {
            }

            public function getContent(): string
            {
                return $this->content;
            }
        };
    }
}
