@extends('layouts.app')

@section('content')
    @include('sections.hero', ['hero' => $hero])
    @include('sections.trust')
    @include('sections.products', ['products' => $products]) 
    @include('sections.advantages', ['advantages' => $advantages])
    @include('sections.profile', ['profile' => $profile])
    @include('sections.news')
    @include('sections.map')
@endsection
