@php
    $newComplaints = [
        ['title' => 'AC Mati & Bocor di Ruang Tamu', 'priority' => 'tinggi', 'unit' => 'Tower A - Unit 1204', 'tenant' => 'Budi Santoso', 'time' => '15 menit lalu'],
        ['title' => 'Pipa Wastafel Dapur Tersumbat', 'priority' => 'sedang', 'unit' => 'Tower B - Unit 0502', 'tenant' => 'Siti Rahma', 'time' => '42 menit lalu'],
        ['title' => 'MCB Listrik Turun Berkala', 'priority' => 'tinggi', 'unit' => 'Tower A - Unit 0811', 'tenant' => 'Ahmad Fauzi', 'time' => '1 jam lalu'],
    ];

    $activities = [
        ['icon' => 'build', 'text' => 'Teknisi Hendra memulai perbaikan AC di B-0301', 'time' => '10 mnt lalu', 'status' => 'proses'],
        ['icon' => 'task_alt', 'text' => 'Keluhan kebocoran di A-0708 dinyatakan selesai', 'time' => '1 jam lalu', 'status' => 'selesai'],
        ['icon' => 'mark_email_unread', 'text' => 'Keluhan baru diajukan oleh Unit B-0902', 'time' => '2 jam lalu', 'status' => 'menunggu'],
    ];
@endphp

<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    <x-page role="admin">

        {{-- bento grid --}}
        <section class="grid gap-4 grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Total Keluhan" value="128" icon="assignment" icon-class="bg-primary-50 text-primary" />
            <x-stat-card label="Menunggu" value="14" icon="hourglass_top" icon-class="bg-warning-100 text-warning-600" />
            <x-stat-card label="Diproses" value="23" icon="engineering" icon-class="bg-info-50 text-info-600" />
            <x-stat-card-featured label="Selesai" value="91" icon="task_alt" />

            <x-dashboard.complaint-chart class="col-span-2 lg:col-span-3" />

            <x-dashboard.resolution-gauge
                class="col-span-2 lg:col-span-1"
                :percent="80" :target="85" :on-time="73" :total="91" />

            <x-dashboard.new-complaints
                class="col-span-2"
                :complaints="$newComplaints" :total="14" :unassigned="3" />

            <x-dashboard.recent-activity class="col-span-2" :activities="$activities" />
        </section>
    </x-page>
</x-layout>