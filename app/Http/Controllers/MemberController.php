<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SubRanting;
use App\Models\Jabatan;
use App\Models\Tingkat;
use App\Models\JenisKelamin;
use App\Models\CashTransaction;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class MemberController extends Controller
{
    private const POSITIONS = [
        'Penasehat',
        'Ketua Ranting', 'Wakil Ketua', 'Bendahara', 
        'Sekretaris I', 'Sekretaris II',
        'Ketua Bidang Humas', 'Anggota Humas I', 'Anggota Humas II', 'Anggota Humas III',
        'Ketua Dewan Teknik', 'Anggota Dewan Teknik I', 'Anggota Dewan Teknik II',
        'Ketua Bidang Keagamaan', 'Anggota Keagamaan I', 'Anggota Keagamaan II', 'Anggota Keagamaan III',
        'Ketua Bidang Keamanan', 'Anggota Keamanan I', 'Anggota Keamanan II', 'Anggota Keamanan III', 'Anggota Keamanan IV',
        'Ketua Bidang Kewirausahaan', 'Anggota Kewirausahaan I', 'Anggota Kewirausahaan II'
    ];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $desa = $request->query('desa');
        $tingkat = $request->query('tingkat');
        $jk = $request->query('jk');
        $angkatan = $request->query('angkatan');
        $tahun = $request->query('tahun');

        $villages = SubRanting::whereHas('members')
            ->orderBy('nama_sub_ranting')
            ->pluck('nama_sub_ranting')
            ->toArray();
        $tahunOptions = Member::leftJoin('sub_ranting', 'anggota.sub_ranting_id', '=', 'sub_ranting.id')
            ->whereNotNull('anggota.tahun_pengesahan')
            ->distinct()
            ->orderByDesc('anggota.tahun_pengesahan')
            ->pluck('anggota.tahun_pengesahan')
            ->toArray();
        $generations = range(1, 100);
        $years = range(date('Y'), 1970);
        $positions = self::POSITIONS;

        $members = Member::leftJoin('sub_ranting', 'anggota.sub_ranting_id', '=', 'sub_ranting.id')
            ->leftJoin('jabatan', 'anggota.jabatan_id', '=', 'jabatan.id')
            ->leftJoin('tingkat', 'anggota.tingkat_id', '=', 'tingkat.id')
            ->leftJoin('jenis_kelamin', 'anggota.jenis_kelamin_id', '=', 'jenis_kelamin.id')
            ->select('anggota.*', 
                'sub_ranting.nama_sub_ranting as sub_ranting_name',
                'jabatan.nama_jabatan as jabatan_name',
                'tingkat.nama_tingkat as tingkat_name',
                'jenis_kelamin.nama as gender_name'
            )
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function($sq) use ($q) {
                    $sq->where('anggota.nama', 'like', "%$q%")
                      ->orWhere('anggota.no_induk', 'like', "%$q%");
                });
            })
            ->when($desa, function ($query) use ($desa) {
                $query->where('sub_ranting.nama_sub_ranting', $desa);
            })
            ->when($tingkat, function ($query) use ($tingkat) {
                $query->where('tingkat.nama_tingkat', $tingkat);
            })
            ->when($jk, function ($query) use ($jk) {
                $query->where('jenis_kelamin.nama', $jk);
            })
            ->when($angkatan, function ($query) use ($angkatan) {
                $query->where('anggota.angkatan', $angkatan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->where('anggota.tahun_pengesahan', $tahun);
            })
            ->orderByDesc('anggota.id')
            ->paginate(min((int) $request->query('per_page', 10), 100))
            ->withQueryString();

        return view('members.index', compact(
            'members', 'q', 'desa', 'tingkat', 'jk', 'angkatan', 'tahun', 
            'villages', 'generations', 'years', 'positions', 'tahunOptions'
        ));
    }

    public function create()
    {
        $villages = config('org.villages');
        $generations = range(1, 100);
        $years = range(date('Y'), 1970);
        $positions = self::POSITIONS;
        return view('members.create', compact('villages', 'generations', 'years', 'positions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'no_induk' => ['required', 'digits:4', 'unique:anggota,no_induk'],
            'angkatan' => ['nullable', 'string', 'max:100'],
            'tahun_pengesahan' => ['nullable', 'string', 'max:100'],
            'sub_ranting' => ['required', 'string', 'max:100', Rule::in(config('org.villages'))],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'tingkat' => ['required', 'string'],
            'umur' => ['required', 'integer', 'min:0', 'max:120'],
            'jenis_kelamin' => ['required', 'string'],
            'photo_pengurus' => ['nullable', 'image', 'max:2048'],
        ]);

        try {
            $member = DB::transaction(function () use ($data) {
                return Member::create([
                    'nama' => $data['nama'],
                    'no_induk' => $data['no_induk'] ?? null,
                    'angkatan' => $data['angkatan'] ?? null,
                    'tahun_pengesahan' => $data['tahun_pengesahan'] ?? null,
                    'sub_ranting_id' => $this->resolveSubRantingId($data['sub_ranting']),
                    'jabatan_id' => $this->resolveJabatanId($data['jabatan'] ?? null),
                    'tingkat_id' => $this->resolveTingkatId($data['tingkat']),
                    'umur' => $data['umur'],
                    'jenis_kelamin_id' => $this->resolveJenisKelaminId($data['jenis_kelamin']),
                ]);
            });

            $warning = $this->syncManagementSafely($member, $request, $data['jabatan'] ?? null);

            $redirect = redirect()->route('members.create')
                ->with('success', 'Anggota berhasil ditambahkan.');

            if ($warning) {
                $redirect->with('warning', $warning);
            }

            return $redirect;
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Data anggota gagal disimpan. Periksa input lalu coba lagi.');
        }
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'no_induk' => [
                'required',
                'digits:4',
                Rule::unique('anggota', 'no_induk')->ignore($member->id),
            ],
            'angkatan' => ['nullable', 'string', 'max:100'],
            'tahun_pengesahan' => ['nullable', 'string', 'max:100'],
            'sub_ranting' => ['required', 'string', 'max:100', Rule::in(config('org.villages'))],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'tingkat' => ['required', 'string'],
            'umur' => ['required', 'integer', 'min:0', 'max:120'],
            'jenis_kelamin' => ['required', 'string'],
            'photo_pengurus' => ['nullable', 'image', 'max:2048'],
        ]);

        try {
            DB::transaction(function () use ($data, $member, $request) {
                $member->update([
                    'nama' => $data['nama'],
                    'no_induk' => $data['no_induk'] ?? null,
                    'angkatan' => $data['angkatan'] ?? null,
                    'tahun_pengesahan' => $data['tahun_pengesahan'] ?? null,
                    'sub_ranting_id' => $this->resolveSubRantingId($data['sub_ranting']),
                    'jabatan_id' => $this->resolveJabatanId($data['jabatan'] ?? null),
                    'tingkat_id' => $this->resolveTingkatId($data['tingkat']),
                    'umur' => $data['umur'],
                    'jenis_kelamin_id' => $this->resolveJenisKelaminId($data['jenis_kelamin']),
                ]);

                $this->syncManagement(
                    $member->fresh(),
                    $request,
                    $data['jabatan'] ?? null
                );
            });

            return back()->with('success', 'Data anggota dan seluruh data terkait berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Data anggota gagal diperbarui. Periksa input lalu coba lagi.');
        }
    }

    public function destroy(Member $member)
    {
        // Prevent deleting members that are referenced by cash transactions.
        if (Schema::hasTable('uang_kas')) {
            $kasCount = CashTransaction::where('anggota_id', $member->id)->count();
            if ($kasCount > 0) {
                return back()->with(
                    'error',
                    "Anggota tidak bisa dihapus karena masih dipakai di {$kasCount} transaksi kas."
                );
            }
        }

        try {
            $member->delete();
            return back()->with('success', 'Anggota dihapus.');
        } catch (QueryException $e) {
            // MySQL/MariaDB FK violation error code: 1451
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                return back()->with(
                    'error',
                    'Anggota tidak bisa dihapus karena masih terhubung dengan data lain.'
                );
            }

            throw $e;
        }
    }

    private function syncManagementSafely($member, $request, $jabatan): ?string
    {
        try {
            $this->syncManagement($member, $request, $jabatan);

            return null;
        } catch (Throwable $e) {
            report($e);

            return 'Anggota berhasil disimpan, tetapi sinkronisasi data pengurus gagal.';
        }
    }

    private function syncManagement($member, $request, $jabatan): void
    {
        if (Schema::hasTable('managements')) {
            $jabatan = trim((string) ($jabatan ?? ''));
            if ($jabatan !== '') {
                $path = null;
                if ($request->hasFile('photo_pengurus')) {
                    $path = $request->file('photo_pengurus')->store('management', 'public');
                }

                // Reload relationship to ensure we have the latest name
                $member->load('subRanting');
                $subRantingName = $member->subRanting->nama_sub_ranting ?? '';

                $payload = ['member_id' => $member->id];

                if (Schema::hasColumn('managements', 'sub_ranting')) {
                    $payload['sub_ranting'] = $subRantingName;
                }
                if (Schema::hasColumn('managements', 'rayon')) {
                    $payload['rayon'] = $subRantingName;
                }

                if ($path && Schema::hasColumn('managements', 'photo_path')) {
                    $payload['photo_path'] = $path;
                }

                \App\Models\Management::updateOrCreate(
                    ['member_id' => $member->id],
                    array_merge($payload, ['jabatan' => $jabatan])
                );
            } else {
                \App\Models\Management::where('member_id', $member->id)->delete();
            }
        }
    }

    private function resolveSubRantingId(string $subRanting): int
    {
        return SubRanting::firstOrCreate([
            'nama_sub_ranting' => trim($subRanting),
        ])->id;
    }

    private function resolveJabatanId(?string $jabatan): int
    {
        $namaJabatan = trim((string) $jabatan);

        if ($namaJabatan === '') {
            $namaJabatan = 'Anggota';
        }

        return Jabatan::firstOrCreate([
            'nama_jabatan' => $namaJabatan,
        ])->id;
    }

    private function resolveTingkatId(string $tingkat): int
    {
        return Tingkat::firstOrCreate([
            'nama_tingkat' => trim($tingkat),
        ])->id;
    }

    private function resolveJenisKelaminId(string $jenisKelamin): int
    {
        return JenisKelamin::firstOrCreate([
            'nama' => trim($jenisKelamin),
        ])->id;
    }

    public function exportPdf(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $desa = $request->query('desa');
        $tingkat = $request->query('tingkat');
        $jk = $request->query('jk');
        $angkatan = $request->query('angkatan');
        $tahun = $request->query('tahun');

        $query = Member::leftJoin('sub_ranting', 'anggota.sub_ranting_id', '=', 'sub_ranting.id')
            ->leftJoin('jabatan', 'anggota.jabatan_id', '=', 'jabatan.id')
            ->leftJoin('tingkat', 'anggota.tingkat_id', '=', 'tingkat.id')
            ->leftJoin('jenis_kelamin', 'anggota.jenis_kelamin_id', '=', 'jenis_kelamin.id')
            ->select('anggota.*', 
                'sub_ranting.nama_sub_ranting as sub_ranting_name',
                'jabatan.nama_jabatan as jabatan_name',
                'tingkat.nama_tingkat as tingkat_name',
                'jenis_kelamin.nama as gender_name'
            );

        if ($q !== '') {
            $query->where(function($sq) use ($q) {
                $sq->where('anggota.nama', 'like', "%$q%")
                  ->orWhere('anggota.no_induk', 'like', "%$q%");
            });
        }
        if ($desa) $query->where('sub_ranting.nama_sub_ranting', $desa);
        if ($tingkat) $query->where('tingkat.nama_tingkat', $tingkat);
        if ($jk) $query->where('jenis_kelamin.nama', $jk);
        if ($angkatan) $query->where('anggota.angkatan', $angkatan);
        if ($tahun) $query->where('anggota.tahun_pengesahan', $tahun);

        $members = $query->orderBy('anggota.nama')->get();

        $pdf = Pdf::loadView('members.pdf', compact('members', 'desa', 'tingkat', 'tahun', 'jk'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('data-anggota-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['q', 'desa', 'tingkat', 'jk', 'angkatan', 'tahun']);
        return Excel::download(new \App\Exports\MemberExport($filters), 'data-anggota-' . now()->format('Y-m-d') . '.xlsx');
    }
}
