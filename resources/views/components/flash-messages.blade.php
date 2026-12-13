@if (session('success') || session('error') || session('status'))
    <div class="space-y-3">
        @if (session('success'))
            <div class="rounded-lg border border-primary/20 bg-primary/10 px-4 py-3 text-sm font-medium text-primary" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-crimson/20 bg-crimson/10 px-4 py-3 text-sm font-medium text-crimson" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-lg border border-gold/40 bg-gold/20 px-4 py-3 text-sm font-medium text-midnight" role="status">
                {{ session('status') }}
            </div>
        @endif
    </div>
@endif
