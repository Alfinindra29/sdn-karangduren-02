@extends('layouts.admin')

@section('page_title', 'Kelola Pengguna (User Management)')
@section('page_subtitle', 'Kelola akun admin sekolah yang memiliki akses ke panel kontrol ini.')

@section('admin_content')
    <!-- Actions -->
    <div class="flex justify-between items-center gap-4">
        <button onclick="toggleModal('create-modal')" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl text-sm transition-colors shadow">
            ➕ Tambah Pengguna Baru
        </button>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2 shadow-sm">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Alert Error -->
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-sm font-semibold flex items-center space-x-2 shadow-sm">
            <span>⚠️</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-sm font-semibold space-y-1">
            <span class="block font-bold">Gagal menambahkan pengguna:</span>
            <ul class="list-disc pl-5 text-xs font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Table List -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-200">
                        <th class="p-5">Nama</th>
                        <th class="p-5">Email</th>
                        <th class="p-5">Peran (Role)</th>
                        <th class="p-5">Tanggal Dibuat</th>
                        <th class="p-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-5 font-bold text-slate-900">
                                {{ $user->name }}
                            </td>
                            <td class="p-5 text-slate-500 font-normal">
                                {{ $user->email }}
                            </td>
                            <td class="p-5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->role === 'super_admin' ? 'bg-indigo-50 text-indigo-700' : 'bg-blue-50 text-blue-700' }}">
                                    {{ $user->role === 'super_admin' ? 'Super Admin' : 'Admin Sekolah' }}
                                </span>
                            </td>
                            <td class="p-5 text-slate-400 font-normal">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="p-5 text-right">
                                @if($user->id === auth()->user()->id)
                                    <span class="text-[10px] text-slate-400 italic">Akun Anda</span>
                                @else
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg transition-colors font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-5 border-t border-slate-100 flex justify-center bg-slate-50/50">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Create Modal -->
    <div id="create-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md p-6 sm:p-8 space-y-6 relative">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-base">Tambah Pengguna Baru</h3>
                <button onclick="toggleModal('create-modal')" class="text-slate-400 hover:text-slate-600 font-bold text-lg">×</button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Name -->
                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Nama Lengkap</label>
                    <input type="text" name="name" id="name" required placeholder="Nama lengkap pengguna..." class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                </div>

                <!-- Email -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Alamat Email</label>
                    <input type="email" name="email" id="email" required placeholder="nama@domain.com" class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                </div>

                <!-- Role -->
                <div class="space-y-1.5">
                    <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Peran (Role)</label>
                    <select name="role" id="role" required class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                        <option value="admin">Admin Sekolah</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kata Sandi</label>
                    <input type="password" name="password" id="password" required placeholder="Minimal 6 karakter..." class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                </div>

                <!-- Password Confirmation -->
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ketik ulang kata sandi..." class="block w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none text-xs bg-slate-50 focus:bg-white transition-colors">
                </div>

                <!-- Actions -->
                <div class="pt-4 border-t border-slate-100 flex justify-end space-x-2 text-xs font-semibold">
                    <button type="button" onclick="toggleModal('create-modal')" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 rounded-xl text-slate-700 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl transition-colors shadow">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toggle Script -->
    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.toggle('hidden');
            }
        }
    </script>
@endsection
