@extends('layouts.customer')

@section('title', 'Faktur · '.$ticket->ticket_no.' · SerComp')

@section('content')
  @include('partials.billing', ['history' => false])
@endsection
