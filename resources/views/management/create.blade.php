<x-app-layout>
  <div class="container-page space-y-6">
    <div class="flex items-center justify-between gap-2">
      <h1 class="text-xl md:text-2xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-emerald-500">
        Tambah Kepengurusan
      </h1>
      <a href="{{ route('management.index') }}" class="btn btn-ghost btn-sm text-xs">Kembali</a>
    </div>

    <div class="card max-w-3xl">
      <div class="card-body">
        @if ($errors->any())
          <div class="mb-4 text-sm text-red-500">Terjadi kesalahan. Periksa isian Anda.</div>
        @endif
        <form action="{{ route('management.store') }}" method="post" enctype="multipart/form-data"
          x-data="{ preview:null, pick(e){ const f=e.target.files?.[0]; if(!f) return this.preview=null; const r=new FileReader(); r.onload=()=>this.preview=r.result; r.readAsDataURL(f); } }"
          class="space-y-4">
          @csrf
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
              <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Jabatan <span class="text-red-500">*</span></label>
              <x-custom-select name="jabatan" :options="$roles" placeholder="Pilih jabatan…" required="true" class="h-8 text-xs" />
            </div>
            <div>
              <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Pilih Anggota <span class="text-red-500">*</span></label>
              @php
                $memberOptions = [];
                foreach($members as $m) {
                    $memberOptions[$m->id] = "{$m->nama} — " . ($m->subRanting->nama_sub_ranting ?? '-');
                }
              @endphp
              <x-custom-select name="member_id" :options="$memberOptions" placeholder="Pilih anggota…" searchable="true" required="true" class="h-8 text-xs" />
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-[auto,1fr] gap-4 items-center bg-gray-50/50 dark:bg-gray-800/30 p-3 rounded-xl border border-gray-100 dark:border-gray-800">
            <div>
              <div class="avatar size-16 shadow-sm ring-2 ring-white dark:ring-gray-800">
                <img x-show="preview" :src="preview" alt="Preview" class="avatar-img rounded-lg" />
                <div x-show="!preview" class="avatar-fallback rounded-lg bg-indigo-50 text-indigo-300 text-xs font-bold">FOTO</div>
              </div>
            </div>
            <div class="space-y-1">
              <label class="block text-[10px] font-bold uppercase text-gray-400">Foto (opsional)</label>
              <input type="file" name="photo" accept="image/*" class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 cursor-pointer" @change="pick">
              <p class="text-[9px] text-gray-400 italic">PNG/JPG maks 2MB. Kosongkan untuk inisial.</p>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
            <a href="{{ route('management.index') }}" class="btn btn-ghost btn-sm h-9 min-h-0 text-xs">Batal</a>
            <button type="submit" class="btn btn-success btn-sm h-9 min-h-0 px-8 text-xs font-bold text-white shadow-sm hover:shadow-md transition-all">Simpan Pengurus</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>