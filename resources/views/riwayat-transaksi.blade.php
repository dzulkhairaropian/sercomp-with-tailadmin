@extends('layouts.customer')

@section('title', 'Riwayat transaksi · '.$ticket->ticket_no.' · SerComp')

@section('content')
  @include('partials.billing', ['history' => true])
@endsection
