<?php

namespace Tests\Unit;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Services\Admin\DashboardService;
use Tests\TestCase;

class DashboardServiceTest extends TestCase
{
    public function test_stats_returns_correct_counts(): void
    {
        Complaint::factory()->create(['status' => ComplaintStatus::Menunggu->value]);
        Complaint::factory()->create(['status' => ComplaintStatus::Diproses->value]);
        Complaint::factory()->create(['status' => ComplaintStatus::Selesai->value]);

        $stats = (new DashboardService)->stats();

        $this->assertSame(3, $stats['total']);
        $this->assertSame(1, $stats['menunggu']);
        $this->assertSame(1, $stats['diproses']);
        $this->assertSame(1, $stats['selesai']);
    }
}
