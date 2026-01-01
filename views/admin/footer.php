    </main>
</div>

<style>
.admin-layout { display:flex; min-height:100vh; font-family: system-ui, Arial; }
.admin-sidebar { width:240px; background:#111; color:#fff; padding:20px; }
.admin-sidebar .brand{ font-size:18px; font-weight:700; margin-bottom:10px; }
.admin-sidebar nav ul{ padding:0; margin:0; list-style:none; }
.admin-sidebar nav a{ color:#fff; display:block; padding:10px 8px; border-radius:6px; text-decoration:none; margin-bottom:6px;}
.admin-sidebar nav a:hover, .admin-sidebar nav a.active{ background:#f44336; }
.admin-main{ flex:1; background:#f5f5f5; padding:24px; }
.admin-topbar{ display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;}
.btn { display:inline-block; padding:.5rem .9rem; background:#f44336; color:#fff; border-radius:8px; text-decoration:none;}
.table{ width:100%; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden;}
.table th, .table td{ padding:10px 12px; border-bottom:1px solid #eee; text-align:left;}
.form-row{ display:flex; gap:10px; align-items:center; }
.form-row .field{ flex:1; }
@media(max-width:900px){ .admin-sidebar{ display:none; } .admin-layout{flex-direction:column;} }
</style>

<script>
document.getElementById('toggleSidebar')?.addEventListener('click', ()=> {
    const s = document.querySelector('.admin-sidebar');
    s.style.display = (s.style.display === 'none' ? 'block' : 'none');
});
</script>
