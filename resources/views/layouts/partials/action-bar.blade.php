<div class="row">
    <div class="col">
        <div class="border rounded border-dark-subtle bg-body-tertiary text-end p-3 mb-4">
            @foreach ($buttons as $button)
                <a role="button" href="{{ $button['href'] }}" class="{{ $button['class'] }}"><i class="bi bi-{{ $button['icon'] }} me-2"></i>{{ $button['label'] }}</a>
            @endforeach
        </div>
    </div>
</div>
