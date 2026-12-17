<?php

declare(strict_types=1);

namespace app\helpers;

use RuntimeException;
use ZipArchive;
use app\modules\User\valueObjects\UserVolunteerHoursRow;

/**
 * Builds the ODS workbook a member sends with the volunteer tax receipt:
 * one line per event, a yellow kilometers column to fill in, totals,
 * and the valuation of hours and kilometers computed by formulas.
 */
final class VolunteerHoursOdsWriter
{
    private const MIME_TYPE = 'application/vnd.oasis.opendocument.spreadsheet';

    private const NAMESPACES = 'xmlns:office="urn:oasis:names:tc:opendocument:xmlns:office:1.0" '
        . 'xmlns:style="urn:oasis:names:tc:opendocument:xmlns:style:1.0" '
        . 'xmlns:text="urn:oasis:names:tc:opendocument:xmlns:text:1.0" '
        . 'xmlns:table="urn:oasis:names:tc:opendocument:xmlns:table:1.0" '
        . 'xmlns:fo="urn:oasis:names:tc:opendocument:xmlns:xsl-fo-compatible:1.0" '
        . 'xmlns:number="urn:oasis:names:tc:opendocument:xmlns:datastyle:1.0" '
        . 'xmlns:calcext="urn:org:documentfoundation:names:experimental:calc:xmlns:calcext:1.0" '
        . 'xmlns:of="urn:oasis:names:tc:opendocument:xmlns:of:1.2"';

    private const STYLES = '<office:automatic-styles>'
        . '<number:currency-style style:name="NCur2">'
        . '<number:number number:decimal-places="2" number:min-decimal-places="2" number:min-integer-digits="1" number:grouping="true"/>'
        . '<number:text> </number:text>'
        . '<number:currency-symbol number:language="fr" number:country="FR">€</number:currency-symbol>'
        . '</number:currency-style>'
        . '<number:currency-style style:name="NCur4">'
        . '<number:number number:decimal-places="4" number:min-decimal-places="4" number:min-integer-digits="1" number:grouping="true"/>'
        . '<number:text> </number:text>'
        . '<number:currency-symbol number:language="fr" number:country="FR">€</number:currency-symbol>'
        . '</number:currency-style>'
        . '<style:style style:name="colDate" style:family="table-column"><style:table-column-properties style:column-width="3cm"/>'
        . '</style:style>'
        . '<style:style style:name="colText" style:family="table-column"><style:table-column-properties style:column-width="7.241cm"/>'
        . '</style:style>'
        . '<style:style style:name="colHours" style:family="table-column"><style:table-column-properties style:column-width="4cm"/>'
        . '</style:style>'
        . '<style:style style:name="colKm" style:family="table-column"><style:table-column-properties style:column-width="2.8cm"/>'
        . '</style:style>'
        . '<style:style style:name="hdr" style:family="table-cell"><style:text-properties fo:font-weight="bold"/></style:style>'
        . '<style:style style:name="input" style:family="table-cell"><style:table-cell-properties fo:background-color="#ffff00"/>'
        . '</style:style>'
        . '<style:style style:name="fill" style:family="table-cell">'
        . '<style:table-cell-properties fo:background-color="#ffff00" style:vertical-align="middle"/>'
        . '<style:paragraph-properties fo:text-align="end"/><style:text-properties fo:font-size="14pt" fo:font-weight="bold"/>'
        . '</style:style>'
        . '<style:style style:name="total" style:family="table-cell"><style:text-properties fo:font-weight="bold"/></style:style>'
        . '<style:style style:name="priceHour" style:family="table-cell" style:data-style-name="NCur2">'
        . '<style:table-cell-properties fo:background-color="#ffff00"/><style:text-properties fo:font-weight="bold"/>'
        . '</style:style>'
        . '<style:style style:name="priceKm" style:family="table-cell" style:data-style-name="NCur4">'
        . '<style:table-cell-properties fo:background-color="#ffff00"/><style:text-properties fo:font-weight="bold"/>'
        . '</style:style>'
        . '<style:style style:name="valuation" style:family="table-cell" style:data-style-name="NCur2">'
        . '<style:text-properties fo:font-weight="bold"/>'
        . '</style:style>'
        . '</office:automatic-styles>';

    /**
     * @param list<UserVolunteerHoursRow> $rows
     * @param array{
     * date: string, event: string, location: string, hours: string, km: string, fillIn: string, rates: string, sheet: string} $labels
     */
    public static function build(array $rows, array $labels): string
    {
        return self::zip(self::buildContent($rows, $labels));
    }

    /**
     * @param list<UserVolunteerHoursRow> $rows
     * @param array{
     * date: string, event: string, location: string, hours: string, km: string, fillIn: string, rates: string, sheet: string} $labels
     */
    private static function buildContent(array $rows, array $labels): string
    {
        $count = count($rows);
        $lastDataRow = max(2, $count + 1);
        $totalsRow = $count + 3;
        $priceRow = $count + 4;
        $totalHours = round(array_sum(array_map(static fn(UserVolunteerHoursRow $r): float => $r->duration, $rows)), 2);

        $xml = '<table:table-row>';
        foreach (['date', 'event', 'location', 'hours', 'km'] as $key) {
            $xml .= self::textCell($labels[$key], 'hdr');
        }
        $xml .= '</table:table-row>';

        foreach ($rows as $row) {
            $xml .= '<table:table-row>'
                . self::textCell($row->date)
                . self::textCell($row->eventTitle)
                . self::textCell($row->location)
                . self::floatCell($row->duration)
                // Kilometers are entered by the member
                . '<table:table-cell table:style-name="input"/>'
                . '</table:table-row>';
        }

        // Empty separator line
        $xml .= '<table:table-row><table:table-cell table:number-columns-repeated="5"/></table:table-row>';

        // Totals line (cached values are written because spreadsheets do not always recalculate on load)
        $xml .= '<table:table-row>'
            . '<table:table-cell table:style-name="fill" office:value-type="string" calcext:value-type="string" '
            . 'table:number-columns-spanned="2" table:number-rows-spanned="2"><text:p>' . self::esc($labels['fillIn'])
            . '</text:p></table:table-cell>'
            . '<table:covered-table-cell/><table:table-cell/>'
            . self::formulaCell('total', "SUM([.D2:.D{$lastDataRow}])", 'float', $totalHours)
            . self::formulaCell('total', "SUM([.E2:.E{$lastDataRow}])", 'float', 0.0)
            . '</table:table-row>';

        // Unit prices, entered by the member
        $xml .= '<table:table-row><table:covered-table-cell table:number-columns-repeated="2"/>'
            . self::textCell($labels['rates'])
            . self::currencyCell('priceHour', 0.0)
            . self::currencyCell('priceKm', 0.0)
            . '</table:table-row>';

        // Valuation = unit price x total
        $xml .= '<table:table-row><table:table-cell table:number-columns-repeated="3"/>'
            . self::formulaCell('valuation', "[.D{$priceRow}]*[.D{$totalsRow}]", 'currency', 0.0)
            . self::formulaCell('valuation', "[.E{$priceRow}]*[.E{$totalsRow}]", 'currency', 0.0)
            . '</table:table-row>';

        // Auto-filter on the header and the detail lines (not on the totals block)
        $sheetRef = "'" . str_replace("'", "''", $labels['sheet']) . "'";
        $filterRange = $sheetRef . '.A1:' . $sheetRef . '.E' . $lastDataRow;

        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<office:document-content ' . self::NAMESPACES . ' office:version="1.2">'
            . self::STYLES
            . '<office:body><office:spreadsheet><table:table table:name="' . OdsArchive::escape($labels['sheet']) . '">'
            . '<table:table-column table:style-name="colDate"/>'
            . '<table:table-column table:style-name="colText" table:number-columns-repeated="2"/>'
            . '<table:table-column table:style-name="colHours"/>'
            . '<table:table-column table:style-name="colKm"/>'
            . $xml
            . '</table:table>'
            . '<table:database-ranges>'
            . '<table:database-range table:name="__Anonymous_Sheet_DB__0"'
            . ' table:target-range-address="' . OdsArchive::escape($filterRange) . '"'
            . ' table:display-filter-buttons="true"/>'
            . '</table:database-ranges>'
            . '</office:spreadsheet></office:body></office:document-content>';
    }

    private static function zip(string $contentXml): string
    {
        $manifest = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<manifest:manifest xmlns:manifest="urn:oasis:names:tc:opendocument:xmlns:manifest:1.0" manifest:version="1.2">'
            . '<manifest:file-entry manifest:full-path="/" manifest:media-type="' . self::MIME_TYPE . '"/>'
            . '<manifest:file-entry manifest:full-path="content.xml" manifest:media-type="text/xml"/>'
            . '</manifest:manifest>';

        $path = tempnam(sys_get_temp_dir(), 'ods');
        if ($path === false) {
            throw new RuntimeException('Unable to create a temporary file for the ODS export');
        }
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            unlink($path);
            throw new RuntimeException('Unable to create the ODS archive');
        }
        // The mimetype entry must come first and must not be compressed
        $zip->addFromString('mimetype', self::MIME_TYPE);
        $zip->setCompressionName('mimetype', ZipArchive::CM_STORE);
        $zip->addFromString('META-INF/manifest.xml', $manifest);
        $zip->addFromString('content.xml', $contentXml);
        $zip->close();

        $content = file_get_contents($path);
        unlink($path);
        if ($content === false) {
            throw new RuntimeException('Unable to read the generated ODS archive');
        }

        return $content;
    }

    private static function textCell(string $value, ?string $style = null): string
    {
        return '<table:table-cell' . self::styleAttribute($style)
            . ' office:value-type="string" calcext:value-type="string"><text:p>' . self::esc($value) . '</text:p></table:table-cell>';
    }

    private static function floatCell(float $value): string
    {
        $number = self::number($value);

        return '<table:table-cell office:value-type="float" office:value="' . $number
            . '" calcext:value-type="float"><text:p>' . $number . '</text:p></table:table-cell>';
    }

    private static function currencyCell(string $style, float $value): string
    {
        $number = self::number($value);

        return '<table:table-cell' . self::styleAttribute($style)
            . ' office:value-type="currency" office:currency="EUR" office:value="' . $number
            . '" calcext:value-type="currency"><text:p>' . $number . '</text:p></table:table-cell>';
    }

    private static function formulaCell(string $style, string $formula, string $type, float $cachedValue): string
    {
        $number = self::number($cachedValue);
        $currency = $type === 'currency' ? ' office:currency="EUR"' : '';

        return '<table:table-cell' . self::styleAttribute($style) . ' table:formula="of:=' . $formula
            . '" office:value-type="' . $type . '"' . $currency . ' office:value="' . $number
            . '" calcext:value-type="' . $type . '"><text:p>' . $number . '</text:p></table:table-cell>';
    }

    private static function styleAttribute(?string $style): string
    {
        return $style === null ? '' : ' table:style-name="' . $style . '"';
    }

    /** Locale-independent number, without trailing zeros. */
    private static function number(float $value): string
    {
        $text = rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');

        return $text === '' ? '0' : $text;
    }

    private static function esc(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
