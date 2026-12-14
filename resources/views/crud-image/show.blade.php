<main>
    <ul>
        <li>{{ $product->id }}</li>
        <li>{{ $product->name }}</li>
        <li>{{ $product->price }}</li>
        <li>{{ $product->qty }}</li>
        <li>
            <img src="{{ asset('storage/'. $product->image) }}" width="100px" alt="{{ $product->name }}">
        </li>
        <li>{{ $product->description }}</li>
    </ul>
</main>


