<?php

namespace App\Http\Controllers;

use App\Models\ImportRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImportRequestController extends Controller
{
    public function index()
    {
        $requests = Auth::user()->importRequests()->latest()->paginate(10);

        return view('imports.index', compact('requests'));
    }

    public function create()
    {
        return view('imports.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'make' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1990', 'max:'.(date('Y') + 1)],
            'origin_country' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'needs_financing' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $importRequest = Auth::user()->importRequests()->create($data + ['status' => 'submitted']);

        return redirect()->route('imports.show', $importRequest)->with('status', 'Import request submitted.');
    }

    public function show(ImportRequest $importRequest)
    {
        abort_unless($importRequest->user_id === Auth::id(), 403);

        return view('imports.show', ['importRequest' => $importRequest]);
    }
}
