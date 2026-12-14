<main>
    <h1>Product Lists</h1>
    <button><a href="{{ route('products.create') }}">create</a></button>

    <hr>
    @if (session('success') ?? '')
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <hr>
    
    <table border="1">
        <thead>
            <tr>
                <th>id</th>
                <th>name</th>
                <th>price</th>
                <th>qty</th>
                <th>image</th>
                <th>description</th>
                <th>action</th>
            </tr>
        </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->qty }}</td>
                        <td>
                            <img src="{{ asset('storage/'. $product->image) }}" width="100px" alt="{{ $product->name }}">
                        </td>
                        <td>{{ $product->description }}</td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}">view</a>

                            <a href="{{ route('products.edit', $product->id) }}">edit</a>
                            
                            <a href="{{ route('products.edit', $product->id) }}">update</a>

                            <a href="{{ route('products.delete', $product->id) }}">delete</a>


                        </td>
                    </tr>
                
                @endforeach
            </tbody>
        
    </table>
</main>


