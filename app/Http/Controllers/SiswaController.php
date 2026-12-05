<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use App\Services\SiswaImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with(['kelas', 'user']);

        // Pencarian nama atau NIS
        if ($request->q != '') {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->where('nama', 'like', '%' . $kata . '%')
                    ->orWhere('nis', 'like', '%' . $kata . '%');
            });
        }

        // Filter per kelas
        if ($request->kelas_id != '') {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Sorting
        if ($request->sort == 'nama_az') {
            $query->orderBy('nama', 'asc');
        } elseif ($request->sort == 'nama_za') {
            $query->orderBy('nama', 'desc');
        } elseif ($request->sort == 'kelas') {
            $query->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->select('siswas.*')
                ->orderBy('kelas.nama_kelas', 'asc')
                ->orderBy('siswas.nama', 'asc');
        } else {
            $query->latest();
        }

        $siswas = $query->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.index', compact('siswas', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'siswas' => 'required|array|min:1',
            'siswas.*.nis' => 'required|unique:siswas,nis',
            'siswas.*.nama' => 'required',
            'siswas.*.email' => [
                'required',
                'email',
                'distinct',
                function ($attribute, $value, $fail) {
                    $user = User::where('email', $value)->first();

                    // Email boleh dipakai jika akun student itu belum punya data siswa
                    if ($user && ($user->role !== 'student' || $user->siswa()->exists())) {
                        $fail('Email sudah terdaftar.');
                    }
                },
            ],
            'siswas.*.jenis_kelamin' => 'required|in:L,P',
            'siswas.*.tanggal_lahir' => 'required|date',
            'siswas.*.alamat' => 'required',
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'siswas.required' => 'Minimal ada satu siswa.',
            'siswas.*.nis.required' => 'NIS wajib diisi.',
            'siswas.*.nis.unique' => 'NIS sudah terdaftar.',
            'siswas.*.nama.required' => 'Nama siswa wajib diisi.',
            'siswas.*.email.required' => 'Email wajib diisi.',
            'siswas.*.email.email' => 'Format email tidak valid.',
            'siswas.*.email.distinct' => 'Email tidak boleh sama antar baris.',
            'siswas.*.jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'siswas.*.tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'siswas.*.alamat.required' => 'Alamat wajib diisi.',
        ]);

        $akunBaru = [];

        foreach ($request->siswas as $dataSiswa) {
            $user = User::where('email', $dataSiswa['email'])->first();

            if ($user) {
                // Akun student sudah ada, cukup hubungkan ke data siswa baru
                $user->update(['nama' => $dataSiswa['nama']]);
            } else {
                $passwordAcak = Str::random(8);

                $user = User::create([
                    'nama' => $dataSiswa['nama'],
                    'email' => $dataSiswa['email'],
                    'password' => Hash::make($passwordAcak),
                    'role' => 'student',
                ]);

                $akunBaru[] = $dataSiswa['nama'] . ' (' . $dataSiswa['email'] . ') : ' . $passwordAcak;
            }

            Siswa::create([
                'user_id' => $user->id,
                'kelas_id' => $request->kelas_id,
                'nis' => $dataSiswa['nis'],
                'nama' => $dataSiswa['nama'],
                'jenis_kelamin' => $dataSiswa['jenis_kelamin'],
                'tanggal_lahir' => $dataSiswa['tanggal_lahir'],
                'alamat' => $dataSiswa['alamat'],
            ]);
        }

        $pesan = 'Data siswa berhasil ditambahkan.';
        if (count($akunBaru) > 0) {
            $pesan .= ' Password sementara: ' . implode(', ', $akunBaru);
        }
        return redirect('/siswa')->with('success', $pesan);
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $users = User::orderBy('nama')->get();
        return view('siswa.edit', compact('siswa', 'kelas', 'users'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'user_id' => 'required',
            'kelas_id' => 'required',
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
        ]);

        $siswa->update($request->all());
        return redirect('/siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect('/siswa')->with('success', 'Data siswa berhasil dihapus.');
    }

    // ==================== IMPORT SISWA ====================

    public function importForm()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $previewRows = session('import_preview_rows', []);
        $kelasId = session('import_kelas_id', old('kelas_id'));
        $importErrors = session('import_errors', []);
        return view('siswa.import', compact('kelas', 'previewRows', 'kelasId', 'importErrors'));
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa');
        $headers = ['NIS', 'Nama Siswa', 'Email', 'Jenis Kelamin (L/P)', 'Tanggal Lahir (YYYY-MM-DD)', 'Alamat'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->fromArray(['12345', 'Contoh Siswa', 'contoh@email.com', 'L', '2008-01-15', 'Jl. Contoh No. 1'], null, 'A2');

        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'template-import-siswa.xlsx';
        $tempPath = storage_path('app/temp/' . $fileName);
        if (!is_dir(storage_path('app/temp'))) { mkdir(storage_path('app/temp'), 0755, true); }
        $writer->save($tempPath);

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    public function importPreview(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'file' => 'required|file|max:5120',
        ], [
            'kelas_id.required' => 'Kelas tujuan wajib dipilih.',
            'file.required' => 'File wajib dipilih.',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $allowed = ['xlsx', 'xls', 'csv', 'docx'];

        if ($ext === 'pdf') {
            return back()->withInput()->withErrors(['file' => 'File PDF tidak didukung. Silakan gunakan Excel (.xlsx/.xls), CSV (.csv), atau Word (.docx).']);
        }
        if ($ext === 'doc') {
            return back()->withInput()->withErrors(['file' => 'Format .doc lama tidak didukung. Silakan gunakan Word .docx, Excel, atau CSV.']);
        }
        if (!in_array($ext, $allowed)) {
            return back()->withInput()->withErrors(['file' => 'Format file tidak didukung. Gunakan Excel (.xlsx/.xls), CSV (.csv), atau Word (.docx).']);
        }

        // Simpan file sementara di storage (bukan public)
        $storedPath = $file->store('imports');
        $fullPath = storage_path('app/private/' . $storedPath);
        if (!file_exists($fullPath)) {
            $fullPath = storage_path('app/' . $storedPath);
        }

        try {
            $service = new SiswaImportService();
            $rows = $service->parseFile($fullPath, $ext);
        } catch (\Exception $e) {
            // hapus file temp
            Storage::delete($storedPath);
            return back()->withInput()->withErrors(['file' => $e->getMessage()]);
        }

        // Hapus file temp lama jika ada
        $oldPath = session('import_file_path');
        if ($oldPath) { Storage::delete($oldPath); }

        session([
            'import_file_path' => $storedPath,
            'import_preview_rows' => $rows,
            'import_kelas_id' => $request->kelas_id,
            'import_errors' => [],
        ]);

        return redirect()->route('siswa.import.form')->with('success', 'File berhasil dibaca. Periksa data di tabel preview lalu klik Import Semua.');
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'rows' => 'required|array|min:1',
        ], [
            'kelas_id.required' => 'Kelas tujuan wajib dipilih.',
            'rows.required' => 'Tidak ada data untuk diimport.',
        ]);

        $kelasId = $request->kelas_id;
        $rows = $request->rows;
        $errors = [];
        $validRows = [];

        // Kumpulkan untuk cek duplikat dalam file
        $nisInFile = [];
        $emailInFile = [];

        foreach ($rows as $i => $row) {
            $baris = $i + 1;
            $nis = trim($row['nis'] ?? '');
            $nama = trim($row['nama'] ?? '');
            $email = trim($row['email'] ?? '');
            $jk = strtoupper(trim($row['jenis_kelamin'] ?? ''));
            $tgl = trim($row['tanggal_lahir'] ?? '');
            $alamat = trim($row['alamat'] ?? '');

            $rowErrors = [];
            if ($nis === '') { $rowErrors[] = 'NIS wajib diisi.'; }
            if ($nama === '') { $rowErrors[] = 'Nama wajib diisi.'; }
            if ($email === '') { $rowErrors[] = 'Email wajib diisi.'; }
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $rowErrors[] = 'Format email tidak valid.'; }
            if ($jk === '') { $rowErrors[] = 'Jenis kelamin wajib diisi (L/P).'; }
            elseif (!in_array($jk, ['L', 'P'])) { $rowErrors[] = 'Jenis kelamin harus L atau P.'; }
            if ($tgl === '') { $rowErrors[] = 'Tanggal lahir wajib diisi.'; }
            elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) || !strtotime($tgl)) { $rowErrors[] = 'Tanggal lahir harus format YYYY-MM-DD dan valid.'; }
            if ($alamat === '') { $rowErrors[] = 'Alamat wajib diisi.'; }

            // Duplikat dalam file
            if ($nis !== '') {
                if (isset($nisInFile[$nis])) { $rowErrors[] = 'NIS duplikat dalam file (sama dengan baris ' . $nisInFile[$nis] . ').'; }
                else { $nisInFile[$nis] = $baris; }
            }
            if ($email !== '') {
                $emailKey = strtolower($email);
                if (isset($emailInFile[$emailKey])) { $rowErrors[] = 'Email duplikat dalam file (sama dengan baris ' . $emailInFile[$emailKey] . ').'; }
                else { $emailInFile[$emailKey] = $baris; }
            }

            // Duplikat di database
            if ($nis !== '' && Siswa::where('nis', $nis)->exists()) { $rowErrors[] = 'NIS sudah terdaftar di database.'; }
            if ($email !== '') {
                $userLama = User::where('email', $email)->first();

                // Email boleh dipakai jika akun student itu belum punya data siswa
                if ($userLama && ($userLama->role !== 'student' || $userLama->siswa()->exists())) {
                    $rowErrors[] = 'Email sudah terdaftar di database.';
                }
            }

            if (count($rowErrors) > 0) {
                $errors[$i] = $rowErrors;
            }

            $validRows[] = [
                'nis' => $nis, 'nama' => $nama, 'email' => $email,
                'jenis_kelamin' => $jk, 'tanggal_lahir' => $tgl, 'alamat' => $alamat,
            ];
        }

        if (count($errors) > 0) {
            session([
                'import_preview_rows' => $validRows,
                'import_kelas_id' => $kelasId,
                'import_errors' => $errors,
            ]);
            return redirect()->route('siswa.import.form')
                ->withInput()
                ->with('error', 'Ada kesalahan validasi. Perbaiki data yang ditandai merah lalu coba Import Semua lagi.');
        }

        // Simpan dengan transaction
        $akunCsv = [];
        try {
            DB::transaction(function () use ($validRows, $kelasId, &$akunCsv) {
                foreach ($validRows as $row) {
                    $user = User::where('email', $row['email'])->first();

                    if ($user) {
                        // Akun student sudah ada, cukup hubungkan ke data siswa baru
                        $user->update(['nama' => $row['nama']]);
                    } else {
                        $passwordAcak = Str::random(10);

                        $user = User::create([
                            'nama' => $row['nama'],
                            'email' => $row['email'],
                            'password' => Hash::make($passwordAcak),
                            'role' => 'student',
                        ]);

                        $akunCsv[] = ['nama' => $row['nama'], 'email' => $row['email'], 'password' => $passwordAcak];
                    }

                    Siswa::create([
                        'user_id' => $user->id,
                        'kelas_id' => $kelasId,
                        'nis' => $row['nis'],
                        'nama' => $row['nama'],
                        'jenis_kelamin' => $row['jenis_kelamin'],
                        'tanggal_lahir' => $row['tanggal_lahir'],
                        'alamat' => $row['alamat'],
                    ]);
                }
            });
        } catch (\Exception $e) {
            session([
                'import_preview_rows' => $validRows,
                'import_kelas_id' => $kelasId,
                'import_errors' => [],
            ]);
            return redirect()->route('siswa.import.form')->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        // Bersihkan file temp
        $oldPath = session('import_file_path');
        if ($oldPath) { Storage::delete($oldPath); }
        session()->forget(['import_file_path', 'import_preview_rows', 'import_kelas_id', 'import_errors']);

        $jumlahSiswa = count($validRows);

        // Jika tidak ada akun baru, tidak perlu membuat CSV password
        if (count($akunCsv) === 0) {
            return redirect()->route('siswa.index')
                ->with('success', $jumlahSiswa . ' siswa berhasil diimport. Akun student yang sudah ada langsung dihubungkan.');
        }

        // Simpan CSV akun sementara di storage privat (sekali download)
        $token = Str::random(40);
        $csvName = 'akun-siswa-import-' . $token . '.csv';
        $csvPath = 'imports/akun/' . $csvName;
        if (!is_dir(storage_path('app/private/imports/akun'))) { mkdir(storage_path('app/private/imports/akun'), 0755, true); }
        $fullCsvPath = storage_path('app/private/' . $csvPath);
        $fp = fopen($fullCsvPath, 'w');
        fputcsv($fp, ['Nama', 'Email', 'Password Sementara']);
        foreach ($akunCsv as $akun) {
            fputcsv($fp, [$akun['nama'], $akun['email'], $akun['password']]);
        }
        fclose($fp);

        // Simpan token download di session (sekali pakai)
        session(['import_akun_token' => $token, 'import_akun_path' => $csvPath]);

        return redirect()->route('siswa.index')
            ->with('success', $jumlahSiswa . ' siswa berhasil diimport. Silakan unduh CSV akun sementara (hanya bisa sekali).')
            ->with('download_akun_url', route('siswa.import.download-akun', ['token' => $token]));
    }

    public function downloadAkun($token)
    {
        $sessionToken = session('import_akun_token');
        $path = session('import_akun_path');

        if (!$sessionToken || !$path || !hash_equals($sessionToken, $token)) {
            abort(403, 'Link download tidak valid atau sudah digunakan.');
        }

        $fullPath = storage_path('app/private/' . $path);
        if (!file_exists($fullPath)) {
            session()->forget(['import_akun_token', 'import_akun_path']);
            abort(404, 'File tidak ditemukan.');
        }

        // Hapus token session sebelum kirim (sekali pakai)
        session()->forget(['import_akun_token', 'import_akun_path']);

        return response()->download($fullPath, 'akun-siswa-import.csv')->deleteFileAfterSend(true);
    }
}
