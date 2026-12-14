
<h1>Delete Product</h1>

<main>
    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif 

    <p style="color: red;">
        Are you sure you want to delete this product? 
    </p>

    <div>
        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" width="150px" alt="{{ $product->name }}">
        @endif 
        <p><strong>Name:</strong>{{ $product->name }}</p>
        <p><strong>Price:</strong>{{ $product->price }}</p>
        <p><strong>Qty:</strong>{{ $product->qty }}</p>
        <p><strong>Description:</strong>{{ $product->description }}</p>
    </div>

    <form action="{{ route('products.destroy', $product->id ) }}" method="post">
        @csrf
        @method('DELETE')

        <button type="submit" style="background: red; color: white;">Yes Delete</button>
        <a href="{{ route('products.index') }}">Cancel</a>
    </form>

</main>



