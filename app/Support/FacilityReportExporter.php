<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

class FacilityReportExporter
{
    public static function pdf(string $title, array $headers, array $rows, float|int $total): string
    {
        $columnCount = max(1, count($headers));
        $pageWidth = 842;
        $pageHeight = 595;
        $margin = 30;
        $tableWidth = $pageWidth - ($margin * 2);
        $columnWidth = $tableWidth / $columnCount;
        $rowsPerPage = 22;
        $chunks = array_chunk($rows, $rowsPerPage);
        $chunks = $chunks ?: [[]];
        $objects = [];
        $pageIds = [];
        $nextId = 4;

        foreach ($chunks as $pageIndex => $pageRows) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageIds[] = $pageId;
            $stream = self::pdfPage($title, $headers, $pageRows, $total, $pageIndex + 1, count($chunks), $margin, $pageHeight, $columnWidth);
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$pageWidth} {$pageHeight}] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = "<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream";
        }

        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Count '.count($pageIds).' /Kids ['.implode(' ', array_map(fn ($id) => "{$id} 0 R", $pageIds)).'] >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($id = 1; $id <= count($objects); $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }

    public static function xlsx(string $title, array $headers, array $rows, float|int $total): string
    {
        $temp = tempnam(sys_get_temp_dir(), 'facility-report-');
        if ($temp === false) {
            throw new RuntimeException('Fail sementara Excel tidak dapat diwujudkan.');
        }

        $zip = new ZipArchive();
        if ($zip->open($temp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($temp);
            throw new RuntimeException('Fail Excel tidak dapat diwujudkan.');
        }

        $sheetRows = [];
        $sheetRows[] = self::xlsxRow([$title], 1, 2);
        $sheetRows[] = self::xlsxRow($headers, 2, 1);
        foreach ($rows as $index => $row) {
            $values = array_values($row);
            $sheetRows[] = self::xlsxRow($values, $index + 3, 0);
        }
        $sheetRows[] = self::xlsxRow(array_merge(array_fill(0, max(0, count($headers) - 1), ''), ['JUMLAH: '.$total]), count($rows) + 3, 1);

        $lastColumn = self::columnName(max(1, count($headers)));
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<dimension ref="A1:'.$lastColumn.(count($rows) + 3).'"/><sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="18"/><cols><col min="1" max="'.max(1, count($headers)).'" width="22" customWidth="1"/></cols>'
            .'<sheetData>'.implode('', $sheetRows).'</sheetData><autoFilter ref="A2:'.$lastColumn.(count($rows) + 2).'"/>'
            .'</worksheet>';

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Laporan Fasiliti" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"><alignment horizontal="center"/></xf></cellXfs></styleSheet>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->close();

        $binary = file_get_contents($temp);
        @unlink($temp);
        if ($binary === false) {
            throw new RuntimeException('Fail Excel tidak dapat dibaca.');
        }

        return $binary;
    }

    private static function pdfPage(string $title, array $headers, array $rows, float|int $total, int $page, int $pages, float $margin, float $pageHeight, float $columnWidth): string
    {
        $commands = ['0.12 0.29 0.49 rg', 'BT /F1 16 Tf '.self::pdfText($title).' Tj ET'];
        $commands[1] = 'BT /F1 16 Tf '.$margin.' '.($pageHeight - 35).' Td '.self::pdfText('LAPORAN '.$title).' Tj ET';
        $commands[] = 'BT /F1 9 Tf '.($pageHeight > 0 ? $margin : 0).' '.($pageHeight - 53).' Td '.self::pdfText("Halaman {$page} / {$pages}   Jumlah: {$total}").' Tj ET';
        $y = $pageHeight - 78;
        $rowHeight = 21;

        foreach (array_merge([$headers], $rows) as $rowIndex => $row) {
            $values = array_values($row);
            $commands[] = $rowIndex === 0 ? '0.93 0.96 0.99 rg' : '1 1 1 rg';
            $commands[] = $margin.' '.($y - $rowHeight).' '.($columnWidth * count($headers)).' '.$rowHeight.' re f';
            foreach ($headers as $columnIndex => $_header) {
                $x = $margin + ($columnIndex * $columnWidth);
                $commands[] = '0.78 0.82 0.87 RG '.$x.' '.($y - $rowHeight).' '.$columnWidth.' '.$rowHeight.' re S';
                $value = $values[$columnIndex] ?? 'N/A';
                $maxChars = max(5, (int) floor($columnWidth / 5.2));
                $text = mb_strimwidth((string) $value, 0, $maxChars, '...');
                $commands[] = '0.05 0.09 0.16 rg BT /F1 '.($rowIndex === 0 ? 8 : 7).' Tf '.($x + 4).' '.($y - 14).' Td '.self::pdfText($text).' Tj ET';
            }
            $y -= $rowHeight;
        }

        return implode("\n", $commands);
    }

    private static function pdfText(string $value): string
    {
        $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $value) ?: $value;
        return '('.str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $encoded).')';
    }

    private static function xlsxRow(array $values, int $rowNumber, int $style): string
    {
        $cells = '';
        foreach (array_values($values) as $index => $value) {
            $reference = self::columnName($index + 1).$rowNumber;
            $escaped = htmlspecialchars((string) ($value === '' ? 'N/A' : $value), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $cells .= '<c r="'.$reference.'" t="inlineStr" s="'.$style.'"><is><t>'.$escaped.'</t></is></c>';
        }
        return '<row r="'.$rowNumber.'">'.$cells.'</row>';
    }

    private static function columnName(int $number): string
    {
        $name = '';
        while ($number > 0) {
            $number--;
            $name = chr(65 + ($number % 26)).$name;
            $number = intdiv($number, 26);
        }
        return $name;
    }
}
