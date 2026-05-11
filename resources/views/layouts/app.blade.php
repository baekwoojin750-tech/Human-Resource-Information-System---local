<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'NexusFile') }} — @yield('title', 'Dashboard')</title>

    {{-- ── Fonts ────────────────────────────────────────────────────── --}}
    {{-- Used by app shell (DM Sans) and header/footer (Source Sans 3, Libre Baskerville) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@600;700;800&family=Source+Sans+3:wght@300;400;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">

    {{-- ── Material Icons (used by header nav) ────────────────────── --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    {{-- ── Tailwind CSS ─────────────────────────────────────────────── --}}
    {{-- Used by the global modal component. If you use Vite, swap this CDN line. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{--
        CDN fallback for local/quick use (remove when using Vite):
        <script src="https://cdn.tailwindcss.com"></script>
    --}}

    {{-- ── Alpine.js ────────────────────────────────────────────────── --}}
    {{--
        Alpine is deferred here, in <head>, so it is always available
        before the modal component and header scripts run.
        If Alpine is already bundled via app.js remove this line.
    --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* ── Reset & base ─────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --header-h:     64px;
            --font-body:    'DM Sans', sans-serif;
            --bg:           #f0f2f7;
            --text-primary: #1e293b;

            /*
             * ── Z-INDEX SCALE ──────────────────────────────────────
             *   --z-modal         : 900   modal backdrop
             *   --z-nav-overlay   : 1080  header nav overlay (header.blade.php)
             *   --z-nav-dropdown  : 1090  header nav drawer  (header.blade.php)
             *   --z-header        : 1100  fixed header bar   (header.blade.php)
             *   --z-modal-panel   : 9999  modal panel (Tailwind z-[9999] in component)
             *
             * The modal backdrop sits at z-[9999] (inline Tailwind on the component),
             * which already clears the header at 1100.  The CSS vars below are kept
             * for reference and for any custom overlays you add.
             */
            --z-modal:       900;
            --z-nav-overlay: 1080;
            --z-nav-dropdown:1090;
            --z-header:      1100;
        }

        @media (max-width: 480px) { :root { --header-h: 56px; } }

        html, body {
            height: 100%;
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--text-primary);
        }

        /* ── Shell ────────────────────────────────────────────────── */
        .app-shell {
            min-height: 100%;
            display: flex;
            flex-direction: column;
        }

        /* ── Page content area ────────────────────────────────────── */
        /* Pushes content below the fixed header */
        .app-content {
            flex: 1;
            margin-top: var(--header-h);
            padding: 28px 32px;
        }
        @media (max-width: 1024px) { .app-content { padding: 22px 24px; } }
        @media (max-width: 768px)  { .app-content { padding: 16px; } }
        @media (max-width: 480px)  { .app-content { padding: 12px 10px; } }

        /* ── Ensure header always floats above everything ─────────── */
        /*
         * header.blade.php sets .psa-header { z-index: 1100 } inline.
         * These rules are a safety net for any wrapper element that
         * might be missing position:fixed from the component styles.
         */
        .psa-header,
        header.psa-header {
            position: fixed !important;
            top: 0; left: 0; right: 0;
            z-index: var(--z-header) !important;
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="app-shell">

    {{-- ══════════════════════════════════════════════════════════════
         HEADER
         Includes the fixed nav bar + hamburger drawer + overlay.
         All header styles and JS are self-contained in the component.
         The logout button inside the drawer is wired to Modal.confirm()
         via an onclick — see header.blade.php.
         ══════════════════════════════════════════════════════════════ --}}
    @include('components.header')

    {{-- ══════════════════════════════════════════════════════════════
         PAGE CONTENT
         Individual views @extend this layout and @yield('content').
         ══════════════════════════════════════════════════════════════ --}}
    <main class="app-content">
        @yield('content')
    </main>

    {{-- ══════════════════════════════════════════════════════════════
         FOOTER
         Self-contained PSA footer with brand, contributors, devs.
         ══════════════════════════════════════════════════════════════ --}}
    @include('components.footer')

    {{-- ══════════════════════════════════════════════════════════════
         GLOBAL MODAL
         Must be placed AFTER the header and footer so that its
         z-[9999] backdrop correctly stacks above the header's z-1100.
         Contains its own Tailwind markup, Alpine x-data component,
         and the global Modal JS API — nothing else required.

         Use anywhere in any view:
           Modal.success({ title: 'Done!', message: '...' })
           Modal.confirm({ title: '...', onConfirm() { ... } })
           Modal.error(...)  Modal.warning(...)  Modal.info(...)
           ModalDelete('{{ route("resource.destroy", $id) }}')

         From Livewire PHP:
           $this->dispatch('open-modal', ['title'=>'...', 'type'=>'success'])
         ══════════════════════════════════════════════════════════════ --}}
    @include('components.global-modal')

</div>{{-- /.app-shell --}}
@stack('scripts')
</body>
</html>