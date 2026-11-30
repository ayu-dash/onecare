<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintStatus;
use App\Enums\TechnicianStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignComplaintRequest;
use App\Http\Requests\Admin\RejectComplaintRequest;
use App\Http\Requests\Admin\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\Technician;
use App\Models\Tenant;
use App\Services\Admin\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $complaintService) {}

    public function index(Request $request): View
    {
        $complaints = Complaint::query()
            ->with(['tenant.user', 'unit', 'technician.user'])
            ->search($request->string('q')->toString())
            ->filterStatus($request->string('status')->toString())
            ->filterKategori($request->string('kategori')->toString())
            ->filterPrioritas($request->string('prioritas')->toString())
            ->latest('tanggal_lapor')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Complaint::count(),
            'menunggu' => Complaint::where('status', ComplaintStatus::Menunggu->value)->count(),
            'diproses' => Complaint::whereIn('status', [ComplaintStatus::Diproses->value, ComplaintStatus::Ditugaskan->value])->count(),
            'selesai' => Complaint::where('status', ComplaintStatus::Selesai->value)->count(),
        ];

        $tenants = Tenant::with('user')->orderBy('id')->get();

        return view('admin.keluhan', [
            'title' => 'Keluhan',
            'complaints' => $complaints,
            'stats' => $stats,
            'tenants' => $tenants,
        ]);
    }

    public function create(): View
    {
        $tenants = Tenant::with('user')->orderBy('id')->get();

        return view('admin.keluhan-create', [
            'title' => 'Buat Keluhan',
            'tenants' => $tenants,
            'categories' => ComplaintCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $this->complaintService->create(
            $request->validated(),
            $request->file('foto', []),
            $request->user(),
        );

        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil dibuat.');
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load(['tenant.user', 'unit', 'technician.user', 'photos', 'histories.actor']);

        $technicians = Technician::with('user')
            ->where('status', '!=', TechnicianStatus::Nonaktif->value)
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->where('keahlian', $complaint->kategori)
            ->withCount(['complaints as aktif_count' => fn ($q) => $q->whereIn('status', [
                ComplaintStatus::Menunggu->value,
                ComplaintStatus::Diproses->value,
                ComplaintStatus::Ditugaskan->value,
            ])])
            ->withCount(['complaints as selesai_count' => fn ($q) => $q->where('status', ComplaintStatus::Selesai->value)])
            ->orderByRaw("CASE WHEN status = 'Tersedia' THEN 0 ELSE 1 END")
            ->get();

        return view('admin.keluhan-detail', [
            'title' => 'Detail Keluhan',
            'complaint' => $complaint,
            'technicians' => $technicians,
        ]);
    }

    public function assign(AssignComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        try {
            $this->complaintService->assign(
                $complaint,
                (int) $request->validated('technician_id'),
                (string) $request->validated('prioritas'),
                $request->user(),
            );
        } catch (HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage() ?: 'Aksi tidak dapat diproses.');
        }

        return redirect()->route('keluhan.show', $complaint)->with('success', 'Teknisi berhasil ditugaskan.');
    }

    public function reject(RejectComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        try {
            $this->complaintService->reject(
                $complaint,
                $request->validated('alasan'),
                $request->user(),
            );
        } catch (HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage() ?: 'Aksi tidak dapat diproses.');
        }

        return redirect()->route('keluhan.show', $complaint)->with('success', 'Keluhan berhasil ditolak.');
    }

    public function cancel(Request $request, Complaint $complaint): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->complaintService->cancel(
                $complaint,
                $data['alasan'] ?? null,
                $request->user(),
            );
        } catch (HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage() ?: 'Aksi tidak dapat diproses.');
        }

        return redirect()->route('keluhan.show', $complaint)->with('success', 'Keluhan berhasil dibatalkan.');
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        $this->complaintService->delete($complaint);

        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil dihapus.');
    }
}
