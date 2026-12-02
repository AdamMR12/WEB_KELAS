<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PiketKu') | PiketKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--primary:#1D4ED8;--primary-hover:#1E40AF;--primary-ink:#FFFFFF;--primary-active:#1D4ED8;--secondary:#0369A1;--secondary-soft:#DBEAFE;--accent:#B45309;--bg:#F8FAFC;--fg:#0F172A;--surface:#FFFFFF;--muted:#475569;--border:#BFDBFE;--border-soft:#E2E8F0;font-family:'DM Sans',sans-serif;color:var(--fg);background:var(--bg);font-synthesis:none;font-optimizeLegibility}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 86% 0%,var(--secondary-soft) 0,transparent 36%),var(--bg);color:var(--fg)}
        button,input,select,textarea{font:inherit}a{color:inherit;text-decoration:none}.shell{max-width:1480px;margin:auto;padding:24px;display:grid;grid-template-columns:252px minmax(0,1fr);gap:24px}.sidebar{position:sticky;top:24px;min-height:calc(100vh - 48px);display:flex;flex-direction:column;padding:20px 14px 14px;border:1px solid #ffffff20;border-radius:22px;background:linear-gradient(155deg,#0F172A 0%,var(--secondary) 62%,var(--primary) 100%);box-shadow:0 22px 50px #0F172A29;color:#fff;overflow:hidden}.sidebar:before{content:"";position:absolute;top:-85px;right:-75px;width:210px;height:210px;border-radius:50%;background:#FFFFFF18;pointer-events:none}.sidebar-brand{position:relative;display:flex;align-items:center;gap:12px;padding:2px 6px 21px;font:800 17px Manrope,sans-serif;letter-spacing:-.3px}.brand-mark{display:grid;place-items:center;width:42px;height:42px;border-radius:14px;background:linear-gradient(145deg,var(--primary),var(--primary-hover));box-shadow:0 7px 18px #1D4ED844;color:#fff}.brand-mark svg{width:22px;height:22px}.brand-name small{display:block;margin-top:3px;color:#DBEAFE;font:600 9px 'DM Sans',sans-serif;letter-spacing:1.6px;text-transform:uppercase}.sidebar-user{position:relative;display:flex;align-items:center;gap:10px;padding:12px;border:1px solid #ffffff1a;border-radius:15px;background:#ffffff0d}.sidebar-avatar{width:36px;height:36px;flex:none;display:grid;place-items:center;border:1px solid #93C5FD44;border-radius:12px;background:#DBEAFE24;color:var(--secondary-soft);font:800 14px Manrope,sans-serif}.sidebar-user strong{display:block;max-width:145px;overflow:hidden;color:#F8FAFC;font-size:12px;text-overflow:ellipsis;white-space:nowrap}.sidebar-user small{display:block;margin-top:3px;color:#DBEAFE;font-size:10px}.sidebar-section-label{margin:24px 10px 9px;color:#BFDBFE;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase}.nav{position:relative;display:grid;gap:6px}.nav-link{position:relative;display:flex;align-items:center;gap:12px;min-height:47px;padding:0 12px;border:1px solid transparent;border-radius:13px;color:#DBEAFE;font-size:12px;font-weight:600;transition:background .2s ease,color .2s ease,transform .2s ease,border-color .2s ease}.nav-link svg{width:19px;height:19px;flex:none;opacity:.85;transition:transform .2s ease,opacity .2s ease}.nav-link:hover{transform:translateX(4px);border-color:#ffffff24;background:#ffffff14;color:#fff}.nav-link:hover svg{transform:scale(1.12);opacity:1}.nav-link[aria-current=page]{border-color:#93C5FD4D;background:linear-gradient(100deg,#FFFFFF26,#FFFFFF0D);box-shadow:inset 3px 0 #FFFFFF;color:#fff}.nav-link[aria-current=page] svg{color:#FFFFFF;opacity:1}.sidebar-footer{position:relative;margin-top:auto;padding-top:18px}.logout-btn{width:100%;min-height:43px;display:flex;align-items:center;justify-content:center;gap:9px;border:1px solid #D9770666;border-radius:13px;background:var(--accent);box-shadow:0 8px 18px #B4530938;color:#fff;font-size:12px;font-weight:800;cursor:pointer;transition:transform .2s ease,box-shadow .2s ease,filter .2s ease}.logout-btn:hover{transform:translateY(-2px);box-shadow:0 12px 24px #B4530955;filter:brightness(1.08)}.logout-btn svg{width:17px;height:17px}
        .main-content{min-width:0}.topline{min-height:62px;display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:22px;padding:0 2px}.page-context .eyebrow{display:block;margin-bottom:4px;color:var(--secondary);font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase}.page-context strong{font:800 17px Manrope,sans-serif;color:var(--fg)}.topline-actions{display:flex;align-items:center;gap:14px}.topline-user{color:var(--muted);font-size:12px;font-weight:600}.notification-menu{position:relative}.bell-button{position:relative;width:44px;height:44px;display:grid;place-items:center;border:1px solid var(--border-soft);border-radius:15px;background:var(--surface);box-shadow:0 5px 16px #0F172A0b;color:var(--secondary);cursor:pointer;list-style:none;transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease,color .2s ease}.bell-button::-webkit-details-marker{display:none}.bell-button:hover{transform:translateY(-2px);border-color:var(--primary);box-shadow:0 9px 22px #1D4ED824;color:var(--primary)}.bell-button svg{width:20px;height:20px}.bell-count{position:absolute;top:-5px;right:-5px;min-width:18px;height:18px;display:grid;place-items:center;padding:0 4px;border:2px solid var(--bg);border-radius:99px;background:var(--accent);color:#fff;font-size:9px;font-weight:800}.notification-panel{position:absolute;z-index:20;top:54px;right:0;width:min(360px,calc(100vw - 32px));padding:10px;border:1px solid var(--border-soft);border-radius:17px;background:var(--surface);box-shadow:0 20px 55px #0F172A26}.notification-panel-head{display:flex;align-items:center;justify-content:space-between;padding:8px 8px 11px}.notification-panel-head strong{font:800 13px Manrope,sans-serif;color:var(--fg)}.notification-panel-head span{padding:4px 8px;border-radius:99px;background:var(--secondary-soft);color:var(--primary);font-size:9px;font-weight:800}.notification-list{display:grid;gap:5px;max-height:340px;overflow:auto}.notification-item{width:100%;display:flex;gap:10px;padding:10px;border:1px solid transparent;border-radius:12px;background:var(--bg);text-align:left;cursor:pointer;transition:background .18s ease,border-color .18s ease,transform .18s ease}.notification-item:hover{transform:translateX(2px);border-color:var(--border);background:var(--secondary-soft)}.notification-item.is-read{background:var(--surface);opacity:.72}.notification-icon{width:31px;height:31px;flex:none;display:grid;place-items:center;border-radius:10px;background:var(--secondary-soft);color:var(--primary)}.notification-icon svg{width:15px;height:15px}.notification-copy{min-width:0}.notification-copy strong{display:block;color:var(--fg);font-size:11px;line-height:1.45}.notification-copy span{display:block;margin-top:3px;color:var(--muted);font-size:10px;line-height:1.4}.notification-copy small{display:block;margin-top:5px;color:var(--primary);font-size:9px}.notification-empty{padding:18px 10px;text-align:center;color:var(--muted);font-size:11px}.notification-footer{display:block;margin-top:8px;padding:10px;border-top:1px solid var(--border-soft);color:var(--primary);text-align:center;font-size:10px;font-weight:700}.notice,.errors,.info{margin-bottom:16px;padding:12px 14px;border-radius:8px;font-size:13px;line-height:1.5}.notice{background:#eaf5ec;color:#24613c;border:1px solid #cce7d2}.errors{background:#FEF3C7;color:var(--accent);border:1px solid #FDE68A}.info{background:var(--secondary-soft);color:var(--secondary);border:1px solid var(--border)}.info strong{color:var(--fg)}
        .hero{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;margin-bottom:24px}.eyebrow{font-size:11px;color:var(--secondary);text-transform:uppercase;font-weight:700}.hero h1{font:800 34px/1.12 Manrope,sans-serif;margin:8px 0;color:var(--fg)}.hero p{color:var(--muted);margin:0;font-size:14px;line-height:1.55}.panel{background:var(--surface);border:1px solid var(--border-soft);border-radius:14px;box-shadow:0 8px 24px #0F172A08}.panel-head{padding:19px 21px 14px;border-bottom:1px solid var(--border-soft);display:flex;align-items:center;justify-content:space-between;gap:14px}.panel-head h2,.panel h2{font:700 16px Manrope,sans-serif;margin:0;color:var(--fg)}.panel-body{padding:20px 21px}.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px;margin-bottom:20px}.stat{padding:18px;background:var(--surface);border:1px solid var(--border-soft);border-radius:12px;box-shadow:0 4px 14px #0F172A06}.stat span{color:var(--muted);font-size:12px}.stat strong{display:block;font:800 27px Manrope,sans-serif;margin-top:8px;color:var(--secondary)}.columns{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:18px;align-items:start}.columns>*{min-width:0}.stack{display:grid;gap:18px}
        .btn{border:0;border-radius:8px;min-height:39px;padding:0 13px;display:inline-flex;align-items:center;justify-content:center;gap:7px;cursor:pointer;font-size:13px;font-weight:700;transition:transform .18s ease,box-shadow .18s ease,background .18s ease}.btn:hover{transform:translateY(-1px)}.btn:focus-visible{outline:3px solid #1D4ED84D;outline-offset:2px}.btn svg{width:16px;height:16px;flex:none}.btn-primary{background:var(--primary);color:var(--primary-ink);box-shadow:0 5px 12px #1D4ED826}.btn-primary:hover{background:var(--primary-hover);color:var(--primary-ink);box-shadow:0 8px 18px #1E40AF38}.btn-secondary{background:var(--secondary);color:#fff;box-shadow:0 5px 12px #0369A128}.btn-secondary:hover{background:#075985;box-shadow:0 8px 18px #0369A138}.btn-quiet{background:var(--secondary-soft);color:var(--secondary)}.btn-quiet:hover{background:#BFDBFE}.btn-danger{background:#FEF3C7;color:var(--accent);border:1px solid #FDE68A}.btn-danger:hover{background:#FDE68A}.btn-small{min-height:32px;padding:0 10px;font-size:12px}.field{margin-bottom:14px}.field label{display:block;margin-bottom:6px;font-size:12px;font-weight:700;color:var(--secondary)}.field input,.field select,.field textarea{width:100%;min-height:42px;border:1px solid var(--border);border-radius:8px;padding:9px 11px;color:var(--fg);background:var(--surface);outline:none}.field textarea{min-height:92px;resize:vertical}.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px #1D4ED82E}.field-hint{margin:6px 0 0;color:var(--muted);font-size:12px;line-height:1.5}.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:16px}
        .table-wrap{max-width:100%;overflow-x:auto}table{width:100%;border-collapse:collapse;text-align:left}th{padding:11px 15px;background:var(--bg);color:var(--secondary);font-size:10px;text-transform:uppercase;font-weight:700}td{padding:13px 15px;border-top:1px solid var(--border-soft);font-size:13px;white-space:nowrap}tbody tr:hover{background:#F8FCFF}.member{display:flex;align-items:center;gap:9px;font-weight:600;color:var(--fg)}.avatar{width:30px;height:30px;display:grid;place-items:center;border-radius:50%;background:var(--secondary-soft);color:var(--primary-active);font-weight:700;font-size:11px}.subtle{color:var(--muted);font-size:12px}.pill{display:inline-flex;padding:5px 8px;border-radius:6px;background:var(--secondary-soft);color:var(--secondary);font-size:11px;font-weight:700}.pill-pending{background:#FEF3C7;color:var(--accent)}.pill-approved{background:#e5f3e8;color:#24613c}.pill-rejected{background:#fff0ee;color:#a23b32}.time{font-variant-numeric:tabular-nums;color:var(--secondary)}.empty{text-align:center;padding:32px 16px;color:var(--muted);font-size:13px}.login-shell{min-height:100vh;display:grid;place-items:center;padding:24px}.login-panel{width:min(440px,100%);padding:28px}.login-panel h1{font:800 28px Manrope,sans-serif;margin:25px 0 8px}.login-panel>p{margin:0 0 22px;color:var(--muted);font-size:14px;line-height:1.5}.login-meta{margin-top:16px;color:var(--muted);font-size:12px;line-height:1.5}.reminder{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px 18px;background:var(--secondary-soft);border:1px solid var(--border);border-radius:12px;margin-bottom:18px}.reminder h2{font:700 15px Manrope,sans-serif;margin:0 0 4px;color:var(--fg)}.reminder p{margin:0;color:var(--secondary);font-size:13px;line-height:1.5}
        .schedule-layout{display:grid;grid-template-columns:minmax(270px,310px) minmax(0,1fr);gap:18px;align-items:start}.schedule-layout>*{min-width:0}.day-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}.day-tab{padding:7px 13px;border:1px solid var(--border);border-radius:99px;background:var(--secondary-soft);color:var(--secondary);font-size:12px;font-weight:700;cursor:pointer;transition:background .15s ease,color .15s ease,border-color .15s ease}.day-tab:hover{background:#BAE6FD}.day-tab.is-active{background:var(--surface);border-color:var(--primary-active);color:var(--primary-active);box-shadow:0 0 0 2px #38BDF826}.day-cards{display:grid;gap:14px}.day-card{padding:15px 16px;border:1px solid var(--border-soft);border-radius:12px;background:var(--bg)}.day-card-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}.day-card-head h3{margin:0;font:800 15px Manrope,sans-serif;color:var(--fg)}.day-member-list{display:grid;gap:8px}.day-member-item{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 12px;border:1px solid var(--border-soft);border-radius:10px;background:var(--surface)}.day-member-info{display:flex;align-items:center;gap:10px;min-width:0}.day-member-info strong{display:block;color:var(--fg);font-size:13px}.day-member-info>div>span{display:block;margin-top:2px;color:var(--muted);font-size:12px}.day-member-actions{display:flex;align-items:center;gap:6px;flex-shrink:0}.selection-empty{margin:0;padding:10px;border-radius:8px;background:var(--surface);color:var(--muted);font-size:12px}
        .required-mark{color:var(--accent);margin-left:2px}.swap-picker-toolbar{display:grid;gap:10px;margin-bottom:12px}.swap-picker-list{display:grid;gap:12px;max-height:360px;overflow:auto;padding-right:2px}.swap-day-group h3{margin:0 0 8px;font:700 12px Manrope,sans-serif;color:var(--secondary);text-transform:uppercase;letter-spacing:.5px}.swap-option-grid{display:grid;gap:8px}.swap-option{position:relative;display:flex;align-items:center;gap:10px;padding:11px 12px;border:1px solid var(--border-soft);border-radius:10px;background:var(--surface);cursor:pointer;transition:border-color .15s ease,background .15s ease,box-shadow .15s ease}.swap-option:hover{border-color:var(--primary);background:var(--bg)}.swap-option input{position:absolute;opacity:0;pointer-events:none}.swap-option-body{min-width:0;flex:1}.swap-option-top{display:flex;align-items:center;justify-content:space-between;gap:8px}.swap-option-top strong{color:var(--fg);font-size:13px}.swap-option-meta{margin-top:3px;color:var(--muted);font-size:12px}.swap-option-check{width:18px;height:18px;flex:none;border:2px solid var(--border);border-radius:50%;display:grid;place-items:center;transition:border-color .15s ease,background .15s ease}.swap-option:has(input:checked){border-color:var(--primary-active);background:var(--secondary-soft);box-shadow:0 0 0 2px #38BDF826}.swap-option:has(input:checked) .swap-option-check{border-color:var(--primary-active);background:var(--primary-active)}.swap-option:has(input:checked) .swap-option-check:after{content:"";width:6px;height:6px;border-radius:50%;background:#fff}.item-chips{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px;margin-bottom:14px}.item-chip{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:10px 12px;border:1px solid var(--border-soft);border-radius:10px;background:var(--bg)}.item-chip strong{display:block;font-size:12px;color:var(--fg)}.item-chip small{display:block;font-size:10px;color:var(--muted)}.upload-box{display:grid;gap:6px;padding:12px;border:1px dashed var(--border);border-radius:10px;background:var(--bg);margin-bottom:10px}.upload-box label{font-size:12px;font-weight:700;color:var(--secondary)}.upload-box input[type=file]{font-size:12px;color:var(--muted)}.photo-thumb{display:inline-flex;align-items:center;gap:6px;padding:4px 8px;border:1px solid var(--border);border-radius:8px;background:var(--secondary-soft);color:var(--secondary);font-size:11px;font-weight:700}.photo-thumb img{width:24px;height:24px;object-fit:cover;border-radius:4px}[hidden]{display:none!important}
        @media(max-width:980px){.shell{grid-template-columns:220px minmax(0,1fr);gap:18px;padding:18px}.sidebar{padding:17px 11px}.calendar-day{min-height:118px}}
        @media(max-width:800px){.shell{grid-template-columns:1fr;gap:14px;padding:14px}.sidebar{position:relative;top:auto;min-height:auto;padding:14px;border-radius:18px}.sidebar-brand{padding-bottom:14px}.sidebar-user{max-width:320px}.sidebar-section-label{margin:15px 8px 8px}.nav{grid-template-columns:repeat(auto-fit,minmax(145px,1fr))}.nav-link{min-height:42px}.sidebar-footer{margin-top:14px;padding-top:12px;border-top:1px solid #ffffff18}.logout-btn{min-height:40px}.topline{margin-bottom:16px}.columns{grid-template-columns:1fr}.schedule-layout{grid-template-columns:1fr}.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.hero{align-items:flex-start}}
        @media(max-width:620px){.calendar-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;padding:12px}.calendar-weekday,.calendar-empty{display:none}.calendar-day{min-height:112px;padding:10px}.calendar-day-weekday{display:inline;font-size:10px;color:#66738a}.calendar-day-number{font-size:15px}.holiday-name{font-size:11px}.calendar-shift{font-size:11px}.no-schedule{font-size:11px}.selected-roster{grid-template-columns:1fr}}
        @media(max-width:520px){.shell{padding:10px}.sidebar{padding:12px;border-radius:16px}.sidebar-brand{font-size:15px}.sidebar-user{padding:9px}.sidebar-user strong{max-width:200px}.sidebar-section-label{margin-top:13px}.nav{grid-template-columns:repeat(2,minmax(0,1fr));gap:5px}.nav-link{gap:8px;min-height:41px;padding:0 9px;font-size:11px}.nav-link svg{width:17px;height:17px}.sidebar-footer{margin-top:10px;padding-top:10px}.topline{min-height:50px;gap:8px}.topline-user{display:none}.page-context strong{font-size:14px}.bell-button{width:40px;height:40px;border-radius:13px}.hero h1{font-size:29px}.grid{grid-template-columns:1fr 1fr;gap:9px}.stat{padding:14px}.stat strong{font-size:23px}.panel-head,.panel-body{padding-left:15px;padding-right:15px}.reminder{align-items:flex-start;flex-direction:column}.reminder .btn{width:100%}.notification-panel{position:fixed;top:70px;right:10px}.calendar-selection{margin-right:10px;margin-left:10px}}
    </style>
</head>
<body>
    <main class="shell">
        @php($isAdminArea = request()->routeIs('admin.*'))
        @php($displayUser = $currentUser)
        <aside class="sidebar" aria-label="Navigasi aplikasi">
            <a class="sidebar-brand" href="{{ route($isAdminArea ? 'admin.dashboard' : 'petugas.dashboard') }}">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/><path d="m8 14 2 2 5-5"/></svg></span>
                <span class="brand-name">PiketKu<small>Class workspace</small></span>
            </a>
            <div class="sidebar-user">
                <span class="sidebar-avatar">{{ strtoupper(substr($displayUser?->name ?? ($isAdminArea ? 'K' : 'P'), 0, 1)) }}</span>
                <span><strong>{{ $displayUser?->name ?? ($isAdminArea ? 'Ketua Kelas' : 'Petugas Piket') }}</strong><small>{{ $isAdminArea ? 'Ketua kelas' : 'Petugas piket' }}</small></span>
            </div>
            <div class="sidebar-section-label">Menu utama</div>
            <nav class="nav" aria-label="Navigasi utama">
                @if ($isAdminArea)
                    <a class="nav-link" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></svg><span>Ringkasan</span>
                    </a>
                    <a class="nav-link" href="{{ route('admin.pikets.index') }}" @if(request()->routeIs('admin.pikets.*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h7"/></svg><span>Jadwal piket</span>
                    </a>
                    <a class="nav-link" href="{{ route('admin.swaps.index') }}" @if(request()->routeIs('admin.swaps.*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h14l-3-3m5 13H6l3 3"/><path d="M18 7a4 4 0 0 1 2 3.5M6 17a4 4 0 0 1-2-3.5"/></svg><span>Persetujuan tukar</span>
                    </a>
                @else
                    <a class="nav-link" href="{{ route('petugas.dashboard') }}" @if(request()->routeIs('petugas.dashboard')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></svg><span>Jadwal saya</span>
                    </a>
                    <a class="nav-link" href="{{ route('petugas.swaps.index') }}" @if(request()->routeIs('petugas.swaps.*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h14l-3-3m5 13H6l3 3"/><path d="M18 7a4 4 0 0 1 2 3.5M6 17a4 4 0 0 1-2-3.5"/></svg><span>Tukar jadwal</span>
                    </a>
                @endif
            </nav>
            <div class="sidebar-footer">
                @if (! auth()->check())
                    <a class="nav-link" style="border-color:#ffffff2e;background:#ffffff14;justify-content:center" href="{{ route($isAdminArea ? 'petugas.dashboard' : 'admin.dashboard') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h14l-3-3m5 13H6l3 3"/></svg>
                        <span>{{ $isAdminArea ? 'Lihat Mode Petugas' : 'Lihat Mode Ketua Kelas' }}</span>
                    </a>
                @endif
            </div>
        </aside>

        <section class="main-content">
            <header class="topline">
                <div class="page-context"><span class="eyebrow">{{ $isAdminArea ? 'Ruang ketua kelas' : 'Ruang petugas' }}</span><strong>@yield('title', 'PiketKu')</strong></div>
                <div class="topline-actions">
                    <span class="topline-user">{{ $displayUser?->name ?? ($isAdminArea ? 'Ketua Kelas' : 'Petugas Piket') }}</span>
                    <details class="notification-menu">
                        <summary class="bell-button" aria-label="Notifikasi, {{ $unreadNotificationCount }} belum dibaca">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                            @if ($unreadNotificationCount > 0)<span class="bell-count">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>@endif
                        </summary>
                        <div class="notification-panel">
                            <div class="notification-panel-head"><strong>Notifikasi</strong><span>{{ $unreadNotificationCount }} baru</span></div>
                            <div class="notification-list">
                                @forelse ($notifications as $notification)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        <button class="notification-item {{ $notification->read_at ? 'is-read' : '' }}" type="submit">
                                            <span class="notification-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h14l-3-3m5 13H6l3 3"/><path d="M18 7a4 4 0 0 1 2 3.5M6 17a4 4 0 0 1-2-3.5"/></svg></span>
                                            <span class="notification-copy"><strong>{{ $notification->data['message'] ?? 'Ada pemberitahuan baru.' }}</strong><span>{{ $notification->data['requester_day'] ?? '' }}{{ isset($notification->data['requester_task']) ? ' · '.$notification->data['requester_task'] : '' }}</span><small>{{ $notification->created_at->diffForHumans() }}{{ $notification->read_at ? ' · Dibaca' : ' · Klik untuk lihat' }}</small></span>
                                        </button>
                                    </form>
                                @empty
                                    <div class="notification-empty">Belum ada notifikasi. Semua kabar terbaru akan muncul di sini.</div>
                                @endforelse
                            </div>
                            <a class="notification-footer" href="{{ route($isAdminArea ? 'admin.swaps.index' : 'petugas.swaps.index') }}">Buka halaman tukar jadwal</a>
                        </div>
                    </details>
                </div>
            </header>
            @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="errors" role="alert">{{ $errors->first() }}</div>@endif
            @yield('content')
        </section>
    </main>
    <script>
        const notificationBell = document.querySelector('.bell-button');
        const notificationList = document.querySelector('.notification-list');
        const notificationUrl = @json(route('notifications.index'));
        const notificationReadUrl = @json(route('notifications.read', 'notification-id'));

        async function refreshNotifications() {
            const response = await fetch(notificationUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error(`Notifikasi gagal dimuat (${response.status}).`);

            const data = await response.json();
            let badge = notificationBell.querySelector('.bell-count');
            if (data.unreadCount && !badge) {
                badge = document.createElement('span');
                badge.className = 'bell-count';
                notificationBell.append(badge);
            } else if (!data.unreadCount && badge) {
                badge.remove();
                badge = null;
            }
            if (badge) badge.textContent = data.unreadCount > 9 ? '9+' : String(data.unreadCount);
            notificationBell.setAttribute('aria-label', `Notifikasi, ${data.unreadCount} belum dibaca`);
            notificationPanelCount.textContent = `${data.unreadCount} baru`;
            notificationList.replaceChildren();

            if (!data.notifications.length) {
                const empty = document.createElement('div');
                empty.className = 'notification-empty';
                empty.textContent = 'Belum ada notifikasi. Semua kabar terbaru akan muncul di sini.';
                notificationList.append(empty);
                return;
            }

            data.notifications.forEach((notification) => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = notificationReadUrl.replace('notification-id', encodeURIComponent(notification.id));
                const token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = document.querySelector('meta[name="csrf-token"]').content;
                const button = document.createElement('button');
                button.className = `notification-item${notification.isRead ? ' is-read' : ''}`;
                button.type = 'submit';
                const icon = document.createElement('span');
                icon.className = 'notification-icon';
                icon.setAttribute('aria-hidden', 'true');
                icon.textContent = '↔';
                const copy = document.createElement('span');
                copy.className = 'notification-copy';
                const message = document.createElement('strong');
                message.textContent = notification.message;
                const details = document.createElement('span');
                details.textContent = notification.details;
                const timestamp = document.createElement('small');
                timestamp.textContent = `${notification.createdAt}${notification.isRead ? ' · Dibaca' : ' · Klik untuk lihat'}`;
                copy.append(message, details, timestamp);
                button.append(icon, copy);
                form.append(token, button);
                notificationList.append(form);
            });
        }

        const notificationPanelCount = document.querySelector('.notification-panel-head span');
        window.setInterval(() => {
            refreshNotifications().catch((error) => console.error(error));
        }, 30000);
    </script>
</body>
</html>
