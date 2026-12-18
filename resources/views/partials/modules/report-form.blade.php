<div class="eis-card eis-card-compact">
    <h3 class="section-title mb-4">Penapis Laporan</h3>

    <form class="grid grid-cols-1 md:grid-cols-3 gap-4" onsubmit="return false;">
        @if(!empty($filters['taman']))
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Taman</label>
            <select class="w-full rounded-lg border-slate-200 text-sm">
                <option value="">Semua Taman</option>
                @foreach(collect($filters['taman'])->flatten(1) as $item)
                    @if(is_array($item))
                    <option value="{{ $item['kod_taman'] ?? $item['id'] ?? '' }}">
                        {{ $item['nam_tmn'] ?? $item['nama'] ?? $item['taman'] ?? 'Taman' }}
                    </option>
                    @endif
                @endforeach
            </select>
        </div>
        @endif

        @if(!empty($filters['mukim']))
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Mukim</label>
            <select class="w-full rounded-lg border-slate-200 text-sm">
                <option value="">Semua Mukim</option>
                @foreach(($filters['mukim']['Mukim'] ?? $filters['mukim']) as $item)
                    @if(is_array($item))
                    <option value="{{ $item['kod_muk'] ?? '' }}">{{ $item['mukim'] ?? $item['nama'] ?? '' }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        @endif

        @if(!empty($filters['statuses']))
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select class="w-full rounded-lg border-slate-200 text-sm">
                <option value="">Semua Status</option>
                @foreach($filters['statuses'] as $status)
                <option value="{{ $status }}">{{ $status }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="flex items-end">
            <button type="button" class="px-4 py-2 bg-[#0F4C81] text-white text-sm font-medium rounded-lg">
                Jana Laporan
            </button>
        </div>
    </form>

    <p class="text-sm text-slate-500 mt-6">
        Laporan PDF/Excel dijana melalui API backend sistem asal. Gunakan penapis di atas untuk menyediakan parameter laporan.
    </p>
</div>
