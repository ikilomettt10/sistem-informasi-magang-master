<div class="table-responsive">
    <table class="table table-bordered table-sm mb-0 align-middle">
        <tbody>
            @php
                $filtered = $doc
                    ->when(
                        ! empty($jenisFilter),
                        fn ($c) => $c->whereIn('jenis', $jenisFilter)
                    )
                    ->when(
                        ! empty($tahapFilter),
                        fn ($c) => $c->filter(fn ($item) => in_array($item->tahap ?? 'tahap_1', $tahapFilter, true))
                    )
                    ->sortBy('nama');
            @endphp
            @forelse ($filtered as $item)
                @php
                    $pemberkasan = $item->pemberkasans->first();
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="mdi mdi-file-pdf-box-outline dokumen-pdf-icon flex-shrink-0 {{ $pemberkasan ? 'text-danger' : 'text-muted' }}"></i>
                            <span class="fw-semibold">{{ ucwords(strtolower($item->nama)) }}</span>
                        </div>
                    </td>
                    <td class="text-center align-middle text-nowrap" width="15%">
                        @if ($pemberkasan)
                            <a href="{{ $pemberkasan->file_url }}" target="_blank" rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-warning" title="Lihat">
                                <i class="bx bx-show"></i> Detail
                            </a>
                        @else
                            <span class="small text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="text-center text-muted py-4">
                        Belum ada jenis dokumen untuk kategori ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
