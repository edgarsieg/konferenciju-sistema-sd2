<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConferenceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $staff = $user->hasRole('employee', 'admin');

        $conferences = Conference::query()
            ->when(! $staff, fn ($query) => $query->where('date', '>=', now()->toDateString()))
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $registeredConferenceIds = $user->hasRole('client')
            ? $user->conferences()->pluck('conferences.id')->all()
            : [];

        return view('conferences.index', compact('conferences', 'registeredConferenceIds'));
    }

    public function show(Request $request, Conference $conference)
    {
        $user = $request->user();
        abort_if($conference->hasPassed() && ! $user->hasRole('employee', 'admin'), 404);

        if ($user->hasRole('employee')) {
            $conference->load('users');
        }

        $registered = $user->hasRole('client')
            && $user->conferences()->whereKey($conference->id)->exists();

        return view('conferences.show', compact('conference', 'registered'));
    }

    public function register(Request $request, Conference $conference)
    {
        DB::transaction(function () use ($request, $conference): void {
            $conference = Conference::lockForUpdate()->findOrFail($conference->id);
            abort_if($conference->hasPassed(), 404);

            $request->user()->conferences()->syncWithoutDetaching([$conference->id]);
        });

        return redirect()->route('conferences.show', $conference)
            ->with('success', __('messages.registration_success'));
    }
}
