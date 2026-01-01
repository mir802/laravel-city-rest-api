<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CityController extends Controller
{
    // In-memory "storage"
    private static array $cities = [
        ['id' => 1, 'name' => 'Addis Ababa', 'country' => 'Ethiopia'],
        ['id' => 2, 'name' => 'Nairobi', 'country' => 'Kenya'],
    ];

    // GET /api/cities
    public function index()
    {
        return response()->json(self::$cities);
    }

    // GET /api/cities/{id}
    public function show($id)
    {
        $city = collect(self::$cities)->firstWhere('id', (int)$id);

        if (!$city) {
            return response()->json(['message' => 'City not found'], 404);
        }

        return response()->json($city);
    }

    // POST /api/cities
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'country' => 'required|string',
        ]);

        $newCity = [
            'id' => count(self::$cities) + 1,
            'name' => $request->name,
            'country' => $request->country,
        ];

        self::$cities[] = $newCity;

        return response()->json($newCity, Response::HTTP_CREATED);
    }

    // PUT /api/cities/{id}
    public function update(Request $request, $id)
    {
        foreach (self::$cities as &$city) {
            if ($city['id'] === (int)$id) {
                $city['name'] = $request->name ?? $city['name'];
                $city['country'] = $request->country ?? $city['country'];

                return response()->json($city);
            }
        }

        return response()->json(['message' => 'City not found'], 404);
    }

    // DELETE /api/cities/{id}
    public function destroy($id)
    {
        foreach (self::$cities as $index => $city) {
            if ($city['id'] === (int)$id) {
                unset(self::$cities[$index]);
                return response()->json(['message' => 'City deleted']);
            }
        }

        return response()->json(['message' => 'City not found'], 404);
    }
}
