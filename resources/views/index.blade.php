@extends('app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Products</h1>
    <a href="{{ route('products.add') }}" class="btn btn-primary">Add Product</a>

    <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>
</div>

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Subtitle</th>
            <th>Content</th>
            <th style="width:120px;">Image</th>
            <th style="width:200px;">Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                  <td>{{ $p->title }}</td>
                <td>{{ $p->subtitle }}</td>

                
                    <td>
    <span class="short-text">{{ Str::limit($p->content, 20) }}</span>
    <span class="full-text d-none">{{ $p->content }}</span>
    @if(strlen($p->content) > 20)
        <a href="javascript:void(0);" class="show-more">click here</a>
    @endif
            </td>
                

                <td>
                    @if($p->image)
                        <img src="{{ Storage::url($p->image) }}" 
                             alt="Product Image" 
                             style="max-height:70px;">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </td>
                <td>
                   <a href="{{ route('products.edit', $p->id) }}" 
                    class="btn btn-sm btn-warning">Edit</a>

                    <button class="btn btn-sm btn-danger" onclick="if(confirm('Delete this product?')) { document.getElementById('delete-form-{{ $p->id }}').submit(); }">Delete</button>

                <form id="delete-form-{{ $p->id }}" action="{{ route('products.delete', $p->id) }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
                </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No products found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

   <div class="d-flex justify-content-center">
    {{ $products->links('pagination::bootstrap-5') }}
   </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.show-more').forEach(function(link) {
            link.addEventListener('click', function() {
                const td = this.parentElement;
                td.querySelector('.short-text').classList.toggle('d-none');
                td.querySelector('.full-text').classList.toggle('d-none');
                
                // Toggle link text
                if (this.innerText === 'Show More') {
                    this.innerText = 'Show Less';
                } else {
                    this.innerText = 'Show More';
                }
            });
        });
    });
</script>