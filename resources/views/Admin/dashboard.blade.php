@extends('layouts.AdminLTE')
@section('title', 'Dashboard')

@section('content')
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Rodthbal Kromchomnoum CMS</h3>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-12 mt-4 mb-4">
                    <h1 class="text-center p-4">Welcome to the Dashboard</h1>
                    <!-- Item Dashboard -->
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="col-12 col-md-auto p-0 dashboard-items-row">
                            <a href="{{ route('Admin.members.register') }}" class="dashboard-item-link text-center w-100" data-color="primary">
                                <div>
                                    <i class="fa-solid fa-people-roof fa-flip-horizontal"
                                        style="font-size: 6rem;"></i>
                                    <h4 class="mb-0" style="font-size: 2.5rem;">Church Member</h4>
                                </div>
                            </a>
                            <a href="/Admin/budget" class="dashboard-item-link text-center w-100" data-color="warning">
                                <div>
                                    <i class="fa-solid fa-building-columns fa-flip-horizontal"
                                        style="font-size: 6rem;"></i>
                                    <h4 class="mb-0" style="font-size: 2.5rem;">Manage Budget</h4>
                                </div>
                            </a>
                            <a href="/Admin/web-controll" class="dashboard-item-link text-center w-100" data-color="info">
                                <div>
                                    <i class="fa-solid fa-globe fa-flip-horizontal"
                                        style="font-size: 6rem;"></i>
                                    <h4 class="mb-0" style="font-size: 2.5rem;">Manage Website</h4>
                                </div>
                            </a>
                            <a href="{{ route('Admin.users.index') }}" class="dashboard-item-link text-center w-100" data-color="danger">
                                <div>
                                    <i class="fa-solid fa-users fa-flip-horizontal"
                                        style="font-size: 6rem;"></i>
                                    <h4 class="mb-0" style="font-size: 2.5rem;">Manage Users</h4>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
<style>
.dashboard-item-link {
    width: 100%;
    max-width: 60rem;
    text-decoration: none;
    color: inherit;
    transition: box-shadow 0.2s, background 0.2s, color 0.2s, transform 0.12s;
    border-radius: 8px;
    padding: 32px 40px;
    display: inline-block;
    /* CSS variables allow data-color to control background and hover */
    --hover-color: #007bff;
    --bg-start: rgba(240,242,245,0.5);
    --bg-end: rgba(240,242,245,1);
    background: linear-gradient(90deg, var(--bg-start), var(--bg-end));
}

.dashboard-item-link:hover {
    /* on hover, use the hover color for text/icon while keeping subtle bg */
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    color: var(--hover-color, #007bff);
    text-decoration: none;
}

.dashboard-item-link:hover i {
    color: var(--hover-color, #007bff);
}

/* Arrange icon and text vertically with a larger gap */
.dashboard-item-link > div {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.75rem;
}

/* Defaults already set in the .dashboard-item-link rule above */

/* Desktop: keep dashboard items on the same line */
@media (min-width: 992px) {
    .dashboard-items-row {
        display: flex;
        flex-direction: row;
        gap: 1.25rem;
        justify-content: center;
        align-items: stretch;
    }
    .dashboard-item-link {
        width: 48rem;
    }
}
</style>
<script>
        (function(){
            const map = { primary: '#007bff', success: '#198754', danger: '#dc3545', warning: '#ffc107', info: '#0dcaf0' };
            function hexToRgb(hex){
                hex = hex.replace('#','');
                if(hex.length === 3) hex = hex.split('').map(c=>c+c).join('');
                const bigint = parseInt(hex, 16);
                return [(bigint >> 16) & 255, (bigint >> 8) & 255, bigint & 255];
            }

            document.querySelectorAll('.dashboard-item-link').forEach(el => {
                const data = el.getAttribute('data-color');
                if (!data) return;
                const token = data.trim();
                const color = map[token] || token;
                // set hover color
                el.style.setProperty('--hover-color', color);

                // set background gradient using rgba derived from hex when possible
                if(/^#?[0-9a-fA-F]{3,6}$/.test(color)){
                    const hex = color.startsWith('#') ? color : `#${color}`;
                    try{
                        const [r,g,b] = hexToRgb(hex);
                        el.style.setProperty('--bg-start', `rgba(${r}, ${g}, ${b}, 0.08)`);
                        el.style.setProperty('--bg-end', `rgba(${r}, ${g}, ${b}, 0.04)`);
                    }catch(e){
                        // fallback: use color directly
                        el.style.setProperty('--bg-start', color);
                        el.style.setProperty('--bg-end', color);
                    }
                } else if (/^rgb\(/i.test(color)){
                    // color already rgb(...)
                    el.style.setProperty('--bg-start', color.replace('rgb(', 'rgba(').replace(')', ', 0.08)'));
                    el.style.setProperty('--bg-end', color.replace('rgb(', 'rgba(').replace(')', ', 0.04)'));
                } else {
                    // named color or CSS value - use it directly (no alpha)
                    el.style.setProperty('--bg-start', color);
                    el.style.setProperty('--bg-end', color);
                }
            });
        })();
</script>
@endsection