@extends('ngo.layout.master')
@section('content')
    @php
        $isEdit = isset($notice);

        $rows = old(
            'items',
            $isEdit
                ? $notice->items
                    ->map(
                        fn($i) => [
                            'material_name' => $i->material_name,
                            'quantity' => $i->quantity,
                            'unit' => $i->unit,
                            'rate' => $i->rate,
                            'rate_quantity' => $i->rate_quantity,
                            'remark' => $i->remark,
                        ],
                    )
                    ->toArray()
                : [
                    [
                        'material_name' => '',
                        'quantity' => '',
                        'unit' => 'kg',
                        'rate' => '',
                        'rate_quantity' => 1,
                        'remark' => '',
                    ],
                ],
        );

        $statusVal = old('status', $isEdit ? (int) $notice->status : 1);
        $showQty = old('show_quantity', $isEdit ? (int) $notice->show_quantity : 1);
        $showRate = old('show_rate', $isEdit ? (int) $notice->show_rate : 1);
    @endphp
    <div class="wrapper">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-item-center mb-3 mt-2">
                <h5 class="mb-0">Add Stock Notice</h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-light px-3 py-2 mb-0 rounded">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Notice</li>
                    </ol>
                </nav>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $isEdit ? route('stock-notice.update', $notice->id) : route('stock-notice.store') }}"
                method="POST">

                @csrf

                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-3 mb-3 form-group">
                        <label class="form-label">Notice Session <span class="text-danger">*</span></label>
                        <select name="session" class="form-control @error('session') is-invalid @enderror">
                            <option value="">Select Session</option>
                            @foreach ($sessions as $s)
                                <option value="{{ $s->session_date }}"
                                    {{ old('session', $notice->session ?? '') == $s->session_date ? 'selected' : '' }}>
                                    {{ $s->session_date }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3 form-group">
                        <label class="form-label">Notice Date <span class="text-danger">*</span></label>
                        <input type="text" name="date"
                            class="datepicker form-control @error('date') is-invalid @enderror"
                            value="{{ old('date', $isEdit ? $notice->notice_date->format('d/m/Y') : '') }}"
                            placeholder="DD/MM/YYYY" autocomplete="off">
                    </div>

                    <div class="col-md-3 mb-3 form-group">
                        <label class="form-label">Notice For <span class="text-danger">*</span></label>
                        <select name="notice_for" class="form-control @error('notice_for') is-invalid @enderror">
                            <option value="">Select For</option>
                            @foreach (['Home', 'Member', 'Staff'] as $for)
                                <option value="{{ $for }}"
                                    {{ old('notice_for', $notice->notice_for ?? '') == $for ? 'selected' : '' }}>
                                    {{ $for }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3 form-group">
                        <label class="form-label">Stock Notice Board <span class="text-danger">*</span></label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $statusVal == 1 ? 'selected' : '' }}>Visible</option>
                            <option value="0" {{ $statusVal == 0 ? 'selected' : '' }}>Hidden</option>
                        </select>
                    </div>
                </div>

                {{-- Materials --}}
                <h6 class="mt-2">Stock Materials <span class="text-danger">*</span></h6>
                <div class="table-responsive">
                    <table class="table table-bordered bg-white" id="itemsTable">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:45px">#</th>
                                <th style="min-width:200px">Material Name</th>
                                <th style="width:120px">Quantity</th>
                                <th style="width:110px">Unit</th>
                                <th style="width:120px">Rate (₹)</th>
                                <th style="width:120px"
                                    title="Rate is for how many units. Example: ₹60 per 1 kg, or ₹120 per 12 pcs">Rate Qty
                                </th>
                                <th style="min-width:150px">Remark</th>
                                <th style="width:55px"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody">
                            @foreach ($rows as $i => $row)
                                <tr>
                                    <td class="row-no">{{ $loop->iteration }}</td>
                                    <td><input type="text" name="items[{{ $i }}][material_name]"
                                            list="materialList" class="form-control"
                                            value="{{ $row['material_name'] ?? '' }}"
                                            placeholder="Select or type material"></td>
                                    <td><input type="number" step="0.01" min="0"
                                            name="items[{{ $i }}][quantity]" class="form-control"
                                            value="{{ $row['quantity'] ?? '' }}" placeholder="0"></td>
                                    <td><input type="text" name="items[{{ $i }}][unit]" list="unitList"
                                            class="form-control" value="{{ $row['unit'] ?? '' }}" placeholder="kg / ltr">
                                    </td>
                                    <td><input type="number" step="0.01" min="0"
                                            name="items[{{ $i }}][rate]" class="form-control"
                                            value="{{ $row['rate'] ?? '' }}" placeholder="0.00"></td>
                                    <td><input type="number" step="0.01" min="0.01"
                                            name="items[{{ $i }}][rate_quantity]" class="form-control"
                                            value="{{ $row['rate_quantity'] ?? 1 }}" placeholder="1"></td>
                                    <td><input type="text" name="items[{{ $i }}][remark]"
                                            class="form-control" value="{{ $row['remark'] ?? '' }}"></td>
                                    <td class="text-center"><button type="button"
                                            class="btn btn-sm btn-danger remove-row">&times;</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button type="button" class="btn btn-sm btn-primary" id="addRow">+ Add Material</button>
                    <small class="text-muted">Rate Qty = rate is for how many units. Example: ₹60 per <b>1</b> kg, ₹120 per
                        <b>12</b> pcs. Leave Rate empty if not needed.</small>
                </div>

                <datalist id="materialList">
                    @foreach ($materials as $m)
                        <option value="{{ $m }}">
                    @endforeach
                </datalist>
                <datalist id="unitList">
                    @foreach ($units as $u)
                        <option value="{{ $u }}">
                    @endforeach
                </datalist>

                {{-- Home board display options --}}
                <div class="border rounded bg-white p-3 mb-3">
                    <h6 class="mb-2">Home Notice Board Display</h6>

                    <input type="hidden" name="show_quantity" value="0">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="show_quantity" id="show_quantity"
                            value="1" {{ $showQty ? 'checked' : '' }}>
                        <label class="form-check-label" for="show_quantity">Show Quantity column</label>
                    </div>

                    <input type="hidden" name="show_rate" value="0">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="show_rate" id="show_rate" value="1"
                            {{ $showRate ? 'checked' : '' }}>
                        <label class="form-check-label" for="show_rate">Show Rate column</label>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3 form-group">
                        <label class="form-label">Notice Description</label>
                        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $notice->description ?? '') }}</textarea>
                    </div>
                </div>

                <input type="submit" class="btn btn-success" value="Submit">
                <a href="{{ route('stock-notice.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>

            <template id="rowTemplate">
                <tr>
                    <td class="row-no"></td>
                    <td><input type="text" name="items[__INDEX__][material_name]" list="materialList"
                            class="form-control" placeholder="Select or type material"></td>
                    <td><input type="number" step="0.01" min="0" name="items[__INDEX__][quantity]"
                            class="form-control" placeholder="0"></td>
                    <td><input type="text" name="items[__INDEX__][unit]" list="unitList" class="form-control"
                            placeholder="kg / ltr"></td>
                    <td><input type="number" step="0.01" min="0" name="items[__INDEX__][rate]"
                            class="form-control" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0.01" name="items[__INDEX__][rate_quantity]"
                            class="form-control" value="1" placeholder="1"></td>
                    <td><input type="text" placeholder="Optional" name="items[__INDEX__][remark]" class="form-control"></td>
                    <td class="text-center"><button type="button"
                            class="btn btn-sm btn-danger remove-row">&times;</button></td>
                </tr>
            </template>
        </div>
    </div>
    <script>
        (function() {
            var body = document.getElementById('itemsBody');
            var tpl = document.getElementById('rowTemplate').innerHTML;
            var index = {{ count($rows) }};

            function renumber() {
                body.querySelectorAll('.row-no').forEach(function(td, i) {
                    td.textContent = i + 1;
                });
            }

            document.getElementById('addRow').addEventListener('click', function() {
                body.insertAdjacentHTML('beforeend', tpl.replace(/__INDEX__/g, index++));
                renumber();
            });

            body.addEventListener('click', function(e) {
                if (!e.target.classList.contains('remove-row')) return;
                if (body.querySelectorAll('tr').length === 1) return; // keep at least one row
                e.target.closest('tr').remove();
                renumber();
            });
        })();
    </script>
@endsection
