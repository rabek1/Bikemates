@extends('layouts.app')
@section('title', 'Buy, sell and rent motorcycles')

{{-- Each block lives in resources/views/home/. Reorder, remove or edit them independently. --}}
@section('full')
  @include('home.hero')
  @include('home.listings')
@include('home.promo-slider')
  @include('home.brands')
  
  @include('home.how-it-works')
  @include('home.faq')
  @include('home.app-banner')
@endsection
