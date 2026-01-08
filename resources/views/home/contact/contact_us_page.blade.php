@extends('home.home_master')
@section('home')





@include("home.home_layout.reviews")
<!-- end reviews -->

<div class="lonyo-content-shape">
    <img src="{{ asset('frontend/assets/images/shape/shape2.svg') }}" alt="">
</div>

@include("home.home_layout.apps")
<!-- end cta -->

@endsection
