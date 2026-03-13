<x-app-layout>
    @section('header_title', 'Dashboard')

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <!-- Card 1: Total Items -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 -mr-4 -mt-4 opacity-5 group-hover:opacity-10 transition-opacity">
                <i class="fas fa-boxes-stacked text-8xl text-indigo-600"></i>
            </div>
            <div class="flex items-center gap-5 mb-6">
                <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600">
                    <i class="fas fa-box text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-slate-400 font-semibold text-sm uppercase tracking-wider leading-none mb-1">Total Barang</h3>
                    <p class="text-3xl font-bold text-slate-800 tracking-tight">{{ $totalItems }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-indigo-600 font-semibold text-xs py-1 px-3 bg-indigo-50/50 rounded-full w-fit">
                <i class="fas fa-arrow-right text-[10px]"></i>
                <span>Kelola Inventaris</span>
            </div>
        </div>

        <!-- Card 2: Active Loans -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 -mr-4 -mt-4 opacity-5 group-hover:opacity-10 transition-opacity text-amber-600">
                <i class="fas fa-hand-holding text-8xl"></i>
            </div>
            <div class="flex items-center gap-5 mb-6">
                <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600">
                    <i class="fas fa-handshake text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-slate-400 font-semibold text-sm uppercase tracking-wider leading-none mb-1">Dipinjam</h3>
                    <p class="text-3xl font-bold text-slate-800 tracking-tight">{{ $activeLoans }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-amber-600 font-semibold text-xs py-1 px-3 bg-amber-50/50 rounded-full w-fit">
                <i class="fas fa-clock text-[10px]"></i>
                <span>Lihat Aktif</span>
            </div>
        </div>

        <!-- Card 3: Total Stock -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 -mr-4 -mt-4 opacity-5 group-hover:opacity-10 transition-opacity text-emerald-600">
                <i class="fas fa-cubes text-8xl"></i>
            </div>
            <div class="flex items-center gap-5 mb-6">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-warehouse text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-slate-400 font-semibold text-sm uppercase tracking-wider leading-none mb-1">Total Unit</h3>
                    <p class="text-3xl font-bold text-slate-800 tracking-tight">{{ $totalStock }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-emerald-600 font-semibold text-xs py-1 px-3 bg-emerald-50/50 rounded-full w-fit">
                <i class="fas fa-check text-[10px]"></i>
                <span>Tersedia</span>
            </div>
        </div>
    </div>

    <!-- Recent Transitions Section -->
    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800 tracking-tight">Transaksi Terakhir</h3>
                <p class="text-sm text-slate-400 font-medium">Monitoring peminjaman terbaru secara real-time</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="px-6 py-2.5 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-2xl text-sm font-bold transition-colors">
                Lihat Semua
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/50 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Peminjam</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Barang</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal Pinjam</th>
                        <th class="px-8 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentTransactions as $transaction)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4 text-left">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                        {{ strtoupper(substr($transaction->user->name, 0, 2)) }}
                                    </div>
                                    <span class="font-bold text-slate-700">{{ $transaction->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="font-semibold text-slate-600">{{ $transaction->item->nama_barang }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm text-slate-400 font-medium tracking-tight">
                                    {{ \Carbon\Carbon::parse($transaction->tanggal_pinjam)->toFormattedDateString() }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-center">
                                    @if($transaction->status === 'dipinjam')
                                        <span class="px-4 py-1.5 rounded-full bg-amber-50 text-amber-600 text-[11px] font-bold uppercase tracking-wider border border-amber-100">
                                            Dipinjam
                                        </span>
                                    @else
                                        <span class="px-4 py-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[11px] font-bold uppercase tracking-wider border border-emerald-100">
                                            Kembali
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-4">
                                        <i class="fas fa-inbox text-3xl"></i>
                                    </div>
                                    <p class="text-slate-400 font-medium">Belum ada transaksi transaksi terakhir</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
