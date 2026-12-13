@extends('layout.layout')
@section('tytul', 'Strona listy postów')
@section('podtytul', 'Posty')
@section('tresc')
@auth
        <a href="{{route('post.create')}}">
            <button type="button" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline">Dodaj posta</button>
        </a>
@endauth
<table class="table-fixed border border-gray-300 divide-y divide-gray-200 w-full rounded-lg">
    {{-- @dump($posty) --}}
    <thead>
        <tr>
            <th scope="col" class="border border-gray-300 px-4 py-2">Lp</th>
            <th scope="col" class="border border-gray-300 px-4 py-2">Tytuł</th>
            <th scope="col" class="border border-gray-300 px-4 py-2">Autor</th>
            <th scope="col" class="border border-gray-300 px-4 py-2">Data utworzenia</th>
            @auth
            <th scope="col" class="border border-gray-300 px-4 py-2">Akcja</th>  
            @endauth
        </tr>
    </thead>
    <tbody>
        @isset($posty)
            @if ($posty->count())
            {{-- @php($lp=1) --}}
            @php($lp=$posty->firstItem())
                @foreach ($posty as $post)
                <tr>
                    <th scope="row" class="border border-gray-300 px-4 py-2">{{$lp++}} id({{$post['id']}})</th>
                    {{-- <td class="border border-gray-300 px-4 py-2">{{$post->tytul}}</td> --}}
                    <td class="border border-gray-300 px-4 py-2"><a href="{{route('post.show',$post->id)}}">{{$post->tytul}}</a></td>
                    <td class="border border-gray-300 px-4 py-2">{{$post->user->name}}</td>
                    <td class="border border-gray-300 px-4 py-2">{{$post->created_at->locale('pl')->setTimeZone('Europe/Warsaw')->translatedFormat('j F Y')}}</td>  
                    @auth
                    <td class="border border-gray-300 px-4 py-2">
                        <div class="flex items-center gap-x-2 my-1">
                            <a href="{{route('post.edit',$post->id)}}">
                                <button type="button" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline">E</button>
                            </a>
                            <form action="{{route('post.destroy', $post->id)}}" method="post" onsubmit="return confirm('Czy na pewno chcesz usunać ten post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline">X</button>
                            </form>
                        </div>
                    </td>
                    @endauth   
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="@auth 5 @else 4 @endauth" class="text-center border border-gray-300 px-4 py-2">Brak postów</td>
                </tr>
            @endif
        @endisset
    </tbody>
</table>
@isset($posty)
<div class=" py-2">
    {{ $posty->onEachSide(1)->links() }}
</div>
@endisset
@endsection
