<x-app-layout>
    @section('header_title', 'Manajemen Barang')

    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden card-premium">
        <div class="p-8 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Katalog Barang</h3>
                <p class="text-sm text-slate-400 font-medium">Kelola seluruh inventaris barang yang tersedia di sistem</p>
            </div>
            <a href="{{ route('items.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-sm shadow-lg shadow-indigo-100 transition-all active:scale-95">
                <i class="fas fa-plus mr-2"></i> Tambah Barang
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/50 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Detail Barang</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Kategori</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Lokasi Simpan</th>
                        <th class="px-8 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-widest">Stok</th>
                        <th class="px-8 py-5 text-right text-xs font-bold text-slate-400 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                                        <i class="fas fa-cube text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-700 leading-tight mb-1">{{ $item->nama_barang }}</div>
                                        <div class="text-xs font-bold text-slate-400 tracking-wider">#{{ $item->kode_barang }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm font-semibold text-slate-500 flex items-center">
                                    <i class="fas fa-location-dot mr-2 text-slate-300"></i>
                                    {{ $item->rak_simpan }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col items-center">
                                    <span class="text-lg font-bold {{ $item->stok > 0 ? 'text-slate-700' : 'text-rose-500' }}">
                                        {{ $item->stok }}
                                    </span>
                                    @if($item->stok <= 0)
                                        <span class="text-[10px] font-bold text-rose-400 uppercase tracking-tighter">Habis</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2 outline-none">
                                    <a href="{{ route('items.edit', $item->id) }}" class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center hover:bg-sky-600 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                    <form action="{{ route('items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6">
                                        <i class="fas fa-box-open text-4xl"></i>
                                    </div>
                                    <h4 class="text-lg font-bold text-slate-400 mb-1 tracking-tight">Belum Ada Barang</h4>
                                    <p class="text-slate-300 text-sm font-medium mb-6">Mulai tambahkan barang ke dalam katalog Anda</p>
                                    <a href="{{ route('items.create') }}" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-sm shadow-xl shadow-indigo-100">
                                        Tambah Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
