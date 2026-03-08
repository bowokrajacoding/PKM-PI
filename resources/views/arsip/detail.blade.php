@extends('layouts.app')

@section('title', 'Detail Arsip')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@push('styles')
<link href="{{ asset('css/arsip.css') }}" rel="stylesheet">
<style>
    .arsip-detail-container {
        padding: 30px;
        background: #f5f7fa;
        min-height: 100vh;
    }
    
    .arsip-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .arsip-detail-back {
        padding: 10px 20px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        text-decoration: none;
        color: #424242;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    
    .arsip-detail-back:hover {
        background: #f5f5f5;
        border-color: #1976d2;
        color: #1976d2;
    }
    
    .arsip-detail-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    
    .arsip-detail-title {
        font-size: 24px;
        font-weight: 700;
        color: #212121;
        margin-bottom: 15px;
    }
    
    .arsip-detail-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .arsip-detail-info-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .arsip-detail-info-label {
        font-size: 12px;
        color: #757575;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .arsip-detail-info-value {
        font-size: 16px;
        color: #212121;
        font-weight: 500;
    }
    
    .arsip-preview-container {
        width: 100%;
        height: 700px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        background: #f5f5f5;
    }
    
    .arsip-preview-iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
    
    .arsip-activity-item {
        padding: 15px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: start;
    }
    
    .arsip-activity-item:last-child {
        border-bottom: none;
    }
    
    .arsip-activity-content {
        flex: 1;
    }
    
    .arsip-activity-user {
        font-weight: 600;
        color: #1976d2;
    }
    
    .arsip-activity-time {
        font-size: 12px;
        color: #757575;
        margin-top: 5px;
    }
</style>
@endpush

@section('content')
    @include('partials._letter-detail-layout', ['letter' => $letter, 'returnRoute' => 'arsip.index', 'returnRouteName' => 'Kembali ke Arsip'])

@endsection
