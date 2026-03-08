@extends('layouts.app')

@section('title', 'Detail Surat Masuk')

@section('content')
    @include('partials._letter-detail-layout', ['letter' => $letter, 'returnRoute' => 'letters.index', 'returnRouteName' => 'Kembali ke Surat Masuk'])
@endsection
