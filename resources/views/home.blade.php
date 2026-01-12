@extends('layouts.main_layout')
@section('content')

    @if ($posts->count() == 0)
        <p class="my-5 opacity-50">Sem posts para mostrar</p>

    @else
        <div class="container">
            <div class="row">
                <div class="col">

                    @foreach ($posts as $post)

                        @can('view', $post)
                            <x-post-component :post="$post" />
                        @endcan

                    @endforeach
                </div>
            </div>
        </div>
    @endif



@endsection
