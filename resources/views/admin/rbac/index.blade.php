<x-app-layout>
  <div class="container-page space-y-6">
    <div class="flex items-center justify-between">
      <h1
        class="text-3xl md:text-4xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-emerald-500">
        Kelola Pengguna
      </h1>
      @if(session('success'))
        <span class="badge-success px-3 py-1 rounded-lg">{{ session('success') }}</span>
      @endif
    </div>

    <div class="card">
      <div class="card-body">
        <h2 class="text-base font-bold mb-3">Tambah Pengguna</h2>
        <form method="post" action="{{ route('admin.rbac.users.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3"
          autocomplete="off">
          @csrf
          <div class="md:col-span-2">
            <label class="label-text">Nama</label>
            <input name="name" class="input w-full" value="{{ old('name') }}" required autocomplete="off">
            @if($errors->has('name'))
              <p class="text-red-500 text-sm mt-1">{{ $errors->first('name') }}</p>
            @endif
          </div>
          <div class="md:col-span-2">
            <label class="label-text">Email</label>
            <input type="email" name="email" class="input w-full" value="{{ old('email') }}" required
              autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false" inputmode="email">
            @if($errors->has('email'))
              <p class="text-red-500 text-sm mt-1">{{ $errors->first('email') }}</p>
            @endif
          </div>
          <div>
            <label class="label-text block mb-1">Role</label>
            <x-custom-select name="roles" :options="$roles->pluck('name')->toArray()" :selected="old('roles', 'Admin')" class="h-10 text-sm" />
            @if($errors->has('roles'))
              <p class="text-red-500 text-sm mt-1">{{ $errors->first('roles') }}</p>
            @endif
          </div>
          <div class="md:col-span-2" x-data="{ show: false }">
            <label class="label-text">Password</label>
            <div class="relative">
              <input :type="show ? 'text' : 'password'" name="password" class="input w-full pr-10" required autocomplete="new-password">
              <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" tabindex="-1" aria-label="Tampilkan password">
                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
              </button>
            </div>
            @if($errors->has('password'))
              <p class="text-red-500 text-sm mt-1">{{ $errors->first('password') }}</p>
            @endif
          </div>
          <div class="md:col-span-2" x-data="{ show: false }">
            <label class="label-text">Konfirmasi Password</label>
            <div class="relative">
              <input :type="show ? 'text' : 'password'" name="password_confirmation" class="input w-full pr-10" required autocomplete="new-password">
              <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" tabindex="-1" aria-label="Tampilkan password">
                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
              </button>
            </div>
            @if($errors->has('password_confirmation'))
              <p class="text-red-500 text-sm mt-1">{{ $errors->first('password_confirmation') }}</p>
            @endif
          </div>
          <div class="md:col-span-1 flex items-end">
            <button type="submit" class="btn-primary w-full">Simpan</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-body overflow-x-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>Izin Langsung</th>
              <th class="text-right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($users as $u)
              <tr x-data="{ open:false }">
                <td class="font-medium">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->getRoleNames()->implode(', ') ?: '-' }}</td>
                <td>{{ $u->getPermissionNames()->implode(', ') ?: '-' }}</td>
                <td class="text-right space-x-2">
                  <button class="btn-ghost" @click="open=true">Atur</button>
                  <form method="post" action="{{ route('admin.rbac.users.destroy', $u) }}" class="inline"
                    onsubmit="return confirm('Hapus pengguna ini? Tindakan tidak dapat dibatalkan.')">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn-danger">Hapus</button>
                  </form>
                </td>

                <template x-teleport="body">
                  <div x-cloak x-show="open" class="modal" @keydown.escape.window="open=false">
                    <div class="modal-backdrop" @click="open=false"></div>
                    <div class="modal-card w-full max-w-3xl">
                      <div class="card-body">
                        <div class="flex items-center justify-between mb-2">
                          <h3 class="card-title">Edit Pengguna - {{ $u->name }}</h3>
                          <button class="btn-ghost" @click="open=false">Tutup</button>
                        </div>
                        <form method="post" action="{{ route('admin.rbac.users.update', $u) }}" class="space-y-4"
                          autocomplete="off">
                          @csrf
                          @method('put')
                          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                              <label class="label-text">Nama</label>
                              <input name="name" class="input w-full" value="{{ $u->name }}" required autocomplete="off">
                            </div>
                            <div>
                              <label class="label-text">Email</label>
                              <input type="email" name="email" class="input w-full" value="{{ $u->email }}" required
                                autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false"
                                inputmode="email">
                            </div>
                            <div x-data="{ show: false }">
                              <label class="label-text">Password Baru (opsional)</label>
                              <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password" class="input w-full pr-10" autocomplete="new-password">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" tabindex="-1" aria-label="Tampilkan password">
                                  <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                  <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                              </div>
                            </div>
                            <div x-data="{ show: false }">
                              <label class="label-text">Konfirmasi Password</label>
                              <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" class="input w-full pr-10" autocomplete="new-password">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" tabindex="-1" aria-label="Tampilkan password">
                                  <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                  <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                              </div>
                            </div>
                          </div>

                          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                              <h4 class="font-semibold mb-2">Role</h4>
                              <div class="grid grid-cols-1 gap-2">
                                @foreach($roles as $r)
                                  <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" name="roles[]" value="{{ $r->name }}"
                                      class="rounded border-gray-300 dark:border-gray-700" {{ $u->hasRole($r->name) ? 'checked' : '' }}>
                                    <span>{{ $r->name }}</span>
                                  </label>
                                @endforeach
                              </div>
                            </div>
                            <div>
                              <h4 class="font-semibold mb-2">Izin Langsung</h4>
                              <div class="grid grid-cols-1 gap-2 max-h-60 overflow-y-auto pr-2">
                                @foreach($permissions as $p)
                                  <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" name="permissions[]" value="{{ $p->name }}"
                                      class="rounded border-gray-300 dark:border-gray-700" {{ $u->hasPermissionTo($p->name) ? 'checked' : '' }}>
                                    <span>{{ $p->name }}</span>
                                  </label>
                                @endforeach
                              </div>
                            </div>
                          </div>

                          <div class="flex justify-between">
                            <div>
                              @if(session('error'))
                                <span class="text-red-500 text-sm">{{ session('error') }}</span>
                              @endif
                            </div>
                            <div class="flex items-center gap-2">
                              <button type="button" class="btn-ghost" @click="open=false">Batal</button>
                              <button type="submit" class="btn-primary">Simpan</button>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </template>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="p-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="text-xs text-gray-500">Tampilkan</span>
          <select onchange="window.location.href=this.value" class="text-xs border border-gray-200 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300">
            @foreach([10, 20, 50, 100] as $size)
              <option value="{{ request()->fullUrlWithQuery(['per_page' => $size, 'page' => 1]) }}" {{ request('per_page', 20) == $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
          <span class="text-xs text-gray-500">per halaman</span>
        </div>
        <div>{{ $users->links() }}</div>
      </div>
    </div>
  </div>
</x-app-layout>
