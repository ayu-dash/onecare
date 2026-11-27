<x-layout>
    <x-slot:title>{{ $title ?? 'Dashboard' }}</x-slot:title>

    <x-page :role="auth()->user()->role">

        {{-- bento grid --}}
        <section class="grid gap-4 grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Total Keluhan" :value="$stats['total']" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" :value="$stats['menunggu']" icon="hourglass_top" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Diproses" :value="$stats['diproses']" icon="engineering" icon-class="bg-info-50 text-info-600" />
            <x-stat-card-featured label="Selesai" :value="$stats['selesai']" icon="task_alt" />

            <x-dashboard.complaint-chart class="col-span-2 lg:col-span-3" :chart="$complaintChart" />

            <x-dashboard.resolution-gauge
                class="col-span-2 lg:col-span-1"
                :percent="$resolution['percent']"
                :target="$resolution['target']"
                :on-time="$resolution['onTime']"
                :total="$resolution['total']" />

            <x-dashboard.new-complaints
                class="col-span-2"
                :complaints="$newComplaints"
                :total="$stats['menunggu']"
                :unassigned="$stats['menunggu']" />

            <x-dashboard.recent-activity class="col-span-2" :activities="$activities" />
        </section>
    </x-page>
</x-layout>
