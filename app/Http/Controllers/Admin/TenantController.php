<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTenantRequest;
use App\Http\Requests\Admin\UpdateTenantRequest;
use App\Models\Tenant;
use App\Models\Unit;
use App\Services\Admin\TenantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function __construct(private readonly TenantService $tenantService) {}

    public function index(Request $request): View
    {
        $tenants = Tenant::query()
            ->with(['user', 'unit'])
            ->search($request->string('q')->toString())
            ->filterLokasi($request->string('lokasi')->toString())
            ->filterStatus($request->string('status')->toString())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $today = now()->toDateString();

        $stats = [
            'total' => Tenant::count(),
            'aktif' => Tenant::whereHas('user', fn ($q) => $q->where('is_active', true))
                ->whereDate('tanggal_akhir_sewa', '>=', $today)
                ->count(),
            'nonaktif' => Tenant::whereHas('user', fn ($q) => $q->where('is_active', false))
                ->whereDate('tanggal_akhir_sewa', '>=', $today)
                ->count(),
            'kedaluwarsa' => Tenant::whereDate('tanggal_akhir_sewa', '<', $today)->count(),
        ];

        return view('admin.tenant', [
            'title' => 'Tenant',
            'tenants' => $tenants,
            'units' => Unit::orderBy('nama')->get(),
            'stats' => $stats,
        ]);
    }

    public function store(StoreTenantRequest $request): RedirectResponse
    {
        $this->tenantService->create($request->validated(), $request->file('foto'));

        return redirect()->route('tenant.index')->with('success', 'Tenant berhasil ditambahkan.');
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load(['user', 'unit', 'complaints' => fn ($q) => $q->latest('tanggal_lapor')]);

        $stats = [
            'total' => $tenant->complaints->count(),
            'aktif' => $tenant->complaints->filter(fn ($c) => in_array($c->status->value, ['Menunggu', 'Diproses', 'Ditugaskan'], true))->count(),
            'selesai' => $tenant->complaints->filter(fn ($c) => $c->status->value === 'Selesai')->count(),
        ];

        return view('admin.tenant-detail', [
            'title' => 'Detail Tenant',
            'tenant' => $tenant,
            'tenantStats' => $stats,
        ]);
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $this->tenantService->update(
            $tenant,
            $request->validated(),
            $request->file('foto'),
            $request->boolean('hapus_foto')
        );

        return redirect()->route('tenant.index')->with('success', 'Tenant berhasil diperbarui.');
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $this->tenantService->delete($tenant);

        return redirect()->route('tenant.index')->with('success', 'Tenant berhasil dihapus.');
    }
}
