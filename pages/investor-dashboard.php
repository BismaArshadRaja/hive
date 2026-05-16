<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Investor Dashboard – Hive</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <style>
    :root{--gold:#C9A84C;--gold-light:#E8C97A;--dark:#0A0A0A;--dark-2:#111111;--dark-3:#1A1A1A;--dark-4:#222222;--text:#E8E0D0;--text-muted:#8A8070;--green:#2ECC71;--red:#E74C3C}
    *{box-sizing:border-box;margin:0;padding:0}
    body{background:var(--dark);color:var(--text);font-family:'DM Sans',sans-serif;display:flex;min-height:100vh}

    /* SIDEBAR */
    .sidebar{width:260px;background:var(--dark-2);border-right:1px solid rgba(201,168,76,0.1);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:200;transition:transform 0.3s}
    .sidebar-brand{padding:1.8rem 1.5rem;border-bottom:1px solid rgba(201,168,76,0.08)}
    .sidebar-brand a{font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:#FAFAF8;text-decoration:none}
    .sidebar-brand a span{color:var(--gold)}
    .sidebar-user{padding:1.2rem 1.5rem;border-bottom:1px solid rgba(201,168,76,0.08);display:flex;align-items:center;gap:0.8rem}
    .user-avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--dark);font-size:0.85rem;flex-shrink:0}
    .user-name{font-size:0.88rem;font-weight:600;color:#FAFAF8}
    .user-role{font-size:0.72rem;color:var(--gold);text-transform:uppercase;letter-spacing:0.06em}
    .sidebar-nav{padding:1rem 0;flex:1;overflow-y:auto}
    .nav-section{padding:0.6rem 1.5rem;font-size:0.65rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--text-muted);opacity:0.6;margin-top:0.5rem}
    .nav-item a{display:flex;align-items:center;gap:0.75rem;padding:0.7rem 1.5rem;color:var(--text-muted);text-decoration:none;font-size:0.875rem;transition:all 0.2s;border-left:3px solid transparent;cursor:pointer}
    .nav-item a:hover{color:var(--text);background:rgba(201,168,76,0.04)}
    .nav-item.active a{color:var(--gold);background:rgba(201,168,76,0.06);border-left-color:var(--gold)}
    .nav-item a i{width:18px;text-align:center;font-size:0.9rem}
    .nav-badge{background:var(--gold);color:var(--dark);font-size:0.65rem;font-weight:700;padding:0.15rem 0.5rem;border-radius:10px;margin-left:auto}
    .sidebar-footer{padding:1.2rem 1.5rem;border-top:1px solid rgba(201,168,76,0.08)}
    .logout-btn{display:flex;align-items:center;gap:0.6rem;color:var(--text-muted);font-size:0.85rem;cursor:pointer;text-decoration:none;transition:color 0.2s}
    .logout-btn:hover{color:var(--red)}

    /* MAIN */
    .main-content{margin-left:260px;flex:1;min-height:100vh}
    .topbar{background:rgba(10,10,10,0.95);border-bottom:1px solid rgba(201,168,76,0.08);padding:1rem 2rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;backdrop-filter:blur(10px)}
    .topbar-title{font-family:'Playfair Display',serif;font-size:1.1rem;color:#FAFAF8}
    .topbar-actions{display:flex;align-items:center;gap:1rem}
    .topbar-icon{width:36px;height:36px;background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--text-muted);transition:all 0.2s;position:relative}
    .topbar-icon:hover{border-color:rgba(201,168,76,0.3);color:var(--gold)}
    .notif-dot{position:absolute;top:6px;right:6px;width:7px;height:7px;border-radius:50%;background:var(--gold)}
    .page-body{padding:2rem}

    /* STAT CARDS */
    .stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:2rem}
    .stat-card{background:var(--dark-2);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1.5rem;transition:all 0.3s;cursor:default}
    .stat-card:hover{border-color:rgba(201,168,76,0.25);transform:translateY(-2px)}
    .stat-card-label{font-size:0.7rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.6rem}
    .stat-card-value{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#FAFAF8;margin-bottom:0.3rem}
    .stat-card-change{font-size:0.75rem;display:flex;align-items:center;gap:0.3rem}
    .change-up{color:var(--green)}.change-neutral{color:var(--text-muted)}

    /* CARDS */
    .card-hive{background:var(--dark-2);border:1px solid rgba(201,168,76,0.1);border-radius:4px;overflow:hidden}
    .card-hive-header{padding:1.2rem 1.5rem;border-bottom:1px solid rgba(201,168,76,0.08);display:flex;align-items:center;justify-content:space-between}
    .card-hive-title{font-family:'Playfair Display',serif;font-size:1rem;color:#FAFAF8}
    .card-hive-body{padding:1.5rem}

    /* TABLE */
    .hive-table{width:100%;border-collapse:collapse}
    .hive-table th{font-size:0.68rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);padding:0.6rem 0.8rem;border-bottom:1px solid rgba(201,168,76,0.08);text-align:left;font-weight:600}
    .hive-table td{padding:0.9rem 0.8rem;border-bottom:1px solid rgba(201,168,76,0.05);font-size:0.85rem;color:var(--text)}
    .hive-table tr:last-child td{border-bottom:none}
    .hive-table tr:hover td{background:rgba(201,168,76,0.02)}
    .badge-status{display:inline-flex;align-items:center;gap:0.35rem;font-size:0.7rem;font-weight:600;letter-spacing:0.05em;text-transform:uppercase;padding:0.25rem 0.7rem;border-radius:2px}
    .badge-active{background:rgba(46,204,113,0.1);color:var(--green)}
    .badge-pending{background:rgba(201,168,76,0.1);color:var(--gold)}
    .badge-completed{background:rgba(255,255,255,0.05);color:var(--text-muted)}

    /* PROPERTY MINI CARD */
    .property-mini{background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1.2rem;margin-bottom:0.8rem;transition:all 0.2s;cursor:pointer}
    .property-mini:hover{border-color:rgba(201,168,76,0.35);transform:translateY(-1px)}
    .property-mini-title{font-size:0.9rem;color:#FAFAF8;font-weight:600;margin-bottom:0.3rem}
    .property-mini-loc{font-size:0.75rem;color:var(--text-muted);margin-bottom:0.8rem}
    .hive-mini-progress{height:3px;background:rgba(201,168,76,0.1);border-radius:2px;margin-bottom:0.4rem}
    .hive-mini-bar{height:100%;background:linear-gradient(90deg,var(--gold),var(--gold-light));border-radius:2px;transition:width 1s ease}

    /* NOTIFICATION CARD */
    .notif-item{display:flex;gap:0.8rem;padding:1rem 0;border-bottom:1px solid rgba(201,168,76,0.05)}
    .notif-item:last-child{border-bottom:none}
    .notif-icon{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.8rem}
    .notif-text{font-size:0.82rem;color:var(--text);line-height:1.5;margin-bottom:0.2rem}
    .notif-time{font-size:0.72rem;color:var(--text-muted)}

    /* PROFIT DONUT */
    .mini-donut-wrap{display:flex;flex-direction:column;align-items:center;padding:1rem 0}
    .mini-donut{width:120px;height:120px;border-radius:50%;background:conic-gradient(var(--gold) 0% 75%, var(--dark-4) 75% 100%);display:flex;align-items:center;justify-content:center;position:relative;margin-bottom:0.8rem}
    .mini-donut::after{content:'75%';position:absolute;background:var(--dark-2);width:84px;height:84px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--gold)}

    /* HAMBURGER */
    .hamburger{display:none;flex-direction:column;gap:4px;cursor:pointer;padding:4px}
    .hamburger span{width:20px;height:2px;background:var(--text-muted);border-radius:2px;transition:all 0.3s}

    /* EXIT PLAN BOX */
    .exit-option{background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;padding:1.2rem;margin-bottom:0.8rem;display:flex;align-items:flex-start;gap:0.8rem}
    .exit-num{font-family:'Playfair Display',serif;font-size:1.5rem;color:rgba(201,168,76,0.2);line-height:1;flex-shrink:0;width:28px}
    .exit-title{font-size:0.85rem;font-weight:600;color:#FAFAF8;margin-bottom:0.2rem}
    .exit-desc{font-size:0.78rem;color:var(--text-muted);line-height:1.5}

    /* ============ GENERIC MODAL BASE ============ */
    .hive-modal-backdrop{
      display:none;position:fixed;inset:0;
      background:rgba(0,0,0,0.75);backdrop-filter:blur(4px);
      z-index:1000;align-items:center;justify-content:center;padding:1rem;
    }
    .hive-modal-backdrop.open{display:flex;animation:fadeIn 0.2s ease}
    @keyframes fadeIn{from{opacity:0}to{opacity:1}}
    .hive-modal{
      background:var(--dark-2);border:1px solid rgba(201,168,76,0.2);
      border-radius:6px;width:100%;max-width:580px;
      max-height:90vh;overflow-y:auto;
      animation:slideUp 0.3s ease;
    }
    .hive-modal.wide{max-width:720px}
    @keyframes slideUp{from{transform:translateY(30px);opacity:0}to{transform:translateY(0);opacity:1}}
    .hive-modal-header{
      padding:1.5rem 1.8rem 1.2rem;
      border-bottom:1px solid rgba(201,168,76,0.08);
      display:flex;align-items:center;justify-content:space-between;
      position:sticky;top:0;background:var(--dark-2);z-index:2;
    }
    .hive-modal-title{font-family:'Playfair Display',serif;font-size:1.2rem;color:#FAFAF8}
    .hive-modal-close{
      width:32px;height:32px;border-radius:4px;
      background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);
      color:var(--text-muted);cursor:pointer;
      display:flex;align-items:center;justify-content:center;
      transition:all 0.2s;font-size:0.85rem;
    }
    .hive-modal-close:hover{border-color:rgba(231,76,60,0.4);color:var(--red)}
    .hive-modal-body{padding:1.8rem}
    .hive-modal-footer{
      padding:1.2rem 1.8rem 1.5rem;
      display:flex;align-items:center;justify-content:space-between;gap:1rem;
      border-top:1px solid rgba(201,168,76,0.08);
    }

    /* ============ NEW INVESTMENT MODAL ============ */
    .step-indicator{display:flex;align-items:center;gap:0;margin-bottom:2rem}
    .step-dot{width:28px;height:28px;border-radius:50%;background:var(--dark-4);border:1px solid rgba(201,168,76,0.15);display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;color:var(--text-muted);flex-shrink:0;transition:all 0.3s}
    .step-dot.active{background:var(--gold);border-color:var(--gold);color:var(--dark)}
    .step-dot.done{background:rgba(46,204,113,0.15);border-color:rgba(46,204,113,0.4);color:var(--green)}
    .step-line{flex:1;height:1px;background:rgba(201,168,76,0.1);margin:0 0.4rem}
    .step-line.done{background:rgba(46,204,113,0.3)}
    .step-label{font-size:0.65rem;text-align:center;color:var(--text-muted);margin-top:0.3rem;letter-spacing:0.05em;text-transform:uppercase}
    .form-group{margin-bottom:1.2rem}
    .form-label{display:block;font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.5rem;font-weight:600}
    .form-input,.form-select,.form-textarea{width:100%;background:var(--dark-3);border:1px solid rgba(201,168,76,0.12);border-radius:4px;padding:0.7rem 0.9rem;color:var(--text);font-family:'DM Sans',sans-serif;font-size:0.88rem;transition:border-color 0.2s;outline:none}
    .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:rgba(201,168,76,0.45)}
    .form-input::placeholder{color:var(--text-muted)}
    .form-select option{background:var(--dark-3)}
    .form-textarea{resize:vertical;min-height:80px}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
    .input-prefix{position:relative}
    .input-prefix-icon{position:absolute;left:0.9rem;top:50%;transform:translateY(-50%);color:var(--gold);font-size:0.8rem;font-weight:700;pointer-events:none}
    .input-prefix .form-input{padding-left:2.2rem}
    .property-selector{display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-bottom:0.5rem}
    .prop-card{background:var(--dark-3);border:1.5px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;cursor:pointer;transition:all 0.2s;position:relative}
    .prop-card:hover{border-color:rgba(201,168,76,0.3)}
    .prop-card.selected{border-color:var(--gold);background:rgba(201,168,76,0.05)}
    .prop-card.selected::after{content:'\f058';font-family:'Font Awesome 6 Free';font-weight:900;position:absolute;top:0.6rem;right:0.6rem;color:var(--gold);font-size:0.8rem}
    .prop-card-name{font-size:0.85rem;font-weight:600;color:#FAFAF8;margin-bottom:0.2rem}
    .prop-card-loc{font-size:0.72rem;color:var(--text-muted);margin-bottom:0.5rem}
    .prop-card-avail{font-size:0.7rem;color:var(--gold)}
    .summary-box{background:var(--dark-3);border:1px solid rgba(201,168,76,0.12);border-radius:4px;padding:1.2rem}
    .summary-row{display:flex;justify-content:space-between;align-items:center;padding:0.4rem 0;font-size:0.83rem}
    .summary-row:not(:last-child){border-bottom:1px solid rgba(201,168,76,0.06)}
    .summary-row-label{color:var(--text-muted)}
    .summary-row-val{color:#FAFAF8;font-weight:600}
    .summary-total{background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.2);border-radius:4px;padding:1rem;margin-top:1rem;display:flex;justify-content:space-between;align-items:center}
    .summary-total-label{font-size:0.78rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em}
    .summary-total-val{font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--gold);font-weight:700}
    .btn-hive-primary{background:var(--gold);color:var(--dark);border:none;padding:0.65rem 1.5rem;border-radius:4px;font-weight:700;font-size:0.82rem;letter-spacing:0.06em;text-transform:uppercase;cursor:pointer;transition:all 0.2s}
    .btn-hive-primary:hover{background:var(--gold-light);transform:translateY(-1px)}
    .btn-hive-ghost{background:transparent;color:var(--text-muted);border:1px solid rgba(201,168,76,0.12);padding:0.65rem 1.2rem;border-radius:4px;font-size:0.82rem;cursor:pointer;transition:all 0.2s}
    .btn-hive-ghost:hover{border-color:rgba(201,168,76,0.3);color:var(--text)}
    .btn-hive-danger{background:rgba(231,76,60,0.12);color:var(--red);border:1px solid rgba(231,76,60,0.2);padding:0.65rem 1.2rem;border-radius:4px;font-size:0.82rem;cursor:pointer;transition:all 0.2s}
    .btn-hive-danger:hover{background:rgba(231,76,60,0.2)}
    .success-state{text-align:center;padding:1rem 0 1.5rem}
    .success-icon{width:64px;height:64px;border-radius:50%;background:rgba(46,204,113,0.1);border:1px solid rgba(46,204,113,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:var(--green);animation:pulse 0.5s ease}
    @keyframes pulse{0%{transform:scale(0.5);opacity:0}80%{transform:scale(1.1)}100%{transform:scale(1);opacity:1}}
    .success-title{font-family:'Playfair Display',serif;font-size:1.3rem;color:#FAFAF8;margin-bottom:0.5rem}
    .success-sub{font-size:0.85rem;color:var(--text-muted);line-height:1.6}

    /* ============ PROPERTY DETAIL MODAL ============ */
    .detail-hero{background:var(--dark-3);border-radius:4px;padding:1.8rem;margin-bottom:1.5rem;border:1px solid rgba(201,168,76,0.1);position:relative;overflow:hidden}
    .detail-hero::before{content:'';position:absolute;top:0;right:0;width:200px;height:100%;background:linear-gradient(135deg,transparent,rgba(201,168,76,0.04));pointer-events:none}
    .detail-hero-prop{font-family:'Playfair Display',serif;font-size:1.4rem;color:#FAFAF8;margin-bottom:0.3rem}
    .detail-hero-loc{font-size:0.85rem;color:var(--text-muted);margin-bottom:1.2rem}
    .detail-hero-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem}
    .detail-stat{text-align:center}
    .detail-stat-val{font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--gold);display:block}
    .detail-stat-lbl{font-size:0.68rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted)}
    .detail-section{margin-bottom:1.5rem}
    .detail-section-title{font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.8rem;font-weight:600;display:flex;align-items:center;gap:0.5rem}
    .detail-section-title::after{content:'';flex:1;height:1px;background:rgba(201,168,76,0.08)}
    .detail-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:0.6rem}
    .detail-info-item{background:var(--dark-3);border-radius:4px;padding:0.8rem 1rem;border:1px solid rgba(201,168,76,0.06)}
    .detail-info-label{font-size:0.7rem;color:var(--text-muted);margin-bottom:0.2rem}
    .detail-info-val{font-size:0.88rem;color:#FAFAF8;font-weight:600}
    .detail-timeline{position:relative;padding-left:1.5rem}
    .detail-timeline::before{content:'';position:absolute;left:6px;top:0;bottom:0;width:1px;background:rgba(201,168,76,0.1)}
    .timeline-item{position:relative;margin-bottom:1rem}
    .timeline-item::before{content:'';position:absolute;left:-1.2rem;top:4px;width:8px;height:8px;border-radius:50%;background:rgba(201,168,76,0.2);border:1px solid rgba(201,168,76,0.3)}
    .timeline-item.done::before{background:var(--green);border-color:var(--green)}
    .timeline-item.active::before{background:var(--gold);border-color:var(--gold);box-shadow:0 0 6px rgba(201,168,76,0.4)}
    .timeline-date{font-size:0.7rem;color:var(--text-muted);margin-bottom:0.1rem}
    .timeline-event{font-size:0.83rem;color:var(--text)}
    .cheque-card{background:var(--dark-3);border:1px dashed rgba(201,168,76,0.2);border-radius:4px;padding:1rem;display:flex;align-items:center;gap:1rem;margin-bottom:0.6rem}
    .cheque-icon{width:36px;height:36px;background:rgba(201,168,76,0.08);border-radius:4px;display:flex;align-items:center;justify-content:center;color:var(--gold);flex-shrink:0}
    .cheque-title{font-size:0.85rem;font-weight:600;color:#FAFAF8;margin-bottom:0.2rem}
    .cheque-sub{font-size:0.75rem;color:var(--text-muted)}
    .progress-bar-wrap{background:rgba(201,168,76,0.06);border-radius:4px;padding:1rem;border:1px solid rgba(201,168,76,0.1)}
    .progress-label{display:flex;justify-content:space-between;font-size:0.78rem;color:var(--text-muted);margin-bottom:0.5rem}
    .progress-label span:last-child{color:var(--gold);font-weight:600}
    .progress-track{height:6px;background:rgba(201,168,76,0.1);border-radius:3px;margin-bottom:0.5rem}
    .progress-fill{height:100%;border-radius:3px;background:linear-gradient(90deg,var(--gold),var(--gold-light));transition:width 1.2s ease}
    .progress-note{font-size:0.72rem;color:var(--text-muted)}

    /* ============ NOTIFICATIONS PANEL MODAL ============ */
    .notif-panel-item{display:flex;gap:0.8rem;padding:1rem;border-bottom:1px solid rgba(201,168,76,0.06);transition:background 0.2s;cursor:pointer;border-radius:4px}
    .notif-panel-item:hover{background:rgba(201,168,76,0.03)}
    .notif-panel-item.unread{border-left:3px solid var(--gold);padding-left:0.8rem}
    .notif-panel-mark{font-size:0.72rem;color:var(--gold);cursor:pointer;text-decoration:none;padding:0.2rem 0.5rem;border-radius:2px;background:rgba(201,168,76,0.08);white-space:nowrap}
    .notif-panel-mark:hover{background:rgba(201,168,76,0.15)}

    /* ============ SETTINGS MODAL ============ */
    .settings-section{margin-bottom:1.5rem}
    .settings-title{font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.8rem;font-weight:600}
    .settings-row{display:flex;align-items:center;justify-content:space-between;padding:0.9rem 0;border-bottom:1px solid rgba(201,168,76,0.06)}
    .settings-row:last-child{border-bottom:none}
    .settings-row-info{flex:1}
    .settings-row-label{font-size:0.88rem;color:#FAFAF8;font-weight:500;margin-bottom:0.15rem}
    .settings-row-desc{font-size:0.75rem;color:var(--text-muted)}
    .toggle-switch{position:relative;width:42px;height:22px;flex-shrink:0}
    .toggle-switch input{opacity:0;width:0;height:0}
    .toggle-slider{position:absolute;cursor:pointer;inset:0;background:var(--dark-4);border-radius:22px;border:1px solid rgba(201,168,76,0.15);transition:0.3s}
    .toggle-slider:before{content:'';position:absolute;height:14px;width:14px;left:3px;bottom:3px;background:var(--text-muted);border-radius:50%;transition:0.3s}
    .toggle-switch input:checked+.toggle-slider{background:rgba(201,168,76,0.15);border-color:var(--gold)}
    .toggle-switch input:checked+.toggle-slider:before{transform:translateX(20px);background:var(--gold)}

    /* ============ DOCUMENTS MODAL ============ */
    .doc-item{display:flex;align-items:center;gap:0.9rem;padding:0.9rem 1rem;background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;margin-bottom:0.6rem;transition:all 0.2s;cursor:pointer}
    .doc-item:hover{border-color:rgba(201,168,76,0.25);transform:translateX(3px)}
    .doc-icon{width:36px;height:36px;border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:0.9rem;flex-shrink:0}
    .doc-icon.pdf{background:rgba(231,76,60,0.1);color:var(--red)}
    .doc-icon.doc{background:rgba(52,152,219,0.1);color:#3498db}
    .doc-icon.xls{background:rgba(46,204,113,0.1);color:var(--green)}
    .doc-name{font-size:0.88rem;font-weight:600;color:#FAFAF8;margin-bottom:0.15rem}
    .doc-meta{font-size:0.72rem;color:var(--text-muted)}
    .doc-download{margin-left:auto;color:var(--gold);font-size:0.82rem;opacity:0.6;transition:opacity 0.2s}
    .doc-item:hover .doc-download{opacity:1}

    /* ============ SECURITY / CHEQUES MODAL ============ */
    .cheque-detail-card{background:var(--dark-3);border:1px solid rgba(201,168,76,0.12);border-radius:6px;padding:1.5rem;margin-bottom:1rem;position:relative;overflow:hidden}
    .cheque-detail-card::before{content:'CHEQUE';position:absolute;right:-10px;top:50%;transform:translateY(-50%) rotate(90deg);font-size:5rem;font-weight:900;color:rgba(201,168,76,0.03);letter-spacing:0.1em;pointer-events:none}
    .cheque-bank{font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.4rem}
    .cheque-amount-big{font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--gold);font-weight:700;margin-bottom:0.3rem}
    .cheque-property{font-size:0.85rem;color:var(--text);margin-bottom:1rem}
    .cheque-badges{display:flex;gap:0.5rem;flex-wrap:wrap}
    .cheque-badge{font-size:0.68rem;font-weight:600;padding:0.2rem 0.6rem;border-radius:2px;text-transform:uppercase;letter-spacing:0.06em}
    .cheque-badge.held{background:rgba(201,168,76,0.1);color:var(--gold)}
    .cheque-badge.secured{background:rgba(46,204,113,0.1);color:var(--green)}
    .cheque-badge.postdated{background:rgba(52,152,219,0.1);color:#3498db}

    /* ============ REPORTS MODAL ============ */
    .report-month{background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;padding:1rem 1.2rem;margin-bottom:0.6rem;transition:all 0.2s;cursor:pointer}
    .report-month:hover{border-color:rgba(201,168,76,0.25)}
    .report-month-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:0.6rem}
    .report-month-name{font-size:0.9rem;font-weight:600;color:#FAFAF8}
    .report-month-profit{font-size:0.9rem;color:var(--green);font-weight:600}
    .report-bars{display:flex;gap:3px;height:30px;align-items:flex-end}
    .report-bar{flex:1;border-radius:2px 2px 0 0;background:rgba(201,168,76,0.15);transition:background 0.2s;min-width:8px}
    .report-bar.highlight{background:var(--gold)}
    .report-month:hover .report-bar{background:rgba(201,168,76,0.25)}
    .report-month:hover .report-bar.highlight{background:var(--gold-light)}

    /* ============ PROFILE MODAL ============ */
    .profile-avatar-big{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;color:var(--dark);margin:0 auto 1rem}
    .profile-tabs{display:flex;gap:0;border-bottom:1px solid rgba(201,168,76,0.08);margin-bottom:1.5rem}
    .profile-tab{padding:0.7rem 1.2rem;font-size:0.82rem;color:var(--text-muted);cursor:pointer;border-bottom:2px solid transparent;transition:all 0.2s;margin-bottom:-1px}
    .profile-tab.active{color:var(--gold);border-bottom-color:var(--gold)}
    .profile-tab:hover{color:var(--text)}

    /* ============ EXIT PLAN MODAL ============ */
    .exit-detail-card{background:var(--dark-3);border-radius:6px;padding:1.5rem;margin-bottom:1rem;border:1px solid rgba(201,168,76,0.08)}
    .exit-detail-num{font-family:'Playfair Display',serif;font-size:2rem;color:rgba(201,168,76,0.15);margin-bottom:0.5rem}
    .exit-detail-title{font-size:1rem;font-weight:700;color:#FAFAF8;margin-bottom:0.5rem}
    .exit-detail-desc{font-size:0.83rem;color:var(--text-muted);line-height:1.7;margin-bottom:0.8rem}
    .exit-detail-conditions{display:flex;flex-direction:column;gap:0.4rem}
    .exit-condition{display:flex;align-items:flex-start;gap:0.5rem;font-size:0.8rem;color:var(--text-muted)}
    .exit-condition i{margin-top:2px;flex-shrink:0}

    /* ============ BROWSE PROPERTIES MODAL ============ */
    .browse-prop{background:var(--dark-3);border:1px solid rgba(201,168,76,0.08);border-radius:4px;padding:1.2rem;margin-bottom:0.8rem;transition:all 0.2s}
    .browse-prop:hover{border-color:rgba(201,168,76,0.25)}
    .browse-prop-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.8rem}
    .browse-prop-name{font-size:0.95rem;font-weight:700;color:#FAFAF8;margin-bottom:0.2rem}
    .browse-prop-loc{font-size:0.75rem;color:var(--text-muted)}
    .browse-prop-price{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--gold);font-weight:700;text-align:right}
    .browse-prop-price-lbl{font-size:0.65rem;color:var(--text-muted);text-align:right}
    .browse-prop-tags{display:flex;gap:0.4rem;flex-wrap:wrap;margin-bottom:0.8rem}
    .browse-tag{font-size:0.68rem;padding:0.15rem 0.5rem;border-radius:2px;font-weight:600;letter-spacing:0.05em}
    .browse-tag.type{background:rgba(52,152,219,0.1);color:#3498db}
    .browse-tag.avail{background:rgba(46,204,113,0.1);color:var(--green)}
    .browse-tag.pending{background:rgba(201,168,76,0.1);color:var(--gold)}
    .browse-prop-footer{display:flex;justify-content:space-between;align-items:center}
    .browse-prop-roi{font-size:0.78rem;color:var(--green)}

    /* ============ RECEIPT MODAL ============ */
    .receipt-paper{background:#fff;color:#111;border-radius:4px;padding:2rem;font-family:'DM Sans',sans-serif}
    .receipt-header{text-align:center;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:2px dashed #ddd}
    .receipt-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#C9A84C;margin-bottom:0.2rem}
    .receipt-title{font-size:0.85rem;color:#666;text-transform:uppercase;letter-spacing:0.1em}
    .receipt-row{display:flex;justify-content:space-between;padding:0.4rem 0;font-size:0.85rem;border-bottom:1px solid #f0f0f0}
    .receipt-row:last-child{border-bottom:none}
    .receipt-row .label{color:#666}
    .receipt-row .value{font-weight:600;color:#111}
    .receipt-total{margin-top:1rem;padding:1rem;background:#f9f9f9;border-radius:4px;display:flex;justify-content:space-between;font-size:1rem;font-weight:700}
    .receipt-total .value{color:#C9A84C;font-size:1.1rem}
    .receipt-stamp{text-align:center;margin-top:1.5rem;padding-top:1rem;border-top:2px dashed #ddd}
    .receipt-stamp-text{display:inline-block;border:2px solid var(--green,#2ECC71);color:#2ECC71;font-size:0.8rem;font-weight:700;padding:0.3rem 1rem;border-radius:2px;letter-spacing:0.1em;text-transform:uppercase}
    .receipt-note{font-size:0.72rem;color:#999;text-align:center;margin-top:0.8rem}

    /* TOAST */
    .hive-toast{position:fixed;bottom:2rem;right:2rem;background:var(--dark-2);border:1px solid rgba(46,204,113,0.3);border-radius:4px;padding:1rem 1.4rem;display:flex;align-items:center;gap:0.8rem;z-index:2000;transform:translateY(100px);opacity:0;transition:all 0.4s cubic-bezier(0.175,0.885,0.32,1.275);min-width:280px}
    .hive-toast.show{transform:translateY(0);opacity:1}
    .toast-icon{color:var(--green);font-size:1rem}
    .toast-text{font-size:0.85rem;color:var(--text)}
    .toast-text strong{color:#FAFAF8;display:block;margin-bottom:0.1rem}

    /* Sidebar overlay */
    .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:150}
    .sidebar-overlay.show{display:block}

    @keyframes rowIn{from{opacity:0;transform:translateY(-10px);background:rgba(201,168,76,0.08)}to{opacity:1;transform:translateY(0);background:transparent}}
    .row-new td{animation:rowIn 0.6s ease forwards}

    @media(max-width:992px){
      .sidebar{transform:translateX(-100%)}
      .sidebar.open{transform:translateX(0)}
      .main-content{margin-left:0}
      .stat-grid{grid-template-columns:repeat(2,1fr)}
      .hamburger{display:flex}
      .form-row{grid-template-columns:1fr}
      .property-selector{grid-template-columns:1fr}
      .detail-hero-stats{grid-template-columns:repeat(3,1fr)}
      .detail-info-grid{grid-template-columns:1fr}
    }
    @media(max-width:576px){.stat-grid{grid-template-columns:1fr}}
  </style>
</head>
<body>

<!-- SIDEBAR OVERLAY -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <a href="#"><i class="fas fa-hexagon me-2" style="color:var(--gold);font-size:0.7em"></i>Hive<span>.</span></a>
  </div>
  <div class="sidebar-user">
    <div class="user-avatar">AK</div>
    <div>
      <div class="user-name">Ahmed Khan</div>
      <div class="user-role">Investor</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <div class="nav-item active"><a href="#" onclick="closeSidebar()"><i class="fas fa-th-large"></i>Overview</a></div>
    <div class="nav-item"><a href="#" onclick="openMyInvestments();closeSidebar()"><i class="fas fa-building"></i>My Investments</a></div>
    <div class="nav-item"><a href="#" onclick="openBrowseProperties();closeSidebar()"><i class="fas fa-search"></i>Browse Properties</a></div>
    <div class="nav-section">Reports</div>
    <div class="nav-item"><a href="#" onclick="openProfitReports();closeSidebar()"><i class="fas fa-chart-pie"></i>Profit Reports</a></div>
    <div class="nav-item"><a href="#" onclick="openDocuments();closeSidebar()"><i class="fas fa-file-invoice"></i>Documents</a></div>
    <div class="nav-item"><a href="#" onclick="openSecurity();closeSidebar()"><i class="fas fa-shield-halved"></i>Security (Cheques) <span class="nav-badge">2</span></a></div>
    <div class="nav-section">Account</div>
    <div class="nav-item"><a href="#" onclick="openProfile();closeSidebar()"><i class="fas fa-user-circle"></i>My Profile</a></div>
    <div class="nav-item"><a href="#" onclick="openNotifPanel();closeSidebar()"><i class="fas fa-bell"></i>Notifications <span class="nav-badge" id="notifBadge">3</span></a></div>
    <div class="nav-item"><a href="#" onclick="openExitPlans();closeSidebar()"><i class="fas fa-door-open"></i>Exit Plans</a></div>
  </nav>
  <div class="sidebar-footer">
    <a href="#" class="logout-btn" onclick="confirmLogout()"><i class="fas fa-sign-out-alt"></i>Sign Out</a>
  </div>
</aside>

<!-- MAIN -->
<div class="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <div class="hamburger" onclick="toggleSidebar()"><span></span><span></span><span></span></div>
      <div class="topbar-title">Investor Dashboard</div>
    </div>
    <div class="topbar-actions">
      <div class="topbar-icon" title="Notifications" onclick="openNotifPanel()">
        <i class="fas fa-bell" style="font-size:0.85rem"></i>
        <span class="notif-dot" id="notifDot"></span>
      </div>
      <div class="topbar-icon" title="Settings" onclick="openSettings()">
        <i class="fas fa-cog" style="font-size:0.85rem"></i>
      </div>
      <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--dark);font-size:0.75rem;cursor:pointer" onclick="openProfile()">AK</div>
    </div>
  </div>

  <div class="page-body">
    <!-- WELCOME -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
      <div>
        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:#FAFAF8;margin-bottom:0.2rem">Good evening, Ahmed.</h2>
        <p style="color:var(--text-muted);font-size:0.85rem">Here's an overview of your investment portfolio.</p>
      </div>
      <button onclick="openInvestModal()" style="background:var(--gold);color:var(--dark);border:none;padding:0.6rem 1.4rem;border-radius:4px;font-weight:700;font-size:0.8rem;letter-spacing:0.05em;text-transform:uppercase;cursor:pointer;transition:all 0.2s" onmouseover="this.style.background='var(--gold-light)'" onmouseout="this.style.background='var(--gold)'">
        <i class="fas fa-plus me-2"></i>New Investment
      </button>
    </div>

    <!-- STATS -->
    <div class="stat-grid">
      <div class="stat-card" onclick="openMyInvestments()" style="cursor:pointer">
        <div class="stat-card-label">Total Invested</div>
        <div class="stat-card-value" id="statTotalInvested">₨ 3.2M</div>
        <div class="stat-card-change change-up"><i class="fas fa-arrow-up"></i>+₨500K this year</div>
      </div>
      <div class="stat-card" onclick="openProfitReports()" style="cursor:pointer">
        <div class="stat-card-label">Estimated Profit</div>
        <div class="stat-card-value" style="color:var(--gold)" id="statEstProfit">₨ 768K</div>
        <div class="stat-card-change change-up"><i class="fas fa-arrow-up"></i>24% avg. ROI</div>
      </div>
      <div class="stat-card" onclick="openMyInvestments()" style="cursor:pointer">
        <div class="stat-card-label">Active Projects</div>
        <div class="stat-card-value" id="statActiveProjects">2</div>
        <div class="stat-card-change change-neutral" id="statActiveNote">1 under construction</div>
      </div>
      <div class="stat-card" onclick="openSecurity()" style="cursor:pointer">
        <div class="stat-card-label">Capital Secured</div>
        <div class="stat-card-value" style="color:var(--green)">100%</div>
        <div class="stat-card-change change-neutral"><i class="fas fa-shield-halved"></i>&nbsp;Cheque-backed</div>
      </div>
    </div>

    <!-- ROW 1 -->
    <div class="row g-3 mb-3">
      <div class="col-lg-8">
        <div class="card-hive h-100">
          <div class="card-hive-header">
            <div class="card-hive-title">My Investments</div>
            <a href="#" onclick="openMyInvestments()" style="font-size:0.78rem;color:var(--gold);text-decoration:none">View All <i class="fas fa-arrow-right ms-1"></i></a>
          </div>
          <div style="overflow-x:auto">
            <table class="hive-table">
              <thead>
                <tr><th>Property</th><th>Invested</th><th>Share %</th><th>Est. Profit</th><th>Status</th><th>Action</th></tr>
              </thead>
              <tbody id="investmentsTableBody">
                <tr>
                  <td><div style="font-weight:600;color:#FAFAF8">Gulberg Heights</div><div style="font-size:0.72rem;color:var(--text-muted)">Lahore</div></td>
                  <td style="color:var(--gold);font-weight:600">₨ 1.8M</td>
                  <td>56%</td>
                  <td style="color:var(--green)">₨ 432K</td>
                  <td><span class="badge-status badge-active"><i class="fas fa-circle" style="font-size:0.4rem"></i>Active</span></td>
                  <td><a href="#" onclick="openPropertyDetail('gulberg')" style="color:var(--gold);font-size:0.78rem;text-decoration:none">Details</a></td>
                </tr>
                <tr>
                  <td><div style="font-weight:600;color:#FAFAF8">Blue Area Residencia</div><div style="font-size:0.72rem;color:var(--text-muted)">Islamabad</div></td>
                  <td style="color:var(--gold);font-weight:600">₨ 1.4M</td>
                  <td>38%</td>
                  <td style="color:var(--green)">₨ 336K</td>
                  <td><span class="badge-status badge-pending"><i class="fas fa-circle" style="font-size:0.4rem"></i>Pending Sale</span></td>
                  <td><a href="#" onclick="openPropertyDetail('blue')" style="color:var(--gold);font-size:0.78rem;text-decoration:none">Details</a></td>
                </tr>
                <tr>
                  <td><div style="font-weight:600;color:#FAFAF8">DHA Phase 9 Villa</div><div style="font-size:0.72rem;color:var(--text-muted)">Lahore</div></td>
                  <td style="color:var(--text-muted);font-weight:600">₨ 600K</td>
                  <td>19%</td>
                  <td style="color:var(--green)">₨ 144K</td>
                  <td><span class="badge-status badge-completed"><i class="fas fa-check" style="font-size:0.55rem"></i>Distributed</span></td>
                  <td><a href="#" onclick="openReceiptModal('DHA Phase 9 Villa','Lahore','600000','144000','2024-08-15','Bank Transfer')" style="color:var(--gold);font-size:0.78rem;text-decoration:none">Receipt</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card-hive h-100">
          <div class="card-hive-header"><div class="card-hive-title">Profit Distribution</div></div>
          <div class="card-hive-body">
            <div class="mini-donut-wrap">
              <div class="mini-donut"></div>
              <div style="display:flex;gap:1.5rem">
                <div style="display:flex;align-items:center;gap:0.4rem;font-size:0.78rem;color:var(--text-muted)"><div style="width:10px;height:10px;border-radius:50%;background:var(--gold)"></div>You (75%)</div>
                <div style="display:flex;align-items:center;gap:0.4rem;font-size:0.78rem;color:var(--text-muted)"><div style="width:10px;height:10px;border-radius:50%;background:var(--dark-4);border:1px solid #444"></div>Hive (25%)</div>
              </div>
            </div>
            <div style="margin-top:1.2rem;padding-top:1.2rem;border-top:1px solid rgba(201,168,76,0.08)">
              <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem"><span style="font-size:0.78rem;color:var(--text-muted)">Total Profit Pool</span><span style="font-size:0.82rem;color:#FAFAF8;font-weight:600">₨ 1.024M</span></div>
              <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem"><span style="font-size:0.78rem;color:var(--text-muted)">Your Share (75%)</span><span style="font-size:0.82rem;color:var(--green);font-weight:600">₨ 768K</span></div>
              <div style="display:flex;justify-content:space-between"><span style="font-size:0.78rem;color:var(--text-muted)">Hive Share (25%)</span><span style="font-size:0.82rem;color:var(--text-muted)">₨ 256K</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ROW 2 -->
    <div class="row g-3">
      <div class="col-lg-4">
        <div class="card-hive">
          <div class="card-hive-header">
            <div class="card-hive-title">Property Status</div>
            <a href="#" onclick="openBrowseProperties()" style="font-size:0.78rem;color:var(--gold);text-decoration:none">Browse More</a>
          </div>
          <div class="card-hive-body" id="propertyStatusList">
            <div class="property-mini" onclick="openPropertyDetail('gulberg')">
              <div class="property-mini-title">Gulberg Heights — Unit 12</div>
              <div class="property-mini-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.7rem"></i> Gulberg III, Lahore</div>
              <div style="display:flex;justify-content:space-between;font-size:0.72rem;color:var(--text-muted);margin-bottom:0.3rem"><span>Construction</span><span style="color:var(--gold)">72%</span></div>
              <div class="hive-mini-progress"><div class="hive-mini-bar" style="width:0%" data-width="72%"></div></div>
            </div>
            <div class="property-mini" onclick="openPropertyDetail('blue')">
              <div class="property-mini-title">Blue Area Residencia</div>
              <div class="property-mini-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.7rem"></i> Blue Area, Islamabad</div>
              <div style="display:flex;justify-content:space-between;font-size:0.72rem;color:var(--text-muted);margin-bottom:0.3rem"><span>Awaiting Sale</span><span style="color:#2ECC71">Ready</span></div>
              <div class="hive-mini-progress"><div class="hive-mini-bar" style="width:0%;background:linear-gradient(90deg,#27ae60,#2ecc71)" data-width="100%"></div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card-hive">
          <div class="card-hive-header">
            <div class="card-hive-title">Notifications</div>
            <span style="font-size:0.72rem;color:var(--gold);background:rgba(201,168,76,0.1);padding:0.2rem 0.6rem;border-radius:2px;cursor:pointer" id="notifCount" onclick="openNotifPanel()">3 New</span>
          </div>
          <div class="card-hive-body" id="notifList">
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(46,204,113,0.1);color:#2ECC71"><i class="fas fa-check-circle" style="font-size:0.9rem"></i></div>
              <div><div class="notif-text">Blue Area Residencia is ready for sale listing.</div><div class="notif-time">2 hours ago</div></div>
            </div>
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(201,168,76,0.1);color:var(--gold)"><i class="fas fa-hard-hat" style="font-size:0.85rem"></i></div>
              <div><div class="notif-text">Gulberg Heights construction reached 72% — foundation complete.</div><div class="notif-time">1 day ago</div></div>
            </div>
            <div class="notif-item">
              <div class="notif-icon" style="background:rgba(201,168,76,0.08);color:var(--gold)"><i class="fas fa-file-invoice-dollar" style="font-size:0.85rem"></i></div>
              <div><div class="notif-text">Monthly profit report for November is available.</div><div class="notif-time">3 days ago</div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card-hive">
          <div class="card-hive-header"><div class="card-hive-title">Exit Plan Options</div><a href="#" onclick="openExitPlans()" style="font-size:0.78rem;color:var(--gold);text-decoration:none">Learn More</a></div>
          <div class="card-hive-body">
            <div class="exit-option" style="cursor:pointer" onclick="openExitPlans()">
              <div class="exit-num">I</div>
              <div><div class="exit-title" style="color:var(--green)">Home Sold (&lt;1 Year)</div><div class="exit-desc">Investment + 75% profit distributed immediately upon sale.</div></div>
            </div>
            <div class="exit-option" style="cursor:pointer" onclick="openExitPlans()">
              <div class="exit-num">II</div>
              <div><div class="exit-title" style="color:var(--gold)">Not Sold in 1 Year</div><div class="exit-desc">Investment returned + profit based on current market value.</div></div>
            </div>
            <div class="exit-option" style="cursor:pointer" onclick="openExitPlans()">
              <div class="exit-num">III</div>
              <div><div class="exit-title">Early Withdrawal</div><div class="exit-desc">Only original investment returned. No profit share.</div></div>
            </div>
            <div class="exit-option" style="border-color:rgba(46,204,113,0.15);cursor:pointer" onclick="openExitPlans()">
              <div class="exit-num">IV</div>
              <div><div class="exit-title" style="color:var(--green)">Sale at a Loss</div><div class="exit-desc">Full original investment returned via cheque. Hive bears the loss.</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ==================== ALL MODALS ==================== -->

<!-- 1. NEW INVESTMENT MODAL -->
<div class="hive-modal-backdrop" id="investModal" onclick="backdropClose(event,'investModal')">
  <div class="hive-modal" id="investModalBox">
    <div class="hive-modal-header">
      <div>
        <div class="hive-modal-title">New Investment</div>
        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem" id="stepSubtitle">Step 1 of 3 — Choose Property</div>
      </div>
      <div class="hive-modal-close" onclick="closeModal('investModal')"><i class="fas fa-times"></i></div>
    </div>
    <div style="padding:1.2rem 1.8rem 0">
      <div class="step-indicator">
        <div style="display:flex;flex-direction:column;align-items:center"><div class="step-dot active" id="s1">1</div><div class="step-label">Property</div></div>
        <div class="step-line" id="line1"></div>
        <div style="display:flex;flex-direction:column;align-items:center"><div class="step-dot" id="s2">2</div><div class="step-label">Details</div></div>
        <div class="step-line" id="line2"></div>
        <div style="display:flex;flex-direction:column;align-items:center"><div class="step-dot" id="s3">3</div><div class="step-label">Confirm</div></div>
      </div>
    </div>
    <div class="hive-modal-body" id="modalBody">
      <div id="step1">
        <div class="form-group">
          <div class="form-label">Select Property</div>
          <div class="property-selector" id="propSelector">
            <div class="prop-card" onclick="selectProp(this,'Gulberg Heights','Lahore','3200000','44% share available')"><div class="prop-card-name">Gulberg Heights</div><div class="prop-card-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Gulberg III, Lahore</div><div class="prop-card-avail">44% share available</div></div>
            <div class="prop-card" onclick="selectProp(this,'Blue Area Residencia','Islamabad','3800000','Pending sale')"><div class="prop-card-name">Blue Area Residencia</div><div class="prop-card-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Blue Area, Islamabad</div><div class="prop-card-avail" style="color:var(--text-muted)">Pending sale</div></div>
            <div class="prop-card" onclick="selectProp(this,'Bahria Enclave Block C','Islamabad','1900000','New — 100% available')"><div class="prop-card-name">Bahria Enclave Block C</div><div class="prop-card-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Bahria Enclave, Islamabad</div><div class="prop-card-avail">New — 100% available</div></div>
            <div class="prop-card" onclick="selectProp(this,'Johar Town Apartments','Lahore','1200000','62% share available')"><div class="prop-card-name">Johar Town Apartments</div><div class="prop-card-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Johar Town, Lahore</div><div class="prop-card-avail">62% share available</div></div>
          </div>
          <div id="propError" style="font-size:0.75rem;color:var(--red);margin-top:0.4rem;display:none"><i class="fas fa-exclamation-circle me-1"></i>Please select a property.</div>
        </div>
      </div>
      <div id="step2" style="display:none">
        <div class="form-row">
          <div class="form-group"><label class="form-label">Investment Amount (₨)</label><div class="input-prefix"><span class="input-prefix-icon">₨</span><input type="number" class="form-input" id="investAmount" placeholder="e.g. 500000" min="100000" oninput="calcEstProfit()"></div><div style="font-size:0.7rem;color:var(--text-muted);margin-top:0.3rem">Minimum: ₨ 100,000</div></div>
          <div class="form-group"><label class="form-label">Share % (auto)</label><input type="text" class="form-input" id="sharePercent" readonly placeholder="— %" style="color:var(--gold)"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Investment Date</label><input type="date" class="form-input" id="investDate"></div>
          <div class="form-group"><label class="form-label">Payment Method</label><select class="form-select form-input" id="payMethod"><option value="">Select method</option><option>Bank Transfer</option><option>Cheque</option><option>Cash (with receipt)</option><option>RAAST Transfer</option></select></div>
        </div>
        <div class="form-group"><label class="form-label">Notes (optional)</label><textarea class="form-textarea form-input" id="investNotes" placeholder="Any special instructions..."></textarea></div>
        <div style="background:rgba(201,168,76,0.05);border:1px solid rgba(201,168,76,0.12);border-radius:4px;padding:0.9rem;font-size:0.8rem;color:var(--text-muted);display:flex;gap:0.6rem"><i class="fas fa-circle-info" style="color:var(--gold);margin-top:2px;flex-shrink:0"></i><div>Your capital is <strong style="color:#FAFAF8">100% secured</strong> via a post-dated cheque held in escrow. Estimated ROI is 24%.</div></div>
        <div id="step2Error" style="font-size:0.75rem;color:var(--red);margin-top:0.8rem;display:none"><i class="fas fa-exclamation-circle me-1"></i><span id="step2ErrMsg"></span></div>
      </div>
      <div id="step3" style="display:none">
        <div style="margin-bottom:1rem;font-size:0.82rem;color:var(--text-muted)">Please review your investment details before confirming.</div>
        <div class="summary-box" id="summaryContent"></div>
        <div style="margin-top:1.2rem;font-size:0.78rem;color:var(--text-muted);display:flex;gap:0.5rem;align-items:flex-start"><input type="checkbox" id="termsCheck" style="margin-top:2px;accent-color:var(--gold)"><label for="termsCheck" style="cursor:pointer">I agree to the <a href="#" onclick="openExitPlans()" style="color:var(--gold);text-decoration:none">Investment Terms & Conditions</a> and confirm all details are correct.</label></div>
        <div id="step3Error" style="font-size:0.75rem;color:var(--red);margin-top:0.5rem;display:none"><i class="fas fa-exclamation-circle me-1"></i>Please accept the terms.</div>
      </div>
      <div id="stepSuccess" style="display:none">
        <div class="success-state">
          <div class="success-icon"><i class="fas fa-check"></i></div>
          <div class="success-title">Investment Added!</div>
          <div class="success-sub" id="successMsg"></div>
        </div>
      </div>
    </div>
    <div class="hive-modal-footer" id="modalFooter">
      <button class="btn-hive-ghost" id="btnBack" onclick="prevStep()" style="display:none"><i class="fas fa-arrow-left me-2"></i>Back</button>
      <div style="margin-left:auto;display:flex;gap:0.7rem">
        <button class="btn-hive-ghost" onclick="closeModal('investModal')" id="btnCancel">Cancel</button>
        <button class="btn-hive-primary" id="btnNext" onclick="nextStep()">Next <i class="fas fa-arrow-right ms-2"></i></button>
      </div>
    </div>
  </div>
</div>

<!-- 2. PROPERTY DETAIL MODAL -->
<div class="hive-modal-backdrop" id="propertyDetailModal" onclick="backdropClose(event,'propertyDetailModal')">
  <div class="hive-modal wide">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title" id="detailModalTitle">Property Detail</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem" id="detailModalSub">Full investment overview</div></div>
      <div class="hive-modal-close" onclick="closeModal('propertyDetailModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body" id="propertyDetailBody"></div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="closeModal('propertyDetailModal')"><i class="fas fa-times me-2"></i>Close</button>
      <button class="btn-hive-primary" onclick="closeModal('propertyDetailModal');openInvestModal()"><i class="fas fa-plus me-2"></i>Invest More</button>
    </div>
  </div>
</div>

<!-- 3. NOTIFICATIONS PANEL -->
<div class="hive-modal-backdrop" id="notifPanelModal" onclick="backdropClose(event,'notifPanelModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Notifications</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Your recent updates</div></div>
      <div class="hive-modal-close" onclick="closeModal('notifPanelModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body" id="notifPanelBody"></div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="markAllRead()"><i class="fas fa-check-double me-2"></i>Mark All Read</button>
      <button class="btn-hive-primary" onclick="closeModal('notifPanelModal')">Done</button>
    </div>
  </div>
</div>

<!-- 4. SETTINGS MODAL -->
<div class="hive-modal-backdrop" id="settingsModal" onclick="backdropClose(event,'settingsModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Settings</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Manage your preferences</div></div>
      <div class="hive-modal-close" onclick="closeModal('settingsModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div class="settings-section">
        <div class="settings-title">Notifications</div>
        <div class="settings-row"><div class="settings-row-info"><div class="settings-row-label">Email Notifications</div><div class="settings-row-desc">Receive investment updates via email</div></div><label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
        <div class="settings-row"><div class="settings-row-info"><div class="settings-row-label">SMS Alerts</div><div class="settings-row-desc">Get SMS for major portfolio changes</div></div><label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
        <div class="settings-row"><div class="settings-row-info"><div class="settings-row-label">Monthly Reports</div><div class="settings-row-desc">Auto-generate monthly profit reports</div></div><label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
        <div class="settings-row"><div class="settings-row-info"><div class="settings-row-label">Marketing Emails</div><div class="settings-row-desc">New property listings and offers</div></div><label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label></div>
      </div>
      <div class="settings-section">
        <div class="settings-title">Security</div>
        <div class="settings-row"><div class="settings-row-info"><div class="settings-row-label">Two-Factor Authentication</div><div class="settings-row-desc">Add an extra layer of security</div></div><label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label></div>
        <div class="settings-row"><div class="settings-row-info"><div class="settings-row-label">Login Alerts</div><div class="settings-row-desc">Notify on new device logins</div></div><label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label></div>
      </div>
      <div class="settings-section">
        <div class="settings-title">Display</div>
        <div class="settings-row"><div class="settings-row-info"><div class="settings-row-label">Currency Display</div><div class="settings-row-desc">Format for currency values</div></div><select class="form-select form-input" style="width:auto;font-size:0.82rem"><option>PKR (₨)</option><option>USD ($)</option></select></div>
      </div>
    </div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="closeModal('settingsModal')">Cancel</button>
      <button class="btn-hive-primary" onclick="showToast('Settings Saved','Your preferences have been updated.');closeModal('settingsModal')"><i class="fas fa-save me-2"></i>Save Changes</button>
    </div>
  </div>
</div>

<!-- 5. DOCUMENTS MODAL -->
<div class="hive-modal-backdrop" id="documentsModal" onclick="backdropClose(event,'documentsModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Documents</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Your investment documents</div></div>
      <div class="hive-modal-close" onclick="closeModal('documentsModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div style="margin-bottom:1rem;display:flex;gap:0.5rem;flex-wrap:wrap">
        <span style="font-size:0.72rem;padding:0.2rem 0.7rem;border-radius:2px;background:rgba(201,168,76,0.12);color:var(--gold);cursor:pointer">All</span>
        <span style="font-size:0.72rem;padding:0.2rem 0.7rem;border-radius:2px;background:var(--dark-3);color:var(--text-muted);cursor:pointer">Contracts</span>
        <span style="font-size:0.72rem;padding:0.2rem 0.7rem;border-radius:2px;background:var(--dark-3);color:var(--text-muted);cursor:pointer">Reports</span>
        <span style="font-size:0.72rem;padding:0.2rem 0.7rem;border-radius:2px;background:var(--dark-3);color:var(--text-muted);cursor:pointer">Receipts</span>
      </div>
      <div class="doc-item" onclick="showToast('Downloading...','Investment_Contract_Gulberg.pdf')"><div class="doc-icon pdf"><i class="fas fa-file-pdf"></i></div><div><div class="doc-name">Investment Contract — Gulberg Heights</div><div class="doc-meta">PDF • 1.2 MB • Signed 15 Jan 2024</div></div><div class="doc-download"><i class="fas fa-download"></i></div></div>
      <div class="doc-item" onclick="showToast('Downloading...','Investment_Contract_BlueArea.pdf')"><div class="doc-icon pdf"><i class="fas fa-file-pdf"></i></div><div><div class="doc-name">Investment Contract — Blue Area Residencia</div><div class="doc-meta">PDF • 0.9 MB • Signed 3 Mar 2024</div></div><div class="doc-download"><i class="fas fa-download"></i></div></div>
      <div class="doc-item" onclick="showToast('Downloading...','Profit_Report_Nov2024.pdf')"><div class="doc-icon pdf"><i class="fas fa-file-pdf"></i></div><div><div class="doc-name">Profit Report — November 2024</div><div class="doc-meta">PDF • 0.4 MB • Generated 1 Dec 2024</div></div><div class="doc-download"><i class="fas fa-download"></i></div></div>
      <div class="doc-item" onclick="showToast('Downloading...','Receipt_DHA_Villa.pdf')"><div class="doc-icon pdf"><i class="fas fa-file-pdf"></i></div><div><div class="doc-name">Receipt — DHA Phase 9 Villa</div><div class="doc-meta">PDF • 0.2 MB • Issued 15 Aug 2024</div></div><div class="doc-download"><i class="fas fa-download"></i></div></div>
      <div class="doc-item" onclick="showToast('Downloading...','Portfolio_Summary_Q3.xlsx')"><div class="doc-icon xls"><i class="fas fa-file-excel"></i></div><div><div class="doc-name">Portfolio Summary — Q3 2024</div><div class="doc-meta">XLSX • 0.1 MB • Generated 1 Oct 2024</div></div><div class="doc-download"><i class="fas fa-download"></i></div></div>
    </div>
    <div class="hive-modal-footer">
      <span style="font-size:0.78rem;color:var(--text-muted)">5 documents</span>
      <button class="btn-hive-primary" onclick="showToast('Downloading All','Preparing your documents as ZIP...');closeModal('documentsModal')"><i class="fas fa-download me-2"></i>Download All</button>
    </div>
  </div>
</div>

<!-- 6. SECURITY / CHEQUES MODAL -->
<div class="hive-modal-backdrop" id="securityModal" onclick="backdropClose(event,'securityModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Security — Cheques</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Post-dated cheques held in escrow</div></div>
      <div class="hive-modal-close" onclick="closeModal('securityModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div style="background:rgba(46,204,113,0.05);border:1px solid rgba(46,204,113,0.15);border-radius:4px;padding:1rem;margin-bottom:1.5rem;display:flex;gap:0.8rem"><i class="fas fa-shield-halved" style="color:var(--green);margin-top:2px;font-size:1.1rem;flex-shrink:0"></i><div><div style="font-size:0.88rem;font-weight:600;color:#FAFAF8;margin-bottom:0.2rem">100% Capital Protection</div><div style="font-size:0.78rem;color:var(--text-muted);line-height:1.6">All your investments are backed by post-dated cheques held securely in escrow. In any scenario, your principal investment is fully protected.</div></div></div>
      <div class="cheque-detail-card">
        <div class="cheque-bank">Bank Alfalah — Post-dated Cheque</div>
        <div class="cheque-amount-big">₨ 1,800,000</div>
        <div class="cheque-property">Gulberg Heights — Unit 12, Lahore</div>
        <div class="cheque-badges"><span class="cheque-badge held">Held in Escrow</span><span class="cheque-badge secured">Capital Secured</span><span class="cheque-badge postdated">Post-dated: Jan 2026</span></div>
      </div>
      <div class="cheque-detail-card">
        <div class="cheque-bank">Meezan Bank — Post-dated Cheque</div>
        <div class="cheque-amount-big">₨ 1,400,000</div>
        <div class="cheque-property">Blue Area Residencia, Islamabad</div>
        <div class="cheque-badges"><span class="cheque-badge held">Held in Escrow</span><span class="cheque-badge secured">Capital Secured</span><span class="cheque-badge postdated">Post-dated: Mar 2026</span></div>
      </div>
      <div style="text-align:center;padding:0.8rem;font-size:0.78rem;color:var(--text-muted)"><i class="fas fa-lock me-1" style="color:var(--gold)"></i>Cheques are held by a licensed escrow agent. Contact Hive to request cheque verification.</div>
    </div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="closeModal('securityModal')">Close</button>
      <button class="btn-hive-primary" onclick="showToast('Request Sent','Our team will contact you within 24 hours.');closeModal('securityModal')"><i class="fas fa-envelope me-2"></i>Request Verification</button>
    </div>
  </div>
</div>

<!-- 7. PROFIT REPORTS MODAL -->
<div class="hive-modal-backdrop" id="profitReportsModal" onclick="backdropClose(event,'profitReportsModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Profit Reports</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Monthly performance overview</div></div>
      <div class="hive-modal-close" onclick="closeModal('profitReportsModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.8rem;margin-bottom:1.5rem">
        <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;text-align:center"><div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.4rem">Total Earned</div><div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--green)">₨ 768K</div></div>
        <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;text-align:center"><div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.4rem">Avg. ROI</div><div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--gold)">24%</div></div>
        <div style="background:var(--dark-3);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;text-align:center"><div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);margin-bottom:0.4rem">Best Month</div><div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:#FAFAF8">Nov</div></div>
      </div>
      <div id="reportsList">
        <div class="report-month" onclick="showToast('Opening Report','November 2024 report loaded.')"><div class="report-month-header"><span class="report-month-name">November 2024</span><span class="report-month-profit">+₨ 145K</span></div><div class="report-bars"><div class="report-bar" style="height:40%"></div><div class="report-bar" style="height:55%"></div><div class="report-bar" style="height:70%"></div><div class="report-bar highlight" style="height:100%"></div><div class="report-bar" style="height:80%"></div></div></div>
        <div class="report-month" onclick="showToast('Opening Report','October 2024 report loaded.')"><div class="report-month-header"><span class="report-month-name">October 2024</span><span class="report-month-profit">+₨ 128K</span></div><div class="report-bars"><div class="report-bar" style="height:50%"></div><div class="report-bar highlight" style="height:80%"></div><div class="report-bar" style="height:65%"></div><div class="report-bar" style="height:70%"></div><div class="report-bar" style="height:45%"></div></div></div>
        <div class="report-month" onclick="showToast('Opening Report','September 2024 report loaded.')"><div class="report-month-header"><span class="report-month-name">September 2024</span><span class="report-month-profit">+₨ 112K</span></div><div class="report-bars"><div class="report-bar" style="height:60%"></div><div class="report-bar" style="height:45%"></div><div class="report-bar highlight" style="height:90%"></div><div class="report-bar" style="height:55%"></div><div class="report-bar" style="height:40%"></div></div></div>
        <div class="report-month" onclick="showToast('Opening Report','August 2024 report loaded.')"><div class="report-month-header"><span class="report-month-name">August 2024</span><span class="report-month-profit" style="color:var(--text-muted)">DHA Distributed</span></div><div class="report-bars"><div class="report-bar" style="height:70%"></div><div class="report-bar" style="height:50%"></div><div class="report-bar" style="height:60%"></div><div class="report-bar highlight" style="height:85%"></div><div class="report-bar" style="height:30%"></div></div></div>
      </div>
    </div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="closeModal('profitReportsModal')">Close</button>
      <button class="btn-hive-primary" onclick="showToast('Downloading','Full report PDF is being prepared...');closeModal('profitReportsModal')"><i class="fas fa-download me-2"></i>Export All Reports</button>
    </div>
  </div>
</div>

<!-- 8. PROFILE MODAL -->
<div class="hive-modal-backdrop" id="profileModal" onclick="backdropClose(event,'profileModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">My Profile</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Manage your account</div></div>
      <div class="hive-modal-close" onclick="closeModal('profileModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div style="text-align:center;margin-bottom:1.5rem">
        <div class="profile-avatar-big">AK</div>
        <div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:#FAFAF8">Ahmed Khan</div>
        <div style="font-size:0.78rem;color:var(--gold);margin-top:0.2rem">Premium Investor</div>
      </div>
      <div class="profile-tabs">
        <div class="profile-tab active" onclick="switchProfileTab(this,'profileInfo')">Personal Info</div>
        <div class="profile-tab" onclick="switchProfileTab(this,'profileBank')">Bank Details</div>
        <div class="profile-tab" onclick="switchProfileTab(this,'profileActivity')">Activity</div>
      </div>
      <div id="profileInfo">
        <div class="form-row">
          <div class="form-group"><label class="form-label">Full Name</label><input type="text" class="form-input" value="Ahmed Khan"></div>
          <div class="form-group"><label class="form-label">CNIC</label><input type="text" class="form-input" value="35202-XXXXXXX-1"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" value="ahmed.khan@email.com"></div>
          <div class="form-group"><label class="form-label">Phone</label><input type="text" class="form-input" value="+92 300 XXXXXXX"></div>
        </div>
        <div class="form-group"><label class="form-label">Address</label><textarea class="form-textarea form-input">F-7/2, Islamabad, Pakistan</textarea></div>
      </div>
      <div id="profileBank" style="display:none">
        <div class="form-group"><label class="form-label">Bank Name</label><input type="text" class="form-input" value="Bank Alfalah"></div>
        <div class="form-group"><label class="form-label">Account Title</label><input type="text" class="form-input" value="Ahmed Khan"></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Account Number</label><input type="text" class="form-input" value="0123-XXXXXXXXXX"></div>
          <div class="form-group"><label class="form-label">IBAN</label><input type="text" class="form-input" value="PK36 ALFA XXXX XXXX XXXX"></div>
        </div>
      </div>
      <div id="profileActivity" style="display:none">
        <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:1rem">Recent account activity</div>
        <div class="notif-item"><div class="notif-icon" style="background:rgba(46,204,113,0.1);color:var(--green)"><i class="fas fa-sign-in-alt"></i></div><div><div class="notif-text">Login from Islamabad (Mobile)</div><div class="notif-time">Today, 7:32 PM</div></div></div>
        <div class="notif-item"><div class="notif-icon" style="background:rgba(201,168,76,0.1);color:var(--gold)"><i class="fas fa-file-alt"></i></div><div><div class="notif-text">Contract downloaded — Gulberg Heights</div><div class="notif-time">Yesterday, 3:15 PM</div></div></div>
        <div class="notif-item"><div class="notif-icon" style="background:rgba(52,152,219,0.1);color:#3498db"><i class="fas fa-sign-in-alt"></i></div><div><div class="notif-text">Login from Lahore (Desktop)</div><div class="notif-time">3 days ago</div></div></div>
      </div>
    </div>
    <div class="hive-modal-footer">
      <button class="btn-hive-danger" onclick="confirmLogout()"><i class="fas fa-sign-out-alt me-2"></i>Sign Out</button>
      <button class="btn-hive-primary" onclick="showToast('Profile Updated','Your changes have been saved.');closeModal('profileModal')"><i class="fas fa-save me-2"></i>Save Changes</button>
    </div>
  </div>
</div>

<!-- 9. EXIT PLANS MODAL -->
<div class="hive-modal-backdrop" id="exitPlansModal" onclick="backdropClose(event,'exitPlansModal')">
  <div class="hive-modal wide">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Exit Plan Options</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Understanding your exit scenarios</div></div>
      <div class="hive-modal-close" onclick="closeModal('exitPlansModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div style="background:rgba(201,168,76,0.04);border:1px solid rgba(201,168,76,0.1);border-radius:4px;padding:1rem;margin-bottom:1.5rem;font-size:0.82rem;color:var(--text-muted);line-height:1.7">Hive guarantees your principal investment under all exit scenarios. Below are the four possible exit routes and what each means for your returns.</div>
      <div class="exit-detail-card" style="border-color:rgba(46,204,113,0.15)">
        <div class="exit-detail-num">I</div>
        <div class="exit-detail-title" style="color:var(--green)">Home Sold Within 1 Year</div>
        <div class="exit-detail-desc">The best scenario. If the property is sold within one year of your investment, you receive your full principal back plus your share of the profit (75% of the sale profit).</div>
        <div class="exit-detail-conditions">
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--green)"></i>Full principal returned</div>
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--green)"></i>75% of sale profit distributed</div>
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--green)"></i>Payment within 7 business days of sale</div>
        </div>
      </div>
      <div class="exit-detail-card" style="border-color:rgba(201,168,76,0.15)">
        <div class="exit-detail-num">II</div>
        <div class="exit-detail-title" style="color:var(--gold)">Property Not Sold Within 1 Year</div>
        <div class="exit-detail-desc">If the property isn't sold within 12 months, Hive returns your investment + profit calculated on the current market valuation of the property at the 1-year mark.</div>
        <div class="exit-detail-conditions">
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--gold)"></i>Full principal returned</div>
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--gold)"></i>Profit based on market valuation</div>
          <div class="exit-condition"><i class="fas fa-info-circle" style="color:var(--text-muted)"></i>Valuation done by independent appraiser</div>
        </div>
      </div>
      <div class="exit-detail-card">
        <div class="exit-detail-num">III</div>
        <div class="exit-detail-title">Early Withdrawal</div>
        <div class="exit-detail-desc">If you need to exit before the property is sold, only your original investment amount is returned. No profit share is given as the investment cycle hasn't completed.</div>
        <div class="exit-detail-conditions">
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--green)"></i>Full principal returned</div>
          <div class="exit-condition"><i class="fas fa-times" style="color:var(--red)"></i>No profit share</div>
          <div class="exit-condition"><i class="fas fa-info-circle" style="color:var(--text-muted)"></i>30 days notice required</div>
        </div>
      </div>
      <div class="exit-detail-card" style="border-color:rgba(46,204,113,0.1)">
        <div class="exit-detail-num">IV</div>
        <div class="exit-detail-title" style="color:var(--green)">Sale at a Loss</div>
        <div class="exit-detail-desc">In the unlikely event the property sells at a loss, Hive fully bears the loss. Your original investment is returned in full via the post-dated security cheque.</div>
        <div class="exit-detail-conditions">
          <div class="exit-condition"><i class="fas fa-shield-halved" style="color:var(--green)"></i>Full principal guaranteed via cheque</div>
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--green)"></i>Zero financial loss to investor</div>
          <div class="exit-condition"><i class="fas fa-check" style="color:var(--green)"></i>Hive absorbs 100% of the loss</div>
        </div>
      </div>
    </div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="closeModal('exitPlansModal')">Close</button>
      <button class="btn-hive-primary" onclick="closeModal('exitPlansModal');openInvestModal()"><i class="fas fa-plus me-2"></i>New Investment</button>
    </div>
  </div>
</div>

<!-- 10. BROWSE PROPERTIES MODAL -->
<div class="hive-modal-backdrop" id="browsePropertiesModal" onclick="backdropClose(event,'browsePropertiesModal')">
  <div class="hive-modal wide">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Browse Properties</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Available investment opportunities</div></div>
      <div class="hive-modal-close" onclick="closeModal('browsePropertiesModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div class="browse-prop">
        <div class="browse-prop-header"><div><div class="browse-prop-name">Bahria Enclave Block C</div><div class="browse-prop-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Bahria Enclave, Islamabad</div></div><div><div class="browse-prop-price">₨ 1.9M</div><div class="browse-prop-price-lbl">Total Value</div></div></div>
        <div class="browse-prop-tags"><span class="browse-tag type">Apartment</span><span class="browse-tag avail">100% Available</span></div>
        <div class="browse-prop-footer"><span class="browse-prop-roi"><i class="fas fa-chart-line me-1"></i>Est. 22% ROI</span><button onclick="closeModal('browsePropertiesModal');openInvestModal()" class="btn-hive-primary" style="padding:0.4rem 1rem;font-size:0.75rem">Invest Now</button></div>
      </div>
      <div class="browse-prop">
        <div class="browse-prop-header"><div><div class="browse-prop-name">Johar Town Apartments</div><div class="browse-prop-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Johar Town, Lahore</div></div><div><div class="browse-prop-price">₨ 1.2M</div><div class="browse-prop-price-lbl">Total Value</div></div></div>
        <div class="browse-prop-tags"><span class="browse-tag type">Residential</span><span class="browse-tag avail">62% Available</span></div>
        <div class="browse-prop-footer"><span class="browse-prop-roi"><i class="fas fa-chart-line me-1"></i>Est. 20% ROI</span><button onclick="closeModal('browsePropertiesModal');openInvestModal()" class="btn-hive-primary" style="padding:0.4rem 1rem;font-size:0.75rem">Invest Now</button></div>
      </div>
      <div class="browse-prop">
        <div class="browse-prop-header"><div><div class="browse-prop-name">Gulberg Heights</div><div class="browse-prop-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Gulberg III, Lahore</div></div><div><div class="browse-prop-price">₨ 3.2M</div><div class="browse-prop-price-lbl">Total Value</div></div></div>
        <div class="browse-prop-tags"><span class="browse-tag type">Commercial</span><span class="browse-tag pending">44% Available</span></div>
        <div class="browse-prop-footer"><span class="browse-prop-roi"><i class="fas fa-chart-line me-1"></i>Est. 24% ROI</span><button onclick="closeModal('browsePropertiesModal');openInvestModal()" class="btn-hive-primary" style="padding:0.4rem 1rem;font-size:0.75rem">Invest Now</button></div>
      </div>
      <div class="browse-prop" style="opacity:0.5">
        <div class="browse-prop-header"><div><div class="browse-prop-name">Blue Area Residencia</div><div class="browse-prop-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.65rem"></i> Blue Area, Islamabad</div></div><div><div class="browse-prop-price">₨ 3.8M</div><div class="browse-prop-price-lbl">Total Value</div></div></div>
        <div class="browse-prop-tags"><span class="browse-tag type">Luxury</span><span class="browse-tag pending">Pending Sale</span></div>
        <div class="browse-prop-footer"><span class="browse-prop-roi" style="color:var(--text-muted)">Closed for investment</span><button class="btn-hive-ghost" style="padding:0.4rem 1rem;font-size:0.75rem" disabled>Unavailable</button></div>
      </div>
    </div>
    <div class="hive-modal-footer">
      <span style="font-size:0.78rem;color:var(--text-muted)">4 properties listed</span>
      <button class="btn-hive-ghost" onclick="closeModal('browsePropertiesModal')">Close</button>
    </div>
  </div>
</div>

<!-- 11. MY INVESTMENTS MODAL -->
<div class="hive-modal-backdrop" id="myInvestmentsModal" onclick="backdropClose(event,'myInvestmentsModal')">
  <div class="hive-modal wide">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">My Investments</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Full portfolio overview</div></div>
      <div class="hive-modal-close" onclick="closeModal('myInvestmentsModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body">
      <div style="overflow-x:auto">
        <table class="hive-table">
          <thead><tr><th>Property</th><th>Invested</th><th>Share %</th><th>Est. Profit</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <tr><td><div style="font-weight:600;color:#FAFAF8">Gulberg Heights</div><div style="font-size:0.72rem;color:var(--text-muted)">Lahore</div></td><td style="color:var(--gold);font-weight:600">₨ 1.8M</td><td>56%</td><td style="color:var(--green)">₨ 432K</td><td><span class="badge-status badge-active"><i class="fas fa-circle" style="font-size:0.4rem"></i>Active</span></td><td><a href="#" onclick="closeModal('myInvestmentsModal');openPropertyDetail('gulberg')" style="color:var(--gold);font-size:0.78rem;text-decoration:none">Details</a></td></tr>
            <tr><td><div style="font-weight:600;color:#FAFAF8">Blue Area Residencia</div><div style="font-size:0.72rem;color:var(--text-muted)">Islamabad</div></td><td style="color:var(--gold);font-weight:600">₨ 1.4M</td><td>38%</td><td style="color:var(--green)">₨ 336K</td><td><span class="badge-status badge-pending"><i class="fas fa-circle" style="font-size:0.4rem"></i>Pending Sale</span></td><td><a href="#" onclick="closeModal('myInvestmentsModal');openPropertyDetail('blue')" style="color:var(--gold);font-size:0.78rem;text-decoration:none">Details</a></td></tr>
            <tr><td><div style="font-weight:600;color:#FAFAF8">DHA Phase 9 Villa</div><div style="font-size:0.72rem;color:var(--text-muted)">Lahore</div></td><td style="color:var(--text-muted);font-weight:600">₨ 600K</td><td>19%</td><td style="color:var(--green)">₨ 144K</td><td><span class="badge-status badge-completed"><i class="fas fa-check" style="font-size:0.55rem"></i>Distributed</span></td><td><a href="#" onclick="closeModal('myInvestmentsModal');openReceiptModal('DHA Phase 9 Villa','Lahore','600000','144000','2024-08-15','Bank Transfer')" style="color:var(--gold);font-size:0.78rem;text-decoration:none">Receipt</a></td></tr>
          </tbody>
        </table>
      </div>
      <div style="margin-top:1.5rem;padding:1rem;background:var(--dark-3);border-radius:4px;border:1px solid rgba(201,168,76,0.08)">
        <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem"><span style="font-size:0.78rem;color:var(--text-muted)">Total Invested</span><span style="font-weight:700;color:var(--gold)" id="miTotal">₨ 3,800,000</span></div>
        <div style="display:flex;justify-content:space-between"><span style="font-size:0.78rem;color:var(--text-muted)">Total Est. Return</span><span style="font-weight:700;color:var(--green)">₨ 4,712,000</span></div>
      </div>
    </div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="closeModal('myInvestmentsModal')">Close</button>
      <button class="btn-hive-primary" onclick="closeModal('myInvestmentsModal');openInvestModal()"><i class="fas fa-plus me-2"></i>New Investment</button>
    </div>
  </div>
</div>

<!-- 12. RECEIPT MODAL -->
<div class="hive-modal-backdrop" id="receiptModal" onclick="backdropClose(event,'receiptModal')">
  <div class="hive-modal">
    <div class="hive-modal-header">
      <div><div class="hive-modal-title">Investment Receipt</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Official profit distribution receipt</div></div>
      <div class="hive-modal-close" onclick="closeModal('receiptModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body" id="receiptBody"></div>
    <div class="hive-modal-footer">
      <button class="btn-hive-ghost" onclick="closeModal('receiptModal')">Close</button>
      <button class="btn-hive-primary" onclick="showToast('Downloading Receipt','Receipt_DHA_Villa.pdf is being downloaded...');closeModal('receiptModal')"><i class="fas fa-download me-2"></i>Download PDF</button>
    </div>
  </div>
</div>

<!-- 13. LOGOUT CONFIRM MODAL -->
<div class="hive-modal-backdrop" id="logoutModal" onclick="backdropClose(event,'logoutModal')">
  <div class="hive-modal" style="max-width:400px">
    <div class="hive-modal-header">
      <div class="hive-modal-title">Sign Out</div>
      <div class="hive-modal-close" onclick="closeModal('logoutModal')"><i class="fas fa-times"></i></div>
    </div>
    <div class="hive-modal-body" style="text-align:center;padding:2rem">
      <div style="width:56px;height:56px;border-radius:50%;background:rgba(231,76,60,0.1);border:1px solid rgba(231,76,60,0.2);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.3rem;color:var(--red)"><i class="fas fa-sign-out-alt"></i></div>
      <div style="font-family:'Playfair Display',serif;font-size:1.1rem;color:#FAFAF8;margin-bottom:0.5rem">Are you sure?</div>
      <div style="font-size:0.83rem;color:var(--text-muted)">You'll be signed out of your Hive investor account.</div>
    </div>
    <div class="hive-modal-footer" style="justify-content:center;gap:1rem">
      <button class="btn-hive-ghost" onclick="closeModal('logoutModal')">Cancel</button>
      <button class="btn-hive-danger" onclick="showToast('Signed Out','You have been signed out successfully.');closeModal('logoutModal')"><i class="fas fa-sign-out-alt me-2"></i>Yes, Sign Out</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="hive-toast" id="hiveToast">
  <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
  <div class="toast-text"><strong id="toastTitle"></strong><span id="toastMsg"></span></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ---- Sidebar ----
function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('show');
}

// ---- Progress bars ----
window.addEventListener('load',()=>{
  setTimeout(()=>{
    document.querySelectorAll('.hive-mini-bar').forEach(bar=>{
      const w=bar.dataset.width||bar.style.width;
      bar.style.width='0';
      setTimeout(()=>bar.style.width=w,100);
    });
  },300);
});

// ---- Generic Modal Helpers ----
function openModal(id){
  document.getElementById(id).classList.add('open');
  document.body.style.overflow='hidden';
}
function closeModal(id){
  document.getElementById(id).classList.remove('open');
  document.body.style.overflow='';
}
function backdropClose(e,id){
  if(e.target===document.getElementById(id)) closeModal(id);
}

// ---- Toast ----
function showToast(title,msg){
  document.getElementById('toastTitle').textContent=title;
  document.getElementById('toastMsg').textContent=msg;
  const t=document.getElementById('hiveToast');
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),4000);
}

// ---- Format helpers ----
const fmt=n=>'₨ '+Number(n).toLocaleString('en-PK');
function formatM(n){
  if(n>=1000000) return (n/1000000).toFixed(1)+'M';
  if(n>=1000) return (n/1000).toFixed(0)+'K';
  return n;
}

// ====== PROPERTY DETAIL MODAL ======
const propertyData={
  gulberg:{
    name:'Gulberg Heights',
    unit:'Unit 12, 3rd Floor',
    city:'Gulberg III, Lahore',
    status:'Active — Under Construction',
    statusColor:'var(--gold)',
    invested:'1,800,000',
    share:'56%',
    estProfit:'432,000',
    totalReturn:'2,232,000',
    date:'15 Jan 2024',
    method:'Bank Transfer',
    progress:72,
    progressLabel:'Construction Progress',
    progressColor:'linear-gradient(90deg,var(--gold),var(--gold-light))',
    chequeBank:'Bank Alfalah',
    chequeDate:'Jan 2026',
    timeline:[
      {done:true,date:'15 Jan 2024',event:'Investment confirmed & contract signed'},
      {done:true,date:'01 Feb 2024',event:'Construction commenced — groundwork'},
      {done:true,date:'15 Apr 2024',event:'Foundation complete — 30% milestone'},
      {active:true,date:'Now (72%)',event:'Structural work ongoing — expected completion Q1 2025'},
      {done:false,date:'Q1 2025',event:'Construction complete — property ready for sale'},
      {done:false,date:'Est. Q2 2025',event:'Sale & profit distribution'},
    ]
  },
  blue:{
    name:'Blue Area Residencia',
    unit:'2 BHK, 5th Floor',
    city:'Blue Area, Islamabad',
    status:'Ready — Awaiting Sale',
    statusColor:'var(--green)',
    invested:'1,400,000',
    share:'38%',
    estProfit:'336,000',
    totalReturn:'1,736,000',
    date:'03 Mar 2024',
    method:'Cheque',
    progress:100,
    progressLabel:'Listing Status',
    progressColor:'linear-gradient(90deg,#27ae60,#2ecc71)',
    chequeBank:'Meezan Bank',
    chequeDate:'Mar 2026',
    timeline:[
      {done:true,date:'03 Mar 2024',event:'Investment confirmed & contract signed'},
      {done:true,date:'10 Mar 2024',event:'Property registration completed'},
      {done:true,date:'01 May 2024',event:'Renovation & furnishing completed'},
      {done:true,date:'15 Nov 2024',event:'Property listed for sale'},
      {active:true,date:'Now',event:'Active sale negotiations with 2 interested buyers'},
      {done:false,date:'Est. Jan 2025',event:'Sale expected — profit distribution within 7 days'},
    ]
  }
};

function openPropertyDetail(key){
  const p=propertyData[key];
  if(!p) return;
  document.getElementById('detailModalTitle').textContent=p.name;
  document.getElementById('detailModalSub').textContent=p.unit+' — '+p.city;
  document.getElementById('propertyDetailBody').innerHTML=`
    <div class="detail-hero">
      <div class="detail-hero-prop">${p.name}</div>
      <div class="detail-hero-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.75rem;margin-right:0.4rem"></i>${p.city}</div>
      <div class="detail-hero-stats">
        <div class="detail-stat"><span class="detail-stat-val" style="color:var(--gold)">${fmt(p.invested)}</span><span class="detail-stat-lbl">Invested</span></div>
        <div class="detail-stat"><span class="detail-stat-val" style="color:var(--green)">${fmt(p.estProfit)}</span><span class="detail-stat-lbl">Est. Profit</span></div>
        <div class="detail-stat"><span class="detail-stat-val">${p.share}</span><span class="detail-stat-lbl">Ownership</span></div>
      </div>
    </div>
    <div class="detail-section">
      <div class="detail-section-title"><i class="fas fa-info-circle" style="color:var(--gold)"></i>Investment Details</div>
      <div class="detail-info-grid">
        <div class="detail-info-item"><div class="detail-info-label">Status</div><div class="detail-info-val" style="color:${p.statusColor}">${p.status}</div></div>
        <div class="detail-info-item"><div class="detail-info-label">Investment Date</div><div class="detail-info-val">${p.date}</div></div>
        <div class="detail-info-item"><div class="detail-info-label">Payment Method</div><div class="detail-info-val">${p.method}</div></div>
        <div class="detail-info-item"><div class="detail-info-label">Total Projected Return</div><div class="detail-info-val" style="color:var(--green)">${fmt(p.totalReturn)}</div></div>
      </div>
    </div>
    <div class="detail-section">
      <div class="detail-section-title"><i class="fas fa-tasks" style="color:var(--gold)"></i>${p.progressLabel}</div>
      <div class="progress-bar-wrap">
        <div class="progress-label"><span>Progress</span><span>${p.progress}%</span></div>
        <div class="progress-track"><div class="progress-fill" style="width:0%;background:${p.progressColor}" id="detailProgressBar"></div></div>
        <div class="progress-note">${p.progress===100?'Property is ready. Awaiting buyer.':'Construction is on schedule. Expected completion Q1 2025.'}</div>
      </div>
    </div>
    <div class="detail-section">
      <div class="detail-section-title"><i class="fas fa-shield-halved" style="color:var(--gold)"></i>Security Cheque</div>
      <div class="cheque-card">
        <div class="cheque-icon"><i class="fas fa-file-invoice-dollar"></i></div>
        <div>
          <div class="cheque-title">${p.chequeBank} — Post-dated Cheque</div>
          <div class="cheque-sub">Held in escrow • Valid until ${p.chequeDate} • Amount: ${fmt(p.invested)}</div>
        </div>
        <span style="margin-left:auto;font-size:0.72rem;color:var(--green);font-weight:600"><i class="fas fa-check-circle me-1"></i>Secured</span>
      </div>
    </div>
    <div class="detail-section">
      <div class="detail-section-title"><i class="fas fa-timeline" style="color:var(--gold)"></i>Investment Timeline</div>
      <div class="detail-timeline">
        ${p.timeline.map(t=>`<div class="timeline-item${t.done?' done':''}${t.active?' active':''}"><div class="timeline-date">${t.date}</div><div class="timeline-event">${t.event}</div></div>`).join('')}
      </div>
    </div>
  `;
  openModal('propertyDetailModal');
  setTimeout(()=>{
    const bar=document.getElementById('detailProgressBar');
    if(bar) bar.style.width=p.progress+'%';
  },300);
}

// ====== RECEIPT MODAL ======
function openReceiptModal(property,city,invested,profit,date,method){
  const inv=Number(invested);
  const prf=Number(profit);
  const total=inv+prf;
  document.getElementById('receiptBody').innerHTML=`
    <div class="receipt-paper">
      <div class="receipt-header">
        <div class="receipt-logo">◆ Hive.</div>
        <div class="receipt-title">Investment Profit Receipt</div>
        <div style="font-size:0.75rem;color:#999;margin-top:0.5rem">Receipt #HVR-2024-${Math.floor(Math.random()*9000+1000)}</div>
      </div>
      <div class="receipt-row"><span class="label">Property</span><span class="value">${property}</span></div>
      <div class="receipt-row"><span class="label">Location</span><span class="value">${city}</span></div>
      <div class="receipt-row"><span class="label">Investment Date</span><span class="value">${date}</span></div>
      <div class="receipt-row"><span class="label">Distribution Date</span><span class="value">15 Aug 2024</span></div>
      <div class="receipt-row"><span class="label">Payment Method</span><span class="value">${method}</span></div>
      <div class="receipt-row"><span class="label">Principal Invested</span><span class="value" style="color:#C9A84C">${fmt(inv)}</span></div>
      <div class="receipt-row"><span class="label">Profit Earned (75% share)</span><span class="value" style="color:#2ECC71">${fmt(prf)}</span></div>
      <div class="receipt-row"><span class="label">Hive Commission (25%)</span><span class="value">${fmt(Math.round(prf/3))}</span></div>
      <div class="receipt-total"><span>Total Received</span><span class="value">${fmt(total)}</span></div>
      <div class="receipt-stamp">
        <div class="receipt-stamp-text">✓ Fully Distributed</div>
        <div class="receipt-note">This is an official receipt issued by Hive Real Estate Platform.<br>For queries contact: support@hivepk.com</div>
      </div>
    </div>
  `;
  openModal('receiptModal');
}

// ====== NOTIFICATIONS PANEL ======
const notifications=[
  {icon:'fa-check-circle',iconBg:'rgba(46,204,113,0.1)',iconColor:'#2ECC71',text:'Blue Area Residencia is ready for sale listing.',time:'2 hours ago',unread:true},
  {icon:'fa-hard-hat',iconBg:'rgba(201,168,76,0.1)',iconColor:'var(--gold)',text:'Gulberg Heights construction reached 72% — foundation complete.',time:'1 day ago',unread:true},
  {icon:'fa-file-invoice-dollar',iconBg:'rgba(201,168,76,0.08)',iconColor:'var(--gold)',text:'Monthly profit report for November is available.',time:'3 days ago',unread:true},
  {icon:'fa-shield-halved',iconBg:'rgba(46,204,113,0.08)',iconColor:'var(--green)',text:'Security cheques renewed for all active investments.',time:'1 week ago',unread:false},
  {icon:'fa-chart-line',iconBg:'rgba(201,168,76,0.08)',iconColor:'var(--gold)',text:'Your portfolio ROI has grown to 24% — above market average.',time:'2 weeks ago',unread:false},
];

function openNotifPanel(){
  const body=document.getElementById('notifPanelBody');
  body.innerHTML=notifications.map((n,i)=>`
    <div class="notif-panel-item${n.unread?' unread':''}" onclick="markRead(${i})">
      <div class="notif-icon" style="background:${n.iconBg};color:${n.iconColor}"><i class="fas ${n.icon}" style="font-size:0.85rem"></i></div>
      <div style="flex:1">
        <div class="notif-text" style="color:${n.unread?'#FAFAF8':'var(--text-muted)'}">${n.text}</div>
        <div class="notif-time">${n.time}</div>
      </div>
      ${n.unread?`<span class="notif-panel-mark" onclick="event.stopPropagation();markRead(${i})">Mark read</span>`:''}
    </div>
  `).join('');
  openModal('notifPanelModal');
}

function markRead(i){
  notifications[i].unread=false;
  openNotifPanel();
  updateNotifCount();
}

function markAllRead(){
  notifications.forEach(n=>n.unread=false);
  openNotifPanel();
  updateNotifCount();
  showToast('All Read','All notifications marked as read.');
}

function updateNotifCount(){
  const unread=notifications.filter(n=>n.unread).length;
  document.getElementById('notifBadge').textContent=unread;
  document.getElementById('notifCount').textContent=unread+' New';
  document.getElementById('notifDot').style.display=unread>0?'':'none';
}

// ====== SETTINGS ======
function openSettings(){ openModal('settingsModal'); }

// ====== DOCUMENTS ======
function openDocuments(){ openModal('documentsModal'); }

// ====== SECURITY ======
function openSecurity(){ openModal('securityModal'); }

// ====== PROFIT REPORTS ======
function openProfitReports(){ openModal('profitReportsModal'); }

// ====== PROFILE ======
function openProfile(){ openModal('profileModal'); }

function switchProfileTab(el,tabId){
  document.querySelectorAll('.profile-tab').forEach(t=>t.classList.remove('active'));
  el.classList.add('active');
  ['profileInfo','profileBank','profileActivity'].forEach(id=>{
    document.getElementById(id).style.display=id===tabId?'':'none';
  });
}

// ====== EXIT PLANS ======
function openExitPlans(){ openModal('exitPlansModal'); }

// ====== BROWSE PROPERTIES ======
function openBrowseProperties(){ openModal('browsePropertiesModal'); }

// ====== MY INVESTMENTS ======
function openMyInvestments(){ openModal('myInvestmentsModal'); }

// ====== LOGOUT ======
function confirmLogout(){ openModal('logoutModal'); }

// ====== NEW INVESTMENT MODAL ======
let currentStep=1;
let selectedProp=null;
let investmentData={};
const propValues={'Gulberg Heights':3200000,'Blue Area Residencia':3800000,'Bahria Enclave Block C':1900000,'Johar Town Apartments':1200000};

function openInvestModal(){
  resetModal();
  openModal('investModal');
  document.getElementById('investDate').value=new Date().toISOString().split('T')[0];
}
function closeInvestModal(){ closeModal('investModal'); }

function resetModal(){
  currentStep=1; selectedProp=null; investmentData={};
  document.getElementById('step1').style.display='';
  document.getElementById('step2').style.display='none';
  document.getElementById('step3').style.display='none';
  document.getElementById('stepSuccess').style.display='none';
  document.getElementById('modalFooter').style.display='';
  updateStepUI();
  document.querySelectorAll('.prop-card').forEach(c=>c.classList.remove('selected'));
  document.getElementById('propError').style.display='none';
  document.getElementById('investAmount').value='';
  document.getElementById('sharePercent').value='';
  document.getElementById('payMethod').value='';
  document.getElementById('investNotes').value='';
  document.getElementById('step2Error').style.display='none';
  document.getElementById('step3Error').style.display='none';
  if(document.getElementById('termsCheck')) document.getElementById('termsCheck').checked=false;
  document.getElementById('btnBack').style.display='none';
  document.getElementById('btnNext').innerHTML='Next <i class="fas fa-arrow-right ms-2"></i>';
  document.getElementById('btnNext').onclick=nextStep;
  document.getElementById('btnCancel').style.display='';
  document.getElementById('stepSubtitle').textContent='Step 1 of 3 — Choose Property';
}

function selectProp(el,name,city,totalVal,avail){
  document.querySelectorAll('.prop-card').forEach(c=>c.classList.remove('selected'));
  el.classList.add('selected');
  selectedProp={name,city,avail};
  document.getElementById('propError').style.display='none';
}

function calcEstProfit(){
  const amt=parseFloat(document.getElementById('investAmount').value)||0;
  const propName=selectedProp?selectedProp.name:'';
  const totalVal=propValues[propName]||3200000;
  const share=((amt/totalVal)*100).toFixed(1);
  document.getElementById('sharePercent').value=amt>0?share+'%':'— %';
}

function updateStepUI(){
  const dots=['s1','s2','s3'];
  const lines=['line1','line2'];
  const subtitles=['Step 1 of 3 — Choose Property','Step 2 of 3 — Investment Details','Step 3 of 3 — Confirm & Submit'];
  dots.forEach((id,i)=>{
    const el=document.getElementById(id);
    el.classList.remove('active','done');
    if(i+1<currentStep){el.classList.add('done');el.innerHTML='<i class="fas fa-check" style="font-size:0.65rem"></i>';}
    else if(i+1===currentStep){el.classList.add('active');el.textContent=i+1;}
    else{el.textContent=i+1;}
  });
  lines.forEach((id,i)=>{
    document.getElementById(id).classList.toggle('done',i+1<currentStep);
  });
  if(currentStep<=3) document.getElementById('stepSubtitle').textContent=subtitles[currentStep-1];
}

function nextStep(){
  if(currentStep===1){
    if(!selectedProp){document.getElementById('propError').style.display='';return;}
    document.getElementById('step1').style.display='none';
    document.getElementById('step2').style.display='';
    currentStep=2;
    document.getElementById('btnBack').style.display='';
    document.getElementById('btnNext').innerHTML='Continue <i class="fas fa-arrow-right ms-2"></i>';
    updateStepUI();
  } else if(currentStep===2){
    const amt=parseFloat(document.getElementById('investAmount').value);
    const date=document.getElementById('investDate').value;
    const method=document.getElementById('payMethod').value;
    if(!amt||amt<100000){showStep2Err('Enter a valid amount of at least ₨100,000.');return;}
    if(!date){showStep2Err('Please select an investment date.');return;}
    if(!method){showStep2Err('Please select a payment method.');return;}
    document.getElementById('step2Error').style.display='none';
    const totalVal=propValues[selectedProp.name]||3200000;
    const share=((amt/totalVal)*100).toFixed(1);
    const estProfit=Math.round(amt*0.24);
    investmentData={property:selectedProp.name,city:selectedProp.city,amount:amt,share:share+'%',estProfit,date,method,notes:document.getElementById('investNotes').value};
    buildSummary();
    document.getElementById('step2').style.display='none';
    document.getElementById('step3').style.display='';
    currentStep=3;
    document.getElementById('btnNext').innerHTML='<i class="fas fa-lock me-2"></i>Confirm Investment';
    updateStepUI();
  } else if(currentStep===3){
    if(!document.getElementById('termsCheck').checked){document.getElementById('step3Error').style.display='';return;}
    document.getElementById('step3Error').style.display='none';
    submitInvestment();
  }
}

function prevStep(){
  if(currentStep===2){
    document.getElementById('step2').style.display='none';
    document.getElementById('step1').style.display='';
    currentStep=1;
    document.getElementById('btnBack').style.display='none';
    document.getElementById('btnNext').innerHTML='Next <i class="fas fa-arrow-right ms-2"></i>';
  } else if(currentStep===3){
    document.getElementById('step3').style.display='none';
    document.getElementById('step2').style.display='';
    currentStep=2;
    document.getElementById('btnNext').innerHTML='Continue <i class="fas fa-arrow-right ms-2"></i>';
  }
  updateStepUI();
}

function showStep2Err(msg){
  document.getElementById('step2ErrMsg').textContent=msg;
  document.getElementById('step2Error').style.display='';
}

function buildSummary(){
  const d=investmentData;
  document.getElementById('summaryContent').innerHTML=`
    <div class="summary-row"><span class="summary-row-label">Property</span><span class="summary-row-val">${d.property}</span></div>
    <div class="summary-row"><span class="summary-row-label">Location</span><span class="summary-row-val">${d.city}</span></div>
    <div class="summary-row"><span class="summary-row-label">Investment Amount</span><span class="summary-row-val" style="color:var(--gold)">${fmt(d.amount)}</span></div>
    <div class="summary-row"><span class="summary-row-label">Ownership Share</span><span class="summary-row-val">${d.share}</span></div>
    <div class="summary-row"><span class="summary-row-label">Est. Profit (24% ROI)</span><span class="summary-row-val" style="color:var(--green)">${fmt(d.estProfit)}</span></div>
    <div class="summary-row"><span class="summary-row-label">Investment Date</span><span class="summary-row-val">${d.date}</span></div>
    <div class="summary-row"><span class="summary-row-label">Payment Method</span><span class="summary-row-val">${d.method}</span></div>
    ${d.notes?`<div class="summary-row"><span class="summary-row-label">Notes</span><span class="summary-row-val" style="font-size:0.78rem">${d.notes}</span></div>`:''}
    <div class="summary-total"><div><div class="summary-total-label">Total Return (Projected)</div><div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">Principal + Profit</div></div><div class="summary-total-val">${fmt(d.amount+d.estProfit)}</div></div>
  `;
}

function submitInvestment(){
  const d=investmentData;
  document.getElementById('step3').style.display='none';
  document.getElementById('stepSuccess').style.display='';
  document.getElementById('successMsg').innerHTML=`Your investment of <strong style="color:var(--gold)">${fmt(d.amount)}</strong> in <strong style="color:#FAFAF8">${d.property}</strong> has been recorded.<br><br>You will receive a confirmation cheque and documentation within 2-3 business days.`;
  document.getElementById('stepSubtitle').textContent='Investment Confirmed';
  document.getElementById('btnBack').style.display='none';
  document.getElementById('btnCancel').style.display='none';
  document.getElementById('btnNext').innerHTML='<i class="fas fa-times me-2"></i>Close';
  document.getElementById('btnNext').onclick=()=>closeModal('investModal');
  addInvestmentToTable(d);
  addPropertyStatus(d);
  addNotification(d);
  updateStats(d);
  setTimeout(()=>showToast('Investment Added',`${fmt(d.amount)} in ${d.property}`),800);
}

function addInvestmentToTable(d){
  const tbody=document.getElementById('investmentsTableBody');
  const tr=document.createElement('tr');
  tr.className='row-new';
  tr.innerHTML=`
    <td><div style="font-weight:600;color:#FAFAF8">${d.property}</div><div style="font-size:0.72rem;color:var(--text-muted)">${d.city}</div></td>
    <td style="color:var(--gold);font-weight:600">${fmt(d.amount)}</td>
    <td>${d.share}</td>
    <td style="color:var(--green)">${fmt(d.estProfit)}</td>
    <td><span class="badge-status badge-pending"><i class="fas fa-circle" style="font-size:0.4rem"></i>Pending</span></td>
    <td><a href="#" onclick="openPropertyDetail('bahria')" style="color:var(--gold);font-size:0.78rem;text-decoration:none">Details</a></td>
  `;
  tbody.insertBefore(tr,tbody.firstChild);
}

function addPropertyStatus(d){
  const list=document.getElementById('propertyStatusList');
  const div=document.createElement('div');
  div.className='property-mini';
  div.style.borderColor='rgba(201,168,76,0.3)';
  div.innerHTML=`
    <div class="property-mini-title">${d.property}</div>
    <div class="property-mini-loc"><i class="fas fa-location-dot" style="color:var(--gold);font-size:0.7rem"></i> ${d.city}</div>
    <div style="display:flex;justify-content:space-between;font-size:0.72rem;color:var(--text-muted);margin-bottom:0.3rem"><span>New Investment</span><span style="color:var(--gold)">0%</span></div>
    <div class="hive-mini-progress"><div class="hive-mini-bar" style="width:0%" data-width="0%"></div></div>
  `;
  div.onclick=()=>openPropertyDetail('gulberg');
  list.insertBefore(div,list.firstChild);
  setTimeout(()=>div.style.borderColor='rgba(201,168,76,0.1)',2000);
}

function addNotification(d){
  notifications.unshift({icon:'fa-plus',iconBg:'rgba(201,168,76,0.1)',iconColor:'var(--gold)',text:`New investment of ${fmt(d.amount)} added for ${d.property}.`,time:'Just now',unread:true});
  const list=document.getElementById('notifList');
  const div=document.createElement('div');
  div.className='notif-item';
  div.style.cssText='opacity:0;transform:translateY(-8px);transition:all 0.4s ease';
  div.innerHTML=`<div class="notif-icon" style="background:rgba(201,168,76,0.1);color:var(--gold)"><i class="fas fa-plus" style="font-size:0.85rem"></i></div><div><div class="notif-text">New investment of ${fmt(d.amount)} added for ${d.property}.</div><div class="notif-time">Just now</div></div>`;
  list.insertBefore(div,list.firstChild);
  setTimeout(()=>{div.style.opacity='1';div.style.transform='translateY(0)';},100);
  const cur=parseInt(document.getElementById('notifBadge').textContent)||0;
  document.getElementById('notifBadge').textContent=cur+1;
  document.getElementById('notifCount').textContent=(cur+1)+' New';
}

function updateStats(d){
  const newTotal=3200000+d.amount;
  document.getElementById('statTotalInvested').textContent='₨ '+formatM(newTotal);
  const newProfit=768000+d.estProfit;
  document.getElementById('statEstProfit').textContent='₨ '+formatM(newProfit);
  const cur=parseInt(document.getElementById('statActiveProjects').textContent)||2;
  document.getElementById('statActiveProjects').textContent=cur+1;
  document.getElementById('statActiveNote').textContent=(cur+1)+' active investments';
  [document.getElementById('statTotalInvested'),document.getElementById('statEstProfit'),document.getElementById('statActiveProjects')].forEach(el=>{
    el.style.transition='color 0.3s';el.style.color='var(--gold)';
    setTimeout(()=>el.style.color='',1500);
  });
}
</script>
</body>
</html>