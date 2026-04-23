<div style="display: flex; align-items: center; gap: 12px; width: 210px; max-width: 210px;">
    @if ($getRecord()->developer && $getRecord()->developer->avatar)
        <img
            src="{{ asset('storage/' . $getRecord()->developer->avatar) }}"
            alt="{{ $getRecord()->developer->name }}"
            style="width: 40px; height: 40px; min-width: 40px; border-radius: 9999px; object-fit: cover; flex-shrink: 0;"
        >
    @else
        <div
            style="width: 40px; height: 40px; min-width: 40px; border-radius: 9999px; background: #2a2a2a; flex-shrink: 0;"
        ></div>
    @endif

    <div style="overflow: hidden; min-width: 0; width: 100%;">
        <div style="font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
            {{ \Illuminate\Support\Str::limit($getRecord()->developer?->name ?? '-', 14) }}
        </div>
        <div style="font-size: 12px; color: #9ca3af;">
            Developer
        </div>
    </div>
</div>