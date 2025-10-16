<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halo</title>
</head>
<body>
   @extends('layouts.app')

@section('title', 'Halo')

@section('content')
    @if ($nama === 'Admin')
        <h1>Halo {{ $nama }}!</h1>
    @else
        <h1>Halo Pengunjung!</h1>
    @endif
@endsection
</body>
</html>
