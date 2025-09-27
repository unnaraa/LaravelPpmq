@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('style')
    <style>
        .card.card-statistic-1 {
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(74, 124, 89, 0.1);
            transition: transform 0.3s ease;
        }
        .card.card-statistic-1:hover { transform: translateY(-5px); }
        .card-icon { border-radius: 50%; padding: 20px; font-size: 20px; color: #fff; }
        .bg-primary { background-color: #5cbf84 !important; }
        .bg-danger { background-color: #a3d2ca !important; }
    </style>
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
        </div>

        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="far fa-user"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Total User</h4></div>
                        <div class="card-body">{{ $totalUsers }}</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="far fa-newspaper"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Total Artikel</h4></div>
                        <div class="card-body">{{ $totalArticles }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
