<x-dashboard-layout>
    @section('title', 'Edit Sumbangan Buku')
    
    <div class="container py-4">
        <h3>Edit Sumbangan Buku</h3>
    
        <div class="card shadow-sm mt-3">
            <div class="card-body">
    
                @if($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
                @endif
    
                <form action="{{ route('donations.update', $donation->id) }}" method="POST">
                    @csrf
                    @method('PUT')
    
                    <h5>Data Penyumbang</h5>
                    <hr>
    
                    <div class="mb-3">
                        <label>Penyumbang</label>
                        <input type="text" name="penyumbang" class="form-control"
                               value="{{ old('penyumbang', $donation->penyumbang) }}" required>
                    </div>
    
                    <div class="mb-3">
                        <label>Instansi</label>
                        <input type="text" name="instansi" class="form-control"
                               value="{{ old('instansi', $donation->institusi) }}" required>
                    </div>
    
                    <div class="mb-3">
                        <label>Alamat</label>
                        <input type="text" name="alamat" class="form-control"
                               value="{{ old('alamat', $donation->alamat) }}">
                    </div>
    
                    <div class="mb-3">
                        <label>Keterangan Umum</label>
                        <textarea name="keterangan" class="form-control">{{ old('keterangan', $donation->keterangan) }}</textarea>
                    </div>
    
                    <h5 class="mt-4">Daftar Buku</h5>
                    <hr>
    
                    <table class="table table-bordered" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Jumlah</th>
                                <th width="70"></th>
                            </tr>
                        </thead>
    
                        <tbody>
                            @foreach($items as $idx => $it)
                            <tr>
                                <td><input name="items[{{ $idx }}][book_title]" class="form-control" value="{{ $it['book_title'] }}" required></td>
                                <td><input name="items[{{ $idx }}][author]" class="form-control" value="{{ $it['author'] }}"></td>
                                <td><input name="items[{{ $idx }}][publisher]" class="form-control" value="{{ $it['publisher'] }}"></td>
                                <td><input name="items[{{ $idx }}][year]" type="number" min="1900" max="2099"
                                           class="form-control" value="{{ $it['year'] }}"></td>
                                <td><input name="items[{{ $idx }}][quantity]" type="number" min="1"
                                           class="form-control" value="{{ $it['quantity'] }}" required></td>
                                <td><input name="items[{{ $idx }}][condition]" class="form-control" value="{{ $it['condition'] }}"></td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm removeRow">X</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
    
                    <button type="button" id="addRow" class="btn btn-outline-primary btn-sm">Tambah Buku</button>
    
                    <hr>
                    <button class="btn btn-primary w-100">Update</button>
    
                </form>
    
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        let row = {{ count($items) }};
    
        document.getElementById('addRow').addEventListener('click', function() {
            let table = document.querySelector('#itemsTable tbody');
    
            let html = `
            <tr>
                <td><input name="items[${row}][book_title]" class="form-control" required></td>
                <td><input name="items[${row}][author]" class="form-control"></td>
                <td><input name="items[${row}][publisher]" class="form-control"></td>
                <td><input name="items[${row}][year]" type="number" min="1900" max="2099" class="form-control"></td>
                <td><input name="items[${row}][quantity]" type="number" value="1" min="1" class="form-control" required></td>
                <td><input name="items[${row}][condition]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
            </tr>`;
    
            table.insertAdjacentHTML('beforeend', html);
            row++;
        });
    
        document.querySelector('#itemsTable').addEventListener('click', function(e) {
            if (e.target.classList.contains('removeRow')) {
                e.target.closest('tr').remove();
            }
        });
    });
    </script>
    @endpush
    
</x-dashboard-layout>
    