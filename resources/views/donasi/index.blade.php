<x-dashboard-layout>
@section('title', 'Sumbangan Buku')
<div class="container py-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Sumbangan Buku</h3>
        <a href="{{ route('donations.create') }}" class="btn btn-primary">Tambah Sumbangan</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Penyumbang</th>
                        <th>Judul Buku/Tahun Terbit</th>
                        <th>Jumlah</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <style>
                        ul, ul > li {
                            padding-left: 5px;
                            margin: 0;
                            list-style:none;
                        }
                    </style>
                    @foreach($donations as $index => $item)
                    <tr>
                        <td>{{ $index+1 }}.</td>
                        <td>{{ $item->penyumbang }}</td>
                        <td>
                            <ul>
                                @foreach ( $item->items as $book )
                                    <li>{{ $book->book_title }} ({{ $book->year }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ( $item->items as $book )
                                    <li>{{ $book->quantity }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <a href="{{ route('donations.show', $item->id) }}" class="btn btn-sm btn-primary"><i class="bi bi-printer"></i></a>
                            <a href="{{ route('donations.edit', $item->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>

                            <form action="{{ route('donations.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Hapus data?')" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3 px-3">
            {{ $donations->links() }}
        </div>
    </div>

</div>
</x-dashboard-layout>
