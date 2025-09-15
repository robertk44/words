@extends('layouts.app')

@section('content')
    <h1 class="h1 mt-3 mb-4">{{ __('general.dashboard') }}</h1>
    <div class="row">
        <div class="col">
            @foreach ($children as $child)
                <div class="card mb-4" style="width: 18rem;">
                    <div class="card-header">
                        <h3 class="m-0">{{ $child->name }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">{!! trans_choice('words.you_have_already_mastered_words', $child->words_count, ['wordscount' => $child->words_count]) !!}</p>
                        <a href="{{ route('words.index', ['child' => $child->id]) }}" class="btn btn-primary">{{ __('general.to') . ' ' . $child->name }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
