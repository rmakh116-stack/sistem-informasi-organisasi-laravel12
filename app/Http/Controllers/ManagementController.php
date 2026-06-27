<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Member;
use App\Models\Management;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ManagementController extends Controller
{
    public function index()
    {
        $totalMembers = Member::count();

        // Normalized: Join with sub_ranting table
        $perRayon = Member::join('sub_ranting', 'anggota.sub_ranting_id', '=', 'sub_ranting.id')
            ->select('sub_ranting.nama_sub_ranting as rayon', DB::raw('COUNT(*) as total'))
            ->groupBy('sub_ranting.nama_sub_ranting')
            ->orderBy('sub_ranting.nama_sub_ranting')
            ->get();

        // Normalized: Join with tingkat table
        $perTingkat = Member::join('tingkat', 'anggota.tingkat_id', '=', 'tingkat.id')
            ->select('tingkat.nama_tingkat as tingkat', DB::raw('COUNT(*) as total'))
            ->groupBy('tingkat.nama_tingkat')
            ->orderBy('tingkat.nama_tingkat')
            ->get();

        // Normalized: Join with jenis_kelamin table
        $perGender = Member::join('jenis_kelamin', 'anggota.jenis_kelamin_id', '=', 'jenis_kelamin.id')
            ->select('jenis_kelamin.nama as jenis_kelamin', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_kelamin.nama')
            ->orderBy('jenis_kelamin.nama')
            ->get();

        // Struktur organisasi tingkat ranting (dinamis via kolom 'jabatan')
        $orgColumns = [
            ['title' => 'Sekretariat', 'roles' => ['Sekretaris I', 'Sekretaris II', 'Bendahara', 'Wakil Ketua Ranting', 'Wakil Ketua']],
            ['title' => 'Humas', 'roles' => ['Ketua Bidang Humas', 'Anggota Humas I', 'Anggota Humas II', 'Anggota Humas III']],
            ['title' => 'Dewan Teknik', 'roles' => ['Ketua Dewan Teknik', 'Anggota Dewan Teknik I', 'Anggota Dewan Teknik II']],
            ['title' => 'Keagamaan', 'roles' => ['Ketua Bidang Keagamaan', 'Anggota Keagamaan I', 'Anggota Keagamaan II', 'Anggota Keagamaan III']],
            ['title' => 'Keamanan', 'roles' => ['Ketua Bidang Keamanan', 'Anggota Keamanan I', 'Anggota Keamanan II', 'Anggota Keamanan III', 'Anggota Keamanan IV']],
            ['title' => 'Wirausaha', 'roles' => ['Ketua Bidang Kewirausahaan', 'Anggota Kewirausahaan I', 'Anggota Kewirausahaan II']],
        ];

        $allRoles = ['Penasehat', 'Ketua Ranting', 'Wakil Ketua Ranting', 'Wakil Ketua'];
        foreach ($orgColumns as $c) {
            foreach ($c['roles'] as $r)
                $allRoles[] = $r;
        }

        // Prefer data dari tabel kepengurusan jika ada; fallback ke kolom jabatan di members
        $membersByRole = collect();
        $orgAdvisor = null;
        $orgTop = null;
        $orgDeputy = null;

        if (Schema::hasTable('managements')) {
            // Ambil dari tabel managements dan join ke anggota untuk nama & rayon
            $mg = Management::with('member.subRanting')
                ->whereIn('jabatan', array_unique($allRoles))
                ->get()
                ->groupBy('jabatan')
                ->map(function ($group) {
                    return $group->map(function ($item) {
                        return (object) [
                            'nama' => optional($item->member)->nama,
                            'rayon' => optional($item->member->subRanting)->nama_sub_ranting,
                            'no_induk' => optional($item->member)->no_induk,
                            'photo' => $item->photo_path,
                        ];
                    });
                });

            $membersByRole = $mg;
            $orgAdvisor = optional($membersByRole->get('Penasehat'))->first();
            $orgTop = optional($membersByRole->get('Ketua Ranting'))->first();
            $orgDeputy = optional($membersByRole->get('Wakil Ketua Ranting'))->first()
                ?? optional($membersByRole->get('Wakil Ketua'))->first();
        } elseif (Schema::hasColumn('anggota', 'jabatan_id')) {
            // Legacy normalized anggota table path.
            $membersByRole = Member::with('jabatan')
                ->whereHas('jabatan', function ($q) use ($allRoles) {
                    $q->whereIn('nama_jabatan', array_unique($allRoles));
                })
                ->get()
                ->groupBy(fn($m) => $m->jabatan->nama_jabatan);

            $orgAdvisor = optional($membersByRole->get('Penasehat'))->first();
            $orgTop = optional($membersByRole->get('Ketua Ranting'))->first();
            $orgDeputy = optional($membersByRole->get('Wakil Ketua Ranting'))->first()
                ?? optional($membersByRole->get('Wakil Ketua'))->first();
        }

        // Daftar pengurus (untuk tabel simple elegan) — paginated
        $pengurus = Schema::hasTable('managements')
            ? Management::with(['member.subRanting', 'member.tingkat', 'member.jenisKelamin'])->orderBy('jabatan')->paginate(min((int) request('per_page', 15), 100))->withQueryString()
            : new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);

        // Anggota terdistribusi per Sub Ranting (untuk tabel di bawah struktur)
        $anggotaPerSubRanting = Member::with(['subRanting', 'tingkat', 'jenisKelamin'])
            ->whereNotNull('sub_ranting_id')
            ->orderBy('sub_ranting_id')
            ->orderBy('nama')
            ->get()
            ->groupBy(fn($m) => optional($m->subRanting)->nama_sub_ranting ?? 'Tanpa Sub Ranting');

        return view('management.index', [
            'totalMembers' => $totalMembers,
            'perRayon' => $perRayon,
            'perTingkat' => $perTingkat,
            'perGender' => $perGender,
            'orgAdvisor' => $orgAdvisor,
            'orgTop' => $orgTop,
            'orgDeputy' => $orgDeputy,
            'orgColumns' => $orgColumns,
            'membersByRole' => $membersByRole,
            'pengurus' => $pengurus,
            'anggotaPerSubRanting' => $anggotaPerSubRanting,
        ]);
    }

    public function create()
    {
        // Pilihan jabatan dari struktur
        $orgColumns = [
            ['title' => 'Pelindung / Penasehat', 'roles' => ['Penasehat']],
            ['title' => 'Inti', 'roles' => ['Ketua Ranting', 'Wakil Ketua', 'Bendahara', 'Sekretaris I', 'Sekretaris II']],
            ['title' => 'Humas', 'roles' => ['Ketua Bidang Humas', 'Anggota Humas I', 'Anggota Humas II', 'Anggota Humas III']],
            ['title' => 'Dewan Teknik', 'roles' => ['Ketua Dewan Teknik', 'Anggota Dewan Teknik I', 'Anggota Dewan Teknik II']],
            ['title' => 'Keagamaan', 'roles' => ['Ketua Bidang Keagamaan', 'Anggota Keagamaan I', 'Anggota Keagamaan II', 'Anggota Keagamaan III']],
            ['title' => 'Keamanan', 'roles' => ['Ketua Bidang Keamanan', 'Anggota Keamanan I', 'Anggota Keamanan II', 'Anggota Keamanan III', 'Anggota Keamanan IV']],
            ['title' => 'Kewirausahaan', 'roles' => ['Ketua Bidang Kewirausahaan', 'Anggota Kewirausahaan I', 'Anggota Kewirausahaan II']],
        ];
        $roles = collect($orgColumns)->flatMap(fn($c) => $c['roles'])->values();
        $members = Member::with('subRanting')->orderBy('nama')->get();

        return view('management.create', compact('roles', 'members'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:anggota,id'],
            'jabatan' => ['required', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $member = Member::with('subRanting')->findOrFail($data['member_id']);
        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('management', 'public');
        }

        // Set satu orang per jabatan; jika jabatan sudah ada, timpa
        $mg = Management::firstOrNew(['jabatan' => $data['jabatan']]);
        $mg->member_id = $member->id;

        // Old columns might exist but we prefer relations.
        if (Schema::hasColumn('managements', 'sub_ranting')) {
            $mg->sub_ranting = $member->subRanting->nama_sub_ranting ?? '';
        } elseif (Schema::hasColumn('managements', 'rayon')) {
            $mg->rayon = $member->subRanting->nama_sub_ranting ?? '';
        }

        if ($path && Schema::hasColumn('managements', 'photo_path')) {
            $mg->photo_path = $path;
        }
        $mg->save();

        return redirect()->route('management.index')->with('success', 'Pengurus berhasil disimpan.');
    }

    public function update(Request $request, Management $management)
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:anggota,id'],
            'jabatan' => ['required', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $member = Member::with('subRanting')->findOrFail($data['member_id']);

        $management->member_id = $member->id;
        $management->jabatan = $data['jabatan'];

        if (Schema::hasColumn('managements', 'sub_ranting')) {
            $management->sub_ranting = $member->subRanting->nama_sub_ranting ?? '';
        } elseif (Schema::hasColumn('managements', 'rayon')) {
            $management->rayon = $member->subRanting->nama_sub_ranting ?? '';
        }

        if ($request->hasFile('photo') && Schema::hasColumn('managements', 'photo_path')) {
            // Hapus foto lama jika ada
            if ($management->photo_path) {
                Storage::disk('public')->delete($management->photo_path);
            }
            $management->photo_path = $request->file('photo')->store('management', 'public');
        }

        $management->save();

        return redirect()->route('management.index')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Management $management)
    {
        // Hapus foto jika ada
        if ($management->photo_path) {
            Storage::disk('public')->delete($management->photo_path);
        }

        $management->delete();

        return back()->with('success', 'Pengurus berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $jabatan = $request->query('jabatan');
        
        $query = Management::with(['member.subRanting', 'member.tingkat', 'member.jenisKelamin']);
        
        if ($jabatan) {
            $query->where('jabatan', $jabatan);
        }

        $pengurus = $query->orderBy('jabatan')->get();

        $pdf = Pdf::loadView('management.pdf', compact('pengurus', 'jabatan'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-pengurus-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['jabatan']);
        return Excel::download(new \App\Exports\ManagementExport($filters), 'laporan-pengurus-' . now()->format('Y-m-d') . '.xlsx');
    }
}
