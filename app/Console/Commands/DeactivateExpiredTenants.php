<?php

namespace App\Console\Commands;

use App\Services\Admin\TenantService;
use Illuminate\Console\Command;

class DeactivateExpiredTenants extends Command
{
    protected $signature = 'tenants:deactivate-expired';

    protected $description = 'Nonaktifkan tenant yang masa sewanya sudah berakhir dan sinkronkan status unit';

    public function handle(TenantService $tenantService): int
    {
        $count = $tenantService->deactivateExpired();

        $this->info("{$count} tenant kedaluwarsa dinonaktifkan.");

        return self::SUCCESS;
    }
}
