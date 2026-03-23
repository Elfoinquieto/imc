@extends('layouts.Layout')

@section('content')
    <form method="post" action="/resposta">
        @csrf
        Peso(kg):
        <input type="number" name="peso"><br><br>
        Altura(m):
        <input type="number" step="0.01" name="altura"><br><br>
        <button type="submit">Enviar</button>
    </form>
@endsection
