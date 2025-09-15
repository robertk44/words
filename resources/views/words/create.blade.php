@extends('layouts.app')

@section('content')
    <h1 class="h1 mt-3 mb-4">{{ __('words.add') }}</h1>
    @include('layouts.partials.action-bar', [
        'buttons' => [
            ['href' => route('words.index', ['child' => $child_selected]), 'class' => 'btn btn-outline-secondary', 'icon' => 'arrow-left', 'label' => __('general.back')],
        ]
    ])
    <div class="row">
        <div class="col">
            <div class="border rounded border-dark-subtle bg-body-tertiary p-3">
                @include('words.partials.form', [
                    'action' => route('words.store'),
                    'children' => $children,
                    'child_selected' => $child_selected,
                ])
            </div>
        </div>
    </div>
@endsection
