@include('layout.header')
@if (session('error'))
    <div style="background-color: #f8d7da; padding: 10px; color: #721c24; margin-bottom: 15px;">
        {{ session('error') }}
    </div>
@endif

@if (session('success'))
    <div style="background-color: #d4edda; padding: 10px; color: #155724; margin-bottom: 15px;">
        {{ session('success') }}
    </div>
@endif
        <h3>Penerbit</h3>
        <a href="{{ route('penerbit.create') }}" class="tombol">Tambah</a>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Penerbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allPenerbit as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->nama_penerbit }}</td>
                    <td>
                        <form action="{{ route('penerbit.destroy', $r->id) }}" method="POST">
                            <a href="{{ route('penerbit.show', $r->id) }}" class="tombol">Detail</a>
                            <a href="{{ route('penerbit.edit', $r->id) }}" class="tombol">Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
@include('layout.footer')
