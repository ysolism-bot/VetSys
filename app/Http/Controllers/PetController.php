<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PetService;

class PetController extends Controller
{
    protected $petService;

    public function __construct(PetService $petService)
    {
        $this->petService = $petService;
    }

    public function index()
    {
        return response()->json($this->petService->getAllPets());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'weight' => 'nullable|numeric',
            'gender' => 'nullable|string|max:50',
        ]);

        return response()->json($this->petService->createPet($data), 201);
    }

    public function show($id)
    {
        return response()->json($this->petService->getPetById($id));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'client_id' => 'sometimes|required|exists:clients,id',
            'name' => 'sometimes|required|string|max:255',
            'species' => 'sometimes|required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'weight' => 'nullable|numeric',
            'gender' => 'nullable|string|max:50',
        ]);

        return response()->json($this->petService->updatePet($id, $data));
    }

    public function destroy($id)
    {
        $this->petService->deletePet($id);
        return response()->json(['message' => 'Pet deleted successfully']);
    }
}
