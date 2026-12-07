@extends('layouts.app')

@section('title', __('messages.conferences'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        @role('admin')
            <h1>{{ __('messages.conferences') }}</h1>
        @elserole('employee')
            <h1>{{ __('messages.employee_conferences') }}</h1>
        @else
            <h1>{{ __('messages.client_conferences') }}</h1>
            <p class="text-muted mb-0">{{ __('messages.client_description') }}</p>
        @endrole
    </div>

    @role('admin')
        <a href="{{ route('admin.conferences.create') }}" class="btn btn-success">{{ __('messages.create_conference') }}</a>
    @endrole
</div>

@role('admin', 'employee')
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('messages.title') }}</th>
                            <th>{{ __('messages.date') }}</th>
                            <th>{{ __('messages.time') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($conferences as $conference)
                            <tr>
                                <td>{{ $conference->title }}</td>
                                <td>{{ $conference->date }}</td>
                                <td>{{ $conference->displayTime() }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('conferences.show', $conference) }}" class="btn btn-sm btn-primary">{{ __('messages.view') }}</a>
                                        @role('admin')
                                            <a href="{{ route('admin.conferences.edit', $conference) }}" class="btn btn-sm btn-warning">{{ __('messages.edit') }}</a>
                                            <form method="POST" action="{{ route('admin.conferences.destroy', $conference) }}"
                                                  data-confirm-delete data-title="{{ __('messages.delete_confirmation_title') }}"
                                                  data-text="{{ __('messages.delete_confirmation_text') }}"
                                                  data-confirm="{{ __('messages.delete') }}" data-cancel="{{ __('messages.cancel') }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" @disabled($conference->hasPassed())>{{ __('messages.delete') }}</button>
                                            </form>
                                        @endrole
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">{{ __('messages.no_conferences') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="row g-4">
        @forelse($conferences as $conference)
            <div class="col-md-6 col-xl-4">
                <div class="card conference-card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="conference-card-header">
                            <h4 class="conference-title">{{ $conference->title }}</h4>
                            <p class="text-muted">{{ $conference->description }}</p>
                        </div>
                        <div class="conference-info">
                            <div><span class="conference-label">{{ __('messages.date') }}:</span> {{ $conference->date }}</div>
                            <div><span class="conference-label">{{ __('messages.time') }}:</span> {{ $conference->displayTime() }}</div>
                            <div><span class="conference-label">{{ __('messages.address') }}:</span> {{ $conference->address }}</div>
                        </div>
                        <div class="d-flex gap-3 mt-auto pt-3">
                            <a href="{{ route('conferences.show', $conference) }}" class="btn btn-outline-primary">{{ __('messages.view') }}</a>
                            @include('conferences.register', ['registered' => in_array($conference->id, $registeredConferenceIds, true)])
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>{{ __('messages.no_conferences') }}</p>
        @endforelse
    </div>
@endrole
@endsection
