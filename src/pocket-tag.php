<?php

require __DIR__ . '/../vendor/autoload.php';

use Respect\Validation\Validator as v;

$opts = getopt('t:', ['tag:']);
$tag = isset($opts['tag']) ? $opts['tag'] : (isset($opts['t']) ? $opts['t'] : 'reading-dump');

try {
    v::alnum('-')->length(3, 50)->setName('tag')->assert($tag);
} catch (Exception $e) {
    echo $e->getFullMessage() . PHP_EOL;
    exit(2);
}

while(!feof(STDIN)) {
    $line = fgets(STDIN);
    $saneLine = trim($line);
    $lineColumns = explode(' ', $saneLine);
    if (count($lineColumns) < 3) {
        continue;
    }
    list($articleId, $articleCreatedAt, $wordCount) = $lineColumns;
    $pocketApi->send([
        [
            "item_id" => $articleId,
            "action" => "tags_add",
            "tags" => $tagName
        ]
    ]);

    echo $line;
}

