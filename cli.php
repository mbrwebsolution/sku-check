<?php
declare(strict_types=1);
require __DIR__.'/check.php';
if ($argc < 2 || $argc > 4 || !is_file($argv[1]) || !($file = @fopen($argv[1], 'rb'))) {
    fwrite(STDERR, "Usage: php cli.php products.csv [sku-column] [delimiter]\n");
    exit(2);
}
$status = 0;
try {
    foreach (Mbr\SkuCheck\inspect($file, $argv[2] ?? 'sku', $argv[3] ?? ',') as $error) {
        echo json_encode($error, JSON_THROW_ON_ERROR), PHP_EOL;
        $status = 1;
    }
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage().PHP_EOL);
    $status = 2;
}
exit($status);
