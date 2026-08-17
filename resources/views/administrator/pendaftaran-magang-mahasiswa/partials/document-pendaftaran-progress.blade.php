@php
    $uploaded = $progress['uploaded'] ?? 0;
    $total = $progress['total'] ?? 0;
    $percent = $progress['percent'] ?? 0;
    $barClass = $percent >= 100 ? 'bg-success' : ($percent > 0 ? 'bg-primary' : '');
@endphp
<div class="accordion-dokumen-progress">
    <span class="accordion-dokumen-count">{{ $uploaded }}/{{ $total }}</span>
    <div class="progress progress-sm accordion-dokumen-progress-bar">
        <div class="progress-bar {{ $barClass }}" role="progressbar" style="width: {{ $percent }}%"
            aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
</div>
