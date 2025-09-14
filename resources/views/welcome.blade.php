@extends('layouts.app')

@section('content')
    <h1 class="h1 mt-3 mb-4">{{ __('general.dashboard') }}</h1>
    <div class="row">
        <div class="col">
            <div class="card" style="width: 18rem;">
                <div class="card-header">
                    <h3 class="m-0">{{ __('general.summary') }}</h3>
                </div>
                <div class="card-body">
                    <p class="card-text">{!! trans_choice('words.you_have_already_mastered_words', $wordscount, ['wordscount' => $wordscount]) !!}</p>
                    <a href="{{ route('words.index') }}" class="btn btn-primary">{{ __('general.to_overview') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
