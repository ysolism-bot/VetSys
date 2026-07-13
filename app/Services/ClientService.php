<?php

namespace App\Services;

use App\Models\Client;

class ClientService
{
    public function getAllClients()
    {
        return Client::orderBy('created_at', 'desc')->get();
    }

    public function createClient(array $data)
    {
        return Client::create($data);
    }

    public function getClientById($id)
    {
        return Client::findOrFail($id);
    }

    public function updateClient($id, array $data)
    {
        $client = $this->getClientById($id);
        $client->update($data);
        return $client;
    }

    public function deleteClient($id)
    {
        $client = $this->getClientById($id);
        return $client->delete();
    }
}