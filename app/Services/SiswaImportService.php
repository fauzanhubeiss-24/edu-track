<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\Text;
use PhpOffice\PhpWord\Element\TextRun;

class SiswaImportService
{
    private $fieldAliases = [
        'nis' => ['nis', 'nisn', 'nomorinduksiswa', 'nomorinduk', 'noinduk', 'noinduksiswa'],
        'nama' => ['nama', 'namasiswa', 'namalengkap', 'name', 'nama_peserta'],
        'email' => ['email', 'alamatemail', 'emailaddress', 'surel'],
        'jenis_kelamin' => ['jeniskelamin', 'jk', 'kelamin', 'gender', 'jeniskel'],
        'tanggal_lahir' => ['tanggallahir', 'tgllahir', 'lahir', 'ttl', 'birthdate', 'tanggal_lhr'],
        'alamat' => ['alamat', 'alamatsiswa', 'address', 'tempattinggal'],
    ];

    public function parseFile($path, $extension)
    {
        $extension = strtolower($extension);

        if ($extension === 'csv') {
            return $this->parseCsv($path);
        }
        if ($extension === 'xlsx' || $extension === 'xls') {
            return $this->parseSpreadsheet($path);
        }
        if ($extension === 'docx') {
            return $this->parseDocx($path);
        }
        if ($extension === 'pdf') {
            throw new \Exception('File PDF tidak didukung. Silakan gunakan Excel (.xlsx/.xls), CSV (.csv), atau Word (.docx).');
        }
        if ($extension === 'doc') {
            throw new \Exception('Format .doc lama tidak didukung. Silakan gunakan Word .docx, Excel, atau CSV.');
        }

        throw new \Exception('Format file tidak didukung. Gunakan Excel, CSV, atau Word DOCX.');
    }

    private function parseCsv($path)
    {
        $rows = [];
        $handle = fopen($path, 'r');
        if (!$handle) {
            throw new \Exception('File CSV tidak bisa dibaca.');
        }

        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = $this->detectDelimiter($firstLine ?: ',');

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $allEmpty = true;
            foreach ($data as $cell) {
                if (trim((string) $cell) !== '') { $allEmpty = false; break; }
            }
            if ($allEmpty) { continue; }
            $rows[] = array_map(function ($v) { return trim((string) $v); }, $data);
        }
        fclose($handle);

        return $this->rowsToSiswa($rows);
    }

    private function detectDelimiter($line)
    {
        $delimiters = [',', ';', "\t", '|'];
        $best = ',';
        $maxCount = -1;
        foreach ($delimiters as $d) {
            $count = substr_count($line, $d);
            if ($count > $maxCount) { $maxCount = $count; $best = $d; }
        }
        return $best;
    }

    private function parseSpreadsheet($path)
    {
        $spreadsheet = SpreadsheetIOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = [];

        foreach ($sheet->toArray(null, true, false, false) as $row) {
            $allEmpty = true;
            $clean = [];
            foreach ($row as $cell) {
                $val = $this->normalizeCellValue($cell);
                if ($val !== '') { $allEmpty = false; }
                $clean[] = $val;
            }
            if ($allEmpty) { continue; }
            $rows[] = $clean;
        }

        return $this->rowsToSiswa($rows);
    }

    private function normalizeCellValue($cell)
    {
        if ($cell === null) { return ''; }
        if (is_numeric($cell)) {
            // kemungkinan serial tanggal excel (hanya untuk float tertentu / range wajar)
            if ($cell > 20000 && $cell < 60000 && floor($cell) != $cell) {
                try {
                    $dt = ExcelDate::excelToDateTimeObject($cell);
                    return $dt->format('Y-m-d');
                } catch (\Exception $e) {}
            }
        }
        return trim((string) $cell);
    }

    private function parseDocx($path)
    {
        $phpWord = WordIOFactory::load($path, 'Word2007');
        $rows = [];

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $this->extractTablesFromElement($element, $rows);
            }
        }

        if (count($rows) === 0) {
            throw new \Exception('Tidak ditemukan tabel di file Word. Pastikan data siswa ada dalam tabel DOCX.');
        }

        return $this->rowsToSiswa($rows);
    }

    private function extractTablesFromElement($element, &$rows)
    {
        if ($element instanceof Table) {
            foreach ($element->getRows() as $row) {
                $cells = [];
                foreach ($row->getCells() as $cell) {
                    $cells[] = $this->extractTextFromContainer($cell);
                }
                $allEmpty = true;
                foreach ($cells as $c) { if ($c !== '') { $allEmpty = false; break; } }
                if (!$allEmpty) { $rows[] = $cells; }
            }
            return;
        }

        if (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $this->extractTablesFromElement($child, $rows);
            }
        }
    }

    private function extractTextFromContainer($container)
    {
        $texts = [];
        $elements = method_exists($container, 'getElements') ? $container->getElements() : [];
        foreach ($elements as $el) {
            $texts[] = $this->extractText($el);
        }
        return trim(implode(' ', array_filter($texts, function ($t) { return $t !== ''; })));
    }

    private function extractText($element)
    {
        if ($element instanceof Text) {
            return trim((string) $element->getText());
        }
        if ($element instanceof TextRun) {
            $parts = [];
            foreach ($element->getElements() as $child) {
                $parts[] = $this->extractText($child);
            }
            return trim(implode('', $parts));
        }
        if (method_exists($element, 'getText')) {
            $t = $element->getText();
            if (is_string($t)) { return trim($t); }
        }
        if (method_exists($element, 'getElements')) {
            $parts = [];
            foreach ($element->getElements() as $child) {
                $parts[] = $this->extractText($child);
            }
            return trim(implode(' ', array_filter($parts, function ($t) { return $t !== ''; })));
        }
        return '';
    }

    private function rowsToSiswa($rows)
    {
        if (count($rows) === 0) {
            throw new \Exception('File kosong atau tidak ada data yang bisa dibaca.');
        }

        $header = array_shift($rows);
        $mapping = $this->mapHeaders($header);

        $result = [];
        $barisNomor = 2;
        foreach ($rows as $row) {
            $siswa = [
                'nis' => $this->getMappedValue($row, $mapping, 'nis'),
                'nama' => $this->getMappedValue($row, $mapping, 'nama'),
                'email' => $this->getMappedValue($row, $mapping, 'email'),
                'jenis_kelamin' => $this->normalizeJenisKelamin($this->getMappedValue($row, $mapping, 'jenis_kelamin')),
                'tanggal_lahir' => $this->normalizeTanggal($this->getMappedValue($row, $mapping, 'tanggal_lahir')),
                'alamat' => $this->getMappedValue($row, $mapping, 'alamat'),
                '_baris' => $barisNomor,
            ];

            $isi = $siswa['nis'] . $siswa['nama'] . $siswa['email'] . $siswa['jenis_kelamin'] . $siswa['tanggal_lahir'] . $siswa['alamat'];
            if (trim($isi) === '') { $barisNomor++; continue; }

            $result[] = $siswa;
            $barisNomor++;
        }

        if (count($result) === 0) {
            throw new \Exception('Tidak ada data siswa yang ditemukan di file.');
        }

        return $result;
    }

    private function mapHeaders($header)
    {
        $mapping = [];
        foreach ($this->fieldAliases as $field => $aliases) {
            $mapping[$field] = null;
        }

        $usedCols = [];

        // Prioritas 1: exact match
        foreach ($this->fieldAliases as $field => $aliases) {
            foreach ($header as $index => $col) {
                if (in_array($index, $usedCols)) { continue; }
                $normalized = $this->normalizeHeader($col);
                if ($normalized === '') { continue; }
                foreach ($aliases as $alias) {
                    if ($normalized === $alias) {
                        $mapping[$field] = $index;
                        $usedCols[] = $index;
                        break 2;
                    }
                }
            }
        }

        // Prioritas 2: contains (hanya untuk alias panjang >= 4, dan kolom belum dipakai)
        foreach ($this->fieldAliases as $field => $aliases) {
            if ($mapping[$field] !== null) { continue; }
            foreach ($header as $index => $col) {
                if (in_array($index, $usedCols)) { continue; }
                $normalized = $this->normalizeHeader($col);
                if ($normalized === '') { continue; }
                foreach ($aliases as $alias) {
                    if (strlen($alias) < 4 || strlen($normalized) < 3) { continue; }
                    if (strpos($normalized, $alias) !== false || strpos($alias, $normalized) !== false) {
                        $mapping[$field] = $index;
                        $usedCols[] = $index;
                        break 2;
                    }
                }
            }
        }

        // Fallback posisi jika tidak ada header yang cocok sama sekali
        $allNull = true;
        foreach ($mapping as $v) { if ($v !== null) { $allNull = false; break; } }
        if ($allNull && count($header) >= 2) {
            $defaults = ['nis', 'nama', 'email', 'jenis_kelamin', 'tanggal_lahir', 'alamat'];
            foreach ($defaults as $i => $field) {
                if (isset($header[$i])) { $mapping[$field] = $i; }
            }
        }

        return $mapping;
    }

    private function normalizeHeader($value)
    {
        $value = strtolower(trim((string) $value));
        $value = str_replace([' ', '_', '-', '.', '/', '\\', '(', ')', ':'], '', $value);
        return $value;
    }

    private function getMappedValue($row, $mapping, $field)
    {
        $index = $mapping[$field];
        if ($index === null) { return ''; }
        return isset($row[$index]) ? trim((string) $row[$index]) : '';
    }

    private function normalizeJenisKelamin($value)
    {
        $v = strtolower(trim($value));
        if ($v === 'l' || $v === 'laki-laki' || $v === 'laki' || $v === 'lakilaki' || $v === 'male' || $v === 'pria') { return 'L'; }
        if ($v === 'p' || $v === 'perempuan' || $v === 'female' || $v === 'wanita') { return 'P'; }
        return strtoupper(trim($value));
    }

    private function normalizeTanggal($value)
    {
        $value = trim((string) $value);
        if ($value === '') { return ''; }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) { return $value; }

        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $value, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        if (is_numeric($value) && $value > 20000 && $value < 60000) {
            try {
                $dt = ExcelDate::excelToDateTimeObject((float) $value);
                return $dt->format('Y-m-d');
            } catch (\Exception $e) {}
        }

        $ts = strtotime($value);
        if ($ts !== false) { return date('Y-m-d', $ts); }

        return $value;
    }
}
