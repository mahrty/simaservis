<?php
/* Penulis .xlsx minimal (tanpa library): XML + ZipArchive. Jika ZipArchive tidak ada, jatuh ke CSV. */

final class Xlsx
{
    private array $sheets = [];

    public function sheet(string $name, array $rows): self
    {
        $name = substr(preg_replace('/[\\\\\/?*\[\]:]/', ' ', $name), 0, 31);
        $this->sheets[] = [$name, $rows];
        return $this;
    }
    private static function col(int $i): string
    {
        $s = '';
        $i++;
        while ($i > 0) { $m = ($i - 1) % 26; $s = chr(65 + $m) . $s; $i = intdiv($i - 1, 26); }
        return $s;
    }
    private static function x($v): string { return htmlspecialchars((string)$v, ENT_XML1 | ENT_QUOTES, 'UTF-8'); }

    private function sheetXml(array $rows): string
    {
        $x = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach (array_values($rows) as $r => $row) {
            $x .= '<row r="' . ($r + 1) . '">';
            foreach (array_values($row) as $c => $v) {
                $ref = self::col($c) . ($r + 1);
                if (is_int($v) || is_float($v)) $x .= '<c r="' . $ref . '"><v>' . $v . '</v></c>';
                else $x .= '<c r="' . $ref . '" t="inlineStr"><is><t xml:space="preserve">' . self::x($v) . '</t></is></c>';
            }
            $x .= '</row>';
        }
        return $x . '</sheetData></worksheet>';
    }

    public function output(string $filename): void
    {
        if (!class_exists('ZipArchive')) { $this->csv($filename); return; }
        $ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rel = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $ct = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
        $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="' . $ns . '" xmlns:r="' . $rel . '"><sheets>';
        $wr = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        foreach ($this->sheets as $i => [$name]) {
            $n = $i + 1;
            $ct .= '<Override PartName="/xl/worksheets/sheet' . $n . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $wb .= '<sheet name="' . self::x($name) . '" sheetId="' . $n . '" r:id="rId' . $n . '"/>';
            $wr .= '<Relationship Id="rId' . $n . '" Type="' . $rel . '/worksheet" Target="worksheets/sheet' . $n . '.xml"/>';
        }
        $ct .= '</Types>';
        $wb .= '</sheets></workbook>';
        $wr .= '</Relationships>';
        $root = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="' . $rel . '/officeDocument" Target="xl/workbook.xml"/></Relationships>';

        $tmp = tempnam(sys_get_temp_dir(), 'xl');
        $z = new ZipArchive();
        $z->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $z->addFromString('[Content_Types].xml', $ct);
        $z->addFromString('_rels/.rels', $root);
        $z->addFromString('xl/workbook.xml', $wb);
        $z->addFromString('xl/_rels/workbook.xml.rels', $wr);
        foreach ($this->sheets as $i => [, $rows]) $z->addFromString('xl/worksheets/sheet' . ($i + 1) . '.xml', $this->sheetXml($rows));
        $z->close();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '.xlsx"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    private function csv(string $filename): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        $o = fopen('php://output', 'w');
        fwrite($o, "\xEF\xBB\xBF");
        foreach ($this->sheets as [$name, $rows]) {
            fputcsv($o, ['# ' . $name]);
            foreach ($rows as $r) fputcsv($o, $r);
            fputcsv($o, []);
        }
        exit;
    }
}
