@if ($errors->any())
    <div {{ $attributes }}>
        <div class="fw-medium">{{ __('tabler::form.validation_failed') }}</div>

        <ul class="list-group list-group-flush mt-3">
            @foreach ($errors->all() as $error)
                <li class="list-group-item">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
