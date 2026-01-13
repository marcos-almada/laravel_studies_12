@extends('layouts.main_layout')
@section('content')

    @can('create', App\Models\Post::class)


        <div class="container my-3">
            <div class="row">
                <div class="col">
                    <a href="{{ route('post_create') }}" class="btn btn-success">Criar novo post</a>
                </div>
            </div>
        </div>
    @endcan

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
