<x-app-layout>
  <div class="container-page px-0 py-1 sm:p-2 min-h-[calc(100dvh-5rem)] md:h-[calc(100vh-4rem)] md:overflow-hidden flex flex-col">
    <div
      class="w-full max-w-5xl mx-auto flex-1 flex flex-col min-h-0 bg-white dark:bg-gray-950 rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
      <!-- Header -->
      <div
        class="px-3 sm:px-4 py-3 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between gap-3 shrink-0 bg-gray-50/50 dark:bg-gray-900/50">
        <div>
          <h1 class="text-lg font-bold tracking-tight">Tambah Anggota</h1>
        </div>
        <a href="{{ route('members.index') }}" class="btn btn-xs btn-ghost gap-1">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          Lihat Daftar
        </a>
      </div>

      <!-- Scrollable Form Body -->
      <div class="flex-1 md:overflow-y-auto p-3 sm:p-4 custom-scrollbar" x-data="{ 
              jabatan: @js(old('jabatan', '')), 
              preview: null, 
              pick(e) { 
                  const f = e.target.files?.[0]; 
                  if(!f) { this.preview = null; return; } 
                  const r = new FileReader(); 
                  r.onload = () => this.preview = r.result; 
                  r.readAsDataURL(f); 
              } 
          }">

        <form method="post" action="{{ route('members.store') }}" enctype="multipart/form-data" class="space-y-4">
          @csrf

          @if(session('success'))
            <div
              class="bg-emerald-50 dark:bg-emerald-900/10 text-emerald-600 dark:text-emerald-400 px-3 py-2 rounded-lg text-xs flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span>{{ session('success') }}</span>
            </div>
          @endif

          @if(session('warning'))
            <div
              class="bg-amber-50 dark:bg-amber-900/10 text-amber-700 dark:text-amber-300 px-3 py-2 rounded-lg text-xs">
              <span>{{ session('warning') }}</span>
            </div>
          @endif

          @if(session('error'))
            <div
              class="bg-rose-50 dark:bg-rose-900/10 text-rose-600 dark:text-rose-400 px-3 py-2 rounded-lg text-xs">
              <span>{{ session('error') }}</span>
            </div>
          @endif

          <!-- Grid Layout Input -->
          <div class="grid grid-cols-12 gap-3">
            <!-- Nama: 4 cols -->
            <div class="col-span-12 md:col-span-4">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1">Nama Lengkap <span
                  class="text-rose-500">*</span></label>
              <input name="nama" type="text" class="input input-sm w-full text-xs" placeholder="Nama sesuai KTP..."
                value="{{ old('nama') }}" required />
              <x-input-error :messages="$errors->get('nama')" class="mt-0.5 text-[9px]" />
            </div>

            <!-- No. Induk: 4 cols -->
            <div class="col-span-12 md:col-span-4">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1">No. Induk <span
                  class="text-rose-500">*</span></label>
              <input name="no_induk" type="text" required inputmode="numeric" maxlength="4" pattern="[0-9]{4}"
                class="input input-sm w-full text-xs" placeholder="Contoh: 0001"
                value="{{ old('no_induk') }}" />
              <x-input-error :messages="$errors->get('no_induk')" class="mt-0.5 text-[9px]" />
            </div>

            <!-- Angkatan: 2 cols -->
            <div class="col-span-6 md:col-span-2">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1">Angkatan</label>
              <input type="number" name="angkatan" min="1" max="1000" class="input input-sm w-full text-xs h-8" placeholder="Angka..." value="{{ old('angkatan') }}" />
              <x-input-error :messages="$errors->get('angkatan')" class="mt-0.5 text-[9px]" />
            </div>

            <!-- Tahun Pengesahan: 2 cols -->
            <div class="col-span-6 md:col-span-2">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1 block">Thn Pengesahan</label>
              <x-custom-select name="tahun_pengesahan" :options="$years" searchable="true" placeholder="Pilih" />
              <x-input-error :messages="$errors->get('tahun_pengesahan')" class="mt-0.5 text-[9px]" />
            </div>

            <!-- Row 2 -->
            <!-- Sub Ranting: 4 cols -->
            <div class="col-span-12 md:col-span-4">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1 block">Sub Ranting (Desa) <span class="text-rose-500">*</span></label>
              <x-custom-select name="sub_ranting" :options="$villages" searchable="true" placeholder="Pilih Desa" required="true" />
              <x-input-error :messages="$errors->get('sub_ranting')" class="mt-0.5 text-[9px]" />
            </div>

            <!-- Tingkat: 2 cols -->
            <div class="col-span-6 md:col-span-2">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1 block">Tingkat <span class="text-rose-500">*</span></label>
              <x-custom-select name="tingkat" :options="['1' => 'Tingkat 1', '2' => 'Tingkat 2', '3' => 'Tingkat 3']" placeholder="Pilih" required="true" />
              <x-input-error :messages="$errors->get('tingkat')" class="mt-0.5 text-[9px]" />
            </div>

            <!-- Umur: 2 cols -->
            <div class="col-span-6 md:col-span-2">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1">Umur <span
                  class="text-rose-500">*</span></label>
              <div class="relative">
                <input name="umur" type="number" min="0" max="100" class="input input-sm w-full text-xs pr-8 h-8"
                  placeholder="0" value="{{ old('umur') }}" required />
                <span class="absolute right-2 top-1.5 text-[9px] text-gray-400">Thn</span>
              </div>
            </div>

            <!-- Jenis Kelamin: 4 cols -->
            <div class="col-span-12 md:col-span-4">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1 block">Gender <span class="text-rose-500">*</span></label>
              <x-custom-select name="jenis_kelamin" :options="['Laki-laki', 'Perempuan']" placeholder="Pilih" required="true" />
            </div>

            <!-- Row 3 -->
            <!-- Jabatan: 4 cols -->
            <div class="col-span-12 md:col-span-4">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-1 block">Jabatan</label>
              <x-custom-select name="jabatan" :options="['' => 'Warga (Anggota Biasa)'] + array_combine($positions, $positions)" placeholder="Warga (Anggota Biasa)" xModel="jabatan" />
              <x-input-error :messages="$errors->get('jabatan')" class="mt-0.5 text-[9px]" />
            </div>
          </div>

          <!-- Foto Input (Conditional) -->
          <div x-show="(jabatan||'').trim() !== ''" x-transition
            class="p-3 bg-gray-50/80 dark:bg-gray-900/50 rounded-lg border border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <div class="relative group shrink-0">
              <div
                class="size-12 rounded-lg bg-white dark:bg-gray-800 border border-dashed border-gray-300 dark:border-gray-700 flex items-center justify-center overflow-hidden">
                <template x-if="preview"><img :src="preview" class="w-full h-full object-cover" /></template>
                <template x-if="!preview"><svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg></template>
              </div>
            </div>
            <div class="flex-1 min-w-0 w-full">
              <label class="label-text text-[10px] font-bold uppercase text-gray-400 mb-0.5 block">Upload Foto</label>
              <input type="file" name="photo_pengurus" accept="image/*"
                class="block w-full max-w-full file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[9px] file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 text-[10px] text-gray-500"
                @change="pick">
              <x-input-error :messages="$errors->get('photo_pengurus')" class="mt-1 text-[9px]" />
            </div>
          </div>

          <!-- Sticky Footer Action -->
          <div class="pt-2 flex justify-end gap-2 border-t border-gray-100 dark:border-gray-800">
            <button type="submit" class="btn btn-sm btn-accent btn-shine w-full sm:w-auto shadow-md text-xs px-6">
              Simpan Data
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>
