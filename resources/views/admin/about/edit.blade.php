@extends('admin.layout')

@section('title')
    Edit About
@endsection

@section('body')
    <h2 class="text-center">Edit About</h2>

    @if (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <form action="{{ route('admin.about.update') }}" class="card p-3 col-md-6 col-lg-6" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" class="form-control"
                        value="{{ old('title', $about->title) }}">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="intro">Introduction</label>
                    <textarea id="intro" name="intro" class="form-control" rows="3">{{ old('intro', $about->intro) }}</textarea>
                    @error('intro')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="6">{{ old('description', $about->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </form>
        </div>
    </div>
    @endsection
