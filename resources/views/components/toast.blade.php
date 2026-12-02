@props([
    'type' => 'success',
    'message' => '',
    'duration' => 5000,
])

<div
    {{ $attributes->merge(['class' => "toast-notification toast-{$type}", 'data-toast' => '', 'data-toast-duration' => $duration]) }}
    @if ($type === 'error') role="alert" @else role="status" @endif
>
    <span class="toast-icon" aria-hidden="true">
        @if ($type === 'success')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6L9 17l-5-5"/></svg>
        @elseif ($type === 'error')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 8v5M12 17h.01"/><circle cx="12" cy="12" r="9"/></svg>
        @else
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 11v5M12 8h.01"/><circle cx="12" cy="12" r="9"/></svg>
        @endif
    </span>
    <p class="toast-message">{{ $message }}</p>
    <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
</div>
