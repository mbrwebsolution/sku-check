# SKU Check

Check a local product CSV before importing it into a store. Find repeated SKUs without losing leading zeros or printing inventory values in logs. Requires PHP CLI 8.2 or newer. No Composer packages or network access required.

## Try it

```sh
php tests.php
php cli.php sample.csv
```

The sample intentionally exits with status 1 and emits one JSON object per issue.

```json
{"record":3,"error":"duplicate_sku","first":2}
{"record":4,"error":"missing_sku"}
```

For a semicolon-separated export with a ProductCode column, run `php cli.php products.csv ProductCode ';'`. Use a single-byte delimiter.

Exit 0 means no issues detected, 1 means data issues and 2 means an input or configuration error. Discard partial reports on status 2.

## Validation rules

- Use UTF-8 CSV with an optional BOM and double-quoted fields. Escape quotes by doubling them.
- Exactly one column must match the requested header after trimming and ASCII case folding.
- SKU comparisons trim surrounding ASCII whitespace and preserve case. The values 01 and 1 are distinct.
- Record 1 is the header. Blank records count toward numbering but are skipped. Quoted multiline fields count as one record.
- Rows with the wrong field count are reported and excluded from duplicate checks.
- The checker retains one key per distinct SKU. It checks only this file. It uses PHP fgetcsv and does not enforce strict quote syntax, verify existing database records or validate product prices.

## Use in a PHP import job

```php
require_once __DIR__.'/check.php';
$input = fopen('products.csv', 'rb');
try {
    foreach (Mbr\SkuCheck\inspect($input, 'sku') as $issue) {
        echo json_encode($issue), PHP_EOL;
    }
} finally {
    fclose($input);
}
```

## Contributing

Use synthetic inventory examples. Include a failing regression case in tests.php, explain the expected record numbers and run the tests before sending a patch. Never attach a customer's catalog.

## License

[MIT](LICENSE) © 2026 mbrwebsolution.
