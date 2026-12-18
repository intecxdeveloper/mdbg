<div class="eis-card eis-card-summary">
    <h3 class="section-title">Maklumat Ringkas MDBG</h3>

    <p class="text-sm font-semibold text-slate-700 mt-4 mb-2">Kawasan Pentadbiran:</p>

    <div class="eis-summary-table-wrap">
        <table class="eis-summary-table">
            <thead>
                <tr>
                    <th>Daerah</th>
                    <th class="text-right">Saiz Daerah (Ha)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mdbgSummary['daerah'] as $daerah)
                <tr>
                    <td>{{ $daerah['name'] }}</td>
                    <td class="text-right">{{ number_format($daerah['luas_ha'], 1) }} Ha</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="eis-summary-table-wrap mt-4">
        <table class="eis-summary-table">
            <thead>
                <tr>
                    <th>Mukim</th>
                    <th class="text-right">Saiz Mukim (Ha)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mdbgSummary['mukims'] as $mukim)
                <tr>
                    <td>{{ $mukim['name'] }}</td>
                    <td class="text-right">{{ number_format($mukim['luas_ha'], 1) }} Ha</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(!empty($mdbgSummary['jumlah_penduduk']))
    <p class="text-sm text-slate-600 mt-4">
        <span class="font-semibold">Jumlah Penduduk:</span>
        {{ number_format($mdbgSummary['jumlah_penduduk']) }}
        @if(!empty($mdbgSummary['penduduk_source']))
            <span class="text-slate-400">({{ $mdbgSummary['penduduk_source'] }})</span>
        @endif
    </p>
    @endif
</div>
