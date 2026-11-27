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
        $canView = $request->user()->can('tenants.view') || $request->user()->can('tenants.update') || $request->user()->can('tenants.delete');
        abort_unless($canView || $request->user()->can('tenants.create'), 403);

        if (! $canView) {
            return view('admin.tenant', [
                'title' => 'Tenant',
                'tenants' => Tenant::query()->whereRaw('1 = 0')->paginate(10)->withQueryString(),
                'units' => Unit::orderBy('nama')->get(),
                'stats' => ['total' => 0, 'aktif' => 0, 'nonaktif' => 0, 'kedaluwarsa' => 0],
                'canView' => false,
            ]);
        }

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
            'canView' => true,
        ]);
    }

    public function store(StoreTenantRequest $request): RedirectResponse
    {
        $this->tenantService->create($request->validated(), $request->file('foto'));

        return redirect()->route('tenant.index')->with('success', 'Tenant berhasil ditambahkan.');
    }

    public function show(Tenant $tenant): View
    {
        abort_unless(auth()->user()?->can('tenants.view') || auth()->user()?->can('tenants.update') || auth()->user()?->can('tenants.delete'), 403);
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
