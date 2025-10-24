@props([
    'title' => '',
    'value' => '0',
    'icon' => 'fas fa-chart-bar',
    'color' => 'blue',
    'subtitle' => '',
    'trend' => null,
    'trendValue' => '',
    'href' => null
])

@php
    $colorClasses = [
        'blue' => 'bg-blue-500 border-blue-500',
        'green' => 'bg-green-500 border-green-500',
        'yellow' => 'bg-yellow-500 border-yellow-500',
        'red' => 'bg-red-500 border-red-500',
        'purple' => 'bg-purple-500 border-purple-500',
        'indigo' => 'bg-indigo-500 border-indigo-500',
        'pink' => 'bg-pink-500 border-pink-500',
        'gray' => 'bg-gray-500 border-gray-500'
    ];
    
    $iconBgClass = $colorClasses[$color] ?? $colorClasses['blue'];
@endphp

<div class="w-full sm:w-1/2 lg:w-1/4 xl:w-1/4 mb-6">
    @if($href)
        <a href="{{ $href }}" class="block">
    @endif
    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 border-l-4 {{ $iconBgClass }}">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">{{ $title }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $value }}</p>
                    @if($subtitle)
                        <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
                    @endif
                    @if($trend && $trendValue)
                        <div class="mt-2">
                            <span class="inline-flex items-center text-sm font-medium text-{{ $trend === 'up' ? 'green' : ($trend === 'down' ? 'red' : 'gray') }}-600">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M{{ $trend === 'up' ? '5.293 7.707' : ($trend === 'down' ? '14.707 12.293' : '10 5') }}a1 1 0 0{{ $trend === 'up' ? '1' : ($trend === 'down' ? '0' : '1') }} 0{{ $trend === 'up' ? '1' : ($trend === 'down' ? '-1' : '1') }}.414l-{{ $trend === 'up' ? '3' : ($trend === 'down' ? '3' : '0') }} {{ $trend === 'up' ? '3' : ($trend === 'down' ? '3' : '0') }}a1 1 0 0{{ $trend === 'up' ? '1' : ($trend === 'down' ? '0' : '1') }}-1.414{{ $trend === 'up' ? 'L8.586 10l-2.293-2.293a1 1 0 0{{ $trend === 'up' ? '1' : ($trend === 'down' ? '0' : '1') }}-1.414 0z" : "M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" }}></path>
                                </svg>
                                {{ $trendValue }}
                            </span>
                        </div>
                    @endif
                </div>
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 {{ $iconBgClass }} rounded-full flex items-center justify-center">
                        <i class="{{ $icon }} text-white text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($href)
        </a>
    @endif
</div>
