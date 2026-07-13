<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Pet;
use App\Models\ClinicalHistory;
use Carbon\Carbon;

class DashboardService
{
    public function overview(): array
    {
        $today = Carbon::today();

        return [
            'stats' => [
                'clients'              => Client::count(),
                'pets'                 => Pet::count(),
                'consultations_today'  => Appointment::whereDate('appointment_date', $today)->count(),
                'consultations_month'  => Appointment::whereMonth('appointment_date', $today->month)->count(),
            ],
            'recent_activities' => ClinicalHistory::with('pet')
                ->latest()
                ->take(5)
                ->get()
                ->map(fn($h) => [
                    'id'        => $h->id,
                    'icon'      => 'mdi-clipboard-pulse',
                    'title'     => 'Nueva historia clínica',
                    'subtitle'  => $h->pet?->name . ' — ' . $h->diagnosis,
                    'time'      => $h->created_at->diffForHumans(),
                    'chipColor' => 'info',
                ]),
            'today_appointments' => Appointment::with(['pet', 'client'])
                ->whereDate('appointment_date', $today)
                ->orderBy('appointment_date')
                ->get()
                ->map(fn($a) => [
                    'time'  => Carbon::parse($a->appointment_date)->format('h:i A'),
                    'pet'   => $a->pet?->name,
                    'owner' => $a->client?->first_name . ' ' . $a->client?->last_name,
                    'done'  => $a->status === 'completada',
                ]),
        ];
    }
}