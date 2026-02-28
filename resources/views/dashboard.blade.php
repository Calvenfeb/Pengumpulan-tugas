@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p>Total Tugas</p>
                <h3>{{ $total }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p>Selesai</p>
                <h3 class="text-success">{{ $selesai }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p>Belum</p>
                <h3 class="text-danger">{{ $belum }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection