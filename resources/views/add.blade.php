@extends('app')

@section('content')
<div class="container">
    <h1 class="mb-4">Add New Product</h1>

    <form action="{{ route('products.create') }}" method="POST" enctype="multipart/form-data">
        @csrf

     
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input 
                type="text" 
                name="title" 
                class="form-control" 
                value="{{ old('title') }}" 
                required
            >
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        
        <div class="mb-3">
            <label class="form-label">Subtitle</label>
            <input 
                type="text" 
                name="subtitle" 
                class="form-control" 
                value="{{ old('subtitle') }}" 
                required
            >
            @error('subtitle')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea 
                name="content" 
                class="form-control" 
                rows="5" 
                required>{{ old('content') }}</textarea>
            @error('content')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        
        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input 
                type="file" 
                name="image" 
                class="form-control"
                accept="image/*"
            >
            @error('image')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        
        <button class="btn btn-primary">Save Product</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection