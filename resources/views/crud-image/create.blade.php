<main>
    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="name" value="{{ old('name') }}" placeholder="name"><br>
        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <input type="number" name="price" value="{{ old('price') }}" placeholder="price"><br>
        @error('price')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <input type="number" name="qty" value="{{ old('qty') }}" placeholder="qty"><br>
        @error('qty')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <input type="file" name="image" onchange="handlePreview(this)"><br>
        <img id="preview" width="100px" alt="Image Preview" style="display:none;">
        <br>
        @error('image')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <textarea name="description">{{ old('description') }}</textarea><br>

        <button type="submit">Submit</button>
        <button type="reset">Reset</button>
    </form>
</main>


<script>
    let preview = document.getElementById('preview');

    function handlePreview(input) {
        let file = input.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }
</script>


