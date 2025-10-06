<x-layout>
    <h1>Daftar Mahasiswa</h1>

    <a href="/admin" class="btn btn-primary mb-3">Tambah Mahasiswa</a>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @if(count($mahasiswa) === 0)
                <tr>
                    <td colspan="4" class="text-center">Belum ada data.</td>
                </tr>
            @else
                @foreach($mahasiswa as $m)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $m['nama'] }}</td>
                    <td>{{ $m['nim'] }}</td>
                    <td>{{ $m['email'] }}</td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</x-layout>