<div style="display: flex; align-items: center; gap: 12px; width: 190px; max-width: 190px;">
    @if ($getRecord()->projectManager && $getRecord()->projectManager->avatar)
        <img
            src="{{ asset('storage/' . $getRecord()->projectManager->avatar) }}"
            alt="{{ $getRecord()->projectManager->name }}"
            style="width: 40px; height: 40px; min-width: 40px; border-radius: 9999px; object-fit: cover; flex-shrink: 0;"
        >
    @else
        <div
            style="width: 40px; height: 40px; min-width: 40px; border-radius: 9999px; background: #2a2a2a; flex-shrink: 0;"
        ></div>
    @endif

    <div style="overflow: hidden; min-width: 0; width: 100%;">
        <div style="font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
            {{ $getRecord()->projectManager?->name ?? '-' }}
        </div>
        <div style="font-size: 12px; color: #9ca3af;">
            Project Manager
        </div>
    </div>
</div>