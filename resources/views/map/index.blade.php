@extends('layouts.app')
@section('title', 'Interactive Map')

@section('page_title')
<div style="display:flex;justify-content:space-between;align-items:center;width:100%;">
    <div style="display:flex;align-items:center;gap:14px;">
        <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:linear-gradient(135deg,#059669,#10b981);color:#fff;box-shadow:0 4px 10px rgba(16,185,129,.3);">
            <i class="fas fa-map-marked-alt" style="font-size:20px;"></i>
        </div>
        <div>
            <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;letter-spacing:-.5px;">Balilihan Interactive Map</h2>
            <p style="margin:0;font-size:12.5px;color:#64748b;">Barangay Overview & Evacuation Site Management</p>
        </div>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <button id="btnImmersivePageHeader" class="btn" style="font-weight:700;padding:10px 20px;background:linear-gradient(135deg,#059669,#10b981);border:none;color:#fff;box-shadow:0 4px 10px rgba(16,185,129,.3);border-radius:10px;cursor:pointer;" onclick="toggleImmersive()">
            <i class="fas fa-expand" style="margin-right:6px;"></i> Immersive
        </button>
    </div>
</div>
@endsection

@section('content')
    @include('map.map_partial')
@endsection
