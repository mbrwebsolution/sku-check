<?php
declare(strict_types=1);

namespace Mbr\SkuCheck;

/** Check a seekable CSV stream starting at byte zero. Record 1 is the header. */
function inspect($stream, string $column = 'sku', string $delimiter = ','): \Generator
{
    if (fread($stream, 3) !== "\xEF\xBB\xBF" && !rewind($stream)) {
        throw new \RuntimeException('Expected a seekable stream');
    }
    $read = static fn() => fgetcsv($stream, null, $delimiter, '"', '');
    $headers = $read();
    if (!$headers || trim($column) === '') {
        throw new \InvalidArgumentException('Expected a header and column name');
    }
    $normalize = static fn($s) => strtolower(trim((string)$s));
    $matches = array_keys(array_map($normalize, $headers), $normalize($column), true);
    if (count($matches) !== 1) {
        throw new \InvalidArgumentException('Expected exactly one matching SKU column');
    }
    $seen = [];
    $record = 1;
    while (($row = $read()) !== false) {
        ++$record;
        if ($row === [null]) continue;
        if (count($row) !== count($headers)) {
            yield ['record' => $record, 'error' => 'column_count'];
            continue;
        }
        $sku = trim($row[$matches[0]]);
        if ($sku === '') {
            yield ['record' => $record, 'error' => 'missing_sku'];
        } elseif (isset($seen[$sku])) {
            yield ['record' => $record, 'error' => 'duplicate_sku', 'first' => $seen[$sku]];
        } else {
            $seen[$sku] = $record;
        }
    }
    if (!feof($stream)) throw new \RuntimeException('CSV read failed');
}
