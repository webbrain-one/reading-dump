<?php

require __DIR__ . '/../vendor/autoload.php';

use Respect\Validation\Validator as v;

$opts = getopt('l:s:o:', ['limit:', 'since:', 'sort:']);
$limit = isset($opts['limit']) ? $opts['limit'] : (isset($opts['l']) ? $opts['l'] : 10);
$since = isset($opts['since']) ? $opts['since'] : (isset($opts['s']) ? $opts['s'] : 0);
$sort = isset($opts['sort']) ? $opts['sort'] : (isset($opts['o']) ? $opts['o'] : 'oldest');

v::intVal()->min(1)->max(100)->setName('limit')->assert($limit);
v::optional(v::date('U'))->setName('since')->assert($since);
v::alnum()->in(['newest', 'oldest', 'title', 'site'])->setName('sort')->assert($sort);

$searchOptions = [
    'state' => 'unread',
    'sort' => $sort,
    'detailType' => 'complete',
    'favorite' => 0,
    'count' => $limit,
    'contentType' => 'article',
    'since' => $since
];
$items = $pocketApi->retrieve($searchOptions);

if (isset($items['error']) && count($items['error'])) {
    var_dump($items['error']);
    echo "Unknown error retrieving articles from Pocket." . PHP_EOL;
    exit(2);
}

foreach ($items['list'] as $item) {
    $alreadyTagged = isset($item['tags']) && isset($item['tags']['reading-dump']);
    if ($alreadyTagged) {
        continue;
    }
    $line = [
        $item['item_id'],
        $item['time_added'],
        $item['word_count'],
        'https://getpocket.com/a/read/' . $item['item_id'],
        PHP_EOL
    ];
    echo implode(' ', $line);
}
