<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\StoreComplaintRequest;
use App\Http\Requests\Tenant\UpdateComplaintRequest;
use App\Models\Complaint;
use App\Services\Tenant\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $complaintService) {}

    public function index(Request $request): View
    {
        $tenant = $request->user()->tenant()->first();

        if (! $tenant) {
            return view('tenant.keluhan', [
                'title' => 'Keluhan Saya',
                'complaints' => Complaint::query()->whereRaw('1 = 0')->paginate(10)->withQueryString(),
                'stats' => ['total' => 0, 'menunggu' => 0, 'diproses' => 0, 'selesai' => 0],
                'hasTenantProfile' => false,
            ]);
        }

        $complaints = Complaint::query()
            ->where('tenant_id', $tenant->id)
            ->search($request->string('q')->toString())
            ->filterStatus($request->string('status')->toString())
            ->filterPrioritas($request->string('prioritas')->toString())
            ->latest('tanggal_lapor')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Complaint::where('tenant_id', $tenant->id)->count(),
            'menunggu' => Complaint::where('tenant_id', $tenant->id)->where('status', ComplaintStatus::Menunggu->value)->count(),
            'diproses' => Complaint::where('tenant_id', $tenant->id)->whereIn('status', [ComplaintStatus::Diproses->value, ComplaintStatus::Ditugaskan->value])->count(),
            'selesai' => Complaint::where('tenant_id', $tenant->id)->where('status', ComplaintStatus::Selesai->value)->count(),
        ];

        return view('tenant.keluhan', [
            'title' => 'Keluhan Saya',
            'complaints' => $complaints,
            'stats' => $stats,
            'hasTenantProfile' => true,
        ]);
    }

    public function show(Request $request, Complaint $complaint): View
    {
        $tenant = $request->user()->tenant()->first();
        abort_unless($tenant, 403, 'Akun Anda tidak memiliki profil tenant.');
        abort_unless($complaint->tenant_id === $tenant->id, 403);

        $complaint->load(['unit', 'photos', 'histories.actor', 'technician.user']);

        return view('tenant.keluhan-detail', [
            'title' => 'Detail Keluhan',
            'complaint' => $complaint,
        ]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $tenant = $request->user()->tenant()->with('unit')->firstOrFail();
        abort_unless($tenant->unit_id, 422, 'Tenant belum memiliki unit.');

        $this->complaintService->create(
            $tenant,
            $request->validated(),
            $request->file('foto', [])
        );

        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil dikirim.');
    }

    public function update(UpdateComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        $tenant = $request->user()->tenant()->first();
        abort_unless($tenant, 403, 'Akun Anda tidak memiliki profil tenant.');
        abort_unless($complaint->tenant_id === $tenant->id, 403);

        try {
            $this->complaintService->update(
                $complaint,
                $request->validated(),
                $request->file('foto', [])
            );
        } catch (HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage() ?: 'Aksi tidak dapat diproses.');
        }

        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil diperbarui.');
    }

    public function cancel(Request $request, Complaint $complaint): RedirectResponse
    {
        $tenant = $request->user()->tenant()->first();
        abort_unless($tenant, 403, 'Akun Anda tidak memiliki profil tenant.');
        abort_unless($complaint->tenant_id === $tenant->id, 403);

        try {
            $this->complaintService->cancel($complaint);
        } catch (HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage() ?: 'Aksi tidak dapat diproses.');
        }

        return redirect()->back()->with('success', 'Keluhan berhasil dibatalkan.');
    }

    public function destroy(Request $request, Complaint $complaint): RedirectResponse
    {
        $tenant = $request->user()->tenant()->first();
        abort_unless($tenant, 403, 'Akun Anda tidak memiliki profil tenant.');
        abort_unless($complaint->tenant_id === $tenant->id, 403);

        try {
            $this->complaintService->delete($complaint);
        } catch (HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage() ?: 'Aksi tidak dapat diproses.');
        }

        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil dihapus.');
    }
}
