@include('layout.header')
        <h3>Buat Kategori</h3>
        <form action="{{ route('kategori.store') }}" method="post" >
            @csrf
            <div class="form-group">
                <label for="">Nama Kategori :</label>
                <input type="text" name="nama_kategori" id="" placeholder="masukan nama kategori">
            </div>
            <button class="tombol">Submit</button>
        </form>
@include('layout.footer')
