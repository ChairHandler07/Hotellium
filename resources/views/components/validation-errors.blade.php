@if ($errors->any())
    <div class="glass border border-red-500/30 rounded-xl p-4 mb-4">
        <div class="font-medium text-red-400 mb-2">Whoops! Something went wrong.</div>
        <ul class="list-disc list-inside text-sm text-red-400/80 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
