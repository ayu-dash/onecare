<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UnitStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUnitRequest;
use App\Http\Requests\Admin\UpdateUnitRequest;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function index(Request $request): View
    {
        $canView = $request->user()->can('units.view') || $request->user()->can('units.update') || $request->user()->can('units.delete');
        abort_unless($canView || $request->user()->can('units.create'), 403);

        if (! $canView) {
            return view('admin.unit', [
                'title' => 'Unit',
                'units' => Unit::query()->whereRaw('1 = 0')->paginate(10)->withQueryString(),
                'stats' => ['total' => 0, 'tersewa' => 0, 'tersedia' => 0, 'perbaikan' => 0],
                'lantaiOptions' => collect(),
                'canView' => false,
            ]);
        }

        $units = Unit::query()
            ->with('activeTenant.user')
            ->search($request->string('q')->toString())
            ->filterLantai($request->string('lantai')->toString())
            ->filterStatus($request->string('status')->toString())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Unit::count(),
            'tersewa' => Unit::where('status', UnitStatus::Tersewa->value)->count(),
            'tersedia' => Unit::where('status', UnitStatus::Tersedia->value)->count(),
            'perbaikan' => Unit::where('status', UnitStatus::DalamPerbaikan->value)->count(),
        ];

        $lantaiOptions = Unit::query()
            ->select('lantai')
            ->distinct()
            ->orderBy('lantai')
            ->pluck('lantai');

        return view('admin.unit', [
            'title' => 'Unit',
            'units' => $units,
            'stats' => $stats,
            'lantaiOptions' => $lantaiOptions,
            'canView' => true,
        ]);
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        Unit::create($request->validated());

        return redirect()->route('unit.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        $unit->update($request->validated());

        return redirect()->route('unit.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $unit->delete();

        return redirect()->route('unit.index')->with('success', 'Unit berhasil dihapus.');
    }
}
