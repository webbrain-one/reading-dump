<?php

require __DIR__ . '/../vendor/autoload.php';

use Respect\Validation\Validator as v;

define('WORDS_PER_MINUTE', 270);
$opts = getopt('l:', ['less-than-minutes:']);
$lessThanMinutes = isset($opts['less-than-minutes']) ? $opts['less-than-minutes'] : (isset($opts['l']) ? $opts['l'] : 5);

try {
    v::intVal()->min(1)->max(60)->setName('less-than-minutes')->assert($lessThanMinutes);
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
    $estimateReadTime = ceil($wordCount / WORDS_PER_MINUTE);
    if ($estimateReadTime < $cli->getOption('less-than-minutes')) {
        echo $line;
    }
}

