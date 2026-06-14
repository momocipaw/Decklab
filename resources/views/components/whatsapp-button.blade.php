{{-- Floating WhatsApp Button — After Sales Service --}}
<a href="https://wa.me/6285781208745?text=Halo%20DeckLab%2C%20saya%20butuh%20bantuan%20mengenai%20pesanan%20saya."
   target="_blank"
   rel="noopener noreferrer"
   title="Chat WhatsApp — After Sales Service"
   class="wa-float-btn"
   aria-label="Hubungi kami via WhatsApp">

    {{-- Pulse ring --}}
    <span class="wa-pulse"></span>

    {{-- WhatsApp Icon --}}
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="wa-icon" fill="currentColor" aria-hidden="true">
        <path d="M16.003 2C8.28 2 2 8.28 2 16.003c0 2.478.658 4.844 1.895 6.9L2 30l7.338-1.857A13.944 13.944 0 0016.003 30C23.72 30 30 23.72 30 16.003 30 8.28 23.72 2 16.003 2zm0 25.538a11.52 11.52 0 01-5.897-1.617l-.424-.252-4.352 1.102 1.14-4.222-.277-.44a11.505 11.505 0 01-1.728-6.107c0-6.378 5.16-11.538 11.538-11.538s11.538 5.16 11.538 11.538-5.16 11.536-11.538 11.536zm6.327-8.646c-.347-.174-2.054-1.014-2.373-1.129-.32-.116-.553-.174-.786.174-.232.347-.9 1.129-1.103 1.362-.203.232-.405.26-.752.087-.347-.174-1.466-.54-2.79-1.722-1.032-.92-1.727-2.056-1.93-2.403-.203-.347-.021-.534.152-.707.156-.155.347-.405.52-.608.174-.202.232-.347.347-.58.116-.232.058-.435-.029-.608-.087-.174-.786-1.894-1.077-2.593-.284-.682-.572-.59-.786-.6l-.668-.012c-.232 0-.608.087-.927.435-.32.347-1.22 1.19-1.22 2.902 0 1.713 1.249 3.368 1.423 3.6.174.232 2.455 3.75 5.952 5.256.832.359 1.482.574 1.989.734.835.266 1.595.228 2.196.139.67-.1 2.054-.84 2.344-1.65.29-.81.29-1.505.203-1.65-.087-.145-.32-.232-.668-.406z"/>
    </svg>

    {{-- Tooltip --}}
    <span class="wa-tooltip">
        <span class="wa-tooltip-title">💬 Ada pertanyaan?</span>
        <span class="wa-tooltip-sub">Chat kami di WhatsApp</span>
    </span>
</a>

<style>
    .wa-float-btn {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        width: 56px;
        height: 56px;
        background: #25D366;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 16px rgba(37, 211, 102, 0.45);
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }

    .wa-float-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 24px rgba(37, 211, 102, 0.65);
    }

    .wa-float-btn:hover .wa-tooltip {
        opacity: 1;
        transform: translateX(0);
        pointer-events: auto;
    }

    .wa-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }

    /* Pulse ring animation */
    .wa-pulse {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: #25D366;
        animation: wa-pulse-ring 2s ease-out infinite;
        z-index: 0;
    }

    @keyframes wa-pulse-ring {
        0%   { transform: scale(1); opacity: 0.6; }
        70%  { transform: scale(1.5); opacity: 0; }
        100% { transform: scale(1.5); opacity: 0; }
    }

    /* Tooltip */
    .wa-tooltip {
        position: absolute;
        right: calc(100% + 14px);
        bottom: 50%;
        transform: translateX(8px) translateY(50%);
        background: #111;
        color: #fff;
        padding: 8px 13px;
        border-radius: 10px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
        display: flex;
        flex-direction: column;
        gap: 2px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.18);
    }

    /* Tooltip arrow */
    .wa-tooltip::after {
        content: '';
        position: absolute;
        right: -6px;
        top: 50%;
        transform: translateY(-50%);
        border-width: 6px 0 6px 6px;
        border-style: solid;
        border-color: transparent transparent transparent #111;
    }

    .wa-tooltip-title {
        font-size: 0.8125rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .wa-tooltip-sub {
        font-size: 0.6875rem;
        color: #9ca3af;
        line-height: 1.2;
    }
</style>
