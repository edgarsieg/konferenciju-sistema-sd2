<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;

class ConferenceController extends Controller
{
    public function create()
    {
        return view('admin.conferences.create');
    }

    public function store(ConferenceRequest $request)
    {
        Conference::create($request->validated());

        return redirect()->route('conferences.index')
            ->with('success', __('messages.conference_created'));
    }

    public function edit(Conference $conference)
    {
        return view('admin.conferences.edit', compact('conference'));
    }

    public function update(ConferenceRequest $request, Conference $conference)
    {
        $conference->update($request->validated());

        return redirect()->route('conferences.index')
            ->with('success', __('messages.conference_updated'));
    }

    public function destroy(Conference $conference)
    {
        $deleted = Conference::whereKey($conference->id)
            ->where('date', '>=', now()->toDateString())
            ->delete();

        return redirect()->route('conferences.index')->with(
            $deleted ? 'success' : 'error',
            __($deleted ? 'messages.conference_deleted' : 'messages.past_conference_delete_error'),
        );
    }
}
