<?php
namespace App\Services;

use App\Models\Service;

class ServiceService
{
    public function create($request)
    {
        $service = Service::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return $service;
    }

  public function getAllServices($perPage = 10)
    {
        return Service::select('id', 'name', 'description', 'price')->paginate($perPage);
    }
}
