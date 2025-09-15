<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($word))
        @method('PUT')
    @endif
    <div class="mb-3">
        <label for="child_id" class="form-label">{{ __('words.child') }}</label>
        <select class="form-select @error('child_id') is-invalid @enderror" name="child_id" id="child_id">
            <option value="">{{ __('general.please_select') }}</option>
            @foreach ($children as $child)
                <option value="{{ $child->id }}" {{ (isset($child_selected) && $child->id == $child_selected) ? 'selected' : '' }}>{{ $child->name }}</option>
            @endforeach
        </select>
        @error('child_id')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="saying" class="form-label">{{ __('words.saying') }}</label>
        <input type="text" name="saying" class="form-control @error('saying') is-invalid @enderror" id="saying" value="{{ old('saying', isset($word) ? $word->saying : '') }}" autocomplete="off">
        @error('saying')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="meaning" class="form-label">{{ __('words.meaning') }}</label>
        <input type="text" name="meaning" class="form-control @error('meaning') is-invalid @enderror" id="meaning" value="{{ old('meaning', isset($word) ? $word->meaning : '') }}" autocomplete="off">
        @error('meaning')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="date" class="form-label">{{ __('general.date') }}</label>
        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" id="date" value="{{ old('date', isset($word) ? $word->date->format('Y-m-d') : '') }}" autocomplete="off">
        @error('date')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">{{ __('general.store') }}</button>
</form>
