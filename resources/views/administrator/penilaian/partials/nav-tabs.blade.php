{{--
    Partial: nav-tabs.blade.php
    Variables dibutuhkan:
      - $magang       : instance Magang
      - $activeTab : string — 'pemb-lap' | 'ujian' | 'dosen' | 'rekapitulasi'
      - $role      : string activeRole()
--}}
@php
    $hasPembLap      = $magang->penilaianPembLaps->isNotEmpty();
    $hasDosen        = $magang->penilaianDosenPembimbings->isNotEmpty();
    $hasUjian        = $magang->penilaianUjians->isNotEmpty();
    $hasRekapitulasi = $magang->rekapitulasiPenilaian !== null
                      && $magang->rekapitulasiPenilaian->total_keseluruhan_nilai > 0;
@endphp

<ul class="nav nav-tabs nav-tabs-custom nav-tabs-scrollable mt-1 mb-1" role="tablist">

    {{-- Tab Penilaian Pemb. Lapang --}}
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'pemb-lap' ? 'active' : '' }}"
           href="{{ $activeTab !== 'pemb-lap' ? route('apps.penilaian-pemb-lap', $magang->id) : '#' }}">
            <span class="d-block d-sm-none"><i class="mdi mdi-factory"></i></span>
            <span class="d-none d-sm-block">
                Penilaian Pemb. Lapang
                @if ($hasPembLap)
                    <span class="badge bg-success ms-1" style="font-size:.65rem">✓</span>
                @else
                    <span class="badge bg-secondary ms-1" style="font-size:.65rem">–</span>
                @endif
            </span>
        </a>
    </li>

    {{-- Tab Penilaian Ujian --}}
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'ujian' ? 'active' : '' }}"
           href="{{ $activeTab !== 'ujian' ? route('apps.penilaian-ujian', $magang->id) : '#' }}">
            <span class="d-block d-sm-none"><i class="mdi mdi-note-plus-outline"></i></span>
            <span class="d-none d-sm-block">
                Penilaian Ujian
                @if ($hasUjian)
                    <span class="badge bg-success ms-1" style="font-size:.65rem">✓</span>
                @else
                    <span class="badge bg-secondary ms-1" style="font-size:.65rem">–</span>
                @endif
            </span>
        </a>
    </li>

    {{-- Tab Penilaian Dosen Pembimbing --}}
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'dosen' ? 'active' : '' }}"
           href="{{ $activeTab !== 'dosen' ? route('apps.penilaian-dosen', $magang->id) : '#' }}">
            <span class="d-block d-sm-none"><i class="mdi mdi-account-tie"></i></span>
            <span class="d-none d-sm-block">
                Penilaian Dosen
                @if ($hasDosen)
                    <span class="badge bg-success ms-1" style="font-size:.65rem">✓</span>
                @else
                    <span class="badge bg-secondary ms-1" style="font-size:.65rem">–</span>
                @endif
            </span>
        </a>
    </li>

    {{-- Tab Rekapitulasi --}}
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'rekapitulasi' ? 'active' : '' }}"
           href="{{ $activeTab !== 'rekapitulasi' ? route('apps.rekapitulasi-penilaian', $magang->id) : '#' }}">
            <span class="d-block d-sm-none"><i class="mdi mdi-book-open"></i></span>
            <span class="d-none d-sm-block">
                Rekapitulasi Nilai Akhir
                @if ($hasRekapitulasi)
                    <span class="badge bg-primary ms-1" style="font-size:.65rem">✓</span>
                @else
                    <span class="badge bg-secondary ms-1" style="font-size:.65rem">–</span>
                @endif
            </span>
        </a>
    </li>

</ul>
