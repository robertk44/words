@extends('layouts.app')

@section('content')
    <h1 class="h1 mt-3 mb-4">{{ __('words.words') }}</h1>
    @include('layouts.partials.action-bar', [
        'buttons' => [
            ['href' => route('words.create', ['child' => $child_id]), 'class' => 'btn btn-success', 'icon' => 'plus-circle', 'label' => __('general.add')],
        ]
    ])
    <div class="row">
        <div class="col">
            <div class="border rounded border-dark-subtle bg-body-tertiary p-3">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">{{ __('words.saying') }}</th>
                            <th scope="col">{{ __('words.meaning') }}</th>
                            <th scope="col">{{ __('general.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($words as $word)
                            <tr>
                                <td>{{ count($words) - $loop->index }}</td>
                                <td><a href="{{ route('words.edit', ['word' => $word]) }}">{{ $word->saying }}</a></td>
                                <td>{{ $word->meaning }}</td>
                                <td>{{ $word->date->format('d.m.Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
