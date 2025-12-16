<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class BaseResourceController extends Controller
{
    protected string $resource;

    public function index(Request $request)
    {
        $resourceClass = $this->resource;
        $query = $resourceClass::eloquentQuery();

        // Apply Search
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search, $resourceClass) {
                foreach ($resourceClass::table() as $column) {
                    $columnData = $column->toArray();
                    if ($columnData['searchable']) {
                        $q->orWhere($columnData['name'], 'like', "%{$search}%");
                    }
                }
            });
        }

        // Apply Sorting
        if ($request->has('sort')) {
            $sort = $request->input('sort');
            $direction = $request->input('direction', 'asc');
            $query->orderBy($sort, $direction);
        }

        $records = $query->paginate(10);

        return Inertia::render('Resource/Index', [
            'resource' => [
                'label' => $resourceClass::getLabel(),
                'slug' => $resourceClass::getSlug(),
                'columns' => array_map(fn($c) => $c->toArray(), $resourceClass::table()),
            ],
            'records' => $records,
        ]);
    }

    public function create()
    {
        $resourceClass = $this->resource;

        return Inertia::render('Resource/Form', [
            'resource' => [
                'label' => $resourceClass::getLabel(),
                'slug' => $resourceClass::getSlug(),
                'fields' => array_map(fn($f) => $f->toArray(), $resourceClass::form()),
            ],
            'operation' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $resourceClass = $this->resource;
        $rules = [];

        foreach ($resourceClass::form() as $field) {
            $fieldData = $field->toArray();
            if (!empty($fieldData['rules'])) {
                $rules[$fieldData['name']] = $fieldData['rules'];
            }
        }

        $validated = $request->validate($rules);
        $resourceClass::getModel()::create($validated);

        return redirect()->route($resourceClass::getSlug() . '.index')
            ->with('success', $resourceClass::getLabel() . ' created successfully.');
    }

    public function edit($id)
    {
        $resourceClass = $this->resource;
        $record = $resourceClass::getModel()::findOrFail($id);

        return Inertia::render('Resource/Form', [
            'resource' => [
                'label' => $resourceClass::getLabel(),
                'slug' => $resourceClass::getSlug(),
                'fields' => array_map(fn($f) => $f->toArray(), $resourceClass::form()),
            ],
            'record' => $record,
            'operation' => 'edit',
        ]);
    }

    public function update(Request $request, $id)
    {
        $resourceClass = $this->resource;
        $record = $resourceClass::getModel()::findOrFail($id);

        $rules = [];
        foreach ($resourceClass::form() as $field) {
            $fieldData = $field->toArray();
            if (!empty($fieldData['rules'])) {
                $rules[$fieldData['name']] = $fieldData['rules'];
            }
        }

        $validated = $request->validate($rules);
        $record->update($validated);

        return redirect()->route($resourceClass::getSlug() . '.index')
            ->with('success', $resourceClass::getLabel() . ' updated successfully.');
    }

    public function destroy($id)
    {
        $resourceClass = $this->resource;
        $record = $resourceClass::getModel()::findOrFail($id);
        $record->delete();

        return redirect()->route($resourceClass::getSlug() . '.index')
            ->with('success', $resourceClass::getLabel() . ' deleted successfully.');
    }
}
