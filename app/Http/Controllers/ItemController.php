<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    private function notFound(): JsonResponse
    {
        return response()->json(['error' => 'not found'], 404);
    }

    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::orderBy('id')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());
        $item = Item::create($data);

        return response()->json(['data' => $item], 201);
    }

    public function show(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (!$item) {
            return $this->notFound();
        }

        return response()->json(['data' => $item]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::find($id);
        if (!$item) {
            return $this->notFound();
        }

        $data = $request->validate($this->rules());
        $item->update($data);

        return response()->json(['data' => $item]);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (!$item) {
            return $this->notFound();
        }

        $item->delete();

        return response()->json(['deleted' => true]);
    }
}