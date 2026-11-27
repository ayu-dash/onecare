<?php

namespace App\Http\Controllers\Teknisi;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teknisi\UpdateTaskStatusRequest;
use App\Models\Complaint;
use App\Services\Teknisi\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService) {}

    public function index(Request $request): View
    {
        $technician = $request->user()->technician()->first();

        if (! $technician) {
            return view('teknisi.tugas', [
                'title' => 'Tugas Saya',
                'tasks' => Complaint::query()->whereRaw('1 = 0')->paginate(10)->withQueryString(),
                'stats' => ['total' => 0, 'menunggu' => 0, 'diproses' => 0, 'selesai' => 0],
                'hasTechnicianProfile' => false,
            ]);
        }

        $base = Complaint::query()->where('technician_id', $technician->id);

        $statusFilter = $request->string('status')->toString();
        $tasksQuery = (clone $base)
            ->with(['tenant.user', 'unit'])
            ->search($request->string('q')->toString())
            ->filterPrioritas($request->string('prioritas')->toString());

        if ($statusFilter === 'menunggu') {
            $tasksQuery->whereIn('status', [ComplaintStatus::Menunggu->value, ComplaintStatus::Ditugaskan->value]);
        } else {
            $tasksQuery->filterStatus($statusFilter);
        }

        $tasks = $tasksQuery
            ->latest('tanggal_lapor')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => (clone $base)->count(),
            'menunggu' => (clone $base)->whereIn('status', [ComplaintStatus::Menunggu->value, ComplaintStatus::Ditugaskan->value])->count(),
            'diproses' => (clone $base)->where('status', ComplaintStatus::Diproses->value)->count(),
            'selesai' => (clone $base)->where('status', ComplaintStatus::Selesai->value)->count(),
        ];

        return view('teknisi.tugas', [
            'title' => 'Tugas Saya',
            'tasks' => $tasks,
            'stats' => $stats,
            'hasTechnicianProfile' => true,
        ]);
    }

    public function show(Request $request, Complaint $complaint): View
    {
        $technician = $request->user()->technician()->first();
        abort_unless($technician, 403, 'Akun Anda tidak memiliki profil teknisi.');
        abort_unless($complaint->technician_id === $technician->id, 403);

        $complaint->load(['tenant.user', 'unit', 'photos', 'histories.actor']);

        return view('teknisi.tugas-detail', [
            'title' => 'Detail Tugas',
            'complaint' => $complaint,
        ]);
    }

    public function updateStatus(UpdateTaskStatusRequest $request, Complaint $complaint): RedirectResponse
    {
        $technician = $request->user()->technician()->first();
        abort_unless($technician, 403, 'Akun Anda tidak memiliki profil teknisi.');
        abort_unless($complaint->technician_id === $technician->id, 403);

        try {
            $this->taskService->updateStatus(
                $complaint,
                $request->validated('status'),
                $request->validated('catatan'),
                $request->user(),
            );
        } catch (HttpException $e) {
            return redirect()->back()->with('error', $e->getMessage() ?: 'Aksi tidak dapat diproses.');
        }

        return redirect()->back()->with('success', 'Status tugas berhasil diperbarui.');
    }
}
