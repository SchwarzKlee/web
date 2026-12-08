<?php
require_once __DIR__ . '/../config.php';

$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
if ($year < 2000 || $year > 2100) $year = (int)date('Y');

$from = sprintf('%04d-01-01', $year);
$to   = sprintf('%04d-01-01', $year + 1);

$sql = '
    SELECT
        t.Наименование AS Товар,
        t.Цена         AS Цена,
        c.Наименование AS Заказчик,
        z.Количество   AS Факт,
        z.Плановая     AS План
    FROM `отгрузка` z
    JOIN `заказ`    o ON o.ID_заказа    = z.ID_заказа
    JOIN `заказчик` c ON c.ID_заказчика = o.ID_заказчика
    JOIN `товар`    t ON t.ID_товара    = z.ID_товара
    WHERE z.`Дата отгрузки` >= ? AND z.`Дата отгрузки` < ?
    ORDER BY t.Наименование, c.Наименование
';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ss', $from, $to);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$groups = [];
$grand  = ['plan' => 0, 'fact' => 0];
while ($row = mysqli_fetch_assoc($result)) {
    $name = $row['Товар'];
    if (!isset($groups[$name])) {
        $groups[$name] = ['price' => (float)$row['Цена'], 'rows' => [], 'plan' => 0, 'fact' => 0];
    }
    $groups[$name]['rows'][] = [
        'customer' => $row['Заказчик'] ?: 'Не указан',
        'plan'     => (int)$row['План'],
        'fact'     => (int)$row['Факт'],
    ];
    $groups[$name]['plan'] += (int)$row['План'];
    $groups[$name]['fact'] += (int)$row['Факт'];
    $grand['plan'] += (int)$row['План'];
    $grand['fact'] += (int)$row['Факт'];
}
mysqli_stmt_close($stmt);

function esc(string $s): string {
    return htmlspecialchars($s, ENT_XML1, 'UTF-8');
}

function cell(string $text, bool $bold = false, string $shd = ''): string {
    $rPr = $bold ? '<w:rPr><w:b/></w:rPr>' : '<w:rPr/>';
    $shdXml = $shd ? '<w:shd w:val="clear" w:fill="' . $shd . '"/>' : '';
    return '<w:tc><w:tcPr>' . $shdXml . '</w:tcPr>'
         . '<w:p><w:r>' . $rPr . '<w:t xml:space="preserve">' . esc($text) . '</w:t></w:r></w:p></w:tc>';
}

function row(array $cells, bool $bold = false, string $shd = ''): string {
    $xml = '<w:tr>';
    foreach ($cells as $c) $xml .= cell($c, $bold, $shd);
    return $xml . '</w:tr>';
}

$head = row([
    'Наименование заказчика', 'Цена товара, тыс. руб.',
    'Плановая поставка, шт.', 'Фактически отгружено, шт.', 'Отклонение, шт.',
], true, 'F5F0E6');

$body = '';
foreach ($groups as $productName => $g) {
    $body .= row(['Товар: ' . $productName, '', '', '', ''], true);
    foreach ($g['rows'] as $r) {
        $body .= row([
            $r['customer'],
            number_format($g['price'] / 1000, 3, ',', ' '),
            (string)$r['plan'],
            (string)$r['fact'],
            (string)($r['fact'] - $r['plan']),
        ]);
    }
    $body .= row([
        'Итого по товару:', '',
        (string)$g['plan'], (string)$g['fact'], (string)($g['fact'] - $g['plan']),
    ], true);
}
if ($groups) {
    $body .= row([
        'ИТОГО:', '',
        (string)$grand['plan'], (string)$grand['fact'], (string)($grand['fact'] - $grand['plan']),
    ], true, 'F5F0E6');
} else {
    $body .= row(['Данных за ' . $year . ' год нет', '', '', '', '']);
}
$noData = $groups ? '' : '<w:p/>';

$documentXml = <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
<w:body>
    <w:p>
        <w:pPr><w:jc w:val="center"/></w:pPr>
        <w:r><w:rPr><w:b/><w:sz w:val="32"/></w:rPr>
        <w:t xml:space="preserve">Ведомость поставок товаров заказчикам заводом "Прогресс" за {$year} год</w:t></w:r>
    </w:p>
    <w:tbl>
        <w:tblPr>
            <w:tblW w:w="0" w:type="auto"/>
            <w:tblBorders>
                <w:top w:val="single" w:sz="4" w:color="C95B3A"/>
                <w:left w:val="single" w:sz="4" w:color="C95B3A"/>
                <w:bottom w:val="single" w:sz="4" w:color="C95B3A"/>
                <w:right w:val="single" w:sz="4" w:color="C95B3A"/>
                <w:insideH w:val="single" w:sz="4" w:color="C95B3A"/>
                <w:insideV w:val="single" w:sz="4" w:color="C95B3A"/>
            </w:tblBorders>
        </w:tblPr>
        <w:tblGrid>
            <w:gridCol w:w="3200"/><w:gridCol w:w="2200"/><w:gridCol w:w="2000"/>
            <w:gridCol w:w="2200"/><w:gridCol w:w="1800"/>
        </w:tblGrid>
        {$head}{$body}
    </w:tbl>
    {$noData}
</w:body>
</w:document>
XML;

$contentTypes = <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>
XML;

$rels = <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>
XML;

$tmpFile = tempnam(sys_get_temp_dir(), 'docx');
$zip = new ZipArchive();
if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
    die('Не удалось создать архив');
}
$zip->addFromString('[Content_Types].xml', $contentTypes);
$zip->addFromString('_rels/.rels', $rels);
$zip->addFromString('word/document.xml', $documentXml);
$zip->close();

header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="vedomost_' . $year . '.docx"');
header('Content-Length: ' . filesize($tmpFile));
header('Cache-Control: max-age=0');
readfile($tmpFile);
unlink($tmpFile);
exit;