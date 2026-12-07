@role('client')
    @if(!$conference->hasPassed())
        @if($registered)
            <span class="align-self-center">{{ __('messages.already_registered') }}</span>
        @else
            <form method="POST" action="{{ route('conferences.register', $conference) }}" class="m-0">
                @csrf
                <button class="btn btn-success">{{ __('messages.register') }}</button>
            </form>
        @endif
    @endif
@endrole
