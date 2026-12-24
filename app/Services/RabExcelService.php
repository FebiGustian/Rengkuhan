<?php

namespace App\Services;

use App\Models\Rab;
use RuntimeException;
use ZipArchive;

/** Membuat berkas .xlsx RAB tanpa pustaka tambahan. */
class RabExcelService
{
    public function buat(Rab $rab): string
    {
        $rab->loadMissing(['kegiatan', 'detailRab.coa']);
        $path = tempnam(sys_get_temp_dir(), 'rab');
        $zip = new ZipArchive;

        if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Berkas Excel tidak dapat dibuat.');
        }

        $deklarasi = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $paket = 'http://schemas.openxmlformats.org/package/2006';
        $dokumen = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $utama = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $tipe = 'application/vnd.openxmlformats-officedocument.spreadsheetml';

        $zip->addFromString('[Content_Types].xml', $deklarasi.'<Types xmlns="'.$paket.'/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="'.$tipe.'.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="'.$tipe.'.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="'.$tipe.'.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', $deklarasi.'<Relationships xmlns="'.$paket.'/relationships"><Relationship Id="rId1" Type="'.$dokumen.'/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', $deklarasi.'<workbook xmlns="'.$utama.'" xmlns:r="'.$dokumen.'"><sheets><sheet name="RAB" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', $deklarasi.'<Relationships xmlns="'.$paket.'/relationships"><Relationship Id="rId1" Type="'.$dokumen.'/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="'.$dokumen.'/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', $deklarasi.$this->gaya($utama));
        $zip->addFromString('xl/worksheets/sheet1.xml', $deklarasi.$this->lembar($rab, $utama));
        $zip->close();

        $isi = (string) file_get_contents($path);
        unlink($path);

        return $isi;
    }

    private function gaya(string $ns): string
    {
        $garis = '<left style="thin"><color rgb="FFD4CBE5"/></left><right style="thin"><color rgb="FFD4CBE5"/></right><top style="thin"><color rgb="FFD4CBE5"/></top><bottom style="thin"><color rgb="FFD4CBE5"/></bottom>';

        // Gaya: 0 biasa, 1 judul, 2 label, 3 kepala tabel, 4 teks, 5 tengah, 6 rupiah, 7 label total, 8 total.
        return '<styleSheet xmlns="'.$ns.'"><numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;Rp&quot;#,##0"/></numFmts>'
            .'<fonts count="4"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="16"/><color rgb="FF3B2A68"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FF3B2A68"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
            .'<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF5D4692"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF2EDFC"/></patternFill></fill></fills>'
            .'<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border>'.$garis.'<diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="9">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="3" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            .'<xf numFmtId="164" fontId="2" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1"/>'
            .'</cellXfs></styleSheet>';
    }

    private function lembar(Rab $rab, string $ns): string
    {
        $kegiatan = $rab->kegiatan;
        $baris = [
            $this->baris(1, [$this->teks('A1', 'Rencana Anggaran Biaya (RAB)', 1)], 26),
            $this->baris(3, [$this->teks('A3', 'Kegiatan', 2), $this->teks('C3', $kegiatan?->Nama_Kegiatan ?? '-', 0)]),
            $this->baris(4, [$this->teks('A4', 'Tanggal kegiatan', 2), $this->teks('C4', $kegiatan?->Tanggal_Kegiatan?->format('d/m/Y') ?? '-', 0)]),
            $this->baris(5, [$this->teks('A5', 'Tanggal RAB', 2), $this->teks('C5', $rab->Tanggal->format('d/m/Y'), 0)]),
        ];

        $kepala = [];
        foreach (['No', 'Kebutuhan', 'Akun COA', 'Harga Satuan', 'Jumlah', 'Total'] as $i => $judul) {
            $kepala[] = $this->teks(chr(65 + $i).'7', $judul, 3);
        }
        $baris[] = $this->baris(7, $kepala, 22);

        $r = 8;
        $total = 0;
        foreach ($rab->detailRab as $i => $detail) {
            $harga = (float) $detail->Harga_Satuan;
            $jumlah = (int) $detail->Kuantitas;
            $total += $harga * $jumlah;
            $baris[] = $this->baris($r, [
                $this->angka("A{$r}", $i + 1, 5),
                $this->teks("B{$r}", $detail->Nama_Kebutuhan, 4),
                $this->teks("C{$r}", $detail->coa?->label ?? '-', 4),
                $this->angka("D{$r}", $harga, 6),
                $this->angka("E{$r}", $jumlah, 5),
                $this->angka("F{$r}", $harga * $jumlah, 6, "D{$r}*E{$r}"),
            ]);
            $r++;
        }

        $akhir = $r - 1;
        $baris[] = $this->baris($r, [
            $this->teks("A{$r}", 'Total Anggaran', 7),
            ...array_map(fn (string $kolom): string => '<c r="'.$kolom.$r.'" s="7"/>', ['B', 'C', 'D', 'E']),
            $this->angka("F{$r}", $total, 8, $akhir >= 8 ? "SUM(F8:F{$akhir})" : null),
        ], 22);

        return '<worksheet xmlns="'.$ns.'"><sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
            .'<sheetViews><sheetView showGridLines="0" workbookViewId="0"><pane ySplit="7" topLeftCell="A8" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<cols><col min="1" max="1" width="7" customWidth="1"/><col min="2" max="2" width="38" customWidth="1"/><col min="3" max="3" width="38" customWidth="1"/><col min="4" max="4" width="18" customWidth="1"/><col min="5" max="5" width="10" customWidth="1"/><col min="6" max="6" width="20" customWidth="1"/></cols>'
            .'<sheetData>'.implode('', $baris).'</sheetData><mergeCells count="1"><mergeCell ref="A'.$r.':E'.$r.'"/></mergeCells>'
            .'<pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/><pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/></worksheet>';
    }

    private function baris(int $nomor, array $sel, ?int $tinggi = null): string
    {
        return '<row r="'.$nomor.'"'.($tinggi ? ' ht="'.$tinggi.'" customHeight="1"' : '').'>'.implode('', $sel).'</row>';
    }

    private function teks(string $alamat, string $isi, int $gaya): string
    {
        $isi = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $isi);

        return '<c r="'.$alamat.'" s="'.$gaya.'" t="inlineStr"><is><t xml:space="preserve">'.htmlspecialchars($isi, ENT_XML1 | ENT_QUOTES).'</t></is></c>';
    }

    private function angka(string $alamat, int|float $nilai, int $gaya, ?string $rumus = null): string
    {
        return '<c r="'.$alamat.'" s="'.$gaya.'">'.($rumus ? '<f>'.$rumus.'</f>' : '').'<v>'.$nilai.'</v></c>';
    }
}
