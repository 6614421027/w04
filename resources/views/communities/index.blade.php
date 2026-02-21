@extends('../layouts.app')


@section('title','ebd-w01-lecturer')


@section('header')
    <h1 class="anuphan-700 text-center text-6xl text-red-600">Lecturer</h1>
@endsection
   
@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>name</th>
                        <th>lat</th>
                        <th>long</th>
                        <th>district</th>
                        <th>province</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($communities as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}
                        <td>{{ $item->lat }}
                        <td>{{ $item->long }}
                        <td>{{ $item->district }}
                        <td>{{ $item->province }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
