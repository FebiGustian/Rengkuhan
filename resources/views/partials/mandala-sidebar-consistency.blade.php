<style>
html {
    overflow-y: scroll;
}

.sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    width: 256px !important;
    background: #ded7f4 !important;
    padding: 24px 18px !important;
    display: flex;
    flex-direction: column;
    z-index: 10;
    overflow-y: auto;
}

.main {
    margin-left: 256px !important;
}

@media (max-width: 900px) {
    .sidebar {
        position: relative;
        width: 100% !important;
    }

    .main {
        margin-left: 0 !important;
    }
}

.sidebar .brand > a {
    display: inline-block;
    line-height: 0;
}

.sidebar .brand img {
    display: block;
    width: 190px;
    height: 76px;
    max-width: 100%;
    max-height: 76px;
    object-fit: contain;
}

.sidebar .brand-label {
    display: block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #55447a;
    margin: 6px 0 16px;
    text-transform: uppercase;
}

.sidebar .menu {
    gap: 6px;
}

.sidebar .menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 10px;
    color: #55447a;
    text-decoration: none;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    transition: all .2s;
}

.sidebar .menu a:hover {
    background: #e8e2f6 !important;
    color: #55447a !important;
}

.sidebar .menu a.active {
    background: #867ab9 !important;
    color: #ffffff !important;
}

.sidebar .menu a[href*="transaksi-lain"] {
    font-size: 13.5px;
}

.sidebar .menu a svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
}

.sidebar .menu-keluar {
    position: relative;
    display: flex;
    width: 100%;
    min-height: 42px;
    align-items: center;
    gap: 12px;
    margin-top: 20px;
    padding: 11px 14px;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: #55447a;
    font: 600 13.5px 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    text-align: left;
    cursor: pointer;
}

.sidebar .menu-keluar::before {
    content: '';
    position: absolute;
    top: -11px;
    right: 6px;
    left: 6px;
    border-top: 1px solid rgba(85, 68, 122, .25);
}

.sidebar .menu-keluar:hover {
    background: #5d4692;
    color: #fff;
}

.sidebar .menu-keluar svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
}
</style>
@include('partials.tema-figma')
