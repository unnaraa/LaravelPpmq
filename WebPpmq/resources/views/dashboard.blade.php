@extends('layouts.app')
@section('title','Dashboard User')
@section('main')
  <section class="section p-3">
    <h1 class="h3 mb-3">Dashboard User</h1>
    <div class="card"><div class="card-body">Selamat datang, {{ auth()->user()->name ?? 'User' }}.</div></div>
  </section>
@endsection
