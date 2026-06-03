@if (session('status') || session('error'))
    <div
        id="rijschool-flash"
        class="mb-6 inline-block rounded-none border-2 border-red-300 bg-white px-4 py-2 text-lg font-semibold text-red-500"
    >
        {{ session('status') ?? session('error') }}
    </div>

    <script>
        window.setTimeout(() => {
            const flash = document.getElementById('rijschool-flash');

            @if (session('redirect_after'))
                window.location.href = @json(session('redirect_after'));
            @else
                if (flash) {
                    flash.remove();
                }
            @endif
        }, 3000);
    </script>
@endif
