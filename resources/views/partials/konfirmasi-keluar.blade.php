@once
<style>
@font-face { font-family:Fredoka; font-weight:600; src:url('{{ asset('fonts/fredoka-600.woff2') }}') format('woff2'); font-display:swap; }
.dialog-keluar { width:min(436px, calc(100vw - 32px)); margin:auto; padding:30px 34px 32px; border:1px solid #b9b3cc; border-radius:40px; background:#f4f1fd; color:#5b4796; font-family:Fredoka, 'Segoe UI', sans-serif; text-align:center; }
.dialog-keluar::backdrop { background:rgba(120, 118, 135, .55); }
.dialog-keluar[open] { animation:muncul-keluar .16s ease-out; }
.dialog-keluar h2 { max-width:260px; margin:0 auto 26px; color:#5b4796; font-size:28px; font-weight:600; line-height:1.55; }
.dialog-keluar div { display:flex; justify-content:center; gap:34px; }
.dialog-keluar form { margin:0; }
.dialog-keluar button { min-height:54px; padding:0 18px; border:0; border-radius:20px; color:#fff; font:600 18px Fredoka, 'Segoe UI', sans-serif; white-space:nowrap; cursor:pointer; }
.dialog-keluar .iya { background:#b0524f; } .dialog-keluar .iya:hover { background:#97413f; }
.dialog-keluar .batal { background:#4f7f3f; } .dialog-keluar .batal:hover { background:#416b33; }
.dialog-keluar button:focus-visible { outline:3px solid #5b4796; outline-offset:3px; }
@keyframes muncul-keluar { from { opacity:0; transform:scale(.95); } }
@media (max-width:460px) { .dialog-keluar { padding:26px 18px; border-radius:32px; } .dialog-keluar h2 { font-size:24px; } .dialog-keluar div { gap:12px; } .dialog-keluar button { padding:0 14px; font-size:16px; } }
@media (prefers-reduced-motion:reduce) { .dialog-keluar[open] { animation:none; } }
</style>
<dialog class="dialog-keluar" id="dialog-keluar" aria-labelledby="judul-keluar">
    <h2 id="judul-keluar">Kamu yakin mau keluar?</h2>
    <div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="iya">Iya, mau keluar</button></form>
        <button type="button" class="batal" autofocus>Gak jadi deh</button>
    </div>
</dialog>
<script>
(() => {
    const dialog = document.getElementById('dialog-keluar');
    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-keluar]')) {
            document.querySelectorAll('.account-profile-menu[open]').forEach((menu) => { menu.open = false; });
            dialog.showModal();
        } else if (event.target === dialog || event.target.closest('.batal')) {
            dialog.close();
        }
    });
})();
</script>
@endonce
