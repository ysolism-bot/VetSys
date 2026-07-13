<?php

namespace App\Services;

use App\Models\Pet;

class PetService
{
    public function getAllPets()
    {
        return Pet::with('client')->orderBy('created_at', 'desc')->get();
    }

    public function createPet(array $data)
    {
        return Pet::create($data);
    }

    public function getPetById($id)
    {
        return Pet::with('client')->findOrFail($id);
    }

    public function updatePet($id, array $data)
    {
        $pet = $this->getPetById($id);
        $pet->update($data);
        return $pet;
    }

    public function deletePet($id)
    {
        $pet = $this->getPetById($id);
        return $pet->delete();
    }
}