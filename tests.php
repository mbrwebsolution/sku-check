<?php
require __DIR__.'/check.php';
$cases = [
    ["sku\n01\n1\na\nA\n0", []],
    ["\xEF\xBB\xBF\"SKU\",name\nA,\"x,y\"\n A ,z", [[3,'duplicate_sku',2]]],
    ["sku\nA\nA\nA", [[3,'duplicate_sku',2],[4,'duplicate_sku',2]]],
    ["sku,name\n,x\nA\nA,x,z", [[2,'missing_sku'],[3,'column_count'],[4,'column_count']]],
    ["sku,name\nA,\"x\ny\"\n\nA,y", [[4,'duplicate_sku',2]]],
    ["name;Code\nx;0\ny;0", [[3,'duplicate_sku',2]],'code',';'],
    ["sku,SKU\n1,2", null],
    ["name\nx", null],
    ["", null],
    ["sku\nचाँदी\nचाँदी", [[3,'duplicate_sku',2]]],
];
foreach ($cases as $i => $case) {
    $file = fopen('php://memory','w+');
    fwrite($file,$case[0]);
    rewind($file);
    try {
        $actual = array_map('array_values', iterator_to_array(Mbr\SkuCheck\inspect($file,$case[2] ?? 'sku',$case[3] ?? ',')));
    } catch (InvalidArgumentException $e) {
        $actual = null;
    }
    fclose($file);
    if ($actual !== $case[1]) throw new RuntimeException("Failed test $i");
}
echo count($cases)." tests passed\n";
