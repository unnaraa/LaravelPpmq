@extends('layouts.app')

@section('title', 'Edit Profile Landing')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Edit Profile Landing</h1>
    </div>

    <div class="section-body">
      <form method="POST" action="{{ route('admin.profile-landing.update', $item) }}" enctype="multipart/form-data">
        @method('PUT')
        @csrf

        @include('admin.profile_landing.partials.form', ['item' => $item])

        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </div>
  </section>
</div>
@endsection
