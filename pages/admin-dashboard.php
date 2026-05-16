<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard – Hive</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <style>
    :root{--gold:#C9A84C;--gold-light:#E8C97A;--dark:#0A0A0A;--dark-2:#111111;--dark-3:#1A1A1A;--dark-4:#222222;--text:#E8E0D0;--text-muted:#8A8070;--green:#2ECC71;--red:#E74C3C;--blue:#3498DB}
    *{box-sizing:border-box;margin:0;padding:0}
    body{background:var(--dark);color:var(--text);font-family:'DM Sans',sans-serif;display:flex;min-height:100vh}

    /* SIDEBAR */
    .sidebar{width:250px;background:linear-gradient(180deg,var(--dark-2) 0%,var(--dark-3) 100%);border-right:1px solid rgba(201,168,76,0.12);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:200;transition:transform 0.3s}
    .sidebar-brand{padding:1.6rem 1.5rem;border-bottom:1px solid rgba(201,168,76,0.08);display:flex;align-items:center;gap:0.8rem}
    .logo-text{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:#FAFAF8}
    .logo-text span{color:var(--gold)}
    .admin-chip{font-size:0.6rem;background:rgba(201,168,76,0.15);color:var(--gold);padding:0.2rem 0.5rem;border-radius:2px;letter-spacing:0.1em;text-transform:uppercase;font-weight:700}
    .sidebar-nav{padding:1rem 0;flex:1;overflow-y:auto}
    .nav-section-title{padding:0.5rem 1.5rem;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--text-muted);opacity:0.5;margin-top:0.3rem}
    .nav-item a{display:flex;align-items:center;gap:0.7rem;padding:0.65rem 1.5rem;color:var(--text-muted);text-decoration:none;font-size:0.85rem;transition:all 0.2s;border-left:2px solid transparent;cursor:pointer}
    .nav-item a:hover{color:var(--text);background:rgba(201,168,76,0.04)}
    .nav-item.active a{color:var(--gold);background:rgba(201,168,76,0.07);border-left-color:var(--gold)}
    .nav-item a i{width:16px;text-align:center;font-size:0.85rem}
    .nav-badge{background:var(--red);color:#fff;font-size:0.6rem;font-weight:700;padding:0.15rem 0.45rem;border-radius:10px;margin-left:auto}
    .nav-badge-gold{background:var(--gold);color:var(--dark)}
    .sidebar-footer{padding:1rem 1.5rem;border-top:1px solid rgba(201,168,76,0.08);display:flex;align-items:center;gap:0.8rem}
    .admin-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--dark);font-size:0.75rem;flex-shrink:0}
    .admin-name{font-size:0.82rem;color:#FAFAF8;font-weight:600}
    .logout-link{color:var(--text-muted);text-decoration:none;font-size:0.75rem;transition:color 0.2s;cursor:pointer}
    .logout-link:hover{color:var(--red)}

    /* MAIN */
    .main{margin-left:250px;flex:1}
    .topbar{background:rgba(10,10,10,0.95);border-bottom:1px solid rgba(201,168,76,0.08);padding:0.9rem 2rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;backdrop-filter:blur(10px)}
    .topbar-left h1{font-family:'Playfair Display',serif;font-size:1.1rem;color:#FAFAF8}
    .topbar-left p{font-size:0.75rem;color:var(--text-muted)}
    .topbar-right{display:flex;gap:0.8rem;align-items:center}
    .icon-btn{width:36px;height:36px;background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);cursor:pointer;position:relative;transition:all 0.2s}
    .icon-btn:hover{border-color:rgba(201,168,76,0.3);color:var(--gold)}
    .notif-badge{position:absolute;top:5px;right:5px;width:7px;height:7px;border-radius:50%;background:var(--red)}
    .content{padding:2rem}

    /* STAT CARDS */
    .stats-row{display:grid;grid-template-columns:repeat(5,1fr);gap:1rem;margin-bottom:2rem}
    .sc{background:var(--dark-2);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1.2rem;transition:all 0.2s;cursor:pointer}
    .sc:hover{border-color:rgba(201,168,76,0.25);transform:translateY(-2px)}
    .sc-icon{width:38px;height:38px;border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:0.9rem;margin-bottom:0.8rem}
    .sc-label{font-size:0.67rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.3rem}
    .sc-val{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#FAFAF8;margin-bottom:0.2rem}
    .sc-sub{font-size:0.72rem;color:var(--text-muted)}
    .sc-up{color:var(--green)}

    /* TABS */
    .tab-bar{display:flex;gap:0;background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:4px;margin-bottom:1.5rem;width:fit-content;flex-wrap:wrap}
    .tab-btn{padding:0.45rem 1.2rem;border-radius:3px;font-size:0.8rem;font-weight:500;color:var(--text-muted);cursor:pointer;transition:all 0.2s;user-select:none;white-space:nowrap}
    .tab-btn.active{background:var(--gold);color:var(--dark);font-weight:700}

    /* TABLES */
    .card-box{background:var(--dark-2);border:1px solid rgba(201,168,76,0.1);border-radius:4px;overflow:hidden}
    .card-box-header{padding:1rem 1.5rem;border-bottom:1px solid rgba(201,168,76,0.08);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem}
    .card-box-title{font-family:'Playfair Display',serif;font-size:0.95rem;color:#FAFAF8}
    .ht{width:100%;border-collapse:collapse}
    .ht th{font-size:0.67rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);padding:0.6rem 1rem;border-bottom:1px solid rgba(201,168,76,0.07);text-align:left;font-weight:600;white-space:nowrap}
    .ht td{padding:0.85rem 1rem;border-bottom:1px solid rgba(201,168,76,0.04);font-size:0.83rem;color:var(--text);vertical-align:middle}
    .ht tr:last-child td{border:none}
    .ht tr:hover td{background:rgba(201,168,76,0.02)}
    .badge{display:inline-flex;align-items:center;gap:0.3rem;font-size:0.68rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;padding:0.22rem 0.65rem;border-radius:2px}
    .badge-green{background:rgba(46,204,113,0.12);color:var(--green)}
    .badge-gold{background:rgba(201,168,76,0.12);color:var(--gold)}
    .badge-red{background:rgba(231,76,60,0.1);color:var(--red)}
    .badge-blue{background:rgba(52,152,219,0.1);color:var(--blue)}
    .badge-gray{background:rgba(255,255,255,0.05);color:var(--text-muted)}
    .action-btn{background:none;border:none;padding:0.28rem 0.65rem;border-radius:3px;cursor:pointer;font-size:0.82rem;transition:all 0.2s}
    .action-btn:hover{background:rgba(201,168,76,0.1)}
    .btn-sm-gold{background:var(--gold);color:var(--dark);border:none;padding:0.38rem 0.9rem;border-radius:3px;font-size:0.75rem;font-weight:700;cursor:pointer;transition:all 0.2s;white-space:nowrap}
    .btn-sm-gold:hover{background:var(--gold-light)}
    .btn-sm-outline{background:transparent;color:var(--text-muted);border:1px solid rgba(201,168,76,0.2);padding:0.38rem 0.9rem;border-radius:3px;font-size:0.75rem;cursor:pointer;transition:all 0.2s}
    .btn-sm-outline:hover{border-color:rgba(201,168,76,0.4);color:var(--text)}
    .btn-sm-red{background:transparent;color:var(--red);border:1px solid rgba(231,76,60,0.25);padding:0.38rem 0.9rem;border-radius:3px;font-size:0.75rem;cursor:pointer;transition:all 0.2s}
    .btn-sm-red:hover{background:rgba(231,76,60,0.1)}

    /* SEARCH */
    .search-bar{background:var(--dark-3);border:1px solid rgba(201,168,76,0.12);color:var(--text);padding:0.5rem 1rem 0.5rem 2.2rem;border-radius:4px;font-family:'DM Sans',sans-serif;font-size:0.83rem;outline:none;width:220px;transition:border-color 0.2s}
    .search-bar:focus{border-color:rgba(201,168,76,0.3)}
    .search-bar::placeholder{color:var(--text-muted);opacity:0.5}
    .search-wrap{position:relative}
    .search-wrap i{position:absolute;left:0.7rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.8rem}

    /* ============ MODAL BASE ============ */
    .hive-modal-backdrop{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.78);backdrop-filter:blur(4px);z-index:1000;align-items:center;justify-content:center;padding:1rem}
    .hive-modal-backdrop.open{display:flex;animation:fadeIn 0.2s ease}
    @keyframes fadeIn{from{opacity:0}to{opacity:1}}
    .hive-modal{background:var(--dark-2);border:1px solid rgba(201,168,76,0.2);border-radius:6px;width:100%;max-width:560px;max-height:92vh;overflow-y:auto;animation:slideUp 0.3s ease}
    .hive-modal.wide{max-width:720px}
    .hive-modal.narrow{max-width:420px}
    @keyframes slideUp{from{transform:translateY(28px);opacity:0}to{transform:translateY(0);opacity:1}}
    .hive-modal-header{padding:1.4rem 1.7rem 1.1rem;border-bottom:1px solid rgba(201,168,76,0.08);display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;background:var(--dark-2);z-index:2}
    .hive-modal-title{font-family:'Playfair Display',serif;font-size:1.15rem;color:#FAFAF8}
    .hive-modal-close{width:30px;height:30px;border-radius:4px;background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);color:var(--text-muted);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;font-size:0.82rem}
    .hive-modal-close:hover{border-color:rgba(231,76,60,0.4);color:var(--red)}
    .hive-modal-body{padding:1.7rem}
    .hive-modal-footer{padding:1.1rem 1.7rem 1.4rem;display:flex;align-items:center;justify-content:flex-end;gap:0.7rem;border-top:1px solid rgba(201,168,76,0.08)}

    /* FORM STYLES */
    .form-group{margin-bottom:1.1rem}
    .form-label{display:block;font-size:0.7rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.45rem;font-weight:600}
    .form-input,.form-select,.form-textarea{width:100%;background:var(--dark-3);border:1px solid rgba(201,168,76,0.12);border-radius:4px;padding:0.65rem 0.9rem;color:var(--text);font-family:'DM Sans',sans-serif;font-size:0.87rem;transition:border-color 0.2s;outline:none}
    .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:rgba(201,168,76,0.4)}
    .form-input::placeholder{color:var(--text-muted)}
    .form-select option{background:var(--dark-3)}
    .form-textarea{resize:vertical;min-height:80px}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}

    /* DETAIL VIEW */
    .detail-hero{background:var(--dark-3);border-radius:4px;padding:1.5rem;margin-bottom:1.4rem;border:1px solid rgba(201,168,76,0.1)}
    .detail-hero-name{font-family:'Playfair Display',serif;font-size:1.25rem;color:#FAFAF8;margin-bottom:0.25rem}
    .detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:0.6rem;margin-top:1rem}
    .detail-item{background:var(--dark-2);border-radius:4px;padding:0.7rem 0.9rem;border:1px solid rgba(201,168,76,0.06)}
    .detail-label{font-size:0.68rem;color:var(--text-muted);margin-bottom:0.2rem}
    .detail-val{font-size:0.86rem;color:#FAFAF8;font-weight:600}

    /* CONFIRM DANGER */
    .danger-confirm-icon{width:56px;height:56px;border-radius:50%;background:rgba(231,76,60,0.1);border:1px solid rgba(231,76,60,0.2);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.3rem;color:var(--red)}
    .btn-danger{background:rgba(231,76,60,0.15);color:var(--red);border:1px solid rgba(231,76,60,0.3);padding:0.6rem 1.3rem;border-radius:4px;font-size:0.82rem;cursor:pointer;font-weight:700;transition:all 0.2s}
    .btn-danger:hover{background:rgba(231,76,60,0.25)}
    .btn-ghost{background:transparent;color:var(--text-muted);border:1px solid rgba(201,168,76,0.12);padding:0.6rem 1.1rem;border-radius:4px;font-size:0.82rem;cursor:pointer;transition:all 0.2s}
    .btn-ghost:hover{border-color:rgba(201,168,76,0.3);color:var(--text)}
    .btn-primary{background:var(--gold);color:var(--dark);border:none;padding:0.6rem 1.4rem;border-radius:4px;font-weight:700;font-size:0.82rem;cursor:pointer;transition:all 0.2s}
    .btn-primary:hover{background:var(--gold-light)}

    /* NOTIFICATIONS PANEL */
    .notif-panel-item{display:flex;gap:0.8rem;padding:0.9rem;border-radius:4px;transition:background 0.2s;cursor:pointer;border-left:3px solid transparent}
    .notif-panel-item:hover{background:rgba(201,168,76,0.03)}
    .notif-panel-item.unread{border-left-color:var(--gold);background:rgba(201,168,76,0.03)}
    .notif-icon-wrap{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.8rem}
    .notif-text-main{font-size:0.83rem;color:var(--text);margin-bottom:0.15rem}
    .notif-time{font-size:0.72rem;color:var(--text-muted)}

    /* TOAST */
    .hive-toast{position:fixed;bottom:2rem;right:2rem;background:var(--dark-2);border:1px solid rgba(46,204,113,0.3);border-radius:4px;padding:0.9rem 1.3rem;display:flex;align-items:center;gap:0.7rem;z-index:3000;transform:translateY(100px);opacity:0;transition:all 0.4s cubic-bezier(0.175,0.885,0.32,1.275);min-width:270px}
    .hive-toast.show{transform:translateY(0);opacity:1}
    .hive-toast.toast-red{border-color:rgba(231,76,60,0.3)}
    .hive-toast.toast-red .toast-icon{color:var(--red)}
    .toast-icon{color:var(--green);font-size:1rem}
    .toast-text{font-size:0.84rem;color:var(--text)}
    .toast-text strong{color:#FAFAF8;display:block;margin-bottom:0.1rem}

    /* PROGRESS BAR IN TABLE */
    .mini-progress{height:3px;background:rgba(201,168,76,0.1);border-radius:2px;margin-top:3px}
    .mini-bar{height:100%;border-radius:2px}

    /* ROW ANIMATION */
    @keyframes rowIn{from{opacity:0;background:rgba(201,168,76,0.07)}to{opacity:1;background:transparent}}
    .row-new td{animation:rowIn 0.7s ease forwards}

    /* SEARCH HIGHLIGHT */
    .highlight{background:rgba(201,168,76,0.2);border-radius:2px;padding:0 2px}

    /* SIDEBAR OVERLAY */
    .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:150}

    @media(max-width:1200px){.stats-row{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:900px){
      .sidebar{transform:translateX(-100%)}
      .sidebar.open{transform:translateX(0)}
      .sidebar-overlay.show{display:block}
      .main{margin-left:0}
      .stats-row{grid-template-columns:repeat(2,1fr)}
      .form-row{grid-template-columns:1fr}
    }
    @media(max-width:576px){.stats-row{grid-template-columns:1fr}}
  </style>
</head>
<script>
fetch('get_dashboard_data.php')
  .then(response => response.json())
  .then(result => {

    console.log(result);

    if (!result.success) {
      alert(result.message);
      return;
    }

    const stats = result.stats || {};
const investors = result.investors || [];

// STATS
document.getElementById("statProps").innerText = 0;
document.getElementById("statInvestors").innerText = stats.active_investors || 0;
document.getElementById("statCheques").innerText = stats.active_cheques || 0;

// TABLE
const tbody = document.getElementById("investorsBody");
tbody.innerHTML = "";

investors.forEach(inv => {

  tbody.innerHTML += `
    <tr>
      <td>${inv.id}</td>
      <td><strong>${inv.full_name}</strong></td>
      <td>${inv.email}</td>
      <td>${inv.phone || '-'}</td>
      <td>${inv.cnic || '-'}</td>
      <td>${inv.city || '-'}</td>
      <td>${inv.created_at}</td>
      <td>
        <span class="badge badge-gold">${inv.status}</span>
      </td>
      <td>
        <button class="action-btn"
          onclick="viewInvestor({
            id:'${inv.id}',
            name:'${inv.full_name}',
            email:'${inv.email}',
            phone:'${inv.phone || '-'}',
            cnic:'${inv.cnic || '-'}',
            city:'${inv.city || '-'}',
            reg:'${inv.created_at}',
            status:'${inv.status}',
            investments:'0',
            totalInvested:'—'
          })">
          <i class="fas fa-eye" style="color:var(--gold)"></i>
        </button>
      </td>
    </tr>
  `;
});

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div><div class="logo-text"><i class="fas fa-hexagon me-1" style="color:var(--gold);font-size:0.7em"></i>Hive<span>.</span></div></div>
    <span class="admin-chip">Admin</span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-title">Overview</div>
    <div class="nav-item active" id="nav-dashboard"><a onclick="activateNav('dashboard');closeSidebar()"><i class="fas fa-th-large"></i>Dashboard</a></div>
    <div class="nav-section-title">Management</div>
    <div class="nav-item" id="nav-properties"><a onclick="activateNav('properties');showTab('properties');closeSidebar()"><i class="fas fa-building"></i>Properties</a></div>
    <div class="nav-item" id="nav-investors"><a onclick="activateNav('investors');showTab('investors');closeSidebar()"><i class="fas fa-users"></i>Investors <span class="nav-badge" id="pendingBadge">3</span></a></div>
    <div class="nav-item" id="nav-investments"><a onclick="activateNav('investments');showTab('investments');closeSidebar()"><i class="fas fa-hand-holding-dollar"></i>Investments</a></div>
    <div class="nav-item" id="nav-cheques"><a onclick="activateNav('cheques');showTab('cheques');closeSidebar()"><i class="fas fa-money-check"></i>Security Cheques</a></div>
    <div class="nav-section-title">Reports</div>
    <div class="nav-item" id="nav-profits"><a onclick="activateNav('profits');showTab('profits');closeSidebar()"><i class="fas fa-chart-bar"></i>Profit Sharing</a></div>
    <div class="nav-item" id="nav-reports"><a onclick="openFinancialReports();closeSidebar()"><i class="fas fa-file-chart-line"></i>Financial Reports</a></div>
    <div class="nav-item" id="nav-expenses"><a onclick="openExpenses();closeSidebar()"><i class="fas fa-calculator"></i>Expense Details</a></div>
    <div class="nav-section-title">System</div>
    <div class="nav-item" id="nav-notifications"><a onclick="openNotifications();closeSidebar()"><i class="fas fa-bell"></i>Notifications <span class="nav-badge nav-badge-gold" id="notifNavBadge">5</span></a></div>
    <div class="nav-item" id="nav-settings"><a onclick="openSettings();closeSidebar()"><i class="fas fa-cog"></i>Settings</a></div>
  </nav>
  <div class="sidebar-footer">
    <div class="admin-avatar">SA</div>
    <div style="flex:1">
      <div class="admin-name">Salman Admin</div>
      <span class="logout-link" onclick="confirmLogout()"><i class="fas fa-sign-out-alt me-1"></i>Sign Out</span>
    </div>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <div class="icon-btn" onclick="toggleSidebar()" style="display:none" id="hamburgerBtn"><i class="fas fa-bars" style="font-size:0.85rem"></i></div>
      <div class="topbar-left">
        <h1>Admin Control Panel</h1>
        <p>Hive Construction Ventures — Management Portal</p>
      </div>
    </div>
    <div class="topbar-right">
      <div class="icon-btn" onclick="openSearch()" title="Search"><i class="fas fa-search" style="font-size:0.8rem"></i></div>
      <div class="icon-btn" onclick="openNotifications()" title="Notifications"><i class="fas fa-bell" style="font-size:0.8rem"></i><span class="notif-badge" id="notifDot"></span></div>
      <button class="btn-sm-gold" onclick="openAddProperty()"><i class="fas fa-plus me-1"></i>Add Property</button>
    </div>
  </div>

  <div class="content">
    <!-- STAT CARDS -->
    <div class="stats-row">
      <div class="sc" onclick="showTab('properties');activateNav('properties')">
        <div class="sc-icon" style="background:rgba(201,168,76,0.1);color:var(--gold)"><i class="fas fa-building"></i></div>
        <div class="sc-label">Total Properties</div>
        <div class="sc-val" id="statProps">12</div>
        <div class="sc-sub" id="statPropsSub">8 active · 4 sold</div>
      </div>
      <div class="sc" onclick="showTab('investors');activateNav('investors')">
        <div class="sc-icon" style="background:rgba(52,152,219,0.1);color:var(--blue)"><i class="fas fa-users"></i></div>
        <div class="sc-label">Total Investors</div>
        <div class="sc-val" id="statInvestors">64</div>
        <div class="sc-sub sc-up" id="statPending">+3 pending</div>
      </div>
      <div class="sc" onclick="showTab('investments');activateNav('investments')">
        <div class="sc-icon" style="background:rgba(46,204,113,0.1);color:var(--green)"><i class="fas fa-wallet"></i></div>
        <div class="sc-label">Total Invested</div>
        <div class="sc-val">₨82M</div>
        <div class="sc-sub sc-up">↑ 18% vs last year</div>
      </div>
      <div class="sc" onclick="showTab('profits');activateNav('profits')">
        <div class="sc-icon" style="background:rgba(201,168,76,0.1);color:var(--gold)"><i class="fas fa-chart-line"></i></div>
        <div class="sc-label">Profit Distributed</div>
        <div class="sc-val">₨19M</div>
        <div class="sc-sub">75% to investors</div>
      </div>
      <div class="sc" onclick="showTab('cheques');activateNav('cheques')">
        <div class="sc-icon" style="background:rgba(231,76,60,0.1);color:var(--red)"><i class="fas fa-money-check-alt"></i></div>
        <div class="sc-label">Active Cheques</div>
        <div class="sc-val" id="statCheques">38</div>
        <div class="sc-sub">Security issued</div>
      </div>
    </div>

    <!-- TAB BAR -->
    <div class="tab-bar" id="mainTabs">
      <div class="tab-btn active" data-tab="investors" onclick="showTab('investors')">Investor Approvals</div>
      <div class="tab-btn" data-tab="properties" onclick="showTab('properties')">Properties</div>
      <div class="tab-btn" data-tab="investments" onclick="showTab('investments')">Investments</div>
      <div class="tab-btn" data-tab="cheques" onclick="showTab('cheques')">Cheques</div>
      <div class="tab-btn" data-tab="profits" onclick="showTab('profits')">Profit Sharing</div>
    </div>

    <!-- ===== INVESTORS TAB ===== -->
    <div id="tab-investors">
      <div class="card-box">
        <div class="card-box-header">
          <div class="card-box-title">Investor Accounts</div>
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <div class="search-wrap"><i class="fas fa-search"></i><input class="search-bar" id="investorSearch" placeholder="Search investor…" oninput="searchTable('investorSearch','investorsBody')"/></div>
            <select id="investorFilter" onchange="filterInvestors()" style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.12);color:var(--text-muted);padding:0.48rem 0.8rem;border-radius:4px;font-size:0.8rem;outline:none">
              <option value="">All Status</option><option value="pending">Pending</option><option value="approved">Approved</option><option value="rejected">Rejected</option>
            </select>
            <button class="btn-sm-gold" onclick="openAddInvestor()"><i class="fas fa-plus me-1"></i>Add Investor</button>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table class="ht">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>CNIC</th><th>City</th><th>Registered</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="investorsBody">
              <tr data-status="approved">
                <td style="color:var(--text-muted)">001</td>
                <td><strong>Ahmed Khan</strong></td>
                <td style="color:var(--text-muted)"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="36575e5b535276535b575f5a1855595b">[email&#160;protected]</a></td>
                <td>+92 300 1234567</td>
                <td style="color:var(--text-muted)">35202-XXXXXXX-1</td>
                <td>Lahore</td>
                <td style="color:var(--text-muted)">Dec 01, 2025</td>
                <td><span class="badge badge-green">Approved</span></td>
                <td>
                  <button class="action-btn" title="View Profile" onclick="viewInvestor({id:'001',name:'Ahmed Khan',email:'ahmed@email.com',phone:'+92 300 1234567',cnic:'35202-XXXXXXX-1',city:'Lahore',reg:'Dec 01, 2025',status:'approved',investments:'2',totalInvested:'₨ 3.2M'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Edit" onclick="editInvestor({id:'001',name:'Ahmed Khan',email:'ahmed@email.com',phone:'+92 300 1234567',cnic:'35202-XXXXXXX-1',city:'Lahore'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
              <tr data-status="pending">
                <td style="color:var(--text-muted)">002</td>
                <td><strong>Sara Malik</strong></td>
                <td style="color:var(--text-muted)"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="98ebf9eaf9d8fdf5f9f1f4b6fbf7f5">[email&#160;protected]</a></td>
                <td>+92 311 9876543</td>
                <td style="color:var(--text-muted)">42201-XXXXXXX-2</td>
                <td>Islamabad</td>
                <td style="color:var(--text-muted)">Dec 04, 2025</td>
                <td><span class="badge badge-gold">Pending</span></td>
                <td>
                  <button class="action-btn" title="View Profile" onclick="viewInvestor({id:'002',name:'Sara Malik',email:'sara@email.com',phone:'+92 311 9876543',cnic:'42201-XXXXXXX-2',city:'Islamabad',reg:'Dec 04, 2025',status:'pending',investments:'0',totalInvested:'—'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="btn-sm-gold" onclick="approveInvestorRow(this,'Sara Malik')">Approve</button>
                  <button class="btn-sm-red" onclick="rejectInvestorRow(this,'Sara Malik')">Reject</button>
                </td>
              </tr>
              <tr data-status="pending">
                <td style="color:var(--text-muted)">003</td>
                <td><strong>Bilal Raza</strong></td>
                <td style="color:var(--text-muted)"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="98faf1f4f9f4d8fdf5f9f1f4b6fbf7f5">[email&#160;protected]</a></td>
                <td>+92 333 5551234</td>
                <td style="color:var(--text-muted)">61101-XXXXXXX-3</td>
                <td>Karachi</td>
                <td style="color:var(--text-muted)">Dec 06, 2025</td>
                <td><span class="badge badge-gold">Pending</span></td>
                <td>
                  <button class="action-btn" title="View Profile" onclick="viewInvestor({id:'003',name:'Bilal Raza',email:'bilal@email.com',phone:'+92 333 5551234',cnic:'61101-XXXXXXX-3',city:'Karachi',reg:'Dec 06, 2025',status:'pending',investments:'0',totalInvested:'—'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="btn-sm-gold" onclick="approveInvestorRow(this,'Bilal Raza')">Approve</button>
                  <button class="btn-sm-red" onclick="rejectInvestorRow(this,'Bilal Raza')">Reject</button>
                </td>
              </tr>
              <tr data-status="approved">
                <td style="color:var(--text-muted)">004</td>
                <td><strong>Ayesha Qureshi</strong></td>
                <td style="color:var(--text-muted)"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="bddcc4d8ced5dcfdd8d0dcd4d193ded2d0">[email&#160;protected]</a></td>
                <td>+92 321 7778888</td>
                <td style="color:var(--text-muted)">35202-XXXXXXX-4</td>
                <td>Lahore</td>
                <td style="color:var(--text-muted)">Nov 22, 2025</td>
                <td><span class="badge badge-green">Approved</span></td>
                <td>
                  <button class="action-btn" title="View Profile" onclick="viewInvestor({id:'004',name:'Ayesha Qureshi',email:'ayesha@email.com',phone:'+92 321 7778888',cnic:'35202-XXXXXXX-4',city:'Lahore',reg:'Nov 22, 2025',status:'approved',investments:'1',totalInvested:'₨ 960K'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Edit" onclick="editInvestor({id:'004',name:'Ayesha Qureshi',email:'ayesha@email.com',phone:'+92 321 7778888',cnic:'35202-XXXXXXX-4',city:'Lahore'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ===== PROPERTIES TAB ===== -->
    <div id="tab-properties" style="display:none">
      <div class="card-box">
        <div class="card-box-header">
          <div class="card-box-title">Property Listings</div>
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <div class="search-wrap"><i class="fas fa-search"></i><input class="search-bar" id="propSearch" placeholder="Search property…" oninput="searchTable('propSearch','propertiesBody')"/></div>
            <button class="btn-sm-gold" onclick="openAddProperty()"><i class="fas fa-plus me-1"></i>Add Property</button>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table class="ht">
            <thead><tr><th>#</th><th>Property Name</th><th>Location</th><th>Total Cost</th><th>Funded</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="propertiesBody">
              <tr>
                <td style="color:var(--text-muted)">P001</td>
                <td><strong>Gulberg Heights — Unit 12</strong></td>
                <td style="color:var(--text-muted)">Gulberg III, Lahore</td>
                <td>₨ 1.85 Cr</td>
                <td>
                  <div style="font-size:0.75rem;color:var(--gold)">68% funded</div>
                  <div class="mini-progress"><div class="mini-bar" style="width:68%;background:var(--gold)"></div></div>
                </td>
                <td><span class="badge badge-gold">Open</span></td>
                <td>
                  <button class="action-btn" title="View" onclick="viewProperty({id:'P001',name:'Gulberg Heights — Unit 12',loc:'Gulberg III, Lahore',cost:'₨ 1.85 Cr',funded:'68%',investors:3,status:'Open',desc:'Under active construction. Structural work at 72%. Expected completion Q1 2025.'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Edit" onclick="editProperty({id:'P001',name:'Gulberg Heights — Unit 12',loc:'Gulberg III, Lahore',cost:'18500000',status:'Open'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                  <button class="action-btn" title="Delete" onclick="deleteConfirm('property','P001','Gulberg Heights — Unit 12',this)"><i class="fas fa-trash" style="color:var(--red)"></i></button>
                </td>
              </tr>
              <tr>
                <td style="color:var(--text-muted)">P002</td>
                <td><strong>Blue Area Residencia</strong></td>
                <td style="color:var(--text-muted)">Blue Area, Islamabad</td>
                <td>₨ 2.40 Cr</td>
                <td>
                  <div style="font-size:0.75rem;color:var(--green)">100% funded</div>
                  <div class="mini-progress"><div class="mini-bar" style="width:100%;background:var(--green)"></div></div>
                </td>
                <td><span class="badge badge-blue">Listed for Sale</span></td>
                <td>
                  <button class="action-btn" title="View" onclick="viewProperty({id:'P002',name:'Blue Area Residencia',loc:'Blue Area, Islamabad',cost:'₨ 2.40 Cr',funded:'100%',investors:4,status:'Listed for Sale',desc:'Property fully funded and listed. Active buyer negotiations underway.'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Edit" onclick="editProperty({id:'P002',name:'Blue Area Residencia',loc:'Blue Area, Islamabad',cost:'24000000',status:'Listed for Sale'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                  <button class="action-btn" title="Delete" onclick="deleteConfirm('property','P002','Blue Area Residencia',this)"><i class="fas fa-trash" style="color:var(--red)"></i></button>
                </td>
              </tr>
              <tr>
                <td style="color:var(--text-muted)">P003</td>
                <td><strong>DHA Phase 9 Villa</strong></td>
                <td style="color:var(--text-muted)">DHA Phase 9, Lahore</td>
                <td>₨ 3.20 Cr</td>
                <td>
                  <div style="font-size:0.75rem;color:var(--green)">Sold</div>
                  <div class="mini-progress"><div class="mini-bar" style="width:100%;background:var(--green)"></div></div>
                </td>
                <td><span class="badge badge-green">Sold</span></td>
                <td>
                  <button class="action-btn" title="View" onclick="viewProperty({id:'P003',name:'DHA Phase 9 Villa',loc:'DHA Phase 9, Lahore',cost:'₨ 3.20 Cr',funded:'100%',investors:2,status:'Sold',desc:'Property sold on Dec 01, 2025. Profit distributed to all investors.'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Documents" onclick="openDocuments()"><i class="fas fa-file-invoice" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ===== INVESTMENTS TAB ===== -->
    <div id="tab-investments" style="display:none">
      <div class="card-box">
        <div class="card-box-header">
          <div class="card-box-title">Investment Records</div>
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <div class="search-wrap"><i class="fas fa-search"></i><input class="search-bar" id="invSearch" placeholder="Search…" oninput="searchTable('invSearch','investmentsBody')"/></div>
            <button class="btn-sm-gold" onclick="openAddInvestment()"><i class="fas fa-plus me-1"></i>Add Investment</button>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table class="ht">
            <thead><tr><th>Inv. ID</th><th>Investor</th><th>Property</th><th>Amount</th><th>Share %</th><th>Date</th><th>Profit Est.</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="investmentsBody">
              <tr>
                <td style="color:var(--text-muted)">#INV-001</td>
                <td>Ahmed Khan</td>
                <td>Gulberg Heights</td>
                <td style="color:var(--gold);font-weight:600">₨ 1,800,000</td>
                <td>56%</td>
                <td style="color:var(--text-muted)">Nov 15, 2025</td>
                <td style="color:var(--green)">₨ 432,000</td>
                <td><span class="badge badge-gold">Active</span></td>
                <td>
                  <button class="action-btn" title="View" onclick="viewInvestment({id:'INV-001',investor:'Ahmed Khan',property:'Gulberg Heights',amount:'₨ 1,800,000',share:'56%',date:'Nov 15, 2025',profit:'₨ 432,000',method:'Bank Transfer',status:'Active'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Edit" onclick="editInvestment({id:'INV-001',investor:'Ahmed Khan',property:'Gulberg Heights',amount:'1800000',share:'56',status:'Active'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
              <tr>
                <td style="color:var(--text-muted)">#INV-002</td>
                <td>Ahmed Khan</td>
                <td>Blue Area Residencia</td>
                <td style="color:var(--gold);font-weight:600">₨ 1,400,000</td>
                <td>38%</td>
                <td style="color:var(--text-muted)">Oct 05, 2025</td>
                <td style="color:var(--green)">₨ 336,000</td>
                <td><span class="badge badge-blue">Pending Sale</span></td>
                <td>
                  <button class="action-btn" title="View" onclick="viewInvestment({id:'INV-002',investor:'Ahmed Khan',property:'Blue Area Residencia',amount:'₨ 1,400,000',share:'38%',date:'Oct 05, 2025',profit:'₨ 336,000',method:'Cheque',status:'Pending Sale'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Edit" onclick="editInvestment({id:'INV-002',investor:'Ahmed Khan',property:'Blue Area Residencia',amount:'1400000',share:'38',status:'Pending Sale'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
              <tr>
                <td style="color:var(--text-muted)">#INV-003</td>
                <td>Ayesha Qureshi</td>
                <td>DHA Phase 9 Villa</td>
                <td style="color:var(--text-muted);font-weight:600">₨ 960,000</td>
                <td>30%</td>
                <td style="color:var(--text-muted)">Aug 20, 2025</td>
                <td style="color:var(--green)">₨ 230,400</td>
                <td><span class="badge badge-green">Distributed</span></td>
                <td>
                  <button class="action-btn" title="View" onclick="viewInvestment({id:'INV-003',investor:'Ayesha Qureshi',property:'DHA Phase 9 Villa',amount:'₨ 960,000',share:'30%',date:'Aug 20, 2025',profit:'₨ 230,400',method:'Bank Transfer',status:'Distributed'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
                  <button class="action-btn" title="Receipt" onclick="showToast('Receipt','Receipt for INV-003 is ready.')"><i class="fas fa-file-invoice" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ===== CHEQUES TAB ===== -->
    <div id="tab-cheques" style="display:none">
      <div class="card-box">
        <div class="card-box-header">
          <div class="card-box-title">Security Cheques</div>
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <div class="search-wrap"><i class="fas fa-search"></i><input class="search-bar" id="chequeSearch" placeholder="Search cheque…" oninput="searchTable('chequeSearch','chequesBody')"/></div>
            <button class="btn-sm-gold" onclick="openIssueCheque()"><i class="fas fa-plus me-1"></i>Issue Cheque</button>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table class="ht">
            <thead><tr><th>Cheque #</th><th>Investor</th><th>Property</th><th>Amount</th><th>Issued</th><th>Valid Until</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="chequesBody">
              <tr>
                <td style="color:var(--gold)">#CHQ-001</td>
                <td>Ahmed Khan</td>
                <td>Gulberg Heights</td>
                <td style="font-weight:600">₨ 1,800,000</td>
                <td style="color:var(--text-muted)">Nov 15, 2025</td>
                <td style="color:var(--text-muted)">Nov 15, 2026</td>
                <td><span class="badge badge-green">Active</span></td>
                <td>
                  <button class="btn-sm-outline" onclick="viewCheque({id:'CHQ-001',investor:'Ahmed Khan',property:'Gulberg Heights',amount:'₨ 1,800,000',bank:'Bank Alfalah',issued:'Nov 15, 2025',valid:'Nov 15, 2026',status:'Active'})">View</button>
                  <button class="action-btn" title="Edit" onclick="editCheque({id:'CHQ-001',investor:'Ahmed Khan',property:'Gulberg Heights',amount:'1800000',valid:'2026-11-15'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
              <tr>
                <td style="color:var(--gold)">#CHQ-002</td>
                <td>Ahmed Khan</td>
                <td>Blue Area Residencia</td>
                <td style="font-weight:600">₨ 1,400,000</td>
                <td style="color:var(--text-muted)">Oct 05, 2025</td>
                <td style="color:var(--text-muted)">Oct 05, 2026</td>
                <td><span class="badge badge-green">Active</span></td>
                <td>
                  <button class="btn-sm-outline" onclick="viewCheque({id:'CHQ-002',investor:'Ahmed Khan',property:'Blue Area Residencia',amount:'₨ 1,400,000',bank:'Meezan Bank',issued:'Oct 05, 2025',valid:'Oct 05, 2026',status:'Active'})">View</button>
                  <button class="action-btn" title="Edit" onclick="editCheque({id:'CHQ-002',investor:'Ahmed Khan',property:'Blue Area Residencia',amount:'1400000',valid:'2026-10-05'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
                </td>
              </tr>
              <tr>
                <td style="color:var(--gold)">#CHQ-003</td>
                <td>Ayesha Qureshi</td>
                <td>DHA Phase 9 Villa</td>
                <td style="font-weight:600">₨ 960,000</td>
                <td style="color:var(--text-muted)">Aug 20, 2025</td>
                <td style="color:var(--text-muted)">Aug 20, 2026</td>
                <td><span class="badge badge-gray">Redeemed</span></td>
                <td>
                  <button class="btn-sm-outline" onclick="viewCheque({id:'CHQ-003',investor:'Ayesha Qureshi',property:'DHA Phase 9 Villa',amount:'₨ 960,000',bank:'HBL',issued:'Aug 20, 2025',valid:'Aug 20, 2026',status:'Redeemed'})">View</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ===== PROFITS TAB ===== -->
    <div id="tab-profits" style="display:none">
      <div class="card-box">
        <div class="card-box-header"><div class="card-box-title">Profit Sharing Calculator & Distribution</div></div>
        <div style="padding:1.5rem">
          <div class="row g-4">
            <div class="col-md-5">
              <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1.5rem">
                <div style="font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--gold);margin-bottom:1rem;font-weight:600">Calculate Distribution</div>
                <div class="mb-3">
                  <label style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-muted);display:block;margin-bottom:0.4rem">Property</label>
                  <select id="calcPropSelect" style="width:100%;background:var(--dark-2);border:1px solid rgba(201,168,76,0.12);color:var(--text);padding:0.7rem 1rem;border-radius:4px;font-family:'DM Sans',sans-serif;outline:none" onchange="autofillCost()">
                    <option value="">Select property…</option>
                    <option value="18500000">Gulberg Heights — Unit 12</option>
                    <option value="24000000">Blue Area Residencia</option>
                    <option value="32000000">DHA Phase 9 Villa</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-muted);display:block;margin-bottom:0.4rem">Sale Price (₨)</label>
                  <input type="number" id="salePrice" style="width:100%;background:var(--dark-2);border:1px solid rgba(201,168,76,0.12);color:var(--text);padding:0.7rem 1rem;border-radius:4px;font-family:'DM Sans',sans-serif;outline:none" placeholder="e.g. 18500000" oninput="calcProfit()"/>
                </div>
                <div class="mb-3">
                  <label style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-muted);display:block;margin-bottom:0.4rem">Total Cost (₨)</label>
                  <input type="number" id="totalCost" style="width:100%;background:var(--dark-2);border:1px solid rgba(201,168,76,0.12);color:var(--text);padding:0.7rem 1rem;border-radius:4px;font-family:'DM Sans',sans-serif;outline:none" placeholder="e.g. 15000000" oninput="calcProfit()"/>
                </div>
                <button class="btn-primary" style="width:100%;margin-top:0.5rem" onclick="distributeProfit()"><i class="fas fa-paper-plane me-2"></i>Mark as Distributed</button>
              </div>
            </div>
            <div class="col-md-7">
              <div id="calcResult" style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1.5rem;min-height:200px;display:flex;align-items:center;justify-content:center">
                <div style="text-align:center;color:var(--text-muted);font-size:0.85rem"><i class="fas fa-calculator" style="font-size:2rem;opacity:0.3;display:block;margin-bottom:0.8rem"></i>Enter sale price and cost to calculate profit distribution</div>
              </div>
            </div>
          </div>

          <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid rgba(201,168,76,0.08)">
            <div style="font-family:'Playfair Display',serif;font-size:1rem;color:#FAFAF8;margin-bottom:1rem">Recent Distributions</div>
            <div style="overflow-x:auto">
              <table class="ht" id="distributionsTable">
                <thead><tr><th>Property</th><th>Sale Price</th><th>Net Profit</th><th>Investor Share (75%)</th><th>Hive Share (25%)</th><th>Date</th><th>Status</th></tr></thead>
                <tbody id="distributionsBody">
                  <tr>
                    <td>DHA Phase 9 Villa</td>
                    <td>₨ 3.84 Cr</td>
                    <td style="color:var(--green)">₨ 640,000</td>
                    <td style="color:var(--gold);font-weight:600">₨ 480,000</td>
                    <td>₨ 160,000</td>
                    <td style="color:var(--text-muted)">Dec 01, 2025</td>
                    <td><span class="badge badge-green">Distributed</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================ -->
<!-- ==================== ALL MODALS ============================ -->
<!-- ============================================================ -->

<!-- VIEW INVESTOR -->
<div class="hive-modal-backdrop" id="viewInvestorModal" onclick="bdClose(event,'viewInvestorModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Investor Profile</div><div class="hive-modal-close" onclick="closeModal('viewInvestorModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body" id="viewInvestorBody"></div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('viewInvestorModal')">Close</button></div>
  </div>
</div>

<!-- EDIT INVESTOR -->
<div class="hive-modal-backdrop" id="editInvestorModal" onclick="bdClose(event,'editInvestorModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title" id="editInvestorTitle">Edit Investor</div><div class="hive-modal-close" onclick="closeModal('editInvestorModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <input type="hidden" id="editInvId">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-input" id="editInvName" placeholder="Full name"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" id="editInvEmail" placeholder="Email"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Phone</label><input type="text" class="form-input" id="editInvPhone" placeholder="+92 3XX XXXXXXX"></div>
        <div class="form-group"><label class="form-label">City</label><input type="text" class="form-input" id="editInvCity" placeholder="City"></div>
      </div>
      <div class="form-group"><label class="form-label">CNIC</label><input type="text" class="form-input" id="editInvCnic" placeholder="XXXXX-XXXXXXX-X"></div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('editInvestorModal')">Cancel</button><button class="btn-primary" onclick="saveInvestor()"><i class="fas fa-save me-2"></i>Save Changes</button></div>
  </div>
</div>

<!-- ADD INVESTOR -->
<div class="hive-modal-backdrop" id="addInvestorModal" onclick="bdClose(event,'addInvestorModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Add New Investor</div><div class="hive-modal-close" onclick="closeModal('addInvestorModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-input" id="newInvName" placeholder="Full name"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" id="newInvEmail" placeholder="Email"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Phone</label><input type="text" class="form-input" id="newInvPhone" placeholder="+92 3XX XXXXXXX"></div>
        <div class="form-group"><label class="form-label">City</label><input type="text" class="form-input" id="newInvCity" placeholder="City"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">CNIC</label><input type="text" class="form-input" id="newInvCnic" placeholder="XXXXX-XXXXXXX-X"></div>
        <div class="form-group"><label class="form-label">Status</label><select class="form-select form-input" id="newInvStatus"><option value="pending">Pending</option><option value="approved">Approved</option></select></div>
      </div>
      <div id="addInvError" style="font-size:0.75rem;color:var(--red);display:none;margin-top:0.5rem"><i class="fas fa-exclamation-circle me-1"></i>Please fill all required fields.</div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('addInvestorModal')">Cancel</button><button class="btn-primary" onclick="saveNewInvestor()"><i class="fas fa-plus me-2"></i>Add Investor</button></div>
  </div>
</div>

<!-- VIEW PROPERTY -->
<div class="hive-modal-backdrop" id="viewPropertyModal" onclick="bdClose(event,'viewPropertyModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Property Details</div><div class="hive-modal-close" onclick="closeModal('viewPropertyModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body" id="viewPropertyBody"></div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('viewPropertyModal')">Close</button><button class="btn-primary" onclick="closeModal('viewPropertyModal')"><i class="fas fa-pen me-2"></i>Edit</button></div>
  </div>
</div>

<!-- EDIT PROPERTY -->
<div class="hive-modal-backdrop" id="editPropertyModal" onclick="bdClose(event,'editPropertyModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title" id="editPropTitle">Edit Property</div><div class="hive-modal-close" onclick="closeModal('editPropertyModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <input type="hidden" id="editPropId">
      <div class="form-group"><label class="form-label">Property Name</label><input type="text" class="form-input" id="editPropName" placeholder="Property name"></div>
      <div class="form-group"><label class="form-label">Location</label><input type="text" class="form-input" id="editPropLoc" placeholder="City, Area"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Total Cost (₨)</label><input type="number" class="form-input" id="editPropCost" placeholder="e.g. 18500000"></div>
        <div class="form-group"><label class="form-label">Status</label><select class="form-select form-input" id="editPropStatus"><option>Open</option><option>Listed for Sale</option><option>Under Construction</option><option>Sold</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Description</label><textarea class="form-textarea form-input" id="editPropDesc" placeholder="Property description…"></textarea></div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('editPropertyModal')">Cancel</button><button class="btn-primary" onclick="saveProperty()"><i class="fas fa-save me-2"></i>Save Changes</button></div>
  </div>
</div>

<!-- ADD PROPERTY -->
<div class="hive-modal-backdrop" id="addPropertyModal" onclick="bdClose(event,'addPropertyModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Add New Property</div><div class="hive-modal-close" onclick="closeModal('addPropertyModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <div class="form-group"><label class="form-label">Property Name</label><input type="text" class="form-input" id="newPropName" placeholder="e.g. Bahria Heights Block A"></div>
      <div class="form-group"><label class="form-label">Location</label><input type="text" class="form-input" id="newPropLoc" placeholder="City, Area"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Total Cost (₨)</label><input type="number" class="form-input" id="newPropCost" placeholder="e.g. 15000000"></div>
        <div class="form-group"><label class="form-label">Status</label><select class="form-select form-input" id="newPropStatus"><option>Open</option><option>Under Construction</option><option>Listed for Sale</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Description</label><textarea class="form-textarea form-input" id="newPropDesc" placeholder="Property description…"></textarea></div>
      <div id="addPropError" style="font-size:0.75rem;color:var(--red);display:none;margin-top:0.5rem"><i class="fas fa-exclamation-circle me-1"></i>Please fill all required fields.</div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('addPropertyModal')">Cancel</button><button class="btn-primary" onclick="saveNewProperty()"><i class="fas fa-plus me-2"></i>Add Property</button></div>
  </div>
</div>

<!-- VIEW INVESTMENT -->
<div class="hive-modal-backdrop" id="viewInvestmentModal" onclick="bdClose(event,'viewInvestmentModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Investment Record</div><div class="hive-modal-close" onclick="closeModal('viewInvestmentModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body" id="viewInvestmentBody"></div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('viewInvestmentModal')">Close</button><button class="btn-primary" onclick="showToast('Receipt','Generating receipt PDF...');closeModal('viewInvestmentModal')"><i class="fas fa-download me-2"></i>Download Receipt</button></div>
  </div>
</div>

<!-- EDIT INVESTMENT -->
<div class="hive-modal-backdrop" id="editInvestmentModal" onclick="bdClose(event,'editInvestmentModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title" id="editInvTitle">Edit Investment</div><div class="hive-modal-close" onclick="closeModal('editInvestmentModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <input type="hidden" id="editInvInvId">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Investor</label><input type="text" class="form-input" id="editInvInvestor" readonly style="opacity:0.7"></div>
        <div class="form-group"><label class="form-label">Property</label><input type="text" class="form-input" id="editInvProperty" readonly style="opacity:0.7"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Amount (₨)</label><input type="number" class="form-input" id="editInvAmount"></div>
        <div class="form-group"><label class="form-label">Share %</label><input type="number" class="form-input" id="editInvShare" step="0.1"></div>
      </div>
      <div class="form-group"><label class="form-label">Status</label><select class="form-select form-input" id="editInvStatus"><option>Active</option><option>Pending Sale</option><option>Distributed</option></select></div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('editInvestmentModal')">Cancel</button><button class="btn-primary" onclick="saveInvestment()"><i class="fas fa-save me-2"></i>Save Changes</button></div>
  </div>
</div>

<!-- ADD INVESTMENT -->
<div class="hive-modal-backdrop" id="addInvestmentModal" onclick="bdClose(event,'addInvestmentModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Add New Investment</div><div class="hive-modal-close" onclick="closeModal('addInvestmentModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Investor</label><select class="form-select form-input" id="newInvInvestor"><option value="">Select investor</option><option>Ahmed Khan</option><option>Ayesha Qureshi</option><option>Sara Malik</option><option>Bilal Raza</option></select></div>
        <div class="form-group"><label class="form-label">Property</label><select class="form-select form-input" id="newInvProperty"><option value="">Select property</option><option>Gulberg Heights</option><option>Blue Area Residencia</option><option>Bahria Enclave</option></select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Amount (₨)</label><input type="number" class="form-input" id="newInvAmount" placeholder="e.g. 500000" oninput="calcNewShare()"></div>
        <div class="form-group"><label class="form-label">Share % (auto)</label><input type="text" class="form-input" id="newInvShare" readonly placeholder="—" style="color:var(--gold)"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Investment Date</label><input type="date" class="form-input" id="newInvDate"></div>
        <div class="form-group"><label class="form-label">Payment Method</label><select class="form-select form-input" id="newInvMethod"><option value="">Select</option><option>Bank Transfer</option><option>Cheque</option><option>Cash</option><option>RAAST</option></select></div>
      </div>
      <div id="addInvInvError" style="font-size:0.75rem;color:var(--red);display:none;margin-top:0.4rem"><i class="fas fa-exclamation-circle me-1"></i>Please fill all required fields.</div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('addInvestmentModal')">Cancel</button><button class="btn-primary" onclick="saveNewInvestment()"><i class="fas fa-plus me-2"></i>Add Investment</button></div>
  </div>
</div>

<!-- VIEW CHEQUE -->
<div class="hive-modal-backdrop" id="viewChequeModal" onclick="bdClose(event,'viewChequeModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Security Cheque</div><div class="hive-modal-close" onclick="closeModal('viewChequeModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body" id="viewChequeBody"></div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('viewChequeModal')">Close</button><button class="btn-primary" onclick="showToast('Printed','Cheque details sent to printer.');closeModal('viewChequeModal')"><i class="fas fa-print me-2"></i>Print</button></div>
  </div>
</div>

<!-- EDIT CHEQUE -->
<div class="hive-modal-backdrop" id="editChequeModal" onclick="bdClose(event,'editChequeModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title" id="editChequeTitle">Edit Cheque</div><div class="hive-modal-close" onclick="closeModal('editChequeModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <input type="hidden" id="editChqId">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Investor</label><input type="text" class="form-input" id="editChqInvestor" readonly style="opacity:0.7"></div>
        <div class="form-group"><label class="form-label">Property</label><input type="text" class="form-input" id="editChqProperty" readonly style="opacity:0.7"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Amount (₨)</label><input type="number" class="form-input" id="editChqAmount"></div>
        <div class="form-group"><label class="form-label">Valid Until</label><input type="date" class="form-input" id="editChqValid"></div>
      </div>
      <div class="form-group"><label class="form-label">Bank Name</label><input type="text" class="form-input" id="editChqBank" placeholder="Bank name"></div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('editChequeModal')">Cancel</button><button class="btn-primary" onclick="saveCheque()"><i class="fas fa-save me-2"></i>Save Changes</button></div>
  </div>
</div>

<!-- ISSUE CHEQUE -->
<div class="hive-modal-backdrop" id="issueChequeModal" onclick="bdClose(event,'issueChequeModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Issue New Cheque</div><div class="hive-modal-close" onclick="closeModal('issueChequeModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Investor</label><select class="form-select form-input" id="newChqInvestor"><option value="">Select investor</option><option>Ahmed Khan</option><option>Ayesha Qureshi</option><option>Sara Malik</option><option>Bilal Raza</option></select></div>
        <div class="form-group"><label class="form-label">Property</label><select class="form-select form-input" id="newChqProperty"><option value="">Select property</option><option>Gulberg Heights</option><option>Blue Area Residencia</option></select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Amount (₨)</label><input type="number" class="form-input" id="newChqAmount" placeholder="e.g. 1000000"></div>
        <div class="form-group"><label class="form-label">Bank Name</label><input type="text" class="form-input" id="newChqBank" placeholder="e.g. Bank Alfalah"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Issue Date</label><input type="date" class="form-input" id="newChqIssued"></div>
        <div class="form-group"><label class="form-label">Valid Until</label><input type="date" class="form-input" id="newChqValid"></div>
      </div>
      <div id="addChqError" style="font-size:0.75rem;color:var(--red);display:none;margin-top:0.4rem"><i class="fas fa-exclamation-circle me-1"></i>Please fill all required fields.</div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('issueChequeModal')">Cancel</button><button class="btn-primary" onclick="saveNewCheque()"><i class="fas fa-plus me-2"></i>Issue Cheque</button></div>
  </div>
</div>

<!-- DELETE CONFIRM -->
<div class="hive-modal-backdrop" id="deleteConfirmModal" onclick="bdClose(event,'deleteConfirmModal')">
  <div class="hive-modal narrow">
    <div class="hive-modal-header"><div class="hive-modal-title">Confirm Delete</div><div class="hive-modal-close" onclick="closeModal('deleteConfirmModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body" style="text-align:center;padding:2rem 1.7rem">
      <div class="danger-confirm-icon"><i class="fas fa-trash"></i></div>
      <div style="font-family:'Playfair Display',serif;font-size:1.05rem;color:#FAFAF8;margin-bottom:0.5rem" id="deleteConfirmTitle">Delete Item</div>
      <div style="font-size:0.83rem;color:var(--text-muted)" id="deleteConfirmMsg">Are you sure you want to delete this item?</div>
    </div>
    <div class="hive-modal-footer" style="justify-content:center;gap:1rem"><button class="btn-ghost" onclick="closeModal('deleteConfirmModal')">Cancel</button><button class="btn-danger" id="deleteConfirmBtn">Delete</button></div>
  </div>
</div>

<!-- NOTIFICATIONS PANEL -->
<div class="hive-modal-backdrop" id="notificationsModal" onclick="bdClose(event,'notificationsModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Notifications</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.15rem">Admin alerts & updates</div></div>
      <div class="hive-modal-close" onclick="closeModal('notificationsModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body" id="notifBody" style="padding:0.5rem"></div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="markAllAdminRead()"><i class="fas fa-check-double me-2"></i>Mark All Read</button><button class="btn-primary" onclick="closeModal('notificationsModal')">Done</button></div>
  </div>
</div>

<!-- SETTINGS MODAL -->
<style>
  /* ── PROPER TOGGLE SWITCH ── */
  .tog{display:inline-flex;align-items:center;cursor:pointer;user-select:none;gap:0}
  .tog input{display:none}
  .tog-track{
    width:46px;height:24px;border-radius:12px;
    background:var(--dark-4);border:1px solid rgba(255,255,255,0.08);
    position:relative;transition:background 0.25s,border-color 0.25s;
    flex-shrink:0;
  }
  .tog-track::after{
    content:'';position:absolute;top:3px;left:3px;
    width:16px;height:16px;border-radius:50%;
    background:#555;transition:transform 0.25s,background 0.25s;
  }
  .tog input:checked ~ .tog-track{
    background:rgba(201,168,76,0.18);border-color:var(--gold);
  }
  .tog input:checked ~ .tog-track::after{
    transform:translateX(22px);background:var(--gold);
  }
  .tog-label{flex:1}
  .tog-label-title{font-size:0.88rem;color:#FAFAF8;font-weight:500;margin-bottom:0.15rem}
  .tog-label-sub{font-size:0.74rem;color:var(--text-muted)}
  .settings-row2{
    display:flex;align-items:center;justify-content:space-between;
    gap:1rem;padding:0.9rem 0;
    border-bottom:1px solid rgba(201,168,76,0.06);
  }
  .settings-row2:last-of-type{border-bottom:none}
  .settings-section-title{
    font-size:0.68rem;text-transform:uppercase;letter-spacing:0.12em;
    color:var(--gold);font-weight:700;
    padding:0.9rem 0 0.4rem;
    border-top:1px solid rgba(201,168,76,0.07);
    margin-top:0.4rem;
  }
  .settings-section-title:first-child{border-top:none;padding-top:0}
</style>

<div class="hive-modal-backdrop" id="settingsModal" onclick="bdClose(event,'settingsModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div>
        <div class="hive-modal-title">Settings</div>
        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.15rem">Admin preferences & configuration</div>
      </div>
      <div class="hive-modal-close" onclick="closeModal('settingsModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">

      <!-- NOTIFICATIONS -->
      <div class="settings-section-title"><i class="fas fa-bell me-2" style="opacity:0.7"></i>Notifications</div>

      <div class="settings-row2">
        <div class="tog-label">
          <div class="tog-label-title">Email Alerts</div>
          <div class="tog-label-sub">Receive email on investor approval requests</div>
        </div>
        <label class="tog" onclick="toggleSetting(this,'email_alerts')">
          <input type="checkbox" id="tog_email" checked>
          <span class="tog-track"></span>
        </label>
      </div>

      <div class="settings-row2">
        <div class="tog-label">
          <div class="tog-label-title">SMS Notifications</div>
          <div class="tog-label-sub">SMS alerts on critical system events</div>
        </div>
        <label class="tog" onclick="toggleSetting(this,'sms_notif')">
          <input type="checkbox" id="tog_sms">
          <span class="tog-track"></span>
        </label>
      </div>

      <div class="settings-row2">
        <div class="tog-label">
          <div class="tog-label-title">Monthly Reports</div>
          <div class="tog-label-sub">Auto-generate financial reports on 1st of each month</div>
        </div>
        <label class="tog" onclick="toggleSetting(this,'monthly_reports')">
          <input type="checkbox" id="tog_reports" checked>
          <span class="tog-track"></span>
        </label>
      </div>

      <div class="settings-row2">
        <div class="tog-label">
          <div class="tog-label-title">New Investment Alerts</div>
          <div class="tog-label-sub">Notify when a new investment is submitted</div>
        </div>
        <label class="tog" onclick="toggleSetting(this,'inv_alerts')">
          <input type="checkbox" id="tog_inv" checked>
          <span class="tog-track"></span>
        </label>
      </div>

      <!-- SECURITY -->
      <div class="settings-section-title"><i class="fas fa-shield-halved me-2" style="opacity:0.7"></i>Security</div>

      <div class="settings-row2">
        <div class="tog-label">
          <div class="tog-label-title">Two-Factor Authentication</div>
          <div class="tog-label-sub">Require 2FA for every admin login</div>
        </div>
        <label class="tog" onclick="toggleSetting(this,'2fa')">
          <input type="checkbox" id="tog_2fa" checked>
          <span class="tog-track"></span>
        </label>
      </div>

      <div class="settings-row2">
        <div class="tog-label">
          <div class="tog-label-title">Login Alerts</div>
          <div class="tog-label-sub">Notify on new device / IP login</div>
        </div>
        <label class="tog" onclick="toggleSetting(this,'login_alerts')">
          <input type="checkbox" id="tog_login" checked>
          <span class="tog-track"></span>
        </label>
      </div>

      <div class="settings-row2">
        <div class="tog-label">
          <div class="tog-label-title">Auto-Lock Session</div>
          <div class="tog-label-sub">Lock admin panel after 30 min of inactivity</div>
        </div>
        <label class="tog" onclick="toggleSetting(this,'auto_lock')">
          <input type="checkbox" id="tog_lock">
          <span class="tog-track"></span>
        </label>
      </div>

      <!-- ADMIN PROFILE -->
      <div class="settings-section-title"><i class="fas fa-user-shield me-2" style="opacity:0.7"></i>Admin Profile</div>

      <div class="form-row" style="margin-bottom:0.8rem">
        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Admin Name</label>
          <input type="text" class="form-input" id="settingsAdminName" value="Salman Admin">
        </div>
        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Email</label>
          <input type="email" class="form-input" id="settingsAdminEmail" value="admin@hivepk.com">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">New Password <span style="color:var(--text-muted);font-size:0.68rem;text-transform:none;letter-spacing:0">(leave blank to keep current)</span></label>
        <input type="password" class="form-input" id="settingsAdminPass" placeholder="••••••••">
      </div>

      <!-- STATUS BAR -->
      <div id="settingsStatusBar" style="display:none;margin-top:0.5rem;padding:0.7rem 1rem;background:rgba(46,204,113,0.07);border:1px solid rgba(46,204,113,0.2);border-radius:4px;font-size:0.8rem;color:var(--green);display:none">
        <i class="fas fa-check-circle me-2"></i><span id="settingsStatusMsg"></span>
      </div>

    </div>
    <div class="hive-modal-footer">
      <button class="btn-ghost" onclick="closeModal('settingsModal')">Cancel</button>
      <button class="btn-primary" onclick="saveSettings()"><i class="fas fa-save me-2"></i>Save Changes</button>
    </div>
  </div>
</div>

<!-- FINANCIAL REPORTS MODAL -->
<div class="hive-modal-backdrop" id="financialReportsModal" onclick="bdClose(event,'financialReportsModal')">
  <div class="hive-modal wide">
    <div class="hive-modal-header"><div class="hive-modal-title">Financial Reports</div><div class="hive-modal-close" onclick="closeModal('financialReportsModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem">
        <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;text-align:center"><div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.4rem">Total Revenue</div><div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--green)">₨ 101M</div></div>
        <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;text-align:center"><div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.4rem">Total Costs</div><div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--red)">₨ 82M</div></div>
        <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;text-align:center"><div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.4rem">Hive Net Profit</div><div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--gold)">₨ 4.75M</div></div>
      </div>
      <table class="ht"><thead><tr><th>Quarter</th><th>Revenue</th><th>Costs</th><th>Gross Profit</th><th>Hive Share (25%)</th><th>Investor Share (75%)</th></tr></thead><tbody>
        <tr><td>Q4 2025</td><td style="color:var(--green)">₨ 38.4M</td><td style="color:var(--red)">₨ 32M</td><td>₨ 6.4M</td><td style="color:var(--gold)">₨ 1.6M</td><td>₨ 4.8M</td></tr>
        <tr><td>Q3 2025</td><td style="color:var(--green)">₨ 27M</td><td style="color:var(--red)">₨ 22M</td><td>₨ 5M</td><td style="color:var(--gold)">₨ 1.25M</td><td>₨ 3.75M</td></tr>
        <tr><td>Q2 2025</td><td style="color:var(--green)">₨ 21M</td><td style="color:var(--red)">₨ 17M</td><td>₨ 4M</td><td style="color:var(--gold)">₨ 1M</td><td>₨ 3M</td></tr>
      </tbody></table>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('financialReportsModal')">Close</button><button class="btn-primary" onclick="showToast('Exporting','Preparing financial report PDF...');closeModal('financialReportsModal')"><i class="fas fa-download me-2"></i>Export PDF</button></div>
  </div>
</div>

<!-- EXPENSES MODAL -->
<div class="hive-modal-backdrop" id="expensesModal" onclick="bdClose(event,'expensesModal')">
  <div class="hive-modal wide">
    <div class="hive-modal-header"><div class="hive-modal-title">Expense Details</div><div class="hive-modal-close" onclick="closeModal('expensesModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <div class="d-flex justify-content-between mb-3 align-items-center"><span style="font-size:0.82rem;color:var(--text-muted)">All property expenses</span><button class="btn-sm-gold" onclick="showToast('Added','New expense entry created.')"><i class="fas fa-plus me-1"></i>Add Expense</button></div>
      <table class="ht"><thead><tr><th>Date</th><th>Property</th><th>Category</th><th>Amount</th><th>Description</th><th>Action</th></tr></thead><tbody>
        <tr><td style="color:var(--text-muted)">Dec 01, 2025</td><td>Gulberg Heights</td><td><span class="badge badge-blue">Construction</span></td><td style="color:var(--red)">₨ 420,000</td><td>Steel & cement — 3rd floor</td><td><button class="action-btn" onclick="showToast('Deleted','Expense entry removed.')"><i class="fas fa-trash" style="color:var(--red)"></i></button></td></tr>
        <tr><td style="color:var(--text-muted)">Nov 28, 2025</td><td>Blue Area Residencia</td><td><span class="badge badge-gold">Renovation</span></td><td style="color:var(--red)">₨ 185,000</td><td>Interior finishing & painting</td><td><button class="action-btn" onclick="showToast('Deleted','Expense entry removed.')"><i class="fas fa-trash" style="color:var(--red)"></i></button></td></tr>
        <tr><td style="color:var(--text-muted)">Nov 20, 2025</td><td>Gulberg Heights</td><td><span class="badge badge-gray">Legal</span></td><td style="color:var(--red)">₨ 55,000</td><td>NOC & legal documentation fees</td><td><button class="action-btn" onclick="showToast('Deleted','Expense entry removed.')"><i class="fas fa-trash" style="color:var(--red)"></i></button></td></tr>
      </tbody></table>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('expensesModal')">Close</button><button class="btn-primary" onclick="showToast('Exporting','Expense report PDF ready...');closeModal('expensesModal')"><i class="fas fa-download me-2"></i>Export</button></div>
  </div>
</div>

<!-- DOCUMENTS MODAL -->
<div class="hive-modal-backdrop" id="documentsModal" onclick="bdClose(event,'documentsModal')">
  <div class="hive-modal">
    <div class="hive-modal-header"><div class="hive-modal-title">Property Documents</div><div class="hive-modal-close" onclick="closeModal('documentsModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body">
      <div id="docList">
        <div style="display:flex;align-items:center;gap:0.9rem;padding:0.9rem 1rem;background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;margin-bottom:0.6rem;cursor:pointer;transition:all 0.2s" onclick="showToast('Downloading','Sale_Agreement_DHA_P9.pdf')"><div style="width:34px;height:34px;border-radius:4px;background:rgba(231,76,60,0.1);color:var(--red);display:flex;align-items:center;justify-content:center"><i class="fas fa-file-pdf"></i></div><div style="flex:1"><div style="font-size:0.86rem;font-weight:600;color:#FAFAF8">Sale Agreement — DHA Phase 9</div><div style="font-size:0.72rem;color:var(--text-muted)">PDF · 1.4 MB · Dec 01, 2025</div></div><i class="fas fa-download" style="color:var(--gold)"></i></div>
        <div style="display:flex;align-items:center;gap:0.9rem;padding:0.9rem 1rem;background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;margin-bottom:0.6rem;cursor:pointer;transition:all 0.2s" onclick="showToast('Downloading','Profit_Receipt_DHA_P9.pdf')"><div style="width:34px;height:34px;border-radius:4px;background:rgba(231,76,60,0.1);color:var(--red);display:flex;align-items:center;justify-content:center"><i class="fas fa-file-pdf"></i></div><div style="flex:1"><div style="font-size:0.86rem;font-weight:600;color:#FAFAF8">Profit Distribution Receipt</div><div style="font-size:0.72rem;color:var(--text-muted)">PDF · 0.3 MB · Dec 01, 2025</div></div><i class="fas fa-download" style="color:var(--gold)"></i></div>
        <div style="display:flex;align-items:center;gap:0.9rem;padding:0.9rem 1rem;background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;cursor:pointer;transition:all 0.2s" onclick="showToast('Downloading','Property_Valuation_DHA.pdf')"><div style="width:34px;height:34px;border-radius:4px;background:rgba(231,76,60,0.1);color:var(--red);display:flex;align-items:center;justify-content:center"><i class="fas fa-file-pdf"></i></div><div style="flex:1"><div style="font-size:0.86rem;font-weight:600;color:#FAFAF8">Property Valuation Report</div><div style="font-size:0.72rem;color:var(--text-muted)">PDF · 2.1 MB · Nov 20, 2025</div></div><i class="fas fa-download" style="color:var(--gold)"></i></div>
      </div>
    </div>
    <div class="hive-modal-footer"><button class="btn-ghost" onclick="closeModal('documentsModal')">Close</button><button class="btn-primary" onclick="showToast('Downloading All','Preparing ZIP archive...');closeModal('documentsModal')"><i class="fas fa-download me-2"></i>Download All</button></div>
  </div>
</div>

<!-- LOGOUT CONFIRM -->
<div class="hive-modal-backdrop" id="logoutModal" onclick="bdClose(event,'logoutModal')">
  <div class="hive-modal narrow">
    <div class="hive-modal-header"><div class="hive-modal-title">Sign Out</div><div class="hive-modal-close" onclick="closeModal('logoutModal')"><i class="fas fa-times"></i></div></div>
    <div class="hive-modal-body" style="text-align:center;padding:2rem">
      <div class="danger-confirm-icon"><i class="fas fa-sign-out-alt"></i></div>
      <div style="font-family:'Playfair Display',serif;font-size:1.05rem;color:#FAFAF8;margin-bottom:0.5rem">Sign out?</div>
      <div style="font-size:0.83rem;color:var(--text-muted)">You'll be signed out of the admin portal.</div>
    </div>
    <div class="hive-modal-footer" style="justify-content:center;gap:1rem"><button class="btn-ghost" onclick="closeModal('logoutModal')">Cancel</button><button class="btn-danger" onclick="showToast('Signed Out','You have been signed out.','red');closeModal('logoutModal')"><i class="fas fa-sign-out-alt me-2"></i>Sign Out</button></div>
  </div>
</div>

<!-- GLOBAL SEARCH MODAL -->
<style>
  .search-result-item{
    display:flex;align-items:center;gap:0.85rem;
    padding:0.75rem 0.9rem;border-radius:5px;cursor:pointer;
    border:1px solid transparent;
    transition:background 0.15s,border-color 0.15s;
    margin-bottom:0.35rem;
  }
  .search-result-item:hover{
    background:rgba(201,168,76,0.06);
    border-color:rgba(201,168,76,0.15);
  }
  .search-result-item:last-child{margin-bottom:0}
  .sri-badge{
    font-size:0.6rem;font-weight:700;padding:0.18rem 0.55rem;
    border-radius:2px;text-transform:uppercase;letter-spacing:0.07em;
    flex-shrink:0;width:70px;text-align:center;
  }
  .sri-badge.investor{background:rgba(52,152,219,0.15);color:var(--blue)}
  .sri-badge.property{background:rgba(201,168,76,0.12);color:var(--gold)}
  .sri-badge.investment{background:rgba(46,204,113,0.12);color:var(--green)}
  .sri-badge.cheque{background:rgba(231,76,60,0.1);color:var(--red)}
  .sri-name{font-size:0.86rem;color:#FAFAF8;font-weight:600;margin-bottom:0.1rem}
  .sri-detail{font-size:0.72rem;color:var(--text-muted)}
  .sri-arrow{margin-left:auto;color:var(--text-muted);font-size:0.75rem;opacity:0;transition:opacity 0.15s}
  .search-result-item:hover .sri-arrow{opacity:1;color:var(--gold)}
  .search-kbd{
    display:inline-block;background:var(--dark-3);border:1px solid rgba(201,168,76,0.12);
    border-radius:3px;padding:0.1rem 0.4rem;font-size:0.68rem;color:var(--text-muted);
    font-family:monospace;
  }
</style>

<div class="hive-modal-backdrop" id="searchModal" onclick="bdClose(event,'searchModal')">
  <div class="hive-modal" style="max-width:540px">
    <div class="hive-modal-header" style="padding-bottom:0.9rem">
      <div>
        <div class="hive-modal-title">Quick Search</div>
        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.15rem">Investors · Properties · Investments · Cheques</div>
      </div>
      <div class="hive-modal-close" onclick="closeModal('searchModal')"><i class="fas fa-times"></i></div>
    </div>
    <div style="padding:0.8rem 1.4rem;border-bottom:1px solid rgba(201,168,76,0.07)">
      <div class="search-wrap">
        <i class="fas fa-search" style="color:var(--gold)"></i>
        <input class="search-bar" id="globalSearch" style="width:100%;font-size:0.95rem;padding:0.65rem 1rem 0.65rem 2.4rem;background:var(--dark-3)"
          placeholder="Type to search…" oninput="globalSearchFn()" autocomplete="off">
      </div>
    </div>
    <div class="hive-modal-body" style="padding:0.8rem 1rem;max-height:400px;overflow-y:auto">
      <!-- Quick access chips -->
      <div id="searchQuickAccess">
        <div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.6rem;font-weight:600;padding:0 0.1rem">Quick Access</div>
        <div style="display:flex;flex-wrap:wrap;gap:0.4rem">
          <span onclick="gotoTab('investors')" style="font-size:0.76rem;padding:0.3rem 0.8rem;background:rgba(52,152,219,0.1);color:var(--blue);border-radius:3px;cursor:pointer;border:1px solid rgba(52,152,219,0.15);transition:all 0.2s" onmouseover="this.style.background='rgba(52,152,219,0.2)'" onmouseout="this.style.background='rgba(52,152,219,0.1)'"><i class="fas fa-users me-1"></i>Investors</span>
          <span onclick="gotoTab('properties')" style="font-size:0.76rem;padding:0.3rem 0.8rem;background:rgba(201,168,76,0.1);color:var(--gold);border-radius:3px;cursor:pointer;border:1px solid rgba(201,168,76,0.15);transition:all 0.2s" onmouseover="this.style.background='rgba(201,168,76,0.2)'" onmouseout="this.style.background='rgba(201,168,76,0.1)'"><i class="fas fa-building me-1"></i>Properties</span>
          <span onclick="gotoTab('investments')" style="font-size:0.76rem;padding:0.3rem 0.8rem;background:rgba(46,204,113,0.1);color:var(--green);border-radius:3px;cursor:pointer;border:1px solid rgba(46,204,113,0.15);transition:all 0.2s" onmouseover="this.style.background='rgba(46,204,113,0.2)'" onmouseout="this.style.background='rgba(46,204,113,0.1)'"><i class="fas fa-hand-holding-dollar me-1"></i>Investments</span>
          <span onclick="gotoTab('cheques')" style="font-size:0.76rem;padding:0.3rem 0.8rem;background:rgba(231,76,60,0.08);color:var(--red);border-radius:3px;cursor:pointer;border:1px solid rgba(231,76,60,0.15);transition:all 0.2s" onmouseover="this.style.background='rgba(231,76,60,0.15)'" onmouseout="this.style.background='rgba(231,76,60,0.08)'"><i class="fas fa-money-check me-1"></i>Cheques</span>
          <span onclick="gotoTab('profits')" style="font-size:0.76rem;padding:0.3rem 0.8rem;background:rgba(201,168,76,0.08);color:var(--text-muted);border-radius:3px;cursor:pointer;border:1px solid rgba(201,168,76,0.1);transition:all 0.2s" onmouseover="this.style.background='rgba(201,168,76,0.12)'" onmouseout="this.style.background='rgba(201,168,76,0.08)'"><i class="fas fa-chart-bar me-1"></i>Profits</span>
        </div>
      </div>
      <div id="searchResults" style="display:none"></div>
    </div>
    <div style="padding:0.6rem 1.4rem;border-top:1px solid rgba(201,168,76,0.06);display:flex;align-items:center;gap:0.5rem">
      <span style="font-size:0.7rem;color:var(--text-muted)"><span class="search-kbd">Enter</span> to open &nbsp;<span class="search-kbd">Esc</span> to close</span>
      <span id="searchCount" style="margin-left:auto;font-size:0.72rem;color:var(--text-muted)"></span>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="hive-toast" id="hiveToast">
  <div class="toast-icon"><i class="fas fa-check-circle" id="toastIcon"></i></div>
  <div class="toast-text"><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>

<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ======= MODAL HELPERS =======
function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden'}
function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow=''}
function bdClose(e,id){if(e.target===document.getElementById(id))closeModal(id)}

// ======= TOAST =======
function showToast(title,msg,type=''){
  document.getElementById('toastTitle').textContent=title;
  document.getElementById('toastMsg').textContent=msg||'';
  const t=document.getElementById('hiveToast');
  t.className='hive-toast'+(type==='red'?' toast-red':'');
  document.getElementById('toastIcon').className='fas fa-'+(type==='red'?'exclamation-circle':'check-circle');
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),4000);
}

// ======= SIDEBAR =======
function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('show');
}
function activateNav(name){
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  const el=document.getElementById('nav-'+name);
  if(el) el.classList.add('active');
}

// ======= TABS =======
function showTab(name){
  ['investors','properties','investments','cheques','profits'].forEach(t=>{
    document.getElementById('tab-'+t).style.display=t===name?'block':'none';
  });
  document.querySelectorAll('.tab-btn').forEach(b=>{
    b.classList.toggle('active',b.dataset.tab===name);
  });
  activateNav(name);
}

// ======= SEARCH TABLE (live filter) =======
function searchTable(inputId,tbodyId){
  const q=document.getElementById(inputId).value.toLowerCase();
  document.querySelectorAll('#'+tbodyId+' tr').forEach(tr=>{
    tr.style.display=tr.innerText.toLowerCase().includes(q)?'':'none';
  });
}

// ======= INVESTOR FUNCTIONS =======
let pendingCount=3;
function updatePendingBadge(){
  document.getElementById('pendingBadge').textContent=pendingCount;
  document.getElementById('statPending').textContent='+'+pendingCount+' pending';
}

function viewInvestor(d){
  document.getElementById('viewInvestorBody').innerHTML=`
    <div class="detail-hero">
      <div style="display:flex;align-items:center;gap:1rem;margin-bottom:0.5rem">
        <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--dark);flex-shrink:0">${d.name.split(' ').map(n=>n[0]).join('')}</div>
        <div><div class="detail-hero-name">${d.name}</div><div style="font-size:0.8rem;color:var(--text-muted)">Investor #${d.id}</div></div>
        <span class="badge ${d.status==='approved'?'badge-green':'badge-gold'}" style="margin-left:auto">${d.status==='approved'?'Approved':'Pending'}</span>
      </div>
    </div>
    <div class="detail-grid">
      <div class="detail-item"><div class="detail-label">Email</div><div class="detail-val" style="color:var(--blue)">${d.email}</div></div>
      <div class="detail-item"><div class="detail-label">Phone</div><div class="detail-val">${d.phone}</div></div>
      <div class="detail-item"><div class="detail-label">City</div><div class="detail-val">${d.city}</div></div>
      <div class="detail-item"><div class="detail-label">Registered</div><div class="detail-val">${d.reg}</div></div>
      <div class="detail-item"><div class="detail-label">CNIC</div><div class="detail-val">${d.cnic}</div></div>
      <div class="detail-item"><div class="detail-label">Total Invested</div><div class="detail-val" style="color:var(--gold)">${d.totalInvested}</div></div>
      <div class="detail-item"><div class="detail-label">Active Investments</div><div class="detail-val">${d.investments}</div></div>
    </div>
  `;
  openModal('viewInvestorModal');
}

function editInvestor(d){
  document.getElementById('editInvestorTitle').textContent='Edit Investor #'+d.id;
  document.getElementById('editInvId').value=d.id;
  document.getElementById('editInvName').value=d.name;
  document.getElementById('editInvEmail').value=d.email;
  document.getElementById('editInvPhone').value=d.phone;
  document.getElementById('editInvCnic').value=d.cnic;
  document.getElementById('editInvCity').value=d.city;
  openModal('editInvestorModal');
}

function saveInvestor(){
  const name=document.getElementById('editInvName').value.trim();
  if(!name){showToast('Error','Name cannot be empty.','red');return;}
  showToast('Saved','Investor details updated successfully.');
  closeModal('editInvestorModal');
}

function openAddInvestor(){ openModal('addInvestorModal'); }

function saveNewInvestor(){
  const name=document.getElementById('newInvName').value.trim();
  const email=document.getElementById('newInvEmail').value.trim();
  if(!name||!email){document.getElementById('addInvError').style.display='';return;}
  document.getElementById('addInvError').style.display='none';
  const tbody=document.getElementById('investorsBody');
  const rows=tbody.querySelectorAll('tr').length+1;
  const id=String(rows).padStart(3,'0');
  const status=document.getElementById('newInvStatus').value;
  const tr=document.createElement('tr');
  tr.dataset.status=status;
  tr.className='row-new';
  tr.innerHTML=`
    <td style="color:var(--text-muted)">${id}</td>
    <td><strong>${name}</strong></td>
    <td style="color:var(--text-muted)">${email}</td>
    <td>${document.getElementById('newInvPhone').value||'—'}</td>
    <td style="color:var(--text-muted)">${document.getElementById('newInvCnic').value||'—'}</td>
    <td>${document.getElementById('newInvCity').value||'—'}</td>
    <td style="color:var(--text-muted)">${new Date().toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'})}</td>
    <td><span class="badge ${status==='approved'?'badge-green':'badge-gold'}">${status==='approved'?'Approved':'Pending'}</span></td>
    <td>
      <button class="action-btn" onclick="viewInvestor({id:'${id}',name:'${name}',email:'${email}',phone:'${document.getElementById('newInvPhone').value||'—'}',cnic:'—',city:'${document.getElementById('newInvCity').value||'—'}',reg:'Today',status:'${status}',investments:'0',totalInvested:'—'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
      ${status==='pending'?`<button class="btn-sm-gold" onclick="approveInvestorRow(this,'${name}')">Approve</button> <button class="btn-sm-red" onclick="rejectInvestorRow(this,'${name}')">Reject</button>`:'<button class="action-btn" onclick=""><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>'}
    </td>`;
  tbody.insertBefore(tr,tbody.firstChild);
  if(status==='pending'){pendingCount++;updatePendingBadge();}
  closeModal('addInvestorModal');
  showToast('Investor Added',name+' has been registered.');
  ['newInvName','newInvEmail','newInvPhone','newInvCity','newInvCnic'].forEach(id=>document.getElementById(id).value='');
}

function approveInvestorRow(btn,name){
  const tr=btn.closest('tr');
  const statusTd=tr.querySelector('td:nth-child(8)');
  statusTd.innerHTML='<span class="badge badge-green"><i class="fas fa-check" style="font-size:0.5rem"></i>Approved</span>';
  const actionTd=btn.closest('td');
  actionTd.innerHTML=`<button class="action-btn"><i class="fas fa-eye" style="color:var(--gold)"></i></button><button class="action-btn"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>`;
  tr.dataset.status='approved';
  if(pendingCount>0){pendingCount--;updatePendingBadge();}
  showToast('Approved',name+' has been approved as an investor.');
}

function rejectInvestorRow(btn,name){
  const tr=btn.closest('tr');
  const statusTd=tr.querySelector('td:nth-child(8)');
  statusTd.innerHTML='<span class="badge badge-red">Rejected</span>';
  btn.closest('td').innerHTML='<span style="font-size:0.75rem;color:var(--text-muted)">Rejected</span>';
  tr.dataset.status='rejected';
  if(pendingCount>0){pendingCount--;updatePendingBadge();}
  showToast('Rejected',name+'\'s application has been rejected.','red');
}

function filterInvestors(){
  const filter=document.getElementById('investorFilter').value.toLowerCase();
  document.querySelectorAll('#investorsBody tr').forEach(tr=>{
    tr.style.display=!filter||tr.dataset.status===filter?'':'none';
  });
}

// ======= PROPERTY FUNCTIONS =======
let propCount=3;
function viewProperty(d){
  document.getElementById('viewPropertyBody').innerHTML=`
    <div class="detail-hero">
      <div class="detail-hero-name">${d.name}</div>
      <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.5rem"><i class="fas fa-location-dot" style="color:var(--gold);margin-right:0.3rem"></i>${d.loc}</div>
      <span class="badge ${d.status==='Sold'?'badge-green':d.status==='Listed for Sale'?'badge-blue':'badge-gold'}">${d.status}</span>
    </div>
    <div class="detail-grid">
      <div class="detail-item"><div class="detail-label">Property ID</div><div class="detail-val">${d.id}</div></div>
      <div class="detail-item"><div class="detail-label">Total Cost</div><div class="detail-val" style="color:var(--gold)">${d.cost}</div></div>
      <div class="detail-item"><div class="detail-label">Funded</div><div class="detail-val" style="color:var(--green)">${d.funded}</div></div>
      <div class="detail-item"><div class="detail-label">Active Investors</div><div class="detail-val">${d.investors}</div></div>
    </div>
    <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;padding:1rem;margin-top:1rem">
      <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.5rem">Description</div>
      <div style="font-size:0.83rem;color:var(--text);line-height:1.7">${d.desc}</div>
    </div>
  `;
  openModal('viewPropertyModal');
}

function editProperty(d){
  document.getElementById('editPropTitle').textContent='Edit — '+d.id;
  document.getElementById('editPropId').value=d.id;
  document.getElementById('editPropName').value=d.name;
  document.getElementById('editPropLoc').value=d.loc;
  document.getElementById('editPropCost').value=d.cost;
  document.getElementById('editPropStatus').value=d.status;
  openModal('editPropertyModal');
}

function saveProperty(){
  const name=document.getElementById('editPropName').value.trim();
  if(!name){showToast('Error','Name cannot be empty.','red');return;}
  showToast('Saved','Property details updated.');
  closeModal('editPropertyModal');
}

function openAddProperty(){ openModal('addPropertyModal'); }

function saveNewProperty(){
  const name=document.getElementById('newPropName').value.trim();
  const loc=document.getElementById('newPropLoc').value.trim();
  const cost=document.getElementById('newPropCost').value;
  if(!name||!loc||!cost){document.getElementById('addPropError').style.display='';return;}
  document.getElementById('addPropError').style.display='none';
  propCount++;
  const id='P'+String(propCount).padStart(3,'0');
  const status=document.getElementById('newPropStatus').value;
  const tbody=document.getElementById('propertiesBody');
  const tr=document.createElement('tr');
  tr.className='row-new';
  tr.innerHTML=`
    <td style="color:var(--text-muted)">${id}</td>
    <td><strong>${name}</strong></td>
    <td style="color:var(--text-muted)">${loc}</td>
    <td>₨ ${Number(cost).toLocaleString()}</td>
    <td><div style="font-size:0.75rem;color:var(--gold)">0% funded</div><div class="mini-progress"><div class="mini-bar" style="width:0%;background:var(--gold)"></div></div></td>
    <td><span class="badge badge-gold">${status}</span></td>
    <td>
      <button class="action-btn" onclick="viewProperty({id:'${id}',name:'${name}',loc:'${loc}',cost:'₨ ${Number(cost).toLocaleString()}',funded:'0%',investors:0,status:'${status}',desc:'${document.getElementById('newPropDesc').value||'No description.'}'})" title="View"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
      <button class="action-btn" title="Edit" onclick="editProperty({id:'${id}',name:'${name}',loc:'${loc}',cost:'${cost}',status:'${status}'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
      <button class="action-btn" title="Delete" onclick="deleteConfirm('property','${id}','${name}',this)"><i class="fas fa-trash" style="color:var(--red)"></i></button>
    </td>`;
  tbody.insertBefore(tr,tbody.firstChild);
  const statEl=document.getElementById('statProps');
  statEl.textContent=parseInt(statEl.textContent)+1;
  closeModal('addPropertyModal');
  showToast('Property Added',name+' has been listed.');
  ['newPropName','newPropLoc','newPropCost','newPropDesc'].forEach(id=>document.getElementById(id).value='');
}

// ======= DELETE CONFIRM =======
function deleteConfirm(type,id,name,btnEl){
  document.getElementById('deleteConfirmTitle').textContent='Delete '+type.charAt(0).toUpperCase()+type.slice(1);
  document.getElementById('deleteConfirmMsg').textContent='Are you sure you want to delete "'+name+'"? This action cannot be undone.';
  document.getElementById('deleteConfirmBtn').onclick=()=>{
    btnEl.closest('tr').style.animation='rowIn 0.3s ease reverse';
    setTimeout(()=>{btnEl.closest('tr').remove();},280);
    showToast('Deleted',name+' has been removed.','red');
    closeModal('deleteConfirmModal');
  };
  openModal('deleteConfirmModal');
}

// ======= INVESTMENT FUNCTIONS =======
function viewInvestment(d){
  document.getElementById('viewInvestmentBody').innerHTML=`
    <div style="background:var(--dark-3);border-radius:4px;padding:1.2rem;margin-bottom:1rem;border:1px solid rgba(201,168,76,0.1)">
      <div style="font-family:'Playfair Display',serif;font-size:1.1rem;color:#FAFAF8;margin-bottom:0.3rem">#${d.id}</div>
      <div style="font-size:0.78rem;color:var(--text-muted)">${d.investor} → ${d.property}</div>
    </div>
    <div class="detail-grid">
      <div class="detail-item"><div class="detail-label">Amount</div><div class="detail-val" style="color:var(--gold)">${d.amount}</div></div>
      <div class="detail-item"><div class="detail-label">Share</div><div class="detail-val">${d.share}</div></div>
      <div class="detail-item"><div class="detail-label">Est. Profit</div><div class="detail-val" style="color:var(--green)">${d.profit}</div></div>
      <div class="detail-item"><div class="detail-label">Payment Method</div><div class="detail-val">${d.method}</div></div>
      <div class="detail-item"><div class="detail-label">Date</div><div class="detail-val">${d.date}</div></div>
      <div class="detail-item"><div class="detail-label">Status</div><div class="detail-val"><span class="badge ${d.status==='Distributed'?'badge-green':d.status==='Active'?'badge-gold':'badge-blue'}">${d.status}</span></div></div>
    </div>
  `;
  openModal('viewInvestmentModal');
}

function editInvestment(d){
  document.getElementById('editInvTitle').textContent='Edit Investment #'+d.id;
  document.getElementById('editInvInvId').value=d.id;
  document.getElementById('editInvInvestor').value=d.investor;
  document.getElementById('editInvProperty').value=d.property;
  document.getElementById('editInvAmount').value=d.amount;
  document.getElementById('editInvShare').value=d.share;
  document.getElementById('editInvStatus').value=d.status;
  openModal('editInvestmentModal');
}

function saveInvestment(){
  showToast('Saved','Investment record updated.');
  closeModal('editInvestmentModal');
}

function openAddInvestment(){
  document.getElementById('newInvDate').value=new Date().toISOString().split('T')[0];
  openModal('addInvestmentModal');
}

function calcNewShare(){
  const amt=parseFloat(document.getElementById('newInvAmount').value)||0;
  const share=((amt/3200000)*100).toFixed(1);
  document.getElementById('newInvShare').value=amt>0?share+'%':'—';
}

function saveNewInvestment(){
  const investor=document.getElementById('newInvInvestor').value;
  const property=document.getElementById('newInvProperty').value;
  const amount=document.getElementById('newInvAmount').value;
  const method=document.getElementById('newInvMethod').value;
  if(!investor||!property||!amount||!method){document.getElementById('addInvInvError').style.display='';return;}
  document.getElementById('addInvInvError').style.display='none';
  const tbody=document.getElementById('investmentsBody');
  const num=tbody.querySelectorAll('tr').length+1;
  const id='INV-'+String(num).padStart(3,'0');
  const share=((parseFloat(amount)/3200000)*100).toFixed(1);
  const profit=Math.round(parseFloat(amount)*0.24);
  const tr=document.createElement('tr');
  tr.className='row-new';
  tr.innerHTML=`
    <td style="color:var(--text-muted)">#${id}</td>
    <td>${investor}</td><td>${property}</td>
    <td style="color:var(--gold);font-weight:600">₨ ${Number(amount).toLocaleString()}</td>
    <td>${share}%</td>
    <td style="color:var(--text-muted)">${new Date().toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'})}</td>
    <td style="color:var(--green)">₨ ${profit.toLocaleString()}</td>
    <td><span class="badge badge-gold">Active</span></td>
    <td>
      <button class="action-btn" onclick="viewInvestment({id:'${id}',investor:'${investor}',property:'${property}',amount:'₨ ${Number(amount).toLocaleString()}',share:'${share}%',date:'Today',profit:'₨ ${profit.toLocaleString()}',method:'${method}',status:'Active'})"><i class="fas fa-eye" style="color:var(--gold)"></i></button>
      <button class="action-btn" onclick="editInvestment({id:'${id}',investor:'${investor}',property:'${property}',amount:'${amount}',share:'${share}',status:'Active'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
    </td>`;
  tbody.insertBefore(tr,tbody.firstChild);
  closeModal('addInvestmentModal');
  showToast('Investment Added','New investment by '+investor+' recorded.');
}

// ======= CHEQUE FUNCTIONS =======
function viewCheque(d){
  document.getElementById('viewChequeBody').innerHTML=`
    <div style="background:var(--dark-3);border:1px dashed rgba(201,168,76,0.3);border-radius:6px;padding:1.8rem;position:relative;overflow:hidden">
      <div style="position:absolute;top:50%;right:-10px;transform:translateY(-50%) rotate(90deg);font-size:5rem;font-weight:900;color:rgba(201,168,76,0.03);pointer-events:none;letter-spacing:0.1em">CHEQUE</div>
      <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.3rem">${d.bank||'Bank'}</div>
      <div style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--gold);font-weight:700;margin-bottom:0.3rem">${d.amount}</div>
      <div style="font-size:0.85rem;color:var(--text);margin-bottom:1.2rem">${d.investor} — ${d.property}</div>
      <div style="display:flex;gap:1rem;flex-wrap:wrap">
        <div><div style="font-size:0.68rem;color:var(--text-muted)">CHEQUE #</div><div style="font-size:0.85rem;color:#FAFAF8;font-weight:600">${d.id}</div></div>
        <div><div style="font-size:0.68rem;color:var(--text-muted)">ISSUED</div><div style="font-size:0.85rem;color:#FAFAF8;font-weight:600">${d.issued}</div></div>
        <div><div style="font-size:0.68rem;color:var(--text-muted)">VALID UNTIL</div><div style="font-size:0.85rem;color:#FAFAF8;font-weight:600">${d.valid}</div></div>
        <div style="margin-left:auto"><span class="badge ${d.status==='Active'?'badge-green':'badge-gray'}">${d.status}</span></div>
      </div>
    </div>
    <div style="margin-top:1rem;padding:0.8rem;background:rgba(46,204,113,0.05);border:1px solid rgba(46,204,113,0.12);border-radius:4px;font-size:0.78rem;color:var(--text-muted);display:flex;gap:0.5rem"><i class="fas fa-shield-halved" style="color:var(--green);margin-top:2px"></i>This cheque is held in escrow and guarantees investor capital protection.</div>
  `;
  openModal('viewChequeModal');
}

function editCheque(d){
  document.getElementById('editChequeTitle').textContent='Edit Cheque #'+d.id;
  document.getElementById('editChqId').value=d.id;
  document.getElementById('editChqInvestor').value=d.investor;
  document.getElementById('editChqProperty').value=d.property;
  document.getElementById('editChqAmount').value=d.amount;
  document.getElementById('editChqValid').value=d.valid;
  openModal('editChequeModal');
}

function saveCheque(){
  showToast('Saved','Cheque details updated.');
  closeModal('editChequeModal');
}

function openIssueCheque(){
  document.getElementById('newChqIssued').value=new Date().toISOString().split('T')[0];
  openModal('issueChequeModal');
}

function saveNewCheque(){
  const investor=document.getElementById('newChqInvestor').value;
  const property=document.getElementById('newChqProperty').value;
  const amount=document.getElementById('newChqAmount').value;
  const bank=document.getElementById('newChqBank').value;
  const valid=document.getElementById('newChqValid').value;
  if(!investor||!property||!amount||!bank||!valid){document.getElementById('addChqError').style.display='';return;}
  document.getElementById('addChqError').style.display='none';
  const tbody=document.getElementById('chequesBody');
  const num=tbody.querySelectorAll('tr').length+1;
  const id='CHQ-'+String(num).padStart(3,'0');
  const issued=new Date().toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'});
  const validFmt=new Date(valid).toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'});
  const tr=document.createElement('tr');
  tr.className='row-new';
  tr.innerHTML=`
    <td style="color:var(--gold)">#${id}</td>
    <td>${investor}</td><td>${property}</td>
    <td style="font-weight:600">₨ ${Number(amount).toLocaleString()}</td>
    <td style="color:var(--text-muted)">${issued}</td>
    <td style="color:var(--text-muted)">${validFmt}</td>
    <td><span class="badge badge-green">Active</span></td>
    <td>
      <button class="btn-sm-outline" onclick="viewCheque({id:'${id}',investor:'${investor}',property:'${property}',amount:'₨ ${Number(amount).toLocaleString()}',bank:'${bank}',issued:'${issued}',valid:'${validFmt}',status:'Active'})">View</button>
      <button class="action-btn" onclick="editCheque({id:'${id}',investor:'${investor}',property:'${property}',amount:'${amount}',valid:'${valid}'})"><i class="fas fa-pen" style="color:var(--text-muted)"></i></button>
    </td>`;
  tbody.insertBefore(tr,tbody.firstChild);
  const statEl=document.getElementById('statCheques');
  statEl.textContent=parseInt(statEl.textContent)+1;
  closeModal('issueChequeModal');
  showToast('Cheque Issued','#'+id+' issued to '+investor+'.');
}

// ======= PROFIT CALC =======
function autofillCost(){
  const val=document.getElementById('calcPropSelect').value;
  if(val){document.getElementById('totalCost').value=val;calcProfit();}
}

function calcProfit(){
  const sale=parseFloat(document.getElementById('salePrice').value)||0;
  const cost=parseFloat(document.getElementById('totalCost').value)||0;
  if(!sale||!cost) return;
  const profit=sale-cost;
  const invShare=profit*0.75;
  const hiveShare=profit*0.25;
  const isLoss=profit<0;
  document.getElementById('calcResult').innerHTML=`
    <div style="width:100%">
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.8rem;text-align:center;margin-bottom:1rem">
        <div style="padding:1rem;background:var(--dark-2);border-radius:4px;border:1px solid rgba(201,168,76,0.1)">
          <div style="font-size:0.65rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.4rem">Net ${isLoss?'Loss':'Profit'}</div>
          <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:${isLoss?'var(--red)':'var(--green)'}">₨ ${Math.abs(profit).toLocaleString()}</div>
        </div>
        <div style="padding:1rem;background:var(--dark-2);border-radius:4px;border:1px solid rgba(201,168,76,0.1)">
          <div style="font-size:0.65rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.4rem">Investor Share (75%)</div>
          <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:${isLoss?'var(--text-muted)':'var(--gold)'}">${isLoss?'Capital Returned':'₨ '+invShare.toLocaleString()}</div>
        </div>
        <div style="padding:1rem;background:var(--dark-2);border-radius:4px;border:1px solid rgba(201,168,76,0.1)">
          <div style="font-size:0.65rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.4rem">Hive Share (25%)</div>
          <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:${isLoss?'var(--red)':'var(--text-muted)'}">${isLoss?'Bears Loss':'₨ '+hiveShare.toLocaleString()}</div>
        </div>
      </div>
      ${isLoss?`<div style="padding:0.8rem 1rem;background:rgba(231,76,60,0.07);border:1px solid rgba(231,76,60,0.2);border-radius:4px;font-size:0.8rem;color:var(--red)"><i class="fas fa-exclamation-triangle me-2"></i>Loss scenario: Investors receive full capital via cheque. Hive absorbs ₨${Math.abs(profit).toLocaleString()}.</div>`:''}
    </div>`;
}

function distributeProfit(){
  const sale=parseFloat(document.getElementById('salePrice').value)||0;
  const cost=parseFloat(document.getElementById('totalCost').value)||0;
  const propEl=document.getElementById('calcPropSelect');
  const propName=propEl.options[propEl.selectedIndex]?.text||'Unknown Property';
  if(!sale||!cost){showToast('Error','Please fill in sale price and cost.','red');return;}
  const profit=sale-cost;
  const invShare=profit*0.75;
  const hiveShare=profit*0.25;
  const tbody=document.getElementById('distributionsBody');
  const tr=document.createElement('tr');
  tr.className='row-new';
  tr.innerHTML=`
    <td>${propName}</td>
    <td>₨ ${sale.toLocaleString()}</td>
    <td style="color:${profit>=0?'var(--green)':'var(--red)'}">₨ ${Math.abs(profit).toLocaleString()}</td>
    <td style="color:var(--gold);font-weight:600">${profit>=0?'₨ '+invShare.toLocaleString():'Capital Returned'}</td>
    <td>${profit>=0?'₨ '+hiveShare.toLocaleString():'Bears Loss'}</td>
    <td style="color:var(--text-muted)">${new Date().toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'})}</td>
    <td><span class="badge badge-green">Distributed</span></td>`;
  tbody.insertBefore(tr,tbody.firstChild);
  showToast('Distributed','Profit distribution for '+propName+' recorded.');
}

// ======= NOTIFICATIONS =======
const adminNotifs=[
  {icon:'fa-user-plus',bg:'rgba(52,152,219,0.12)',col:'var(--blue)',text:'New investor registration: Sara Malik is pending approval.',time:'30 min ago',unread:true},
  {icon:'fa-user-plus',bg:'rgba(52,152,219,0.12)',col:'var(--blue)',text:'New investor registration: Bilal Raza is pending approval.',time:'2 hours ago',unread:true},
  {icon:'fa-building',bg:'rgba(201,168,76,0.1)',col:'var(--gold)',text:'Gulberg Heights construction milestone: 72% complete.',time:'1 day ago',unread:true},
  {icon:'fa-money-check',bg:'rgba(46,204,113,0.1)',col:'var(--green)',text:'Cheque #CHQ-001 renewed for Ahmed Khan.',time:'2 days ago',unread:false},
  {icon:'fa-chart-line',bg:'rgba(201,168,76,0.08)',col:'var(--gold)',text:'Monthly financial report for November 2025 is ready.',time:'3 days ago',unread:false},
];

function openNotifications(){
  const body=document.getElementById('notifBody');
  body.innerHTML=adminNotifs.map((n,i)=>`
    <div class="notif-panel-item${n.unread?' unread':''}" onclick="markAdminRead(${i})">
      <div class="notif-icon-wrap" style="background:${n.bg};color:${n.col}"><i class="fas ${n.icon}" style="font-size:0.82rem"></i></div>
      <div style="flex:1">
        <div class="notif-text-main" style="color:${n.unread?'#FAFAF8':'var(--text-muted)'}">${n.text}</div>
        <div class="notif-time">${n.time}</div>
      </div>
      ${n.unread?`<span style="width:7px;height:7px;border-radius:50%;background:var(--gold);flex-shrink:0;margin-top:5px"></span>`:''}
    </div>
  `).join('');
  openModal('notificationsModal');
}

function markAdminRead(i){adminNotifs[i].unread=false;openNotifications();updateNotifBadge();}
function markAllAdminRead(){adminNotifs.forEach(n=>n.unread=false);openNotifications();updateNotifBadge();showToast('All Read','All notifications marked as read.');}
function updateNotifBadge(){
  const c=adminNotifs.filter(n=>n.unread).length;
  document.getElementById('notifNavBadge').textContent=c;
  document.getElementById('notifDot').style.display=c>0?'':'none';
}

// ======= TOGGLE SETTINGS =======
function toggleSetting(labelEl, key){
  const cb = labelEl.querySelector('input[type=checkbox]');
  // The click on label will already flip the checkbox — just show feedback
  setTimeout(()=>{
    const on = cb.checked;
    showToast(on ? 'Enabled' : 'Disabled', settingLabels[key] + ' has been ' + (on?'enabled':'disabled') + '.');
  }, 50);
}
const settingLabels = {
  email_alerts:'Email Alerts', sms_notif:'SMS Notifications',
  monthly_reports:'Monthly Reports', inv_alerts:'Investment Alerts',
  '2fa':'Two-Factor Auth', login_alerts:'Login Alerts', auto_lock:'Auto-Lock Session'
};

function saveSettings(){
  const name = document.getElementById('settingsAdminName').value.trim();
  const email = document.getElementById('settingsAdminEmail').value.trim();
  if(!name||!email){showToast('Error','Name and email are required.','red');return;}
  const pass = document.getElementById('settingsAdminPass').value;
  // Update sidebar admin name
  document.querySelector('.admin-name').textContent = name;
  const bar = document.getElementById('settingsStatusBar');
  document.getElementById('settingsStatusMsg').textContent = 'Settings saved' + (pass ? ' · Password updated' : '') + '.';
  bar.style.display = 'flex';
  setTimeout(()=>bar.style.display='none', 3000);
  showToast('Settings Saved', 'Admin profile updated successfully.');
}

// ======= GLOBAL SEARCH =======
const searchData=[
  {type:'investor', icon:'fa-user', badge:'investor', name:'Ahmed Khan', detail:'Lahore · Approved · 2 investments',
    action:()=>viewInvestor({id:'001',name:'Ahmed Khan',email:'ahmed@email.com',phone:'+92 300 1234567',cnic:'35202-XXXXXXX-1',city:'Lahore',reg:'Dec 01, 2025',status:'approved',investments:'2',totalInvested:'₨ 3.2M'})},
  {type:'investor', icon:'fa-user', badge:'investor', name:'Sara Malik', detail:'Islamabad · Pending approval',
    action:()=>viewInvestor({id:'002',name:'Sara Malik',email:'sara@email.com',phone:'+92 311 9876543',cnic:'42201-XXXXXXX-2',city:'Islamabad',reg:'Dec 04, 2025',status:'pending',investments:'0',totalInvested:'—'})},
  {type:'investor', icon:'fa-user', badge:'investor', name:'Bilal Raza', detail:'Karachi · Pending approval',
    action:()=>viewInvestor({id:'003',name:'Bilal Raza',email:'bilal@email.com',phone:'+92 333 5551234',cnic:'61101-XXXXXXX-3',city:'Karachi',reg:'Dec 06, 2025',status:'pending',investments:'0',totalInvested:'—'})},
  {type:'investor', icon:'fa-user', badge:'investor', name:'Ayesha Qureshi', detail:'Lahore · Approved · 1 investment',
    action:()=>viewInvestor({id:'004',name:'Ayesha Qureshi',email:'ayesha@email.com',phone:'+92 321 7778888',cnic:'35202-XXXXXXX-4',city:'Lahore',reg:'Nov 22, 2025',status:'approved',investments:'1',totalInvested:'₨ 960K'})},
  {type:'property', icon:'fa-building', badge:'property', name:'Gulberg Heights — Unit 12', detail:'Gulberg III, Lahore · Open · 68% funded',
    action:()=>viewProperty({id:'P001',name:'Gulberg Heights — Unit 12',loc:'Gulberg III, Lahore',cost:'₨ 1.85 Cr',funded:'68%',investors:3,status:'Open',desc:'Under active construction. Structural work at 72%. Expected completion Q1 2025.'})},
  {type:'property', icon:'fa-building', badge:'property', name:'Blue Area Residencia', detail:'Islamabad · Listed for Sale · 100% funded',
    action:()=>viewProperty({id:'P002',name:'Blue Area Residencia',loc:'Blue Area, Islamabad',cost:'₨ 2.40 Cr',funded:'100%',investors:4,status:'Listed for Sale',desc:'Property fully funded and listed. Active buyer negotiations underway.'})},
  {type:'property', icon:'fa-building', badge:'property', name:'DHA Phase 9 Villa', detail:'Lahore · Sold · Profit distributed',
    action:()=>viewProperty({id:'P003',name:'DHA Phase 9 Villa',loc:'DHA Phase 9, Lahore',cost:'₨ 3.20 Cr',funded:'100%',investors:2,status:'Sold',desc:'Property sold on Dec 01, 2025. Profit distributed to all investors.'})},
  {type:'investment', icon:'fa-hand-holding-dollar', badge:'investment', name:'#INV-001 — Ahmed Khan', detail:'Gulberg Heights · ₨ 1,800,000 · Active',
    action:()=>viewInvestment({id:'INV-001',investor:'Ahmed Khan',property:'Gulberg Heights',amount:'₨ 1,800,000',share:'56%',date:'Nov 15, 2025',profit:'₨ 432,000',method:'Bank Transfer',status:'Active'})},
  {type:'investment', icon:'fa-hand-holding-dollar', badge:'investment', name:'#INV-002 — Ahmed Khan', detail:'Blue Area Residencia · ₨ 1,400,000 · Pending Sale',
    action:()=>viewInvestment({id:'INV-002',investor:'Ahmed Khan',property:'Blue Area Residencia',amount:'₨ 1,400,000',share:'38%',date:'Oct 05, 2025',profit:'₨ 336,000',method:'Cheque',status:'Pending Sale'})},
  {type:'investment', icon:'fa-hand-holding-dollar', badge:'investment', name:'#INV-003 — Ayesha Qureshi', detail:'DHA Phase 9 Villa · ₨ 960,000 · Distributed',
    action:()=>viewInvestment({id:'INV-003',investor:'Ayesha Qureshi',property:'DHA Phase 9 Villa',amount:'₨ 960,000',share:'30%',date:'Aug 20, 2025',profit:'₨ 230,400',method:'Bank Transfer',status:'Distributed'})},
  {type:'cheque', icon:'fa-money-check', badge:'cheque', name:'#CHQ-001 — Ahmed Khan', detail:'₨ 1,800,000 · Bank Alfalah · Active',
    action:()=>viewCheque({id:'CHQ-001',investor:'Ahmed Khan',property:'Gulberg Heights',amount:'₨ 1,800,000',bank:'Bank Alfalah',issued:'Nov 15, 2025',valid:'Nov 15, 2026',status:'Active'})},
  {type:'cheque', icon:'fa-money-check', badge:'cheque', name:'#CHQ-002 — Ahmed Khan', detail:'₨ 1,400,000 · Meezan Bank · Active',
    action:()=>viewCheque({id:'CHQ-002',investor:'Ahmed Khan',property:'Blue Area Residencia',amount:'₨ 1,400,000',bank:'Meezan Bank',issued:'Oct 05, 2025',valid:'Oct 05, 2026',status:'Active'})},
  {type:'cheque', icon:'fa-money-check', badge:'cheque', name:'#CHQ-003 — Ayesha Qureshi', detail:'₨ 960,000 · HBL · Redeemed',
    action:()=>viewCheque({id:'CHQ-003',investor:'Ayesha Qureshi',property:'DHA Phase 9 Villa',amount:'₨ 960,000',bank:'HBL',issued:'Aug 20, 2025',valid:'Aug 20, 2026',status:'Redeemed'})},
];

let currentSearchResults = [];
let selectedResultIdx = -1;

function openSearch(){
  openModal('searchModal');
  setTimeout(()=>{
    const inp = document.getElementById('globalSearch');
    inp.value = '';
    inp.focus();
    document.getElementById('searchResults').style.display='none';
    document.getElementById('searchQuickAccess').style.display='';
    document.getElementById('searchCount').textContent='';
  },120);
}

function gotoTab(tab){
  closeModal('searchModal');
  showTab(tab);
  activateNav(tab);
}

function globalSearchFn(){
  const q = document.getElementById('globalSearch').value.toLowerCase().trim();
  const res = document.getElementById('searchResults');
  const quick = document.getElementById('searchQuickAccess');
  const countEl = document.getElementById('searchCount');
  selectedResultIdx = -1;

  if(!q){
    res.style.display='none';
    quick.style.display='';
    countEl.textContent='';
    return;
  }
  quick.style.display='none';
  res.style.display='';

  currentSearchResults = searchData.filter(d=>
    d.name.toLowerCase().includes(q) ||
    d.type.toLowerCase().includes(q) ||
    d.detail.toLowerCase().includes(q)
  );

  countEl.textContent = currentSearchResults.length ? currentSearchResults.length+' result'+(currentSearchResults.length>1?'s':'') : '';

  if(!currentSearchResults.length){
    res.innerHTML=`<div style="text-align:center;padding:2rem;color:var(--text-muted)">
      <i class="fas fa-search-minus" style="font-size:1.6rem;opacity:0.25;display:block;margin-bottom:0.6rem"></i>
      No results for <strong style="color:var(--text)">"${q}"</strong>
    </div>`;
    return;
  }

  function hl(str){
    const re=new RegExp('('+q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')+')','gi');
    return str.replace(re,'<mark style="background:rgba(201,168,76,0.25);color:var(--gold);border-radius:2px;padding:0 2px">$1</mark>');
  }

  res.innerHTML = currentSearchResults.map((m,i)=>`
    <div class="search-result-item" data-idx="${i}" onclick="selectSearchResult(${i})">
      <div class="sri-badge ${m.badge}"><i class="fas ${m.icon} me-1"></i>${m.type}</div>
      <div style="flex:1;min-width:0">
        <div class="sri-name">${hl(m.name)}</div>
        <div class="sri-detail">${hl(m.detail)}</div>
      </div>
      <i class="fas fa-arrow-right sri-arrow"></i>
    </div>
  `).join('');
}

function selectSearchResult(idx){
  const item = currentSearchResults[idx];
  if(!item) return;
  closeModal('searchModal');
  // Navigate to correct tab first, then open detail
  if(item.type==='investor') showTab('investors');
  else if(item.type==='property') showTab('properties');
  else if(item.type==='investment') showTab('investments');
  else if(item.type==='cheque') showTab('cheques');
  setTimeout(()=>item.action(), 200);
}

// Keyboard nav in search
document.addEventListener('keydown', function(e){
  if(!document.getElementById('searchModal').classList.contains('open')) return;
  if(e.key==='Escape'){closeModal('searchModal');return;}
  if(!currentSearchResults.length) return;
  const items = document.querySelectorAll('.search-result-item');
  if(e.key==='ArrowDown'){
    e.preventDefault();
    selectedResultIdx = Math.min(selectedResultIdx+1, currentSearchResults.length-1);
  } else if(e.key==='ArrowUp'){
    e.preventDefault();
    selectedResultIdx = Math.max(selectedResultIdx-1, 0);
  } else if(e.key==='Enter' && selectedResultIdx>=0){
    selectSearchResult(selectedResultIdx); return;
  } else return;
  items.forEach((el,i)=>{
    el.style.background = i===selectedResultIdx ? 'rgba(201,168,76,0.08)' : '';
    el.style.borderColor = i===selectedResultIdx ? 'rgba(201,168,76,0.2)' : 'transparent';
  });
  if(items[selectedResultIdx]) items[selectedResultIdx].scrollIntoView({block:'nearest'});
});

// ======= MISC =======
function openSettings(){ openModal('settingsModal'); }
function openFinancialReports(){ openModal('financialReportsModal'); }
function openExpenses(){ openModal('expensesModal'); }
function openDocuments(){ openModal('documentsModal'); }
function confirmLogout(){ openModal('logoutModal'); }

// INIT
window.addEventListener('load',()=>{
  updateNotifBadge();
  updatePendingBadge();
  const checkW=()=>document.getElementById('hamburgerBtn').style.display=window.innerWidth<900?'flex':'none';
  checkW(); window.addEventListener('resize',checkW);
});
</script>
</body>
</html>