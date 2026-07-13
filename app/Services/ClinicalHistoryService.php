<?php

namespace App\Services;

use App\Models\ClinicalHistory;

class ClinicalHistoryService
{
    public function getAllHistories()
    {
        return ClinicalHistory::with(['pet', 'veterinarian'])->orderBy('consultation_date', 'desc')->get();
    }

    public function getHistoriesByPet($petId)
    {
        return ClinicalHistory::with('veterinarian')
            ->where('pet_id', $petId)
            ->orderBy('consultation_date', 'desc')
            ->get();
    }

    public function createHistory(array $data)
    {
        return ClinicalHistory::create($data);
    }

    public function getHistoryById($id)
    {
        return ClinicalHistory::with(['pet', 'veterinarian'])->findOrFail($id);
    }

    public function updateHistory($id, array $data)
    {
        $history = $this->getHistoryById($id);
        $history->update($data);
        return $history;
    }

    public function deleteHistory($id)
    {
        $history = $this->getHistoryById($id);
        return $history->delete();
    }
}
