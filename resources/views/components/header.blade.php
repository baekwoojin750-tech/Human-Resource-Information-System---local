@php
    $isAdmin = auth('admin')->check();
    $user    = $isAdmin ? auth('admin')->user() : auth('employee')->user();
    $role    = $isAdmin ? 'admin' : 'employee';
    $pageName = $pageTitle ?? View::yieldContent('title', 'Dashboard');

    $displayName = $user->full_name ?? $user->name ?? 'User';
    $nameParts   = explode(' ', trim($displayName));
    $initials    = strtoupper(substr($nameParts[0], 0, 1))
                 . (isset($nameParts[1]) ? strtoupper(substr($nameParts[1], 0, 1)) : '');

    $adminMenu = [
        ['route' => 'admin.profile',                    'label' => 'Profile',                  'icon' => 'person'],
        ['route' => 'admin.files.index',                'label' => 'File Management',           'icon' => 'folder'],
        ['route' => 'admin.users.index',                'label' => 'User Management',           'icon' => 'group'],
        ['route' => 'admin.learning-development.index', 'label' => 'Learning & Development',    'icon' => 'school'],
        ['route' => 'admin.archived.index',             'label' => 'Archived',                  'icon' => 'inventory_2'],
        ['route' => 'admin.logs.index',                 'label' => 'Activity Logs',             'icon' => 'assignment'],
    ];

    $employeeMenu = [
        ['route' => 'employee.profile',        'label' => 'Profile',                 'icon' => 'person'],
        ['route' => 'employee.files.index',    'label' => 'File Management',          'icon' => 'folder'],
        ['route' => 'employee.archived.index', 'label' => 'Archived',                 'icon' => 'inventory_2'],
    ];

    $menu         = $isAdmin ? $adminMenu : $employeeMenu;
    $currentRoute = request()->route()?->getName() ?? '';
@endphp

<style>
/* ─── CSS Variables ───────────────────────────────────────────── */
:root {
    --psa-navy:      #0d2461;
    --psa-navy-dark: #091a4a;
    --psa-navy-mid:  #163080;
    --psa-gold:      #f5c518;
    --psa-white:     #ffffff;
    --psa-text-dim:  rgba(255,255,255,0.65);
    --psa-border:    rgba(255,255,255,0.10);
    --psa-hover:     rgba(255,255,255,0.07);
    --header-h:      64px;
}

/* ─── Header ─────────────────────────────────────────────────── */
/*
 * z-index: 1100  matches --z-header in app.blade.php.
 * The global modal panel uses Tailwind z-[9999], so it always
 * appears above the header when open.
 */
.psa-header {
    position: fixed;
    top: 0; left: 0; right: 0;
    height: var(--header-h);
    background: var(--psa-navy);
    display: flex;
    align-items: center;
    padding: 0 20px;
    z-index: 1100;
    box-shadow: 0 2px 12px rgba(0,0,0,0.35);
    font-family: 'Source Sans 3', sans-serif;
    border-bottom: 2px solid rgba(245,197,24,0.25);
    gap: 0;
}

/* ─── Hamburger ───────────────────────────────────────────────── */
.psa-hamburger {
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    border-radius: 6px;
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex-shrink: 0;
    transition: background 0.2s;
    position: relative;
    z-index: 10;
}
.psa-hamburger:hover { background: var(--psa-hover); }
.psa-hamburger .bar {
    display: block;
    width: 22px;
    height: 2px;
    background: var(--psa-white);
    border-radius: 2px;
    transition: all 0.28s cubic-bezier(.4,0,.2,1);
    transform-origin: center;
}
.psa-hamburger.open .bar:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.psa-hamburger.open .bar:nth-child(2) { opacity: 0; transform: scaleX(0); }
.psa-hamburger.open .bar:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

/* ─── Brand / Logo ────────────────────────────────────────────── */
.psa-brand {
    display: flex;
    align-items: center;
    height: 100%;
    flex-shrink: 0;
    padding: 0 20px 0 14px;
    border-right: 1px solid var(--psa-border);
}
.psa-brand-logo {
    height: 42px;
    width: auto;
    object-fit: contain;
    display: block;
}

/* ─── User section ────────────────────────────────────────────── */
.psa-user-section {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-left: auto;
    flex-shrink: 0;
    cursor: pointer;
    border-radius: 8px;
    padding: 6px 8px 6px 16px;
    border-left: 1px solid var(--psa-border);
    transition: background 0.2s;
}
.psa-user-section:hover { background: var(--psa-hover); }

.psa-user-info { text-align: right; line-height: 1.3; }
.psa-user-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--psa-white);
    white-space: nowrap;
    max-width: 180px;
    overflow: hidden;
    text-overflow: ellipsis;
}
.psa-user-role {
    font-size: 10.5px;
    font-weight: 400;
    color: var(--psa-gold);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.psa-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 2px solid rgba(245,197,24,0.5);
    overflow: hidden;
    flex-shrink: 0;
    background: var(--psa-navy-mid);
    display: flex;
    align-items: center;
    justify-content: center;
}
.psa-avatar img { width: 100%; height: 100%; object-fit: cover; }
.psa-avatar-initials {
    font-size: 13px;
    font-weight: 700;
    color: var(--psa-gold);
    letter-spacing: 0.5px;
}

/* ─── Dropdown nav ────────────────────────────────────────────── */
/*
 * z-index: 1090  matches --z-nav-dropdown in app.blade.php.
 * Sits just below the header (1100) so the header bar always
 * overlaps the top edge of the drawer.
 */
.psa-nav-dropdown {
    position: fixed;
    top: var(--header-h);
    left: 0;
    width: 264px;
    background: var(--psa-navy-dark);
    border-right: 1px solid var(--psa-border);
    border-bottom: 1px solid var(--psa-border);
    box-shadow: 4px 8px 32px rgba(0,0,0,0.45);
    z-index: 1090;
    transform: translateX(-100%);
    opacity: 0;
    transition: transform 0.28s cubic-bezier(.4,0,.2,1), opacity 0.22s ease;
    pointer-events: none;
    border-radius: 0 0 10px 0;
    padding: 12px 0 16px;
}
.psa-nav-dropdown.open {
    transform: translateX(0);
    opacity: 1;
    pointer-events: all;
}

.psa-nav-role-badge {
    margin: 0 16px 12px;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.psa-nav-role-badge.admin    { background: rgba(245,197,24,0.12); color: var(--psa-gold);  border: 1px solid rgba(245,197,24,0.25); }
.psa-nav-role-badge.employee { background: rgba(52,211,153,0.10); color: #34d399; border: 1px solid rgba(52,211,153,0.20); }

.psa-nav-divider       { height: 1px; background: var(--psa-border); margin: 8px 16px; }
.psa-nav-section-label {
    font-size: 9.5px;
    font-weight: 700;
    color: var(--psa-text-dim);
    text-transform: uppercase;
    letter-spacing: 0.15em;
    padding: 4px 20px 8px;
}

.psa-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px;
    text-decoration: none;
    color: rgba(255,255,255,0.78);
    font-size: 13.5px;
    font-weight: 400;
    transition: background 0.15s, color 0.15s;
    border-left: 3px solid transparent;
    margin: 1px 0;
}
.psa-nav-item:hover         { background: rgba(255,255,255,0.06); color: var(--psa-white); border-left-color: rgba(245,197,24,0.4); }
.psa-nav-item.active        { background: rgba(245,197,24,0.08); color: var(--psa-white); font-weight: 600; border-left-color: var(--psa-gold); }
.psa-nav-item .material-icons       { font-size: 19px; opacity: 0.85; flex-shrink: 0; }
.psa-nav-item.active .material-icons{ color: var(--psa-gold); opacity: 1; }

/* ─── Nav overlay ─────────────────────────────────────────────── */
/*
 * z-index: 1080  matches --z-nav-overlay in app.blade.php.
 * Sits below the drawer (1090) and header (1100).
 * The global modal (z-[9999]) is always above all of these.
 */
.psa-nav-overlay {
    position: fixed;
    inset: 0;
    z-index: 1080;
    display: none;
    background: rgba(0,0,0,0.15);
}
.psa-nav-overlay.open { display: block; }

/* ─── Logout button ───────────────────────────────────────────── */
.psa-nav-logout-wrap { margin: 4px 16px 0; padding: 0; }
.psa-nav-logout-btn {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 16px;
    background: none;
    border: 1px solid rgba(239,68,68,0.22);
    border-radius: 7px;
    color: rgba(239,68,68,0.75);
    font-family: 'Source Sans 3', sans-serif;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s;
    text-align: left;
}
.psa-nav-logout-btn:hover { background: rgba(239,68,68,0.08); color: #ef4444; border-color: rgba(239,68,68,0.5); }
.psa-nav-logout-btn .material-icons { font-size: 17px; }

/* ─── Responsive ──────────────────────────────────────────────── */
@media (max-width: 768px) {
    .psa-brand-logo      { height: 36px; }
    .psa-brand           { padding: 0 14px 0 10px; }
    .psa-user-name       { max-width: 120px; font-size: 12px; }
    .psa-user-role       { font-size: 9.5px; }
    .psa-avatar          { width: 32px; height: 32px; }
    .psa-avatar-initials { font-size: 11px; }
}
@media (max-width: 480px) {
    :root                { --header-h: 56px; }
    .psa-header          { padding: 0 12px; }
    .psa-brand           { padding: 0 10px 0 8px; }
    .psa-brand-logo      { height: 30px; }
    .psa-user-info       { display: none; }
    .psa-user-section    { padding: 6px 6px 6px 12px; gap: 0; }
    .psa-nav-dropdown    { width: 100%; border-radius: 0; }
}
</style>

{{-- ── Clickthrough overlay (closes drawer on outside click) ───── --}}
<div class="psa-nav-overlay" id="psa-nav-overlay"></div>

{{-- ══════════════════════════════════════════════════════════════
     HEADER BAR
     ══════════════════════════════════════════════════════════════ --}}
<header class="psa-header">

    {{-- Hamburger --}}
    <button class="psa-hamburger" id="psa-hamburger" aria-label="Toggle navigation" aria-expanded="false" aria-controls="psa-nav-dropdown">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>

    {{-- Brand logo --}}
    <div class="psa-brand">
        <img src="{{ asset('images/logo.png') }}" alt="Philippine Statistics Authority" class="psa-brand-logo">
    </div>

    {{-- User chip --}}
    <div class="psa-user-section" role="status" aria-label="Logged in as {{ $displayName }}">
        <div class="psa-user-info">
            <div class="psa-user-name">{{ $displayName }}</div>
            <div class="psa-user-role">{{ ucfirst($role) }}</div>
        </div>
        <div class="psa-avatar">
            @if($user->profile_image ?? false)
                <img src="{{ Str::startsWith($user->profile_image, ['http', 'data:']) ? $user->profile_image : asset('storage/' . $user->profile_image) }}" alt="{{ $displayName }}">
            @else
                <div class="psa-avatar-initials">{{ $initials }}</div>
            @endif
        </div>
    </div>

</header>

{{-- ══════════════════════════════════════════════════════════════
     SLIDE-IN NAV DRAWER
     ══════════════════════════════════════════════════════════════ --}}
<nav class="psa-nav-dropdown" id="psa-nav-dropdown" aria-label="Main navigation">

    <div class="psa-nav-role-badge {{ $role }}">
        @if($role === 'admin')
            <span class="material-icons" style="font-size:14px">bolt</span> Admin Panel
        @else
            <span class="material-icons" style="font-size:14px">eco</span> Employee Portal
        @endif
    </div>

    <div class="psa-nav-divider"></div>
    <div class="psa-nav-section-label">Navigation</div>

    @foreach($menu as $item)
        @php
            $routePrefix = implode('.', array_slice(explode('.', $item['route']), 0, 2));
            $isActive    = \Illuminate\Support\Str::startsWith($currentRoute, $routePrefix);
            $href        = route($item['route']);
        @endphp
        <a href="{{ $href }}" class="psa-nav-item {{ $isActive ? 'active' : '' }}">
            <span class="material-icons">{{ $item['icon'] }}</span>
            {{ $item['label'] }}
        </a>
    @endforeach

    <div class="psa-nav-divider" style="margin-top:12px"></div>

    {{-- ── Logout — triggers Modal.confirm() instead of bare submit ── --}}
    {{--
        The hidden form is submitted programmatically only after the user
        confirms in the global modal.  This keeps the UX consistent with
        every other destructive action in the app.
    --}}
    <div class="psa-nav-logout-wrap">
        <form id="psa-logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
            @csrf
        </form>

        <button
            type="button"
            class="psa-nav-logout-btn"
            onclick="
                Modal.confirm({
                    title:       'Sign out?',
                    message:     'You will be returned to the login page.',
                    type:        'warning',
                    confirmText: 'Sign Out',
                    cancelText:  'Stay',
                    onConfirm()  { document.getElementById('psa-logout-form').submit(); }
                })
            "
        >
            <span class="material-icons">logout</span>
            Sign Out
        </button>
    </div>

</nav>

{{-- ══════════════════════════════════════════════════════════════
     HEADER JAVASCRIPT
     Hamburger toggle — closes on overlay click, Escape key, and
     on any nav link click (so the drawer collapses on navigation).
     ══════════════════════════════════════════════════════════════ --}}
<script>
(function () {
    const hamburger = document.getElementById('psa-hamburger');
    const dropdown  = document.getElementById('psa-nav-dropdown');
    const overlay   = document.getElementById('psa-nav-overlay');

    function openNav() {
        hamburger.classList.add('open');
        hamburger.setAttribute('aria-expanded', 'true');
        dropdown.classList.add('open');
        overlay.classList.add('open');
    }

    function closeNav() {
        hamburger.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
        dropdown.classList.remove('open');
        overlay.classList.remove('open');
    }

    hamburger.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.contains('open') ? closeNav() : openNav();
    });

    overlay.addEventListener('click', closeNav);

    // Close on Escape — but only if the global modal is NOT open
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && dropdown.classList.contains('open')) {
            closeNav();
        }
    });

    // Close drawer when a nav link is clicked (SPA-friendly)
    dropdown.querySelectorAll('.psa-nav-item').forEach(function (link) {
        link.addEventListener('click', closeNav);
    });
})();
</script>