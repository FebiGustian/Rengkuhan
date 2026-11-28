<style>
.volunteer-sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    width: 256px;
    min-height: 100vh;
    padding: 24px 16px;
    background: #ded7f4;
    box-shadow: 2px 0 10px rgba(100, 80, 160, 0.08);
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.volunteer-sidebar .brand {
    padding: 0 8px 16px;
    text-align: center;
    border-bottom: 1px solid rgba(85, 68, 122, 0.15);
}

.volunteer-sidebar .brand img {
    width: 155px;
    max-height: 65px;
    object-fit: contain;
}

.volunteer-sidebar .volunteer-menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: 16px;
}

.volunteer-sidebar .volunteer-menu > a,
.volunteer-sidebar .volunteer-menu-button {
    display: flex;
    width: 100%;
    min-height: 42px;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: #55447a;
    font: 600 13px 'Segoe UI', Arial, sans-serif;
    text-align: left;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s, color .2s;
}

.volunteer-sidebar .volunteer-menu > a:hover,
.volunteer-sidebar .volunteer-menu > a.active,
.volunteer-sidebar .volunteer-menu-button:hover,
.volunteer-sidebar .volunteer-menu-button.active {
    background: #5d4692;
    color: #fff;
}

.volunteer-sidebar .volunteer-menu svg {
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
}

.volunteer-sidebar .volunteer-menu-dropdown {
    display: flex;
    flex-direction: column;
}

.volunteer-sidebar .volunteer-menu-button {
    justify-content: space-between;
}

.volunteer-sidebar .volunteer-menu-button-label {
    display: flex;
    align-items: center;
    gap: 12px;
}

.volunteer-sidebar .volunteer-menu-arrow {
    font-size: 11px;
    transition: transform .2s;
}

.volunteer-sidebar .volunteer-menu-dropdown.open .volunteer-menu-arrow {
    transform: rotate(180deg);
}

.volunteer-sidebar .volunteer-history-items {
    display: none;
    flex-direction: column;
    gap: 4px;
    margin-top: 4px;
    padding-left: 20px;
}

.volunteer-sidebar .volunteer-menu-dropdown.open .volunteer-history-items {
    display: flex;
}

.volunteer-sidebar .volunteer-history-items a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 8px;
    color: #55447a;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}

.volunteer-sidebar .volunteer-history-items a:hover,
.volunteer-sidebar .volunteer-history-items a.active {
    background: #867ab9;
    color: #fff;
}

.volunteer-sidebar .volunteer-logout {
    margin-top: auto;
    padding-top: 16px;
    border-top: 1px solid rgba(85, 68, 122, 0.2);
}

.volunteer-sidebar .volunteer-logout button {
    display: flex;
    width: 100%;
    min-height: 38px;
    align-items: center;
    gap: 10px;
    padding: 8px 14px;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: #55447a;
    font: 600 12px 'Segoe UI', Arial, sans-serif;
    text-align: left;
    cursor: pointer;
}

.volunteer-sidebar .volunteer-logout svg {
    width: 16px;
    height: 16px;
    flex: 0 0 16px;
}

.volunteer-sidebar .volunteer-logout button:hover {
    background: rgba(93, 70, 146, 0.12);
}

@media (max-width: 860px) {
    .volunteer-sidebar {
        position: relative;
        width: 100%;
        min-height: 0;
        height: auto;
    }

    .volunteer-sidebar .volunteer-menu {
        flex-direction: row;
        flex-wrap: wrap;
    }

    .volunteer-sidebar .volunteer-menu > a,
    .volunteer-sidebar .volunteer-menu-button {
        width: auto;
    }

    .volunteer-sidebar .volunteer-menu-dropdown {
        position: relative;
    }

    .volunteer-sidebar .volunteer-history-items {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 20;
        min-width: 210px;
        padding: 8px;
        border-radius: 10px;
        background: #ded7f4;
        box-shadow: 0 8px 22px rgba(50, 38, 88, .18);
    }

    .main {
        margin-left: 0 !important;
    }
}
</style>
