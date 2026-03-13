<x-app-layout>
    @section('header_title', 'Buat Peminjaman')

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden card-premium">
            <div class="p-8 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Formulir Peminjaman</h3>
                <p class="text-sm text-slate-400 font-medium tracking-tight">Pilih barang dan tentukan tanggal peminjaman unit</p>
            </div>

            <div class="p-8 sm:p-10">
                <form method="POST" action="{{ route('transactions.store') }}" class="space-y-8">
                    @csrf

                    @if ($errors->any())
                        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl text-xs font-bold flex items-center gap-3">
                            <i class="fas fa-exclamation-circle text-sm"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <div class="space-y-6">
                        <div class="space-y-2 group">
                            <label for="item_id" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 group-focus-within:text-indigo-500 transition-colors">Pilih Unit Barang</label>
                            <div class="relative">
                                <select id="item_id" name="item_id" required 
                                    class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700 appearance-none cursor-pointer">
                                    <option value="" disabled selected>Cari dan pilih barang...</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                            {{ $item->nama_barang }} ({{ $item->stok > 0 ? 'Tersedia: ' . $item->stok : 'Stok Habis' }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="absolute inset-y-0 right-5 flex items-center text-slate-300 pointer-events-none">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </span>
                            </div>
                        </div>

                        <div class="space-y-2 group">
                            <label for="borrow_date" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 group-focus-within:text-indigo-500 transition-colors">Tanggal Peminjaman</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-5 text-slate-300 group-focus-within:text-indigo-500/50 transition-colors">
                                    <i class="fas fa-calendar-day"></i>
                                </span>
                                <input id="borrow_date" type="date" name="borrow_date" value="{{ date('Y-m-d') }}" required
                                    class="w-full pl-12 pr-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700">
                            </div>
                        </div>
                    </div>

                    <div class="pt-8 flex flex-col sm:flex-row items-center gap-4">
                        <button type="submit" class="w-full sm:flex-1 py-4.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-base shadow-xl shadow-indigo-100 transition-all active:scale-95 flex items-center justify-center gap-3">
                            <i class="fas fa-hand-holding-box opacity-50"></i> Konfirmasi Pinjam
                        </button>
                        <a href="{{ route('transactions.index') }}" class="w-full sm:w-auto px-8 py-4.5 text-slate-400 hover:text-slate-600 font-bold text-sm transition-colors text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-center gap-6 p-6 bg-amber-50 rounded-3xl border border-amber-100">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-amber-500 shadow-sm shdow-amber-100">
                <i class="fas fa-lightbulb"></i>
            </div>
            <p class="text-xs text-amber-700 font-bold leading-relaxed tracking-tight">
                <span class="uppercase opacity-50 block mb-0.5">Quick Hint</span>
                Pastikan stok tersedia sebelum melakukan transaksi untuk menghindari kegagalan sistem.
            </p>
        </div>
    </div>
</x-app-layout>
