@if ($message = session('message'))
    <div class="alert alert-success border-0 rounded-pill px-3 py-2 mb-3 d-flex align-items-center justify-content-between">
        <span>{{ $message }}</span>
        @if ($undoRoute=session('undoRoute'))
            <form action="{{ $undoRoute }}" method="POST" style="display: inline">
            @csrf
            @method('delete')
                <button class="btn btn-link p-0 text-success">Undo</button>
            </form>
            @endif
        </div>

    @endif