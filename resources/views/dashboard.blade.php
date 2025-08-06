@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4>Dashboard</h4>
                </div>
                <div class="card-body">
                    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
