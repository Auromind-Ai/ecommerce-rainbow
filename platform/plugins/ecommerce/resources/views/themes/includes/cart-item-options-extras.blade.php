@if (($extras = Arr::get($options, 'extras', [])) && is_array($extras))
    <div class="tse-order-extras-wrap mt-2">
        @foreach ($extras as $extra)
            @if (!empty($extra['key']) && !empty($extra['value']))
                @php
                    $val = (string) $extra['value'];
                    $isImage = stripos($extra['key'], 'photo') !== false
                        || stripos($extra['key'], 'image') !== false
                        || preg_match('/\.(jpg|jpeg|png|webp|gif)(\?.*)?$/i', $val)
                        || str_contains($val, '/storage/custom-orders/');
                @endphp
                @if ($isImage)
                    <div class="tse-custom-photo-display my-2 p-2 rounded border" style="background: #f8fafc; border-color: #cbd5e1 !important; max-width: 320px;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-primary text-white" style="font-size: 11px; font-weight: 600;">
                                <i class="fas fa-camera me-1"></i> {{ $extra['key'] }}
                            </span>
                            <a href="{{ $val }}" target="_blank" download class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px; font-weight: 600;">
                                <i class="fas fa-download me-1"></i> Download
                            </a>
                        </div>
                        <div class="text-center">
                            <a href="{{ $val }}" target="_blank" title="Click to view full photo in new tab">
                                <img src="{{ $val }}" alt="{{ $extra['key'] }}" class="rounded border shadow-sm" style="max-height: 140px; max-width: 100%; object-fit: contain; background: #fff; border: 1px solid #e2e8f0;">
                            </a>
                        </div>
                    </div>
                @else
                    <p class="mb-1" style="font-size: 12.5px;">
                        <span class="text-muted">{{ $extra['key'] }}:</span>
                        <strong class="text-dark">{{ $extra['value'] }}</strong>
                    </p>
                @endif
            @endif
        @endforeach
    </div>
@endif
