@if (session('status'))
    <div class="tanish-toast" id="tanish-toast" role="status" aria-live="polite">
        <span class="tanish-toast-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </span>
        <span class="tanish-toast-text">{{ session('status') }}</span>
        <button type="button" class="tanish-toast-close" aria-label="Cerrar">&times;</button>
    </div>
@endif
