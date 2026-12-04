@extends('ngo.layout.master')
@section('content')
    @php
        // field => labels shown in the "Board Display" column
        $toggles = [
            'status'        => ['label' => 'Notice',   'on' => 'Visible', 'off' => 'Hidden'],
            'show_quantity' => ['label' => 'Quantity', 'on' => 'Shown',   'off' => 'Hidden'],
            'show_rate'     => ['label' => 'Rate',     'on' => 'Shown',   'off' => 'Hidden'],
        ];
    @endphp

    <div class="wrapper">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                <h5 class="mb-0">Stock Notice List</h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-light px-3 py-2 mb-0 rounded">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Stock Notice</li>
                    </ol>
                </nav>
            </div>

            @if (session('success'))
                <div id="successMessage" class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card p-3 m-3 bg-light shadow rounded">
                <div class="card-header">
                    <a href="{{ route('stock-notice.create') }}" class="btn btn-success">+ Add Stock Notice</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped bg-white">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Session</th>
                                    <th>Date</th>
                                    <th>For</th>
                                    <th style="min-width:260px">Materials</th>
                                    <th style="min-width:230px">Home Board Display</th>
                                    <th style="width:140px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($notices as $notice)
                                    <tr class="{{ $notice->status ? '' : 'text-muted' }}">
                                        <td>{{ $notices->firstItem() + $loop->index }}</td>
                                        <td>{{ $notice->session }}</td>
                                        <td>{{ $notice->notice_date->format('d/m/Y') }}</td>
                                        <td>{{ $notice->notice_for }}</td>

                                        <td>
                                            <ul class="list-unstyled mb-0 small">
                                                @foreach ($notice->items as $item)
                                                    <li class="mb-1">
                                                        <strong>{{ $item->material_name }}</strong>
                                                        &ndash; {{ $item->quantity_label }}
                                                        @if ($item->rate_label)
                                                            <span class="badge badge-warning">{{ $item->rate_label }}</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>

                                        <td>
                                            @foreach ($toggles as $field => $t)
                                                @php $on = (bool) $notice->{$field}; @endphp
                                                <form action="{{ route('stock-notice.toggle', [$notice->id, $field]) }}" method="POST"
                                                    class="d-flex justify-content-between align-items-center mb-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <span class="small">
                                                        {{ $t['label'] }}:
                                                        <span class="badge {{ $on ? 'badge-success' : 'badge-secondary' }}">
                                                            {{ $on ? $t['on'] : $t['off'] }}
                                                        </span>
                                                    </span>
                                                    <button type="submit"
                                                        class="btn btn-sm {{ $on ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                                        {{ $on ? 'Hide' : 'Unhide' }}
                                                    </button>
                                                </form>
                                            @endforeach
                                        </td>

                                        <td>
                                            <a href="{{ route('stock-notice.edit', $notice->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('stock-notice.destroy', $notice->id) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Delete this stock notice?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No stock notice found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $notices->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection