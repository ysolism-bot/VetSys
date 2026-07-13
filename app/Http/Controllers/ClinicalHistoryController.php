<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ClinicalHistoryService;

class ClinicalHistoryController extends Controller
{
    protected $historyService;

    public function __construct(ClinicalHistoryService $historyService)
    {
        $this->historyService = $historyService;
    }

    public function index()
    {
        return response()->json($this->historyService->getAllHistories());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'consultation_date' => 'required|date',
            'reason' => 'required|string|max:255',
            'symptoms' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Inject the currently authenticated veterinarian's user_id
        $data['user_id'] = $request->user()->id;

        return response()->json($this->historyService->createHistory($data), 201);
    }

    public function show($id)
    {
        return response()->json($this->historyService->getHistoryById($id));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'pet_id' => 'sometimes|required|exists:pets,id',
            'consultation_date' => 'sometimes|required|date',
            'reason' => 'sometimes|required|string|max:255',
            'symptoms' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        return response()->json($this->historyService->updateHistory($id, $data));
    }

    public function destroy($id)
    {
        $this->historyService->deleteHistory($id);
        return response()->json(['message' => 'History record deleted successfully']);
    }
}
