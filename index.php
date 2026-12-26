<?php

Kirby::plugin('shallowred/html-sitemap', [

  'blueprints' => [
    'blocks/html-sitemap' => __DIR__ . '/blueprints/html-sitemap.yml',
  ],

  'snippets' => [
    'blocks/html-sitemap' => __DIR__ . '/snippets/blocks/html-sitemap.php',
  ],

  'pagesMethods' => [
    'inSitemap' => function () {
      $ignore = option('shallowred.html-sitemap.ignore', []);
      $listed = $this->listed();
      if (empty($ignore)) {
        return $listed;
      }
      // A control character, so that the ignore expressions can contain any printable delimiter
      $delimiter = "\x01";
      $expression = $delimiter . A::join(A::map($ignore, function ($item) {
        return '(' . $item . ')';
      }), '|') . $delimiter;
      return $listed->filterBy('url', '!*', $expression);
    },
  ],
]);
