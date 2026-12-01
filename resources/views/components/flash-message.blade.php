@props(['success' => session('success'), 'error' => session('error'), 'warning' => session('warning'), 'info' => session('info')])

@php
    $message = $success ?? $error ?? $warning ?? $info ?? null;
    $type = $success ? 'success' : ($error ? 'error' : ($warning ? 'warning' : ($info ? 'info' : null)));

    $styles = [
        'success' => 'background: #ecfdf5; border-color: #d1fae5; color: #065f46;',
        'error' => 'background: #fef2f2; border-color: #fecaca; color: #991b1b;',
        'warning' => 'background: #fffbeb; border-color: #fef08a; color: #92400e;',
        'info' => 'background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8;',
    ];

    $iconSvg = [
        'success' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M9 12l2 2 4-4"/><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/></svg>',
        'error' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'warning' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        'info' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
    ];
@endphp

@if ($message)
    <div id="flash-message" style="position: fixed; top: 1rem; left: 0; right: 0; z-index: 10000; display: flex; justify-content: center; align-items: center; padding: 0 1rem; pointer-events: none;">
        <div id="flash-message-card" style="pointer-events: auto; width: min(100%, 560px); border: 1px solid; border-radius: 0.75rem; box-shadow: 0 10px 25px rgba(0,0,0,0.12); padding: 1rem 1.25rem; display: flex; align-items: center; gap: 0.75rem; {{ $styles[$type] ?? $styles['info'] }}">
            <div style="flex-shrink: 0;">{!! $iconSvg[$type] ?? $iconSvg['info'] !!}</div>
            <div style="flex: 1;">
                <div style="font-weight: 700; text-transform: capitalize; margin-bottom: 0.15rem;">{{ $type }}</div>
                <div style="font-size: 0.9rem; line-height: 1.25;">{{ $message }}</div>
            </div>
            <button id="flash-dismiss" type="button" aria-label="Tutup notifikasi" style="background: transparent; border: 0; font-weight: 700; color: inherit; cursor: pointer;">×</button>
        </div>
    </div>

    <script>
        (function(){
            var toast = document.getElementById('flash-message');
            var dismiss = document.getElementById('flash-dismiss');
            if(toast){
                setTimeout(function(){
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.25s ease-out, transform 0.25s ease-out';
                    toast.style.transform = 'translateY(-12px)';
                    setTimeout(function(){ if(toast.parentNode) toast.parentNode.removeChild(toast); }, 260);
                }, 4000);
            }
            if(dismiss){
                dismiss.addEventListener('click', function(){
                    if(!toast) return;
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-12px)';
                    setTimeout(function(){ if(toast.parentNode) toast.parentNode.removeChild(toast); }, 260);
                });
            }
        })();
    </script>
@endif
