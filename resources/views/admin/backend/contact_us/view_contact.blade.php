@extends('admin.admin_master')
@section('admin')


<h1>{{$contact->name}}</h1>
<h2>{{$contact->email}}</h2>
<p>{{$contact->message}}</p>

@endsection
