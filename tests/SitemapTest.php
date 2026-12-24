<?php

use Kirby\Cms\App;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SitemapTest extends TestCase
{
  protected function tearDown(): void
  {
    App::destroy();
  }

  public static function ignoreProvider(): array
  {
    return [
      'no ignored page' => [[], ['Services', 'Printing', 'Archive', 'Error']],
      'ignored pages' => [['error', 'archive\/?'], ['Services', 'Printing']],
      'unescaped slash' => [['services/printing'], ['Services', 'Archive', 'Error']],
      'escaped slash' => [['services\/printing'], ['Services', 'Archive', 'Error']],
    ];
  }

  #[DataProvider('ignoreProvider')]
  public function testOnlyListedPagesAreRendered(array $ignore, array $expected): void
  {
    App::$enableWhoops = false;
    // App::destroy() also clears the registered plugins
    require __DIR__ . '/../index.php';
    $app = new App([
      'roots' => ['index' => '/dev/null'],
      'options' => ['shallowred.html-sitemap.ignore' => $ignore],
      'site' => [
        'children' => [
          [
            'slug' => 'services',
            'num' => 1,
            'content' => ['title' => 'Services'],
            'children' => [
              ['slug' => 'printing', 'num' => 1, 'content' => ['title' => 'Printing']],
              ['slug' => 'quote', 'content' => ['title' => 'Unlisted child']],
            ],
          ],
          ['slug' => 'archive', 'num' => 2, 'content' => ['title' => 'Archive']],
          ['slug' => 'error', 'num' => 3, 'content' => ['title' => 'Error']],
          ['slug' => 'thanks', 'content' => ['title' => 'Unlisted page']],
        ],
      ],
    ]);

    $html = $app->snippet('blocks/html-sitemap', ['site' => $app->site()], true);
    preg_match_all('/<a [^>]*>([^<]*)<\/a>/', $html, $matches);

    $this->assertSame($expected, $matches[1]);
  }
}
