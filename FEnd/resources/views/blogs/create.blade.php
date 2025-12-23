@extends('layouts.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Add New blog
                </div>
                <div class="float-end">
                    <a href="{{ route('blogs.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('blogs.store') }}" method="post">
                    @csrf

                    <div class="mb-3 row">
                        <label for="title" class="col-md-4 col-form-label text-md-end text-start">Title</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}">
                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="des" class="col-md-4 col-form-label text-md-end text-start">Description</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('des') is-invalid @enderror" id="des" name="des" value="{{ old('des') }}">
                            @error('des')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="detail" class="col-md-4 col-form-label text-md-end text-start">Detail</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('detail') is-invalid @enderror" id="detail" name="detail" value="{{ old('detail') }}">
                            @error('detail')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="category" class="col-md-4 col-form-label text-md-end text-start">Category</label>
                        <div class="col-md-6">
                          <input type="number" step="1" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category') }}">
                            @error('category')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="public" class="col-md-4 col-form-label text-md-end text-start">Public</label>
                        <div class="col-md-6">
                            <textarea class="form-control @error('public') is-invalid @enderror" id="public" name="public">{{ old('public') }}</textarea>
                            @error('public')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="data_public" class="col-md-4 col-form-label text-md-end text-start">Date Public</label>
                        <div class="col-md-6">
                            <textarea class="form-control @error('data_public') is-invalid @enderror" id="data_public" name="data_public">{{ old('data_public') }}</textarea>
                            @error('data_public')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="position" class="col-md-4 col-form-label text-md-end text-start">Position</label>
                        <div class="col-md-6">
                            <textarea class="form-control @error('position') is-invalid @enderror" id="position" name="position">{{ old('position') }}</textarea>
                            @error('position')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="thumbs" class="col-md-4 col-form-label text-md-end text-start">File</label>
                        <div class="col-md-6">
                            <textarea class="form-control @error('thumbs') is-invalid @enderror" id="thumbs" name="thumbs">{{ old('thumbs') }}</textarea>
                            @error('thumbs')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <input type="submit" class="col-md-3 offset-md-5 btn btn-primary" value="Add blog">
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection
