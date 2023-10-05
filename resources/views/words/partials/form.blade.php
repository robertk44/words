<form method="POST" action="{{ route('words.store') }}">
    @csrf
    <div class="mb-3">
        <label for="saying" class="form-label">{{ __('words.saying') }}</label>
        <input type="text" name="saying" class="form-control @error('saying') is-invalid @enderror" id="saying" autocomplete="off">
        @error('saying')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="meaning" class="form-label">{{ __('words.meaning') }}</label>
        <input type="text" name="meaning" class="form-control @error('meaning') is-invalid @enderror" id="meaning" autocomplete="off">
        @error('meaning')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="date" class="form-label">{{ __('general.date') }}</label>
        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" id="date" autocomplete="off">
        @error('date')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">{{ __('general.store') }}</button>
</form>
