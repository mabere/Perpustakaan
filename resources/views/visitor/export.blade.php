@extends('layouts.app')

@section('title','Data Pengunjung')

<x-layouts-visitor>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Data Pengunjung</span>
    <div>
      <form action="{{ route('admin.export.csv') }}" method="GET" class="d-inline">
        <input type="hidden" name="from" value="{{ request('from') }}">
        <input type="hidden" name="to" value="{{ request('to') }}">
        <button class="btn btn-sm btn-outline-success">Export CSV</button>
      </form>
    </div>
  </div>

  <div class="card-body">
    <form class="row g-2 mb-3">
      <div class="col-auto">
        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
      </div>
      <div class="col-auto">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
      </div>
      <div class="col-auto">
        <button class="btn btn-primary">Filter</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped">
        <thead><tr>
          <th>#</th><th>Nama</th><th>Member</th><th>Gender</th><th>Keperluan</th><th>Asal</th><th>Waktu</th>
        </tr></thead>
        <tbody>
          @foreach($visitors as $v)
            <tr>
              <td>{{ $v->id }}</td>
              <td>{{ $v->name }}</td>
              <td>{{ $v->member_id }}</td>
              <td>{{ $v->gender }}</td>
              <td>{{ $v->purpose }}</td>
              <td>{{ $v->faculty }}</td>
              <td>{{ $v->created_at->format('Y-m-d H:i') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $visitors->links() }}
    </div>
  </div>
</div>
</x-layouts-visitor>
