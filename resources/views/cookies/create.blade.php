@extends('layouts.app')

@section('content')
    <h2>Create New Cookie</h2>

    <form action="{{ route('cookies.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" min="0" name="quantity" id="quantity" class="form-control" value="{{ old('quantity') }}" required>
        @error('quantity')
            <div class="text-danger">{{ $message }}</div>
        @enderror
        </div>

        <div class="form-group">
            <label for="production_date">Production Date</label>
            <input type="date" name="production_date" id="production_date" class="form-control" value="{{ old('production_date') }}" required>
        @error('production_date')
            <div class="text-danger">{{ $message }}</div>
        @enderror
        </div>

        <button type="submit" class="btn btn-success">Create</button>
    </form>
@endsection
