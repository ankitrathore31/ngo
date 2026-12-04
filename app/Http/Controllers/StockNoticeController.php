<?php

namespace App\Http\Controllers;

use App\Models\academic_session as AcademicSession;
use App\Models\StockNotice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockNoticeController extends Controller
{
    protected $toggleMessages = [
        'status' => [
            'Notice is now visible on the stock notice board.',
            'Notice is now hidden from the stock notice board.'
        ],
        'show_quantity' => [
            'Quantity column is now shown on the home board.',
            'Quantity column is now hidden on the home board.'
        ],
        'show_rate' => [
            'Rate column is now shown on the home board.',
            'Rate column is now hidden on the home board.'
        ],
    ];

    // List
    public function index()
    {
        $notices = StockNotice::with('items')
            ->orderByDesc('notice_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('ngo.notice.stock-notice-list', compact('notices'));
    }

    // Create
    public function create()
    {
        return view(
            'ngo.notice.add-stock-notice',
            $this->formData()
        );
    }

    // Store
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {

            $notice = StockNotice::create(
                $this->noticeFields($data)
            );

            $notice->items()->createMany(
                $this->itemRows($data['items'])
            );
        });

        return redirect()
            ->route('stock-notice.index')
            ->with('success', 'Stock notice added successfully.');
    }

    // Edit
    public function edit(StockNotice $stockNotice)
    {
        $stockNotice->load('items');

        return view(
            'ngo.notice.add-stock-notice',
            array_merge(
                $this->formData(),
                ['notice' => $stockNotice]
            )
        );
    }

    // Update
    public function update(Request $request, StockNotice $stockNotice)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data, $stockNotice) {

            $stockNotice->update(
                $this->noticeFields($data)
            );

            $stockNotice->items()->delete();

            $stockNotice->items()->createMany(
                $this->itemRows($data['items'])
            );
        });

        return redirect()
            ->route('stock-notice.index')
            ->with('success', 'Stock notice updated successfully.');
    }

    // Toggle
    public function toggle(StockNotice $stockNotice, string $field)
    {
        abort_unless(
            array_key_exists($field, $this->toggleMessages),
            404
        );

        $stockNotice->update([
            $field => ! $stockNotice->{$field}
        ]);

        return back()->with(
            'success',
            $this->toggleMessages[$field][$stockNotice->{$field} ? 0 : 1]
        );
    }

    // Delete
    public function destroy(StockNotice $stockNotice)
    {
        DB::transaction(function () use ($stockNotice) {
            $stockNotice->items()->delete();
            $stockNotice->delete();
        });

        return redirect()
            ->route('stock-notice.index')
            ->with('success', 'Stock notice and its items deleted successfully.');
    }

    // Validation
    protected function rules()
    {
        return [
            'session' => 'required|string|max:50',
            'date' => 'required|date_format:d/m/Y',
            'notice_for' => 'required|in:Home,Member,Staff',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',

            'show_quantity' => 'nullable|in:0,1',
            'show_rate' => 'nullable|in:0,1',

            'items' => 'required|array|min:1',
            'items.*.material_name' => 'required|string|max:150',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit' => 'required|string|max:30',
            'items.*.rate' => 'nullable|numeric|min:0',
            'items.*.rate_quantity' => 'nullable|numeric|min:0.01',
            'items.*.remark' => 'nullable|string|max:255',
        ];
    }

    // Main notice fields
    protected function noticeFields(array $data)
    {
        return [
            'session' => $data['session'],

            'notice_date' => Carbon::createFromFormat(
                'd/m/Y',
                $data['date']
            )->format('Y-m-d'),

            'notice_for' => $data['notice_for'],
            'description' => $data['description'] ?? null,
            'status' => (int) $data['status'],

            'show_quantity' => (int) ($data['show_quantity'] ?? 0),
            'show_rate' => (int) ($data['show_rate'] ?? 0),
        ];
    }

    // Material rows
    protected function itemRows(array $items)
    {
        return collect($items)->map(function ($item) {

            return [
                'material_name' => $item['material_name'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'rate' => $item['rate'] ?? null,
                'rate_quantity' => $item['rate_quantity'] ?? 1,
                'remark' => $item['remark'] ?? null,
            ];
        })->values()->all();
    }

    // Form dropdown data
    protected function formData()
    {
        return [
            'sessions' => AcademicSession::all(),

            'materials' => config(
                'stock_materials.materials',
                []
            ),

            'units' => config(
                'stock_materials.units',
                ['kg', 'ltr', 'pcs', 'bag']
            ),
        ];
    }
}
