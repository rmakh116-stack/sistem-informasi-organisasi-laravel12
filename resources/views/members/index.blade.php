<x-app-layout>
  <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center gap-2" x-data="{ showReportModal: false }">
        <!-- Report Filter Button -->
        <button @click="showReportModal = true"
            class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide bg-indigo-600 text-white hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg active:scale-95 group">
            <svg class="w-4 h-4 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
            <span>Laporan & Filter</span>
        </button>

        <!-- Report Modal -->
        <template x-teleport="body">
            <div x-cloak x-show="showReportModal" class="modal z-[60]">
                <div class="modal-backdrop bg-gray-900/60 backdrop-blur-md" @click="showReportModal = false"></div>
                <div class="modal-card w-full max-w-md max-h-[calc(100dvh-2rem)] overflow-y-auto animate-fade-up">
                    <div class="card-body p-4 sm:p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-extrabold tracking-tight leading-tight">Export Data Anggota</h3>
                                    <p class="text-[9px] text-gray-500 font-medium uppercase tracking-widest mt-0.5">Filter sebelum mencetak</p>
                                </div>
                            </div>
                            <button class="btn btn-ghost btn-xs btn-circle" @click="showReportModal = false">✕</button>
                        </div>

                        <form x-data="{ format: 'pdf' }" :action="format === 'pdf' ? '{{ route('members.export.pdf') }}' : '{{ route('members.export.excel') }}'" method="GET" class="space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-1.5">
                                <div class="form-control sm:col-span-2">
                                    <label class="label py-0.5"><span class="label-text text-[9px] font-bold uppercase text-gray-400 tracking-wider">Cari Nama / No Induk</span></label>
                                    <input type="text" name="q" class="input input-bordered h-8 text-xs" placeholder="Biarkan kosong untuk semua...">
                                </div>
                                <div class="form-control">
                                    <label class="label py-0.5"><span class="label-text text-[9px] font-bold uppercase text-gray-400 tracking-wider">Pilih Sub Ranting</span></label>
                                    <x-custom-select name="desa" :options="$villages" placeholder="Semua Desa" searchable="true" class="h-8" />
                                </div>
                                <div class="form-control">
                                    <label class="label py-0.5"><span class="label-text text-[9px] font-bold uppercase text-gray-400 tracking-wider">Tingkat</span></label>
                                    <x-custom-select name="tingkat" :options="['1' => 'Tingkat 1', '2' => 'Tingkat 2', '3' => 'Tingkat 3']" placeholder="Semua Tingkat" class="h-8" />
                                </div>
                                <div class="form-control">
                                    <label class="label py-0.5"><span class="label-text text-[9px] font-bold uppercase text-gray-400 tracking-wider">Jenis Kelamin</span></label>
                                    <x-custom-select name="jk" :options="['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']" placeholder="Semua Gender" class="h-8" />
                                </div>
                                <div class="form-control">
                                    <label class="label py-0.5"><span class="label-text text-[9px] font-bold uppercase text-gray-400 tracking-wider">Angkatan</span></label>
                                    <input type="number" name="angkatan" class="input input-bordered h-8 text-xs" placeholder="Angkatan ke...">
                                </div>
                                <div class="form-control sm:col-span-2">
                                    <label class="label py-0.5"><span class="label-text text-[9px] font-bold uppercase text-gray-400 tracking-wider">Tahun Pengesahan</span></label>
                                    @php
                                        $tahunSelectOpts = collect($tahunOptions)->mapWithKeys(fn($y) => [(string)$y => (string)$y])->toArray();
                                    @endphp
                                    <x-custom-select name="tahun" :options="$tahunSelectOpts" placeholder="Semua Tahun" searchable="true" class="h-8" />
                                </div>
                            </div>

                            <div class="form-control">
                                <label class="label py-0.5"><span class="label-text text-[9px] font-bold uppercase text-gray-400 tracking-wider">Pilih Format Laporan</span></label>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" x-model="format" value="pdf" class="peer sr-only">
                                        <div class="p-2.5 rounded-xl border-2 border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 group-hover:border-rose-500/30 peer-checked:border-rose-500 peer-checked:bg-rose-50/10 transition-all flex flex-col items-center gap-1">
                                            <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                            <span class="text-[11px] font-bold">Dokumen PDF</span>
                                        </div>
                                    </label>
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" x-model="format" value="excel" class="peer sr-only">
                                        <div class="p-2.5 rounded-xl border-2 border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 group-hover:border-emerald-500/30 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/10 transition-all flex flex-col items-center gap-1">
                                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            <span class="text-[11px] font-bold">Sheet Excel</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn btn-indigo w-full h-9 gap-2 group">
                                    <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    <span class="text-xs font-bold">Download Laporan Anggota</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </template>

        @can('manage members')
          <a href="{{ route('members.create') }}" class="btn-primary w-full sm:w-auto">Tambah Anggota</a>
        @endcan
      </div>

    @if(session('success'))
      <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        {{ session('error') }}
      </div>
    @endif

    <div class="card">
      <div class="card-body p-3 sm:p-6">
        <form method="get" class="space-y-3 bg-gray-50/50 dark:bg-gray-800/30 p-3 rounded-xl border border-gray-100 dark:border-gray-800 mb-6">
          <div class="flex flex-col md:flex-row gap-2">
            <div class="flex-1">
              <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama atau nomor induk..."
                class="input input-xs w-full h-7 text-[10px]" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:flex gap-2">
              <div class="min-w-0 md:min-w-[120px]">
                <x-custom-select name="desa" :options="$villages" :selected="$desa ?? ''" placeholder="Semua Desa" searchable="true" class="h-7 text-[10px]" />
              </div>
              <div class="min-w-0 md:min-w-[100px]">
                <x-custom-select name="tingkat" :options="['1' => 'Tingkat 1', '2' => 'Tingkat 2', '3' => 'Tingkat 3']" :selected="$tingkat ?? ''" placeholder="Semua Tingkat" class="h-7 text-[10px]" />
              </div>
            </div>
          </div>
          
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center gap-2">
            <div class="min-w-0 sm:min-w-[100px]">
              <x-custom-select name="jk" :options="['Laki-laki', 'Perempuan']" :selected="$jk ?? ''" placeholder="Semua Gender" class="h-7 text-[10px]" />
            </div>

            <input type="number" name="angkatan" min="1" max="1000" value="{{ $angkatan ?? '' }}" placeholder="Angkatan" class="input input-bordered input-xs text-[10px] w-full sm:w-24 h-7 min-h-0 px-2" />

            <div class="min-w-0 sm:min-w-[90px]">
              <x-custom-select name="tahun" :options="$years" :selected="$tahun ?? ''" placeholder="Semua Tahun" searchable="true" class="h-7 text-[10px]" />
            </div>

            <div class="flex gap-1 sm:ml-auto">
              <a href="{{ route('members.index') }}" class="btn btn-ghost btn-sm flex-1 sm:flex-none text-[10px] h-8 min-h-0">Reset</a>
              <button class="btn btn-primary btn-sm flex-1 sm:flex-none text-[10px] h-8 min-h-0 px-4" type="submit">Terapkan Filter</button>
            </div>
          </div>
        </form>

        <div>
          <table class="table member-table">
            <thead>
              <tr>
                <th>Nama / No. Induk</th>
                <th>Sub Ranting</th>
                <th>Jabatan</th>
                <th>Tingkat</th>
                <th>Angkatan / Tahun</th>
                <th>Jenis Kelamin</th>
                <th class="text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($members as $m)
                <tr x-data="{ open:false }">
                  <td class="font-medium" data-label="Anggota">
                    <div>{{ $m->nama }}</div>
                    <div class="text-[10px] text-gray-400">NI: {{ $m->no_induk ?? '-' }}</div>
                  </td>
                  <td data-label="Sub Ranting">{{ $m->sub_ranting_name ?? '-' }}</td>
                  <td data-label="Jabatan">{{ $m->jabatan_name ?? '-' }}</td>
                  <td data-label="Tingkat">{{ $m->tingkat_name ?? '-' }}</td>
                  <td data-label="Angkatan / Tahun">
                    <span class="text-xs font-bold">A-{{ $m->angkatan ?? '-' }}</span>
                    <span class="text-[10px] text-gray-400">/ {{ $m->tahun_pengesahan ?? '-' }}</span>
                  </td>
                  <td data-label="Jenis Kelamin">{{ $m->gender_name ?? '-' }}</td>
                  <td data-label="Aksi" class="text-right whitespace-nowrap">
                    @can('manage members')
                      <button type="button" class="btn-ghost" @click="open=true">Edit</button>
                      <form method="post" action="{{ route('members.destroy', $m) }}" class="inline"
                        onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf @method('delete')
                        <button class="btn-danger">Hapus</button>
                      </form>
                    @endcan
                  </td>

                  <!-- Modal Edit: teleported to <body> to avoid table nesting issues -->
                  <template x-teleport="body">
                    <div x-cloak x-show="open" class="modal" @keydown.escape.window="open=false">
                      <div class="modal-backdrop" @click="open=false"></div>
                      <div class="modal-card w-full max-w-xl">
                        <div class="card-body p-3 md:p-4 max-h-[85vh] overflow-y-auto scrollbar">
                          <div class="flex items-center justify-between mb-2">
                            <h3 class="card-title text-sm font-bold">Edit Anggota</h3>
                            <button class="btn btn-xs btn-ghost btn-circle" @click="open=false">✕</button>
                          </div>
                          <form method="post" action="{{ route('members.update', $m) }}" class="space-y-0"
                            enctype="multipart/form-data">
                            @csrf @method('put')
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                              <!-- Nama -->
                              <div class="sm:col-span-2">
                                <x-input-label for="nama_{{ $m->id }}" :value="'Nama'" class="text-[9px] uppercase font-bold text-gray-400 mb-0.5" />
                                <x-text-input id="nama_{{ $m->id }}" name="nama" type="text" class="block w-full input-xs h-7 text-[10px]" value="{{ $m->nama }}" required />
                              </div>
                              <!-- No. Induk -->
                              <div>
                                <x-input-label for="no_induk_{{ $m->id }}" :value="'No. Induk'" class="text-[9px] uppercase font-bold text-gray-400 mb-0.5" />
                                <x-text-input id="no_induk_{{ $m->id }}" name="no_induk" type="text" required inputmode="numeric" maxlength="4" pattern="[0-9]{4}" class="block w-full input-xs h-7 text-[10px]" value="{{ $m->no_induk }}" />
                              </div>

                              <!-- Angkatan -->
                              <div>
                                <x-input-label for="angkatan_{{ $m->id }}" :value="'Angkatan'" class="text-[9px] uppercase font-bold text-gray-400 mb-0.5" />
                                <x-text-input id="angkatan_{{ $m->id }}" name="angkatan" type="number" min="1" max="1000" class="block w-full input-xs h-7 text-[10px]" value="{{ $m->angkatan }}" placeholder="Angkatan" />
                              </div>
                              <!-- Tahun Pengesahan -->
                              <div>
                                <x-input-label for="thn_pengesahan_{{ $m->id }}" :value="'Thn Pengesahan'" class="text-[9px] uppercase font-bold text-gray-400 block mb-0.5" />
                                <x-custom-select name="tahun_pengesahan" :options="$years" :selected="$m->tahun_pengesahan" searchable="true" placeholder="Pilih" class="h-7 text-[10px]" />
                              </div>
                              <!-- Umur -->
                              <div>
                                <x-input-label for="umur_{{ $m->id }}" :value="'Umur'" class="text-[9px] uppercase font-bold text-gray-400 mb-0.5" />
                                <x-text-input id="umur_{{ $m->id }}" name="umur" type="number" min="0" max="120" class="block w-full input-xs h-7 text-[10px]" value="{{ $m->umur }}" required />
                              </div>

                              <!-- Sub Ranting -->
                              <div class="sm:col-span-2">
                                <x-input-label for="sub_ranting_{{ $m->id }}" :value="'Sub Ranting (Desa)'" class="text-[9px] uppercase font-bold text-gray-400 block mb-0.5" />
                                <x-custom-select name="sub_ranting" :options="$villages" :selected="$m->sub_ranting_name ?? ''" searchable="true" placeholder="Pilih Desa" required="true" class="h-7 text-[10px]" />
                              </div>
                              <!-- Tingkat -->
                              <div>
                                <x-input-label for="tingkat_{{ $m->id }}" :value="'Tingkat'" class="text-[9px] uppercase font-bold text-gray-400 block mb-0.5" />
                                <x-custom-select name="tingkat" :options="['1' => 'Tingkat 1', '2' => 'Tingkat 2', '3' => 'Tingkat 3']" :selected="$m->tingkat_name ?? ''" placeholder="Pilih Tingkat" required="true" class="h-7 text-[10px]" />
                              </div>

                              <!-- Jabatan -->
                              <div class="sm:col-span-2">
                                <x-input-label for="jabatan_{{ $m->id }}" :value="'Jabatan'" class="text-[9px] uppercase font-bold text-gray-400 block mb-0.5" />
                                <x-custom-select name="jabatan" :options="['' => 'Warga (Anggota Biasa)'] + array_combine($positions, $positions)" :selected="$m->jabatan_name ?? ''" placeholder="Warga (Biasa)" class="h-7 text-[10px]" />
                              </div>
                              <!-- Jenis Kelamin -->
                              <div>
                                <x-input-label for="jk_{{ $m->id }}" :value="'Gender'" class="text-[9px] uppercase font-bold text-gray-400 block mb-0.5" />
                                <x-custom-select name="jenis_kelamin" :options="['Laki-laki', 'Perempuan']" :selected="$m->gender_name ?? ''" placeholder="Pilih" required="true" class="h-7 text-[10px]" />
                              </div>
                              
                              <!-- Update Foto -->
                              <div class="sm:col-span-3 flex items-center justify-between bg-gray-50 dark:bg-gray-800 p-1.5 px-2 rounded-lg border border-dashed border-gray-300 dark:border-gray-700 mt-1">
                                <div>
                                  <label class="block text-[9px] font-bold uppercase text-gray-400 leading-none">Update Foto</label>
                                  <p class="text-[8px] text-gray-400 italic leading-none mt-0.5">Biarkan kosong jika tetap</p>
                                </div>
                                <input type="file" name="photo_pengurus" accept="image/*" class="block w-full text-[9px] text-gray-500 dark:text-gray-400 file:mr-2 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-[9px] file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-900/50 file:text-indigo-600 dark:file:text-indigo-400 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-900 cursor-pointer max-w-[160px]" />
                              </div>
                            </div>
                            
                            <div class="form-actions pt-3 mt-3 border-t border-gray-100 dark:border-gray-800 flex justify-end">
                              <button type="submit" class="btn btn-success btn-sm h-8 min-h-0 px-6 text-[11px] font-bold text-white shadow-sm hover:shadow-md transition-all">Simpan Perubahan</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </template>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-gray-500 py-6">Belum ada data anggota.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-center gap-2">
            <span class="text-xs text-gray-500">Tampilkan</span>
            <select onchange="window.location.href=this.value" class="text-xs border border-gray-200 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300">
              @foreach([10, 25, 50, 100] as $size)
                <option value="{{ request()->fullUrlWithQuery(['per_page' => $size, 'page' => 1]) }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>{{ $size }}</option>
              @endforeach
            </select>
            <span class="text-xs text-gray-500">per halaman</span>
          </div>
          <div class="w-full overflow-x-auto sm:w-auto">{{ $members->links() }}</div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
