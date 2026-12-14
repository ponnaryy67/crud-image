<h1>Edit Product</h1>

<main>
    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="title"><br>
        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <input type="number" name="price" value="{{ old('price', $product->price) }}" placeholder="price"><br>
        @error('price')
            <p>{{ $message }}</p>
        @enderror

        <input type="number" name="qty" value="{{ old('qty', $product->qty) }}" placeholder="qty"><br>
        @error('qty')
            <p>{{ $message }}</p>
        @enderror

        <input type="file" name="image" onchange="handlePreview(this)"><br>
        <img id="preview" src="{{ $product->image ? asset('storage/' . $product->image) : '' }}" width="100px" alt="Image Preview">
        <br>
        @error('image')
            <p>{{ $message }}</p>
        @enderror

        <textarea name="description">{{ old('description', $product->description) }}</textarea>

        <button type="submit">update</button>
        <button type="reset">reset</button>
    </form>
</main>

<!-- use js for preview image when click submit  -->
 
<script>
    let preview = document.getElementById('preview');
    function handlePreview(input) {
        let file = input.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
        }
    }
</script>



