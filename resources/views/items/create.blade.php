<x-app-layout>
    @section('header_title', 'Tambah Barang')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden card-premium">
            <div class="p-8 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Informasi Barang Baru</h3>
                <p class="text-sm text-slate-400 font-medium tracking-tight">Lengkapi detail barang di bawah ini untuk menambahkan ke inventaris</p>
            </div>

            <div class="p-8 sm:p-10">
                <form method="POST" action="{{ route('items.store') }}" class="space-y-8">
                    @csrf

                    @if ($errors->any())
                        <div class="p-5 bg-rose-50 border border-rose-100 rounded-2xl animate-shake">
                            <div class="flex items-center gap-3 text-rose-600 mb-3">
                                <i class="fas fa-exclamation-circle text-lg"></i>
                                <span class="font-bold text-sm">Terjadi beberapa kesalahan:</span>
                            </div>
                            <ul class="space-y-1 ml-7 italic">
                                @foreach ($errors->all() as $error)
                                    <li class="text-rose-500 text-xs font-semibold">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2 group">
                            <label for="nama_barang" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 group-focus-within:text-indigo-500 transition-colors">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required 
                                placeholder="Contoh: Laptop Dell Latitude"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700">
                        </div>

                        <div class="space-y-2 group">
                            <label for="kode_barang" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 group-focus-within:text-indigo-500 transition-colors">Kode Barang</label>
                            <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang') }}" required 
                                placeholder="BRG-XXXXX"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700">
                        </div>

                        <div class="space-y-2 group md:col-span-2">
                            <label for="kategori" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 group-focus-within:text-indigo-500 transition-colors">Kategori</label>
                            <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}" required 
                                placeholder="Elektronik, Alat Tulis, Perabot, dll"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700">
                        </div>

                        <div class="space-y-2 group">
                            <label for="rak_simpan" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 group-focus-within:text-indigo-500 transition-colors">Rak Simpan</label>
                            <input type="text" id="rak_simpan" name="rak_simpan" value="{{ old('rak_simpan') }}" required 
                                placeholder="Blok A1, Lantai 2"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700">
                        </div>

                        <div class="space-y-2 group">
                            <label for="stok" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 group-focus-within:text-indigo-500 transition-colors">Stok Awal</label>
                            <div class="relative">
                                <input type="number" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required 
                                    class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700 pr-12">
                                <span class="absolute inset-y-0 right-5 flex items-center text-slate-300 pointer-events-none">Unit</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('items.index') }}" class="px-8 py-3.5 text-slate-400 hover:text-slate-600 font-bold text-sm transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-base shadow-xl shadow-indigo-100 transition-all active:scale-95 group">
                            Simpan Barang <i class="fas fa-check ml-2 opacity-50 text-sm group-hover:opacity-100 transition-opacity"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
