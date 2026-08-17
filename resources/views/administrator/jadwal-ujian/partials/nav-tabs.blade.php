{{--
    Partial: nav-tabs.blade.php (Jadwal Ujian)
    Variables dibutuhkan:
      - $ujianMagang  : instance UjianMagang
      - $activeTab : string — 'detail' | 'revisi'
--}}
@php
    $hasRevisi = $ujianMagang->revisiUjians->isNotEmpty();
    $semuaRevisiSelesai = $ujianMagang->isSemuaRevisiDisetujui();
@endphp

<ul class="nav nav-tabs nav-tabs-custom nav-tabs-scrollable mt-1 mb-1" role="tablist">

    {{-- Tab Detail Ujian --}}
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'detail' ? 'active' : '' }}"
           href="{{ $activeTab !== 'detail' ? route('apps.jadwal-ujian.show', $ujianMagang->id) : '#' }}">
            <span class="d-block d-sm-none"><i class="mdi mdi-calendar-clock"></i></span>
            <span class="d-none d-sm-block">
                <i class="mdi mdi-calendar-clock me-1"></i> Detail Ujian
            </span>
        </a>
    </li>

    {{-- Tab Revisi Ujian — hanya tampil jika status revisi atau selesai --}}
    @if (in_array($ujianMagang->status, ['revisi', 'selesai']))
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'revisi' ? 'active' : '' }}"
               href="{{ $activeTab !== 'revisi' ? route('apps.jadwal-ujian.revisi', $ujianMagang->id) : '#' }}">
                <span class="d-block d-sm-none"><i class="mdi mdi-pencil-box-multiple"></i></span>
                <span class="d-none d-sm-block">
                    <i class="mdi mdi-pencil-box-multiple me-1"></i> Revisi Ujian
                    @if ($ujianMagang->status === 'selesai' && $semuaRevisiSelesai)
                        <span class="badge bg-success ms-1" style="font-size:.65rem">✓</span>
                    @elseif ($hasRevisi)
                        <span class="badge bg-warning ms-1" style="font-size:.65rem">{{ $ujianMagang->revisiUjians->where('status', 'menunggu')->count() }}</span>
                    @else
                        <span class="badge bg-secondary ms-1" style="font-size:.65rem">–</span>
                    @endif
                </span>
            </a>
        </li>
    @endif

</ul>
