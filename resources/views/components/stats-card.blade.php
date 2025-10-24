@props([
    'title' => '',
    'value' => '0',
    'icon' => 'fas fa-chart-bar',
    'color' => 'primary',
    'subtitle' => '',
    'trend' => null,
    'trendValue' => '',
    'href' => null
])

@php
    $colorClasses = [
        'primary' => 'border-primary bg-primary',
        'success' => 'border-success bg-success',
        'warning' => 'border-warning bg-warning',
        'danger' => 'border-danger bg-danger',
        'info' => 'border-info bg-info',
        'secondary' => 'border-secondary bg-secondary',
        'dark' => 'border-dark bg-dark',
        'light' => 'border-light bg-light text-dark'
    ];
    
    $iconColorClass = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div class="col-xl-3 col-md-6 mb-4">
    @if($href)
        <a href="{{ $href }}" class="text-decoration-none">
    @endif
    <div class="card {{ $iconColorClass }} h-100">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-muted text-uppercase mb-1">{{ $title }}</h6>
                    <h2 class="fw-bold text-dark mb-0">{{ $value }}</h2>
                    @if($subtitle)
                        <small class="text-muted">{{ $subtitle }}</small>
                    @endif
                    @if($trend && $trendValue)
                        <div class="mt-2">
                            <small class="text-{{ $trend === 'up' ? 'success' : ($trend === 'down' ? 'danger' : 'muted') }}">
                                <i class="fas fa-arrow-{{ $trend === 'up' ? 'up' : ($trend === 'down' ? 'down' : 'right') }}"></i>
                                {{ $trendValue }}
                            </small>
                        </div>
                    @endif
                </div>
                <div class="text-white p-3 rounded-circle" style="background-color: var(--bs-{{ $color }});">
                    <i class="{{ $icon }} fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    @if($href)
        </a>
    @endif
</div>
