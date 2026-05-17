<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'in:name,registered_at'],
            'level' => ['nullable', 'string'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Courier::query();
        $perPage = (int) ($validated['per_page'] ?? 15);

        if (! empty($validated['search'])) {
            $terms = preg_split('/\s+/', trim($validated['search']));

            foreach ($terms as $term) {
                $query->where(function ($builder) use ($term) {
                    $keyword = '%' . $term . '%';

                    $builder->where('name', 'like', $keyword)
                        ->orWhere('code', 'like', $keyword)
                        ->orWhere('phone', 'like', $keyword)
                        ->orWhere('email', 'like', $keyword);
                });
            }
        }

        if (! empty($validated['level'])) {
            $levels = collect(explode(',', $validated['level']))
                ->map(function ($level) {
                    return (int) trim($level);
                })
                ->filter(function ($level) {
                    return $level >= 1 && $level <= 5;
                })
                ->unique()
                ->values()
                ->all();

            if (! empty($levels)) {
                $query->whereIn('level', $levels);
            }
        }

        $sort = $validated['sort'] ?? 'name';

        if ($sort === 'registered_at') {
            $query->orderByDesc('registered_at')->orderBy('name');
        } else {
            $query->orderBy('name');
        }

        return response()->json($query->paginate($perPage));
    }

    public function store(StoreCourierRequest $request)
    {
        $courier = Courier::create($request->validated());

        return response()->json($courier->fresh(), 201);
    }

    public function show(Courier $courier)
    {
        return response()->json($courier);
    }

    public function update(UpdateCourierRequest $request, Courier $courier)
    {
        $courier->update($request->validated());

        return response()->json($courier->fresh());
    }

    public function destroy(Courier $courier)
    {
        $courier->delete();

        return response()->json(null, 204);
    }
}
