<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintStatus;
use App\Enums\TechnicianStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTechnicianRequest;
use App\Http\Requests\Admin\UpdateTechnicianRequest;
use App\Models\Technician;
use App\Services\Admin\TechnicianService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TechnicianController extends Controller
{
    public function __construct(private readonly TechnicianService $technicianService) {}

    public function index(Request $request): View
    {
        $canView = $request->user()->can('technicians.view') || $request->user()->can('technicians.update') || $request->user()->can('technicians.delete');
        abort_unless($canView || $request->user()->can('technicians.create'), 403);

        if (! $canView) {
            return view('admin.teknisi', [
                'title' => 'Teknisi',
                'technicians' => Technician::query()->whereRaw('1 = 0')->paginate(10)->withQueryString(),
                'stats' => ['total' => 0, 'tersedia' => 0, 'bertugas' => 0, 'nonaktif' => 0],
                'canView' => false,
            ]);
        }

        $technicians = Technician::query()
            ->with('user')
            ->withCount([
                'complaints as aktif_count' => fn ($q) => $q->whereIn('status', [ComplaintStatus::Menunggu->value, ComplaintStatus::Diproses->value, ComplaintStatus::Ditugaskan->value]),
                'complaints as selesai_count' => fn ($q) => $q->where('status', ComplaintStatus::Selesai->value),
            ])
            ->search($request->string('q')->toString())
            ->filterKeahlian($request->string('keahlian')->toString())
            ->filterStatus($request->string('status')->toString())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Technician::count(),
            'tersedia' => Technician::where('status', TechnicianStatus::Tersedia->value)->count(),
            'bertugas' => Technician::where('status', TechnicianStatus::Bertugas->value)->count(),
            'nonaktif' => Technician::where('status', TechnicianStatus::Nonaktif->value)->count(),
        ];

        return view('admin.teknisi', [
            'title' => 'Teknisi',
            'technicians' => $technicians,
            'stats' => $stats,
            'canView' => true,
        ]);
    }

    public function store(StoreTechnicianRequest $request): RedirectResponse
    {
        $this->technicianService->create($request->validated());

        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil ditambahkan.');
    }

    public function update(UpdateTechnicianRequest $request, Technician $technician): RedirectResponse
    {
        $this->technicianService->update($technician, $request->validated());

        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil diperbarui.');
    }

    public function destroy(Technician $technician): RedirectResponse
    {
        $this->technicianService->delete($technician);

        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil dihapus.');
    }
}
