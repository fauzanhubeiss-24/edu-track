<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --navy:#0f2341;
        --navy-2:#16345e;
        --bg:#f3f7fc;
        --card:rgba(255,255,255,.88);
        --line:#e5edf5;
        --text:#182b45;
        --muted:#6b7f96;
        --orange:#f58216;
        --orange-2:#ff9a3d;
        --orange-soft:#fff4e8;
        --shadow:0 10px 40px rgba(15,35,65,.06);
        --shadow-hover:0 20px 50px rgba(15,35,65,.12);
        --danger:#dc3545;
        --danger-soft:#fff1f2;
        --success:#1f7a4d;
        --success-soft:#edf9f1;
        --radius:20px;
    }
    * {
        margin:0;
        padding:0;
        box-sizing:border-box;
    }
    html {
        scroll-behavior:smooth;
    }
    body {
        font-family:'Plus Jakarta Sans',Arial,sans-serif;
        background:radial-gradient(ellipse at top right,#fff3e6 0%,transparent 28%),radial-gradient(ellipse at bottom left,#e8f1ff 0%,transparent 25%),linear-gradient(180deg,#f8fbff 0%,#f1f6fc 100%);
        color:var(--text);
        min-height:100vh;
    }
    .app-shell {
        min-height:100vh;
    }
    .sidebar {
        width:268px;
        background:linear-gradient(180deg,#10284a 0%,#0b1f3a 100%);
        color:#fff;
        padding:26px 16px 18px;
        display:flex;
        flex-direction:column;
        position:fixed;
        top:0;
        left:0;
        height:100vh;
        z-index:50;
        overflow-x:hidden;
        transition:width .3s cubic-bezier(.4,0,.2,1),padding .3s ease,transform .3s ease;
        box-shadow:8px 0 40px rgba(10,25,50,.12);
    }
    .sidebar::after {
        content:"";
        position:absolute;
        inset:0;
        background:linear-gradient(180deg,rgba(255,255,255,.03),transparent 30%);
        pointer-events:none;
    }
    .brand {
        display:flex;
        align-items:center;
        gap:12px;
        padding:2px 10px 22px;
        border-bottom:1px solid rgba(255,255,255,.08);
        margin-bottom:18px;
        text-decoration:none;
        color:#fff;
        white-space:nowrap;
        position:relative;
        z-index:1;
    }
    .brand img {
        width:42px;
        height:42px;
        object-fit:contain;
        flex-shrink:0;
        filter:drop-shadow(0 6px 14px rgba(245,130,22,.25));
        transition:transform .3s;
    }
    .brand:hover img {
        transform:scale(1.04) rotate(-2deg);
    }
    .brand span {
        font-size:23px;
        font-weight:800;
        letter-spacing:-.6px;
        transition:opacity .25s,transform .25s;
    }
    .brand span b {
        color:var(--orange);
    }
    .nav-label {
        font-size:10.5px;
        font-weight:700;
        letter-spacing:1.2px;
        text-transform:uppercase;
        color:rgba(255,255,255,.35);
        padding:0 12px;
        margin:8px 0 10px;
        white-space:nowrap;
        transition:opacity .2s;
        position:relative;
        z-index:1;
    }
    .sidebar-nav {
        display:flex;
        flex-direction:column;
        gap:4px;
        flex:1;
        overflow-y:auto;
        overflow-x:hidden;
        padding-right:2px;
        position:relative;
        z-index:1;
    }
    .sidebar-nav::-webkit-scrollbar {
        width:4px;
    }
    .sidebar-nav::-webkit-scrollbar-thumb {
        background:rgba(255,255,255,.14);
        border-radius:4px;
    }
    .nav-item,
    .logout-btn {
        display:flex;
        align-items:center;
        gap:12px;
        padding:11px 12px;
        border-radius:13px;
        color:rgba(255,255,255,.7);
        text-decoration:none;
        font-size:13px;
        font-weight:600;
        transition:all .25s ease;
        white-space:nowrap;
        position:relative;
    }
    .nav-item svg,
    .logout-btn svg {
        width:19px;
        height:19px;
        stroke:currentColor;
        fill:none;
        stroke-width:1.8;
        stroke-linecap:round;
        stroke-linejoin:round;
        flex-shrink:0;
        transition:transform .25s,color .25s;
    }
    .nav-item span,
    .logout-btn span {
        transition:opacity .2s,transform .2s;
    }
    .nav-item:hover {
        background:rgba(255,255,255,.08);
        color:#fff;
        transform:translateX(3px);
    }
    .nav-item:hover svg {
        transform:scale(1.05);
    }
    .nav-item.active {
        background:linear-gradient(90deg,rgba(245,130,22,.22),rgba(245,130,22,.06));
        color:#fff;
        box-shadow:inset 0 0 0 1px rgba(245,130,22,.12);
    }
    .nav-item.active::before {
        content:"";
        position:absolute;
        left:0;
        top:10px;
        bottom:10px;
        width:3px;
        border-radius:3px;
        background:linear-gradient(180deg,var(--orange-2),var(--orange));
        box-shadow:0 0 12px rgba(245,130,22,.5);
    }
    .nav-item.active svg {
        color:var(--orange);
    }
    .sidebar-footer {
        padding-top:14px;
        border-top:1px solid rgba(255,255,255,.08);
        margin-top:14px;
        position:relative;
        z-index:1;
    }
    .logout-btn {
        width:100%;
        border:none;
        background:transparent;
        font:inherit;
        cursor:pointer;
    }
    .logout-btn:hover {
        background:rgba(220,53,69,.14);
        color:#ffb4bc;
        transform:translateX(2px);
    }
    .main {
        min-width:0;
        padding:28px 32px 36px;
        margin-left:86px;
        transition:margin-left .3s cubic-bezier(.4,0,.2,1);
    }
    @media (min-width:981px) {
        .sidebar {
            width:86px;
            padding-left:14px;
            padding-right:14px;
        }
        .sidebar:hover {
            width:268px;
            padding-left:16px;
            padding-right:16px;
        }
        .brand {
            gap:0;
            padding-left:9px;
            padding-right:9px;
            justify-content:flex-start;
        }
        .brand span,
        .nav-label,
        .nav-item span,
        .logout-btn span {
            opacity:0;
            transform:translateX(-8px);
            pointer-events:none;
        }
        .sidebar:hover .brand {
            gap:12px;
            padding-left:10px;
            padding-right:10px;
        }
        .sidebar:hover .brand span,
        .sidebar:hover .nav-label,
        .sidebar:hover .nav-item span,
        .sidebar:hover .logout-btn span {
            opacity:1;
            transform:translateX(0);
            pointer-events:auto;
        }
        .nav-item,
        .logout-btn {
            gap:0;
        }
        .sidebar:hover .nav-item,
        .sidebar:hover .logout-btn {
            gap:12px;
        }
        .sidebar:hover ~ .main {
            margin-left:268px;
        }
    }
    .topbar {
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:16px;
        margin-bottom:28px;
        animation:fadeDown .5s ease both;
    }
    .page-title h1 {
        font-size:clamp(26px,2.8vw,34px);
        line-height:1.15;
        color:var(--navy);
        margin-bottom:6px;
        font-weight:800;
        letter-spacing:-.7px;
    }
    .page-title p {
        font-size:14px;
        color:var(--muted);
        line-height:1.7;
        max-width:720px;
    }
    .topbar-actions {
        display:flex;
        align-items:center;
        gap:12px;
    }
    .menu-toggle {
        display:none;
        width:44px;
        height:44px;
        border-radius:12px;
        border:1px solid var(--line);
        background:rgba(255,255,255,.9);
        color:var(--navy);
        cursor:pointer;
        align-items:center;
        justify-content:center;
        box-shadow:var(--shadow);
    }
    .menu-toggle svg {
        width:20px;
        height:20px;
        stroke:currentColor;
        fill:none;
        stroke-width:2;
        stroke-linecap:round;
    }
    .user-chip {
        display:flex;
        align-items:center;
        gap:12px;
        background:rgba(255,255,255,.75);
        backdrop-filter:blur(12px);
        padding:8px 14px 8px 8px;
        border-radius:16px;
        box-shadow:var(--shadow);
        border:1px solid rgba(255,255,255,.8);
    }
    .user-avatar {
        width:44px;
        height:44px;
        border-radius:14px;
        background:linear-gradient(135deg,#fff1e0,#ffdcb8);
        color:var(--orange);
        display:grid;
        place-items:center;
        font-weight:800;
        font-size:15px;
        overflow:hidden;
        box-shadow:inset 0 0 0 1px rgba(245,130,22,.08);
    }
    .user-chip .meta strong {
        display:block;
        font-size:13.5px;
        color:var(--navy);
        line-height:1.3;
        font-weight:700;
    }
    .user-chip .meta span {
        font-size:12px;
        color:var(--muted);
        text-transform:capitalize;
    }
    .content-card {
        background:var(--card);
        backdrop-filter:blur(10px);
        border:1px solid rgba(255,255,255,.7);
        border-radius:var(--radius);
        box-shadow:var(--shadow);
        animation:fadeUp .55s ease both;
        overflow:hidden;
    }
    .btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:11px 20px;
        border-radius:12px;
        font-size:13px;
        font-weight:700;
        text-decoration:none;
        border:1px solid transparent;
        cursor:pointer;
        font-family:inherit;
        transition:all .25s ease;
        position:relative;
        overflow:hidden;
    }
    .btn-primary {
        background:linear-gradient(135deg,var(--orange-2),var(--orange));
        color:#fff;
        box-shadow:0 10px 24px rgba(245,130,22,.28);
    }
    .btn-primary:hover {
        transform:translateY(-2px);
        box-shadow:0 14px 30px rgba(245,130,22,.38);
    }
    .btn-primary:active {
        transform:translateY(0);
    }
    .btn-secondary {
        background:#fff;
        color:var(--navy);
        border-color:var(--line);
    }
    .btn-secondary:hover {
        background:#f8fafc;
        border-color:#cfdbe8;
        transform:translateY(-1px);
    }
    .btn-danger {
        background:#fff5f6;
        color:var(--danger);
        border-color:#ffd9de;
    }
    .btn-danger:hover {
        background:#ffecef;
        border-color:#ffbfc8;
    }
    .btn-sm {
        padding:7px 13px;
        font-size:12px;
        border-radius:9px;
        box-shadow:none;
    }
    .alert {
        padding:14px 18px;
        border-radius:14px;
        margin-bottom:20px;
        font-size:13px;
        font-weight:600;
        display:flex;
        align-items:center;
        gap:10px;
        animation:fadeDown .4s ease;
    }
    .alert-success {
        background:linear-gradient(135deg,#f0fbf4,#e6f7ec);
        color:var(--success);
        border:1px solid #cfead9;
    }
    .table-wrap {
        overflow-x:auto;
    }
    table {
        width:100%;
        border-collapse:separate;
        border-spacing:0;
    }
    th,
    td {
        padding:15px 14px;
        text-align:left;
        font-size:13px;
        border-bottom:1px solid #edf2f7;
        vertical-align:middle;
    }
    th {
        color:#5f758c;
        font-weight:700;
        font-size:11px;
        text-transform:uppercase;
        letter-spacing:.8px;
        background:linear-gradient(180deg,#fbfdff,#f7fafd);
        white-space:nowrap;
        position:sticky;
        top:0;
    }
    th:first-child,
    td:first-child {
        padding-left:24px;
    }
    th:last-child,
    td:last-child {
        padding-right:24px;
    }
    tbody tr {
        transition:all .2s ease;
    }
    tbody tr:hover {
        background:linear-gradient(90deg,rgba(245,130,22,.03),transparent 40%),#fbfdff;
    }
    tbody tr:hover td:first-child {
        box-shadow:inset 3px 0 0 rgba(245,130,22,.35);
    }
    tr:last-child td {
        border-bottom:none;
    }
    td {
        color:#294058;
    }
    .actions {
        display:flex;
        gap:8px;
        flex-wrap:wrap;
        align-items:center;
    }
    .actions form {
        margin:0;
    }
    .empty {
        padding:52px 24px;
        text-align:center;
        color:var(--muted);
        font-size:14px;
    }
    .empty::before {
        content:"\1F4C2";
        display:block;
        font-size:32px;
        margin-bottom:10px;
        opacity:.7;
    }
    .form-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
    }
    .form-group {
        display:flex;
        flex-direction:column;
        gap:7px;
    }
    .form-group.full {
        grid-column:1/-1;
    }
    .form-group label {
        font-size:12.5px;
        font-weight:700;
        color:#334e68;
        letter-spacing:.1px;
    }
    .form-control,
    select.form-control,
    textarea.form-control {
        width:100%;
        padding:12px 14px;
        border:1px solid #dfe7f0;
        border-radius:12px;
        font:inherit;
        font-size:13.5px;
        color:var(--text);
        background:#fbfdff;
        transition:all .25s ease;
    }
    textarea.form-control {
        min-height:120px;
        resize:vertical;
        line-height:1.7;
    }
    .form-control:hover {
        border-color:#c8d8e8;
    }
    .form-control:focus {
        outline:none;
        border-color:rgba(245,130,22,.55);
        box-shadow:0 0 0 4px rgba(245,130,22,.1),0 4px 12px rgba(245,130,22,.06);
        background:#fff;
    }
    .error {
        font-size:11.5px;
        color:var(--danger);
        font-weight:500;
        display:flex;
        align-items:center;
        gap:4px;
    }
    .section-head {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:16px;
        padding:22px 24px;
        border-bottom:1px solid #edf2f7;
        background:linear-gradient(180deg,rgba(255,255,255,.5),transparent);
    }
    .section-head h2 {
        font-size:18px;
        color:var(--navy);
        font-weight:800;
        letter-spacing:-.4px;
        display:flex;
        align-items:center;
        gap:10px;
    }
    .section-head h2::before {
        content:"";
        width:4px;
        height:20px;
        border-radius:4px;
        background:linear-gradient(180deg,var(--orange-2),var(--orange));
    }
    .section-body {
        padding:24px;
    }
    .sidebar-overlay {
        display:none;
        position:fixed;
        inset:0;
        background:rgba(15,35,65,.45);
        backdrop-filter:blur(2px);
        z-index:45;
        opacity:0;
        transition:opacity .3s;
    }
    .sidebar-overlay.show {
        display:block;
        opacity:1;
    }
    @keyframes fadeUp {
        from {
            opacity:0;
            transform:translateY(16px);
        }
        to {
            opacity:1;
            transform:translateY(0);
        }
    }
    @keyframes fadeDown {
        from {
            opacity:0;
            transform:translateY(-10px);
        }
        to {
            opacity:1;
            transform:translateY(0);
        }
    }
    @media (max-width:980px) {
        .menu-toggle {
            display:inline-flex;
        }
        .sidebar {
            width:280px;
            height:100vh;
            position:fixed;
            padding:24px 16px 18px;
            transform:translateX(-100%);
            box-shadow:none;
        }
        .sidebar.open {
            transform:translateX(0);
            box-shadow:20px 0 60px rgba(10,25,50,.25);
        }
        .sidebar-nav {
            display:flex;
            flex-direction:column;
            overflow-y:auto;
        }
        .brand span,
        .nav-label,
        .nav-item span,
        .logout-btn span {
            opacity:1 !important;
            transform:none !important;
            pointer-events:auto !important;
        }
        .nav-item,
        .logout-btn,
        .brand {
            gap:12px !important;
        }
        .main {
            padding:20px 16px 28px;
            margin-left:0 !important;
        }
        .topbar {
            flex-direction:row;
            align-items:center;
            flex-wrap:wrap;
        }
        .page-title {
            flex:1;
            min-width:0;
        }
        .form-grid {
            grid-template-columns:1fr;
        }
        .form-group.full {
            grid-column:auto;
        }
    }
    .badge-status {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:5px 11px;
        border-radius:999px;
        font-size:11.5px;
        font-weight:700;
        text-transform:capitalize;
        background:#f1f5f9;
        color:#475569;
        white-space:nowrap;
    }
    .badge-status::before {
        content:"";
        width:6px;
        height:6px;
        border-radius:50%;
        background:currentColor;
        opacity:.65;
        flex-shrink:0;
    }
    .badge-status.success,
    .badge-status.hadir,
    .badge-status.selesai {
        background:#ecfdf3;
        color:#15803d;
    }
    .badge-status.warning,
    .badge-status.izin,
    .badge-status.berlangsung,
    .badge-status.proses {
        background:#fff7ed;
        color:#c2410c;
    }
    .badge-status.info,
    .badge-status.sakit {
        background:#eff6ff;
        color:#1d4ed8;
    }
    .badge-status.danger,
    .badge-status.alpa,
    .badge-status.ditunda,
    .badge-status.tidak-hadir {
        background:#fef2f2;
        color:#b91c1c;
    }
    .table-wrap {
        overflow-x:auto;
        -webkit-overflow-scrolling:touch;
        border-radius:0 0 var(--radius) var(--radius);
    }
    .table-wrap table {
        min-width:640px;
    }
    .cell-main {
        font-weight:600;
        color:var(--navy);
    }
    .cell-muted {
        color:var(--muted);
    }
    @media (max-width:640px) {
        .topbar {
            gap:12px;
        }
        .page-title {
            order:2;
            flex-basis:100%;
        }
        .topbar-actions {
            order:1;
            width:100%;
            justify-content:space-between;
        }
        .section-head {
            flex-direction:column;
            align-items:stretch;
            padding:18px;
        }
        .section-body {
            padding:18px;
        }
        .user-chip .meta span {
            display:none;
        }
        th:first-child,
        td:first-child {
            padding-left:14px;
        }
        th:last-child,
        td:last-child {
            padding-right:14px;
        }
        .section-head .btn {
            width:100%;
        }
        td .actions {
            flex-direction:row;
            flex-wrap:wrap;
        }
        td .actions .btn,
        td .actions form,
        td .actions form .btn {
            width:auto;
        }
    }
    @media (prefers-reduced-motion:reduce) {
        *,
        *::before,
        *::after {
            animation:none !important;
            transition:none !important;
        }
    }
</style>
