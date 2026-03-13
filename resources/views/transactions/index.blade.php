<x-app-layout>
    @section('header_title', 'Riwayat Transaksi')

    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden card-premium">
        <div class="p-8 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Semua Transaksi</h3>
                <p class="text-sm text-slate-400 font-medium italic">Data peminjaman dan pengembalian barang secara lengkap</p>
            </div>
            <a href="{{ route('transactions.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-sm shadow-lg shadow-indigo-100 transition-all active:scale-95">
                <i class="fas fa-hand-holding mr-2"></i> Buat Peminjaman
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/50 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Peminjam</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Detail Barang</th>
                        <th class="px-8 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Waktu Peminjaman</th>
                        <th class="px-8 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-5 text-right text-xs font-bold text-slate-400 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-xs uppercase shadow-sm">
                                        {{ substr($transaction->user->name, 0, 2) }}
                                    </div>
                                    <span class="font-bold text-slate-700">{{ $transaction->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-600 leading-tight">{{ $transaction->item->nama_barang ?? 'Barang Terhapus' }}</span>
                                    <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest mt-0.5">{{ $transaction->item->kode_barang ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center text-sm font-semibold text-slate-500">
                                        <i class="fas fa-calendar-alt mr-2 text-indigo-300"></i>
                                        {{ \Carbon\Carbon::parse($transaction->tanggal_pinjam)->format('d M Y') }}
                                    </div>
                                    @if($transaction->tanggal_kembali)
                                        <div class="flex items-center text-[11px] font-bold text-emerald-500">
                                            <i class="fas fa-check-double mr-2"></i>
                                            Kembali: {{ \Carbon\Carbon::parse($transaction->tanggal_kembali)->format('d M Y') }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-center">
                                    @if($transaction->status === 'dipinjam')
                                        <span class="px-4 py-1.5 rounded-full bg-amber-50 text-amber-600 text-[10px] font-bold uppercase tracking-widest border border-amber-100 shadow-sm animate-pulse">
                                            Dipinjam
                                        </span>
                                    @else
                                        <span class="px-4 py-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold uppercase tracking-widest border border-emerald-100 shadow-sm">
                                            Selesai
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                @if($transaction->status === 'dipinjam')
                                    <form action="{{ route('transactions.return', $transaction->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-5 py-2.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-xl font-extrabold text-xs uppercase tracking-wider transition-all shadow-sm active:scale-95">
                                            Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-300 text-xs font-bold uppercase tracking-widest flex items-center justify-end">
                                        <i class="fas fa-lock text-[10px] mr-2 opacity-50"></i> Closed
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6 border border-slate-100">
                                        <i class="fas fa-exchange-alt text-4xl"></i>
                                    </div>
                                    <h4 class="text-lg font-bold text-slate-400 mb-1 tracking-tight">Belum Ada Transaksi</h4>
                                    <p class="text-slate-300 text-sm font-medium mb-6">Mulai lakukan peminjaman barang hari ini</p>
                                    <a href="{{ route('transactions.create') }}" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-sm shadow-xl shadow-indigo-100">
                                        Pinjam Sekarang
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
