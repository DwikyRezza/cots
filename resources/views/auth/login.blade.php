@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 400px; margin: 4rem auto;">
    <h1 style="text-align: center; margin-bottom: 2rem;">Masuk</h1>

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" required autoplay>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        @if($errors->any())
            <div style="color: var(--danger); margin-bottom: 1rem; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
    </form>
    

</div>
@endsection
