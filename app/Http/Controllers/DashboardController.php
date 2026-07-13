<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ClinicalHistory;
use App\Models\Client;
use App\Models\Pet;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function overview(): JsonResponse
    {
        $today = Carbon::today();

        $clientsCount = Client::count();
        $petsCount = Pet::count();
        $todayConsultations = Appointment::whereDate('appointment_date', $today)->count();
        $monthConsultations = Appointment::whereMonth('appointment_date', $today->month)
            ->whereYear('appointment_date', $today->year)
            ->count();

        $recentActivities = collect()
            ->concat(
                Client::orderBy('created_at', 'desc')
                    ->take(2)
                    ->get(['id', 'first_name', 'last_name', 'email', 'created_at'])
                    ->map(function (Client $client) {
                        return [
                            'id'        => "client-{$client->id}",
                            'icon'      => 'mdi-account-plus',
                            'title'     => 'Nuevo cliente registrado',
                            'subtitle'  => "{$client->first_name} {$client->last_name}",
                            'time'      => $client->created_at->diffForHumans(),
                            'chipColor' => 'success',
                        ];
                    })
            )
            ->concat(
                ClinicalHistory::with('pet')
                    ->orderBy('created_at', 'desc')
                    ->take(2)
                    ->get()
                    ->map(function (ClinicalHistory $history) {
                        return [
                            'id'        => "history-{$history->id}",
                            'icon'      => 'mdi-clipboard-text-clock',
                            'title'     => 'Nueva historia clínica',
                            'subtitle'  => "{$history->pet->name} — {$history->reason}",
                            'time'      => $history->created_at->diffForHumans(),
                            'chipColor' => 'info',
                        ];
                    })
            )
            ->concat(
                Appointment::with(['pet', 'client'])
                    ->orderBy('created_at', 'desc')
                    ->take(4)
                    ->get()
                    ->map(function (Appointment $appointment) {
                        return [
                            'id'        => "appointment-{$appointment->id}",
                            'icon'      => 'mdi-calendar-clock',
                            'title'     => 'Nueva cita agendada',
                            'subtitle'  => "{$appointment->pet?->name} — {$appointment->reason}",
                            'time'      => $appointment->created_at->diffForHumans(),
                            'chipColor' => 'warning',
                        ];
                    })
            )
           ->sortBy(fn($item) => $item['time'] === 'just now' ? 0 : 1)
       ->values();
        $todayAppointments = Appointment::with(['pet', 'client'])
            ->whereDate('appointment_date', $today)
            ->orderBy('appointment_date')
            ->get()
            ->map(function (Appointment $appointment) {
                $date = Carbon::parse($appointment->appointment_date);
                return [
                    'id'    => $appointment->id,
                    'time'  => $date->format('h:i A'),
                    'pet'   => $appointment->pet?->name ?? '—',
                    'owner' => trim(($appointment->client?->first_name ?? '') . ' ' . ($appointment->client?->last_name ?? '')),
                    'done'  => $appointment->status === 'completada',
                    'color' => $appointment->status === 'completada' ? 'success' : 'primary',
                ];
            });

        return response()->json([
            'stats' => [
                'clients'             => $clientsCount,
                'pets'                => $petsCount,
                'consultations_today' => $todayConsultations,
                'consultations_month' => $monthConsultations,
            ],
            'recent_activities'  => $recentActivities,
            'today_appointments' => $todayAppointments,
        ]);
    }
}