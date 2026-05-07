<form action="{{ route('master-bahan.update', $bahan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama" value="{{ $bahan->nama }}">
    <input type="number" name="stok" value="{{ $bahan->stok }}">
    <input type="number" name="harga" value="{{ $bahan->harga }}">

    <button type="submit">Update</button>
</form>
