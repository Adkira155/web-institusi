@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <x-public.hero-slider :slides="$heroSlides" />
@endsection
