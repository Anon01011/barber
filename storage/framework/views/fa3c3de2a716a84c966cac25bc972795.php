

<?php $__env->startSection('title', 'AI Command Center — ' . ($salon->name ?? 'Salon')); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
/* ═══════════════════════════════════════════════════════
   AI HUB — COMPACT SAAS DESIGN SYSTEM
   ═══════════════════════════════════════════════════════ */
:root {
    --ai-indigo:   #4f46e5;
    --ai-violet:   #7c3aed;
    --ai-cyan:     #06b6d4;
    --ai-emerald:  #10b981;
    --ai-amber:    #f59e0b;
    --ai-rose:     #f43f5e;
    --ai-dark:     #0f172a;
    --ai-dark2:    #1e293b;
    --ai-dark3:    #334155;
    --ai-muted:    #94a3b8;
    --ai-border:   rgba(99,102,241,0.18);
}

/* ── Page shell ───────────────────────────────────────── */
.ai-page-wrap { background: #f1f5f9; min-height: 100vh; }

/* ── Top KPI strip ────────────────────────────────────── */
.ai-kpi-strip {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 10px;
    margin-bottom: 12px;
}
@media(max-width:900px){ .ai-kpi-strip{ grid-template-columns:repeat(2,1fr); } }
.ai-kpi-tile {
    background: #fff;
    border-radius: 12px;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: box-shadow .2s;
}
.ai-kpi-tile:hover{ box-shadow: 0 4px 16px rgba(79,70,229,.08); }
.ai-kpi-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
.ai-kpi-label { font-size: .7rem; font-weight: 600; color: var(--ai-muted); letter-spacing: .04em; text-transform: uppercase; }
.ai-kpi-value { font-size: 1.2rem; font-weight: 800; line-height: 1; color: #1e293b; }
.ai-kpi-sub   { font-size: .7rem; color: var(--ai-muted); margin-top: 2px; }

/* ── Hero banner ──────────────────────────────────────── */
.ai-hero {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 55%, #4338ca 100%);
    border-radius: 14px;
    padding: 14px 20px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.ai-hero-title { font-size: 1.1rem; font-weight: 800; color: #fff; margin: 0; display: flex; align-items: center; gap: 8px; }
.ai-hero-sub   { font-size: .78rem; color: rgba(255,255,255,.75); margin: 2px 0 0; }
.ai-hero-badge { background: rgba(245,158,11,.2); color: #fcd34d; border: 1px solid rgba(245,158,11,.4); border-radius: 20px; padding: 3px 10px; font-size: .68rem; font-weight: 700; letter-spacing:.05em; }
.ai-hero-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.ai-hero-btn {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.12); color: #fff;
    border: 1px solid rgba(255,255,255,.2); border-radius: 8px;
    padding: 6px 14px; font-size: .78rem; font-weight: 600;
    text-decoration: none; cursor: pointer; transition: background .2s;
    white-space: nowrap;
}
.ai-hero-btn:hover{ background: rgba(255,255,255,.22); color: #fff; }
.ai-hero-btn.primary{ background: rgba(99,102,241,.6); border-color: rgba(99,102,241,.8); }
.ai-hero-btn.primary:hover{ background: var(--ai-indigo); }

/* ── Tab nav ──────────────────────────────────────────── */
.ai-tabs {
    display: flex; gap: 4px;
    background: #fff; border-radius: 12px 12px 0 0;
    border: 1px solid #e2e8f0; border-bottom: none;
    padding: 6px 10px 0;
    overflow-x: auto;
}
.ai-tab-btn {
    display: flex; align-items: center; gap: 6px;
    padding: 7px 14px;
    border: none; background: none;
    color: #64748b; font-size: .78rem; font-weight: 600;
    border-radius: 8px 8px 0 0;
    border-bottom: 3px solid transparent;
    cursor: pointer; white-space: nowrap;
    transition: all .15s;
}
.ai-tab-btn:hover{ color: var(--ai-indigo); background: rgba(99,102,241,.05); }
.ai-tab-btn.active{ color: var(--ai-indigo); border-bottom-color: var(--ai-indigo); background: rgba(99,102,241,.06); }
.ai-tab-icon { font-size: .85rem; }

/* ── Tab content wrapper ──────────────────────────────── */
.ai-tab-content {
    background: #fff; border-radius: 0 0 14px 14px;
    border: 1px solid #e2e8f0; border-top: none;
    padding: 16px;
}
.ai-pane { display: none; }
.ai-pane.active { display: block; }

/* ══════════════════════════════════════════════════════
   TAB 1 — AI COPILOT
   ══════════════════════════════════════════════════════ */
.copilot-layout { display: grid; grid-template-columns: 1fr 320px; gap: 14px; }
@media(max-width:900px){ .copilot-layout{ grid-template-columns:1fr; } }

.chat-wrap {
    background: var(--ai-dark); border-radius: 12px;
    display: flex; flex-direction: column; overflow: hidden;
    border: 1px solid var(--ai-dark3);
    height: 480px;
}
.chat-header {
    padding: 10px 16px; background: rgba(255,255,255,.04);
    border-bottom: 1px solid var(--ai-dark3);
    display: flex; align-items: center; gap: 10px;
}
.chat-header-avatar {
    width: 30px; height: 30px; border-radius: 50%;
    background: linear-gradient(135deg,var(--ai-indigo),var(--ai-violet));
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem;
}
.chat-header-name { font-size: .82rem; font-weight: 700; color: #fff; }
.chat-header-status { font-size: .68rem; color: var(--ai-emerald); display: flex; align-items: center; gap: 4px; }
.chat-header-status::before { content:''; width:6px; height:6px; border-radius:50%; background:var(--ai-emerald); display:inline-block; }

.chat-messages {
    flex: 1; overflow-y: auto; padding: 14px;
    display: flex; flex-direction: column; gap: 10px;
    min-height: 0;
}
.chat-messages::-webkit-scrollbar { width: 4px; }
.chat-messages::-webkit-scrollbar-thumb { background: var(--ai-dark3); border-radius: 4px; }

.msg-user {
    background: linear-gradient(135deg,var(--ai-indigo),var(--ai-violet));
    color: #fff; border-radius: 14px 14px 2px 14px;
    padding: 10px 14px; max-width: 80%; margin-left: auto;
    font-size: .84rem; line-height: 1.5;
    box-shadow: 0 4px 12px rgba(79,70,229,.35);
}
.msg-ai {
    background: var(--ai-dark2); color: #f1f5f9;
    border-radius: 14px 14px 14px 2px;
    padding: 12px 16px; max-width: 92%; margin-right: auto;
    border: 1px solid var(--ai-dark3);
    font-size: .84rem; line-height: 1.65;
}

/* thinking chain */
.think-toggle {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(99,102,241,.1); border: 1px solid rgba(99,102,241,.25);
    color: #a5b4fc; border-radius: 7px; padding: 5px 12px;
    font-size: .74rem; font-weight: 600; cursor: pointer;
    width: 100%; margin-bottom: 8px; transition: background .2s;
}
.think-toggle:hover{ background: rgba(99,102,241,.18); }
.think-badge { margin-left: auto; background: rgba(99,102,241,.3); color: #c7d2fe; border-radius: 20px; padding: 1px 8px; font-size: .68rem; }
.think-caret { font-size: .65rem; transition: transform .2s; }
.think-caret.open { transform: rotate(180deg); }

.think-steps {
    display: none; flex-direction: column; gap: 0;
    border: 1px solid rgba(99,102,241,.18); border-top: none;
    border-radius: 0 0 7px 7px;
    background: rgba(10,10,30,.5); padding: 6px 0;
    margin-bottom: 8px;
}
.think-steps.show { display: flex; }
.think-step {
    display: flex; gap: 10px; align-items: flex-start;
    padding: 6px 12px; border-bottom: 1px solid rgba(99,102,241,.07);
    opacity: 0; transform: translateY(5px);
    transition: opacity .3s ease, transform .3s ease;
}
.think-step:last-child { border-bottom: none; }
.think-step.visible { opacity: 1; transform: none; }
.think-step-num {
    min-width: 20px; height: 20px; border-radius: 50%;
    background: linear-gradient(135deg,var(--ai-indigo),var(--ai-violet));
    color: #fff; font-size: .64rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; margin-top: 1px;
}
.think-step-phase { font-size: .7rem; font-weight: 700; color: #a5b4fc; margin-bottom: 1px; }
.think-step-detail { font-size: .68rem; color: #94a3b8; line-height: 1.4; }

/* action chips */
.chat-action-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
.chat-action-chip {
    background: rgba(99,102,241,.12); color: #c7d2fe;
    border: 1px solid rgba(99,102,241,.28);
    padding: 4px 12px; border-radius: 20px;
    font-size: .72rem; font-weight: 500; cursor: pointer;
    transition: all .2s;
}
.chat-action-chip:hover { background: var(--ai-indigo); color: #fff; border-color: var(--ai-indigo); transform: translateY(-1px); }

/* chat input */
.chat-input-row {
    padding: 10px 12px;
    border-top: 1px solid var(--ai-dark3);
    display: flex; gap: 8px; align-items: center;
}
.chat-input {
    flex: 1; background: rgba(255,255,255,.07) !important;
    color: #fff !important; border: 1px solid var(--ai-dark3) !important;
    border-radius: 8px !important; font-size: .84rem !important;
    padding: 8px 12px !important; resize: none; min-height: 40px;
    max-height: 100px; overflow-y: auto;
}
.chat-input:focus { border-color: var(--ai-indigo) !important; box-shadow: 0 0 0 3px rgba(99,102,241,.2) !important; outline: none !important; }
.chat-input::placeholder { color: rgba(255,255,255,.35) !important; }
.chat-send-btn {
    background: linear-gradient(135deg,var(--ai-indigo),var(--ai-violet));
    border: none; color: #fff; border-radius: 8px;
    padding: 8px 16px; font-size: .82rem; font-weight: 600;
    cursor: pointer; white-space: nowrap;
    transition: opacity .2s;
}
.chat-send-btn:hover { opacity: .88; }
.chat-send-btn:disabled { opacity: .5; cursor: not-allowed; }

/* quick prompts sidebar */
.copilot-sidebar { display: flex; flex-direction: column; gap: 12px; }
.sidebar-card {
    background: #f8fafc; border: 1px solid #e2e8f0;
    border-radius: 12px; padding: 12px;
}
.sidebar-card-title {
    font-size: .72rem; font-weight: 700; color: var(--ai-muted);
    text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px;
}
.prompt-chip {
    display: block; width: 100%;
    background: #fff; border: 1px solid #e2e8f0;
    border-radius: 8px; padding: 7px 10px;
    font-size: .76rem; color: #374151; text-align: left;
    cursor: pointer; margin-bottom: 6px;
    transition: all .15s;
}
.prompt-chip:last-child { margin-bottom: 0; }
.prompt-chip:hover { border-color: var(--ai-indigo); color: var(--ai-indigo); background: rgba(99,102,241,.04); }
.prompt-chip i { margin-right: 6px; font-size: .78rem; }

/* insight card */
.ai-insight-card {
    background: #fff; border-radius: 10px;
    border: 1px solid #e2e8f0; padding: 10px 12px;
    margin-bottom: 8px; display: flex; gap: 10px; align-items: flex-start;
}
.ai-insight-card:last-child { margin-bottom: 0; }
.ai-insight-icon { font-size: 1.1rem; flex-shrink: 0; margin-top: 1px; }
.ai-insight-title { font-size: .78rem; font-weight: 700; color: #1e293b; margin-bottom: 2px; }
.ai-insight-desc  { font-size: .72rem; color: #64748b; line-height: 1.4; }

/* ══════════════════════════════════════════════════════
   TAB 2 — AUTONOMOUS ACTION CENTER
   ══════════════════════════════════════════════════════ */
.action-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(260px,1fr)); gap: 10px; }
.action-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 12px;
    padding: 14px 16px; transition: all .2s;
    display: flex; flex-direction: column; gap: 8px;
}
.action-card:hover { border-color: #c7d2fe; box-shadow: 0 6px 18px rgba(99,102,241,.08); transform: translateY(-2px); }
.action-card-header { display: flex; align-items: flex-start; gap: 10px; }
.action-card-icon {
    width: 36px; height: 36px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
.action-card-title { font-size: .82rem; font-weight: 700; color: #1e293b; margin-bottom: 2px; }
.action-card-desc  { font-size: .72rem; color: #64748b; line-height: 1.4; }
.action-card-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 2px; }
.action-status-badge {
    font-size: .68rem; font-weight: 600; padding: 2px 10px; border-radius: 20px;
}
.badge-auto { background: rgba(16,185,129,.12); color: #10b981; border: 1px solid rgba(16,185,129,.3); }
.badge-manual { background: rgba(245,158,11,.12); color: #d97706; border: 1px solid rgba(245,158,11,.3); }
.badge-ai { background: rgba(99,102,241,.12); color: var(--ai-indigo); border: 1px solid rgba(99,102,241,.3); }
.action-btn {
    padding: 5px 14px; border-radius: 7px; font-size: .74rem; font-weight: 600;
    border: none; cursor: pointer; transition: all .2s;
}

/* ══════════════════════════════════════════════════════
   TAB 3 — PREDICTIVE ANALYTICS
   ══════════════════════════════════════════════════════ */
.analytics-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
@media(max-width:768px){ .analytics-grid{ grid-template-columns:1fr; } }
.analytics-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px;
}
.analytics-card-title { font-size: .78rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 7px; margin-bottom: 10px; }
.risk-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 6px 0; border-bottom: 1px solid #f1f5f9; font-size: .78rem;
}
.risk-row:last-child { border-bottom: none; }
.risk-name { color: #374151; font-weight: 500; }
.risk-pct { padding: 2px 10px; border-radius: 20px; font-size: .68rem; font-weight: 700; }
.risk-high   { background: rgba(244,63,94,.12); color: #f43f5e; }
.risk-medium { background: rgba(245,158,11,.12); color: #d97706; }
.risk-low    { background: rgba(16,185,129,.12);  color: #10b981; }

/* ══════════════════════════════════════════════════════
   TAB 4 — MARKETING STUDIO
   ══════════════════════════════════════════════════════ */
.marketing-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media(max-width:768px){ .marketing-layout{ grid-template-columns:1fr; } }
.channel-toggle-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px; }
.channel-toggle {
    display: flex; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 7px; font-size: .76rem; font-weight: 600;
    border: 1.5px solid #e2e8f0; cursor: pointer; transition: all .15s;
    background: #f8fafc; color: #64748b; user-select: none;
}
.channel-toggle input { display: none; }
.channel-toggle.active-ch { border-color: var(--ai-indigo); background: rgba(99,102,241,.08); color: var(--ai-indigo); }

/* Channel toggle buttons */
.channel-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: .8rem;
    font-weight: 600;
    border: 1.5px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all .15s ease;
}
.channel-btn:hover {
    border-color: #6366f1;
    color: #4f46e5;
}
.channel-btn.active {
    border-color: #4f46e5;
    background: rgba(99, 102, 241, 0.1);
    color: #4f46e5;
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.15);
}
.mkt-preview-tabs {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}
.mkt-tab-btn {
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 6px;
    font-size: .72rem;
    font-weight: 600;
    padding: 4px 10px;
    color: #94a3b8;
    cursor: pointer;
    transition: all .15s;
}
.mkt-tab-btn:hover {
    color: #f8fafc;
    border-color: #6366f1;
}
.mkt-tab-btn.active {
    background: #4f46e5;
    border-color: #4f46e5;
    color: #ffffff;
}

.mkt-preview {
    background: var(--ai-dark); border-radius: 12px;
    padding: 14px; min-height: 200px; position: relative;
}
.mkt-preview-label {
    font-size: .64rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em;
    color: var(--ai-muted); margin-bottom: 8px;
}
.mkt-preview-text { font-size: .82rem; color: #f1f5f9; line-height: 1.65; white-space: pre-wrap; }
.mkt-copy-btn {
    position: absolute; top: 10px; right: 10px;
    background: rgba(99,102,241,.25); border: 1px solid rgba(99,102,241,.4);
    color: #a5b4fc; border-radius: 6px; padding: 4px 10px;
    font-size: .7rem; cursor: pointer; transition: all .15s;
}
.mkt-copy-btn:hover { background: var(--ai-indigo); color: #fff; }

/* ══════════════════════════════════════════════════════
   TAB 5 — VISUAL CONSULTATION
   ══════════════════════════════════════════════════════ */
.consult-layout { display: grid; grid-template-columns: 340px 1fr; gap: 14px; }
@media(max-width:900px) { .consult-layout{ grid-template-columns: 1fr; } }
.consult-form-card {
    background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px;
}
.consult-result {
    background: var(--ai-dark); border-radius: 12px; padding: 16px;
    min-height: 240px; color: #f1f5f9; overflow-y: auto; max-height: 580px;
}

/* ══════════════════════════════════════════════════════
   TAB 6 — STAFF BRIEFING
   ══════════════════════════════════════════════════════ */
.briefing-layout { display: grid; grid-template-columns: 280px 1fr; gap: 14px; }
@media(max-width:768px){ .briefing-layout{ grid-template-columns:1fr; } }
.briefing-result {
    background: linear-gradient(135deg,#1e1b4b,#312e81);
    color: #fff; border-radius: 12px; padding: 16px; min-height: 200px;
}

/* ══════════════════════════════════════════════════════
   SHARED UTILITIES
   ══════════════════════════════════════════════════════ */
.section-label {
    font-size: .68rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .06em; color: var(--ai-muted); margin-bottom: 8px;
}
.text-ai-indigo { color: var(--ai-indigo); }
.bg-ai-indigo-soft { background: rgba(99,102,241,.08); }
.spin { animation: spin .8s linear infinite; display: inline-block; }
@keyframes spin { to { transform: rotate(360deg); } }

/* Typing dots */
.typing-dots { display:inline-flex; align-items:center; gap:4px; }
.typing-dots span { width:7px; height:7px; border-radius:50%; background:#6366f1; display:inline-block; animation: tdot 1.1s ease-in-out infinite; }
.typing-dots span:nth-child(2) { animation-delay:.18s; }
.typing-dots span:nth-child(3) { animation-delay:.36s; }
@keyframes tdot { 0%,80%,100%{transform:scale(.6);opacity:.4;} 40%{transform:scale(1);opacity:1;} }
.form-control, .form-select {
    font-size: .82rem !important; padding: .4rem .7rem !important;
    border-radius: 8px !important;
}
.empty-state { text-align: center; padding: 32px 16px; }
.empty-state i { font-size: 2.5rem; color: #cbd5e1; display: block; margin-bottom: 10px; }
.empty-state p { font-size: .82rem; color: var(--ai-muted); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $mods = $enabledModules ?? [
        'inventory'    => $salon->canUseFeature('Inventory Management'),
        'loyalty'      => $salon->canUseFeature('Loyalty Program'),
        'whatsapp'     => $salon->canUseFeature('WhatsApp Notifications'),
        'sms'          => $salon->canUseFeature('SMS Notifications'),
        'marketing'    => $salon->canUseFeature('Email Notifications'),
        'appointments' => $salon->canUseFeature('Booking System'),
        'pos'          => $salon->canUseFeature('Point of Sale (POS)'),
        'staff'        => $salon->canUseFeature('Staff Management'),
        'commissions'  => $salon->canUseFeature('Commission Management'),
        'reports'      => $salon->canUseFeature('Analytics & Reports'),
        'feedback'     => $salon->canUseFeature('Customer Feedback & Reviews'),
    ];
?>
<div class="ai-page-wrap px-3 py-3">

    
    <div class="ai-hero">
        <div>
            <h1 class="ai-hero-title">
                <i class="fas fa-brain"></i>
                AI Command Center
                <span class="ai-hero-badge">PRO AI</span>
            </h1>
            <p class="ai-hero-sub">
                Autonomous reasoning · Predictive analytics · 1-click automations for
                <strong style="color:#fff;"><?php echo e($salon->name); ?></strong>
                <?php if($salon->business_type === 'barber'): ?>
                    <span style="background:rgba(245,158,11,.2);color:#fcd34d;border-radius:4px;padding:1px 7px;font-size:.68rem;margin-left:6px;"><i class="bi bi-scissors me-1"></i> Barbershop</span>
                <?php elseif($salon->business_type === 'salon'): ?>
                    <span style="background:rgba(236,72,153,.2);color:#f9a8d4;border-radius:4px;padding:1px 7px;font-size:.68rem;margin-left:6px;"><i class="bi bi-brush me-1"></i> Salon</span>
                <?php else: ?>
                    <span style="background:rgba(16,185,129,.2);color:#6ee7b7;border-radius:4px;padding:1px 7px;font-size:.68rem;margin-left:6px;"><i class="bi bi-stars me-1"></i> Hybrid</span>
                <?php endif; ?>
            </p>
        </div>
        <div class="ai-hero-actions">
            <a href="<?php echo e(route('admin.reports.ai-insights', ['salon_slug' => $salon->slug])); ?>" class="ai-hero-btn">
                <i class="fas fa-chart-line"></i> AI Forecast Report
            </a>
            <button class="ai-hero-btn primary" onclick="triggerAutomation('morning_briefing')">
                <i class="fas fa-coffee"></i> Morning Briefing
            </button>
        </div>
    </div>

    
    <?php
        $churnPct = $aiData['churn_risk']['churn_rate_percentage'] ?? 0;
        $retentionPct = max(0, round(100 - $churnPct, 1));
        $churnRiskCount = $aiData['churn_risk']['high_risk_count'] ?? 0;
        $predictedRev = $aiData['forecast']['projected_30day_revenue'] ?? 0;
        $avgOccupancy = $aiData['staff_yield']['avg_salon_occupancy'] ?? 0;
    ?>
    <div class="ai-kpi-strip">
        <div class="ai-kpi-tile">
            <div class="ai-kpi-icon" style="background:rgba(99,102,241,.1);color:var(--ai-indigo);">
                <i class="fas fa-percentage"></i>
            </div>
            <div>
                <div class="ai-kpi-label">Retention Rate</div>
                <div class="ai-kpi-value"><?php echo e($retentionPct); ?>%</div>
                <div class="ai-kpi-sub"><?php echo e($aiData['churn_risk']['total_customers_evaluated'] ?? 0); ?> clients evaluated</div>
            </div>
        </div>
        <div class="ai-kpi-tile">
            <div class="ai-kpi-icon" style="background:rgba(244,63,94,.1);color:var(--ai-rose);">
                <i class="fas fa-user-slash"></i>
            </div>
            <div>
                <div class="ai-kpi-label">Churn Risk</div>
                <div class="ai-kpi-value" style="color:var(--ai-rose);"><?php echo e($churnRiskCount); ?></div>
                <div class="ai-kpi-sub">clients flagged (&gt;45d idle)</div>
            </div>
        </div>
        <div class="ai-kpi-tile">
            <div class="ai-kpi-icon" style="background:rgba(16,185,129,.1);color:var(--ai-emerald);">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <div class="ai-kpi-label">Predicted Revenue</div>
                <div class="ai-kpi-value" style="color:var(--ai-emerald);"><?php echo e(format_currency($predictedRev)); ?></div>
                <div class="ai-kpi-sub">30-day forecast</div>
            </div>
        </div>
        <div class="ai-kpi-tile">
            <div class="ai-kpi-icon" style="background:rgba(245,158,11,.1);color:var(--ai-amber);">
                <i class="fas fa-chair"></i>
            </div>
            <div>
                <div class="ai-kpi-label">Staff Occupancy</div>
                <div class="ai-kpi-value" style="color:var(--ai-amber);"><?php echo e($avgOccupancy); ?>%</div>
                <div class="ai-kpi-sub"><?php echo e($aiData['staff_yield']['total_staff'] ?? 0); ?> active staff</div>
            </div>
        </div>
    </div>

    
    <div class="ai-tabs" id="aiTabBar">
        <button class="ai-tab-btn active" data-pane="pane-copilot">
            <i class="fas fa-robot ai-tab-icon text-indigo-500"></i> AI Copilot
        </button>
        <button class="ai-tab-btn" data-pane="pane-actions">
            <i class="fas fa-bolt ai-tab-icon" style="color:var(--ai-amber);"></i> Automations
        </button>
        <button class="ai-tab-btn" data-pane="pane-analytics">
            <i class="fas fa-chart-network ai-tab-icon" style="color:var(--ai-cyan);"></i> Predictive Radar
        </button>
        <button class="ai-tab-btn" data-pane="pane-marketing">
            <i class="fas fa-megaphone ai-tab-icon" style="color:var(--ai-rose);"></i> Marketing Studio
        </button>
        <?php if($salon->business_type !== 'barber'): ?>
        <button class="ai-tab-btn" data-pane="pane-consultation">
            <i class="fas fa-magic ai-tab-icon" style="color:#a855f7;"></i> Visual Consultation
        </button>
        <?php else: ?>
        <button class="ai-tab-btn" data-pane="pane-consultation">
            <i class="fas fa-scissors ai-tab-icon" style="color:#a855f7;"></i> Grooming Consultation
        </button>
        <?php endif; ?>
        <button class="ai-tab-btn" data-pane="pane-briefing">
            <i class="fas fa-coffee ai-tab-icon" style="color:var(--ai-emerald);"></i> Shift Briefing
        </button>
    </div>

    <div class="ai-tab-content">

        
        <div class="ai-pane active" id="pane-copilot">
            <div class="copilot-layout">

                
                <div class="chat-wrap">
                    <div class="chat-header">
                        <div class="chat-header-avatar"><i class="bi bi-robot fs-5 text-indigo-400"></i></div>
                        <div>
                            <div class="chat-header-name"><?php echo e($salon->name); ?> AI Copilot</div>
                            <div class="chat-header-status"><span style="color:#10b981;">&#9679;</span> Online &middot; Live data &middot; Smart reasoning</div>
                        </div>
                        <div class="ms-auto d-flex align-items-center gap-2">
                            <button onclick="clearCopilotChat()" title="Clear conversation" style="background:transparent;border:none;color:#94a3b8;font-size:.82rem;cursor:pointer;padding:3px 7px;border-radius:6px;transition:background .15s;" onmouseover="this.style.background='rgba(255,255,255,.08)'" onmouseout="this.style.background='transparent'">
                                <i class="bi bi-trash3"></i>
                            </button>
                            <span style="font-size:.68rem;background:rgba(16,185,129,.15);color:#10b981;border-radius:20px;padding:2px 9px;border:1px solid rgba(16,185,129,.3);">
                                <i class="bi bi-database-fill" style="font-size:.6rem;"></i> DB-Live
                            </span>
                        </div>
                    </div>

                    <div class="chat-messages" id="chatMessages">
                        <div class="msg-ai" id="welcomeMsg">
                            <div style="display:flex;align-items:center;gap:7px;margin-bottom:7px;">
                                <i class="bi bi-cpu-fill text-indigo-400 me-1"></i>
                                <strong style="font-size:.8rem;"><?php echo e($salon->name); ?> AI Copilot ready</strong>
                            </div>
                            <div style="font-size:.82rem;line-height:1.6;" id="welcomeGreeting">
                                Hello! I'm your AI business assistant for <strong><?php echo e($salon->name); ?></strong>. I'm connected to your live data — appointments, revenue, clients, staff, and inventory. Ask me anything about your business.
                            </div>
                            <div class="chat-action-chips" style="margin-top:10px;">
                                <span class="chat-action-chip" onclick="quickPrompt('Give me a full revenue breakdown for today vs yesterday')"><i class="bi bi-graph-up-arrow text-success me-1"></i> Today vs yesterday</span>
                                <span class="chat-action-chip" onclick="quickPrompt('Which clients have not visited in 60 days or more?')"><i class="bi bi-person-x text-danger me-1"></i> Lapsed clients</span>
                                <span class="chat-action-chip" onclick="quickPrompt('What is the average ticket size this week?')"><i class="bi bi-receipt text-info me-1"></i> Avg ticket</span>
                                <span class="chat-action-chip" onclick="quickPrompt('Show staff utilization and idle time report')"><i class="bi bi-person-badge text-warning me-1"></i> Staff report</span>
                            </div>
                        </div>
                    </div>

                    <div class="chat-input-row">
                        <textarea class="chat-input" id="copilotInput" rows="1"
                            placeholder="Ask anything about your business…"
                            onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendCopilotMessage();}"></textarea>
                        <button class="chat-send-btn" id="chatSendBtn" onclick="sendCopilotMessage()" title="Send message">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>

                
                <div class="copilot-sidebar">
                    <div class="sidebar-card">
                        <div class="sidebar-card-title">Quick Prompts</div>
                        <button class="prompt-chip" onclick="quickPrompt('What is today\'s appointment schedule and revenue forecast?')">
                            <i class="fas fa-calendar-day text-indigo-400"></i>Today's schedule & forecast
                        </button>
                        <button class="prompt-chip" onclick="quickPrompt('Which clients are at risk of churning this month?')">
                            <i class="fas fa-user-slash" style="color:var(--ai-rose);"></i>Churn risk clients
                        </button>
                        <?php if($mods['inventory']): ?>
                        <button class="prompt-chip" onclick="quickPrompt('Show me inventory items running low this week')">
                            <i class="fas fa-box-open" style="color:var(--ai-amber);"></i>Low inventory alert
                        </button>
                        <?php endif; ?>
                        <?php if($mods['staff']): ?>
                        <button class="prompt-chip" onclick="quickPrompt('Which staff member had highest revenue this month?')">
                            <i class="fas fa-trophy" style="color:var(--ai-amber);"></i>Top staff performer
                        </button>
                        <?php endif; ?>
                        <button class="prompt-chip" onclick="quickPrompt('What are the most popular services this month?')">
                            <i class="fas fa-star" style="color:var(--ai-indigo);"></i>Popular services
                        </button>
                        <?php if($salon->business_type === 'barber'): ?>
                        <button class="prompt-chip" onclick="quickPrompt('Who should handle the next walk-in client?')">
                            <i class="fas fa-chair" style="color:var(--ai-cyan);"></i>Walk-in chair rotation
                        </button>
                        <?php endif; ?>
                    </div>

                    <?php if(count($aiData['executive_summary'] ?? []) > 0): ?>
                    <div class="sidebar-card">
                        <div class="sidebar-card-title">Live AI Insights</div>
                        <?php $__currentLoopData = $aiData['executive_summary'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="ai-insight-card">
                            <div class="ai-insight-icon">
                                <?php if($idx === 0): ?> <i class="bi bi-cash-stack text-success"></i>
                                <?php elseif($idx === 1): ?> <i class="bi bi-exclamation-triangle text-danger"></i>
                                <?php elseif($idx === 2): ?> <i class="bi bi-calendar2-week text-primary"></i>
                                <?php else: ?> <i class="bi bi-box-seam text-warning"></i>
                                <?php endif; ?>
                            </div>
                            <div class="ai-insight-desc" style="color:#334155;font-size:.73rem;">
                                <?php echo preg_replace('/\*\*(.*?)\*\*/', '<strong style="color:#0f172a;">$1</strong>', e($bullet)); ?>

                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="ai-pane" id="pane-actions">
            <div class="section-label mb-3"><i class="fas fa-bolt me-1"></i> 1-Click Autonomous AI Automations</div>
            <div class="action-grid">

                <?php if($mods['appointments']): ?>
                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(99,102,241,.1);color:var(--ai-indigo);"><i class="bi bi-calendar2-plus"></i></div>
                        <div>
                            <div class="action-card-title">48-Hour Slow Slot Filler</div>
                            <div class="action-card-desc">Detects empty chair windows in next 48h and auto-sends WhatsApp offers to relevant clients.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-auto">Auto WhatsApp</span>
                        <button class="action-btn" style="background:var(--ai-indigo);color:#fff;" onclick="triggerAutomation('fill_slow_slots')">
                            <i class="fas fa-play me-1"></i> Run Now
                        </button>
                    </div>
                </div>

                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(244,63,94,.1);color:var(--ai-rose);"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <div class="action-card-title">Smart No-Show Shield</div>
                            <div class="action-card-desc">Scores bookings by no-show risk (0–100%) and auto-sends 24h confirmation nudges.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-auto">Risk Scoring</span>
                        <button class="action-btn" style="background:var(--ai-rose);color:#fff;" onclick="triggerAutomation('trigger_noshow_confirmations')">
                            <i class="fas fa-shield-alt me-1"></i> Activate
                        </button>
                    </div>
                </div>
                <?php endif; ?>

                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(245,158,11,.1);color:var(--ai-amber);"><i class="bi bi-arrow-repeat"></i></div>
                        <div>
                            <div class="action-card-title">Churn Recovery Campaign</div>
                            <div class="action-card-desc">Re-engages lapsed clients who haven't visited in 45+ days with personalized offers.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-manual"><?php echo e($churnRiskCount); ?> at-risk</span>
                        <button class="action-btn" style="background:var(--ai-amber);color:#fff;" onclick="triggerAutomation('run_churn_campaign')">
                            <i class="fas fa-envelope me-1"></i> Launch
                        </button>
                    </div>
                </div>

                <?php if($mods['inventory']): ?>
                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(6,182,212,.1);color:var(--ai-cyan);"><i class="bi bi-box-seam"></i></div>
                        <div>
                            <div class="action-card-title">Burn-Rate Auto-PO Generator</div>
                            <div class="action-card-desc">Calculates stock depletion velocity and auto-drafts supplier purchase orders before stockout.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-ai">Velocity-Based</span>
                        <button class="action-btn" style="background:var(--ai-cyan);color:#fff;" onclick="triggerAutomation('generate_po')">
                            <i class="fas fa-file-invoice me-1"></i> Generate PO
                        </button>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($mods['loyalty']): ?>
                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(168,85,247,.1);color:#a855f7;"><i class="bi bi-award"></i></div>
                        <div>
                            <div class="action-card-title">VIP Loyalty Points Disbursal</div>
                            <div class="action-card-desc">Awards bonus loyalty points to top-tier clients to boost retention and word-of-mouth.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-ai">Loyalty Engine</span>
                        <button class="action-btn" style="background:#a855f7;color:#fff;" onclick="triggerAutomation('reward_vip_customers')">
                            <i class="fas fa-crown me-1"></i> Award Points
                        </button>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($mods['appointments']): ?>
                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(16,185,129,.1);color:var(--ai-emerald);"><i class="bi bi-tag"></i></div>
                        <div>
                            <div class="action-card-title">Off-Peak Discount Activation</div>
                            <div class="action-card-desc">Applies 15% auto-discount to slow 9–11 AM weekday slots to boost occupancy.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-manual">Off-Peak</span>
                        <button class="action-btn" style="background:var(--ai-emerald);color:#fff;" onclick="triggerAutomation('run_offpeak_discount')">
                            <i class="fas fa-tag me-1"></i> Activate
                        </button>
                    </div>
                </div>

                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(99,102,241,.1);color:var(--ai-indigo);"><i class="bi bi-calendar-check"></i></div>
                        <div>
                            <div class="action-card-title">Smart Slot Recommender</div>
                            <div class="action-card-desc">Suggests optimal re-booking slots based on each client's personal visit cadence.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-ai">Cadence AI</span>
                        <button class="action-btn" style="background:var(--ai-indigo);color:#fff;" onclick="triggerAutomation('recommend_slots')">
                            <i class="fas fa-calendar-check me-1"></i> Run
                        </button>
                    </div>
                </div>
                <?php endif; ?>

                <div class="action-card">
                    <div class="action-card-header">
                        <div class="action-card-icon" style="background:rgba(245,158,11,.1);color:var(--ai-amber);"><i class="bi bi-bullseye"></i></div>
                        <div>
                            <div class="action-card-title">Milestone WhatsApp Campaign</div>
                            <div class="action-card-desc">Sends congratulatory offers to clients reaching booking or loyalty milestones.</div>
                        </div>
                    </div>
                    <div class="action-card-footer">
                        <span class="action-status-badge badge-auto">Auto-Trigger</span>
                        <button class="action-btn" style="background:var(--ai-amber);color:#fff;" onclick="triggerAutomation('send_milestone_offers')">
                            <i class="fas fa-gift me-1"></i> Send
                        </button>
                    </div>
                </div>

            </div>
        </div>

        
        <div class="ai-pane" id="pane-analytics">
            <div class="analytics-grid">

                
                <?php
                    $noShowList = array_merge(
                        $aiData['no_show_risk']['high_risk_list'] ?? [],
                        $aiData['no_show_risk']['medium_risk_list'] ?? []
                    );
                    $atRiskCustomers = $aiData['churn_risk']['high_risk_customers'] ?? [];
                    $topServices = $aiData['service_matrix'] ?? [];
                ?>
                <div class="analytics-card">
                    <div class="analytics-card-title">
                        <i class="bi bi-shield-check text-danger me-1"></i> No-Show Risk Radar
                        <span style="font-size:.68rem;background:rgba(244,63,94,.1);color:var(--ai-rose);border-radius:20px;padding:1px 8px;font-weight:600;">
                            <?php echo e(count($noShowList)); ?> flagged
                        </span>
                    </div>
                    <?php if(count($noShowList) > 0): ?>
                        <?php $__currentLoopData = array_slice($noShowList, 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="risk-row">
                            <div>
                                <div class="risk-name"><?php echo e($booking['customer_name'] ?? 'Unknown'); ?></div>
                                <div style="font-size:.68rem;color:var(--ai-muted);"><?php echo e($booking['service_name'] ?? 'Service'); ?> · <?php echo e($booking['booking_date'] ?? ''); ?> <?php echo e($booking['start_time'] ?? ''); ?></div>
                            </div>
                            <span class="risk-pct <?php echo e(($booking['risk_score'] ?? 0) >= 60 ? 'risk-high' : (($booking['risk_score'] ?? 0) >= 35 ? 'risk-medium' : 'risk-low')); ?>">
                                <?php echo e($booking['risk_score'] ?? 0); ?>%
                            </span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <button class="btn btn-sm mt-3 w-100 fw-semibold" style="background:var(--ai-rose);color:#fff;border-radius:8px;font-size:.76rem;" onclick="triggerAutomation('trigger_noshow_confirmations')">
                            <i class="fas fa-shield-alt me-1"></i> Send All Confirmations
                        </button>
                    <?php else: ?>
                        <div class="empty-state" style="padding:16px;">
                            <i class="fas fa-shield-check" style="color:var(--ai-emerald);font-size:2rem;display:block;margin-bottom:8px;"></i>
                            <p style="font-size:.78rem;color:var(--ai-muted);margin:0;">No high-risk upcoming bookings detected</p>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="analytics-card">
                    <div class="analytics-card-title">
                        <i class="bi bi-graph-down-arrow text-warning me-1"></i> Churn Prediction
                        <span class="ms-auto" style="font-size:.68rem;color:var(--ai-muted);"><?php echo e($churnRiskCount); ?> flagged</span>
                    </div>
                    <?php if(count($atRiskCustomers) > 0): ?>
                        <?php $__currentLoopData = array_slice($atRiskCustomers, 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="risk-row">
                            <div>
                                <div class="risk-name"><?php echo e($cr['name'] ?? 'Unknown'); ?></div>
                                <div style="font-size:.68rem;color:var(--ai-muted);">Idle <?php echo e($cr['days_since_last_visit'] ?? '?'); ?>d · Spent <?php echo e(format_currency($cr['total_spent'] ?? 0)); ?></div>
                            </div>
                            <span class="risk-pct risk-high"><?php echo e($cr['risk_score'] ?? 75); ?>%</span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <button class="btn btn-sm mt-3 w-100 fw-semibold" style="background:var(--ai-amber);color:#fff;border-radius:8px;font-size:.76rem;" onclick="triggerAutomation('run_churn_campaign')">
                            <i class="fas fa-envelope me-1"></i> Launch Recovery Campaign
                        </button>
                    <?php else: ?>
                        <div class="empty-state" style="padding:16px;">
                            <i class="fas fa-users" style="color:var(--ai-emerald);font-size:2rem;display:block;margin-bottom:8px;"></i>
                            <p style="font-size:.78rem;color:var(--ai-muted);margin:0;">All clients are actively returning</p>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="analytics-card">
                    <div class="analytics-card-title">
                        <i class="bi bi-star-fill text-primary me-1"></i> Top Revenue Services
                    </div>
                    <?php $__empty_1 = true; $__currentLoopData = $topServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="risk-row">
                        <div>
                            <span style="font-size:.68rem;background:rgba(99,102,241,.1);color:var(--ai-indigo);border-radius:4px;padding:1px 6px;margin-right:6px;">
                                #<?php echo e($i+1); ?>

                            </span>
                            <span class="risk-name"><?php echo e($svc['name'] ?? 'Service'); ?></span>
                        </div>
                        <span style="font-size:.74rem;color:var(--ai-muted);"><?php echo e($svc['completed_bookings'] ?? 0); ?> bookings · <?php echo e(format_currency($svc['total_revenue'] ?? 0)); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state" style="padding:16px;">
                            <p style="font-size:.78rem;color:var(--ai-muted);margin:0;">No completed booking data yet</p>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="analytics-card">
                    <div class="analytics-card-title">
                        <i class="bi bi-bar-chart-line-fill text-success me-1"></i> AI Revenue Intelligence
                    </div>
                    <div class="risk-row">
                        <span class="risk-name">Predicted 30-day Revenue</span>
                        <strong style="color:var(--ai-emerald);"><?php echo e(format_currency($predictedRev)); ?></strong>
                    </div>
                    <div class="risk-row">
                        <span class="risk-name">Last 30-day Revenue</span>
                        <strong><?php echo e(format_currency($aiData['forecast']['last_30_revenue'] ?? 0)); ?></strong>
                    </div>
                    <div class="risk-row">
                        <span class="risk-name">Retention Rate</span>
                        <strong><?php echo e($retentionPct); ?>%</strong>
                    </div>
                    <div class="risk-row">
                        <span class="risk-name">Low-Stock Inventory Items</span>
                        <span class="risk-pct <?php echo e(($aiData['inventory_forecast']['at_risk_items_count'] ?? 0) > 0 ? 'risk-high' : 'risk-low'); ?>">
                            <?php echo e($aiData['inventory_forecast']['at_risk_items_count'] ?? 0); ?>

                        </span>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-sm w-100 fw-semibold" style="background:var(--ai-indigo);color:#fff;border-radius:8px;font-size:.76rem;" onclick="quickPrompt('Give me a full revenue analysis for this month')">
                            <i class="fas fa-brain me-1"></i> Ask AI for Full Analysis
                        </button>
                    </div>
                </div>

            </div>
        </div>

        
        <div class="ai-pane" id="pane-marketing">
            <div class="marketing-layout">

                
                <div>
                    <div class="section-label mb-2">Campaign Generator</div>
                    <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                        <div class="mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Campaign Goal</label>
                            <select class="form-select" id="mktGoal">
                                <option value="re_engagement">Re-engage Lapsed Clients</option>
                                <option value="promotion">Flash Promotion / Discount</option>
                                <option value="new_service">Announce New Service</option>
                                <option value="seasonal">Seasonal / Festival Offer</option>
                                <option value="vip">VIP Exclusive Reward</option>
                                <option value="referral">Referral Drive</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Target Audience</label>
                            <select class="form-select" id="mktAudience">
                                <option value="all">All Clients</option>
                                <option value="vip">VIP Clients Only</option>
                                <option value="lapsed">Lapsed (30+ days)</option>
                                <option value="new">New Clients (1 visit)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark mb-1">Channels</label>
                            <div class="channel-toggle-row">
                                <?php if($mods['whatsapp']): ?>
                                <button type="button" class="channel-btn active" data-channel="whatsapp" onclick="toggleChannel(this)">
                                    <i class="bi bi-whatsapp text-success me-1"></i> WhatsApp
                                </button>
                                <?php endif; ?>
                                <?php if($mods['sms']): ?>
                                <button type="button" class="channel-btn <?php echo e(!$mods['whatsapp'] ? 'active' : ''); ?>" data-channel="sms" onclick="toggleChannel(this)">
                                    <i class="bi bi-chat-dots text-info me-1"></i> SMS
                                </button>
                                <?php endif; ?>
                                <?php if($mods['marketing']): ?>
                                <button type="button" class="channel-btn <?php echo e(!$mods['whatsapp'] && !$mods['sms'] ? 'active' : ''); ?>" data-channel="email" onclick="toggleChannel(this)">
                                    <i class="bi bi-envelope text-primary me-1"></i> Email
                                </button>
                                <?php endif; ?>
                                <button type="button" class="channel-btn <?php echo e(!$mods['whatsapp'] && !$mods['sms'] && !$mods['marketing'] ? 'active' : ''); ?>" data-channel="social" onclick="toggleChannel(this)">
                                    <i class="bi bi-instagram text-danger me-1"></i> Social
                                </button>
                            </div>
                        </div>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['marketing.create_campaigns', 'ai.copilot'])): ?>
                            <button class="btn w-100 fw-semibold py-2 rounded-3" style="background:linear-gradient(135deg,var(--ai-indigo),var(--ai-violet));color:#fff;font-size:.82rem;" onclick="generateAiMarketing()">
                                <i class="fas fa-wand-magic-sparkles me-2"></i> Generate AI Campaign Copy
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div>
                    <div class="section-label mb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span>Campaign Preview</span>
                        <div class="mkt-preview-tabs" id="mktPreviewTabs" style="display:none;">
                            <button type="button" class="mkt-tab-btn active" data-tab="whatsapp" onclick="switchPreviewTab('whatsapp')">
                                <i class="bi bi-whatsapp text-success me-1"></i> WhatsApp
                            </button>
                            <button type="button" class="mkt-tab-btn" data-tab="sms" onclick="switchPreviewTab('sms')">
                                <i class="bi bi-chat-dots text-info me-1"></i> SMS
                            </button>
                            <button type="button" class="mkt-tab-btn" data-tab="email" onclick="switchPreviewTab('email')">
                                <i class="bi bi-envelope text-primary me-1"></i> Email
                            </button>
                            <button type="button" class="mkt-tab-btn" data-tab="social" onclick="switchPreviewTab('social')">
                                <i class="bi bi-instagram text-danger me-1"></i> Social
                            </button>
                        </div>
                    </div>
                    <div class="mkt-preview" id="mktPreviewBox">
                        <button class="mkt-copy-btn" id="mktCopyBtn" onclick="copyMktText()" style="display:none;">
                            <i class="bi bi-copy me-1"></i> Copy Copywriting
                        </button>
                        <div class="mkt-preview-label" id="mktPreviewHeader">AI-Generated Campaign Copy</div>
                        <div class="mkt-preview-text text-muted" id="mktPreviewText" style="color:#94a3b8;">
                            Generated copy will appear here with interactive preview cards for WhatsApp, SMS, Email, and Social.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="ai-pane" id="pane-consultation">
            <div class="consult-layout">

                <div class="consult-form-card">
                    <div class="section-label mb-2">
                        <?php if($salon->business_type === 'barber'): ?><i class="bi bi-scissors text-purple me-1"></i> Grooming Consultation Engine <?php else: ?><i class="bi bi-brush text-pink me-1"></i> Hair & Beauty Consultation Engine <?php endif; ?>
                    </div>
                    <form id="consultationForm" onsubmit="runAiConsultation(event)">
                        <div class="mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Consultation Type</label>
                            <select class="form-select" id="consultType" onchange="toggleConsultFields()">
                                <option value="hair"><?php echo e($salon->business_type === 'barber' ? "Men's Hairstyle, Cut & Fade" : "Hairstyle & Cut Recommendation"); ?></option>
                                <?php if($salon->business_type !== 'barber'): ?>
                                <option value="hair_color">Hair Color & Shade Recommendation</option>
                                <?php endif; ?>
                                <option value="skin_beauty"><?php echo e($salon->business_type === 'barber' ? "Beard Grooming & Skin Care" : "Skin & Beauty Consultation"); ?></option>
                            </select>
                        </div>
                        <div class="mb-2" id="faceShapeWrapper">
                            <label class="form-label fw-semibold small text-dark mb-1">Face Shape</label>
                            <select class="form-select" id="faceShapeInput">
                                <option value="oval">Oval (Versatile)</option>
                                <option value="round">Round (Soft Angles)</option>
                                <option value="square">Square (Defined Jawline)</option>
                                <option value="heart">Heart (Wider Forehead)</option>
                                <option value="diamond">Diamond (High Cheekbones)</option>
                            </select>
                        </div>
                        <div class="mb-2" id="hairTypeWrapper">
                            <label class="form-label fw-semibold small text-dark mb-1">Hair Texture</label>
                            <select class="form-select" id="hairTypeInput">
                                <option value="straight">Straight</option>
                                <option value="wavy">Wavy</option>
                                <option value="curly">Curly / Textured</option>
                                <option value="thick">Thick / Coarse</option>
                                <option value="thin">Fine / Thinning</option>
                            </select>
                        </div>
                        <div class="mb-2" id="occasionWrapper">
                            <label class="form-label fw-semibold small text-dark mb-1">Occasion / Event</label>
                            <select class="form-select" id="occasionInput">
                                <option value="daily">Daily Casual</option>
                                <option value="wedding">Wedding / Bridal</option>
                                <option value="party">Party / Evening</option>
                                <option value="corporate">Corporate</option>
                            </select>
                        </div>
                        <div class="mb-2" id="concernWrapper" style="display:none;">
                            <label class="form-label fw-semibold small text-dark mb-1">Primary Skin Concern</label>
                            <select class="form-select" id="concernInput">
                                <option value="dullness">Dullness & Radiance</option>
                                <option value="acne_prone">Acne & Breakouts</option>
                                <option value="aging">Anti-Aging & Firmness</option>
                                <option value="sensitivity">Sensitivity & Redness</option>
                                <option value="pigmentation">Pigmentation & Dark Spots</option>
                                <option value="dehydration">Deep Hydration</option>
                            </select>
                        </div>
                        <div class="mb-2" id="skinTypeWrapper" style="display:none;">
                            <label class="form-label fw-semibold small text-dark mb-1">Skin Type</label>
                            <select class="form-select" id="skinTypeInput">
                                <option value="combination">Combination</option>
                                <option value="oily">Oily</option>
                                <option value="dry">Dry</option>
                                <option value="sensitive">Sensitive</option>
                                <option value="normal">Normal</option>
                            </select>
                        </div>
                        <?php if($salon->business_type !== 'barber'): ?>
                        <div class="mb-2" id="hairColorWrapper" style="display:none;">
                            <label class="form-label fw-semibold small text-dark mb-1">Current Hair Color</label>
                            <select class="form-select" id="currentHairColor">
                                <option value="black">Natural Black</option>
                                <option value="brown">Dark Brown</option>
                                <option value="light_brown">Light Brown</option>
                                <option value="blonde">Blonde</option>
                                <option value="red">Red / Auburn</option>
                                <option value="grey">Grey / White</option>
                            </select>
                            <label class="form-label fw-semibold small text-dark mt-2 mb-1">Skin Undertone</label>
                            <select class="form-select" id="skinToneInput">
                                <option value="warm">Warm</option>
                                <option value="cool">Cool</option>
                                <option value="neutral">Neutral</option>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark mb-1">Client Notes (optional)</label>
                            <textarea class="form-control" id="consultNotes" rows="2" placeholder="Allergies, preferences, past treatments…"></textarea>
                        </div>
                        <button type="submit" class="btn w-100 fw-semibold py-2 rounded-3" style="background:linear-gradient(135deg,#7c3aed,#a855f7);color:#fff;font-size:.82rem;">
                            <i class="fas fa-sparkles me-2"></i> Run AI Consultation
                        </button>
                    </form>
                </div>

                <div class="consult-result" id="consultResult">
                    <div class="empty-state" style="padding:20px;">
                        <i class="fas fa-wand-magic-sparkles" style="font-size:2rem;color:rgba(168,85,247,.5);display:block;margin-bottom:10px;"></i>
                        <p style="font-size:.8rem;color:rgba(255,255,255,.5);">Fill the form and click Run AI Consultation to see personalised recommendations.</p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="ai-pane" id="pane-briefing">
            <div class="briefing-layout">

                <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                    <div class="section-label mb-2">Configure Briefing</div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold small text-dark mb-1">Staff Member</label>
                        <select class="form-select" id="briefingStaffSelect">
                            <option value="<?php echo e(auth()->id()); ?>"><?php echo e(auth()->user()->name); ?> (You)</option>
                            <?php $__currentLoopData = \App\Models\User::where('salon_id', $salon->id)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($stUser->id !== auth()->id()): ?>
                                    <option value="<?php echo e($stUser->id); ?>"><?php echo e($stUser->name); ?></option>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark mb-1">Shift Date</label>
                        <input type="date" class="form-control" id="briefingDate" value="<?php echo e(date('Y-m-d')); ?>">
                    </div>
                    <button class="btn w-100 fw-semibold py-2 rounded-3" style="background:linear-gradient(135deg,#1e1b4b,#4338ca);color:#fff;font-size:.82rem;" onclick="loadStaffBriefing()">
                        <i class="fas fa-coffee me-2"></i> Generate Shift Briefing
                    </button>
                </div>

                <div class="briefing-result" id="briefingResult">
                    <div class="empty-state" id="briefingEmpty" style="padding:24px;">
                        <i class="fas fa-headphones-alt" style="font-size:2rem;color:rgba(255,255,255,.25);display:block;margin-bottom:10px;"></i>
                        <p style="font-size:.8rem;color:rgba(255,255,255,.5);">Select a staff member and date, then generate the AI shift briefing.</p>
                    </div>
                    <div id="briefingContent" style="display:none;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,.12);">
                            <div>
                                <h6 class="fw-bold text-white mb-0" id="bStaffName">Briefing</h6>
                                <span style="font-size:.7rem;color:rgba(255,255,255,.6);" id="bShiftDate"></span>
                            </div>
                            <div class="text-end">
                                <div style="font-size:.68rem;color:rgba(255,255,255,.5);">Capacity</div>
                                <span class="fw-bold fs-5 text-success" id="bCapacityPct">0%</span>
                            </div>
                        </div>
                        <div style="background:rgba(255,255,255,.07);border-radius:8px;padding:10px 12px;margin-bottom:10px;">
                            <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:rgba(255,255,255,.5);margin-bottom:5px;">
                                <i class="fas fa-volume-up me-1" style="color:#fcd34d;"></i>AI Audio Briefing
                            </div>
                            <p class="mb-0 small" id="bSpeechText" style="line-height:1.6;font-size:.8rem;color:rgba(255,255,255,.85);"></p>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div style="background:rgba(255,255,255,.07);border-radius:8px;padding:8px 10px;">
                                    <div style="font-size:.66rem;color:rgba(255,255,255,.5);margin-bottom:4px;"><i class="fas fa-star text-warning me-1"></i>VIP Arrivals</div>
                                    <div id="bVipList" style="font-size:.74rem;color:rgba(255,255,255,.8);">—</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(255,255,255,.07);border-radius:8px;padding:8px 10px;">
                                    <div style="font-size:.66rem;color:rgba(255,255,255,.5);margin-bottom:4px;"><i class="fas fa-coins text-warning me-1"></i>Month Commission</div>
                                    <div class="fw-bold" id="bMonthComm" style="font-size:.88rem;color:#fcd34d;">—</div>
                                    <div style="font-size:.68rem;color:rgba(255,255,255,.4);">Gap to next tier: <span id="bTierGap">—</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


<div class="modal fade" id="styleLightboxModal" tabindex="-1" aria-labelledby="styleModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:#0f172a;border:1px solid #334155;color:#f8fafc;border-radius:16px;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,.6);">
            <div class="modal-header" style="border-bottom:1px solid #1e293b;padding:14px 20px;">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge" id="styleModalCategory" style="background:rgba(99,102,241,.25);color:#a5b4fc;border:1px solid rgba(99,102,241,.4);font-size:.72rem;">Style Preview</span>
                    <h5 class="modal-title fs-6 fw-bold text-white mb-0" id="styleModalTitle">Hairstyle Consultation</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-6" style="background:#020617;display:flex;align-items:center;justify-content:center;min-height:300px;max-height:420px;overflow:hidden;position:relative;">
                        <img id="styleModalImage" src="" alt="Style Photo" style="width:100%;height:100%;object-fit:cover;display:block;">
                        <div style="position:absolute;bottom:10px;left:10px;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);padding:4px 10px;border-radius:6px;font-size:.68rem;color:#cbd5e1;">
                            <i class="bi bi-camera me-1"></i> Visual Style Reference
                        </div>
                    </div>
                    <div class="col-md-6 p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-white-50 small mb-2" id="styleModalBestFor"></div>
                            <p class="small text-slate-300" id="styleModalDescription" style="line-height:1.6;color:#cbd5e1;font-size:.82rem;margin-bottom:12px;"></p>
                            
                            <div class="p-2 rounded-3 mb-3" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);">
                                <div style="font-size:.68rem;color:#94a3b8;font-weight:700;margin-bottom:2px;"><i class="bi bi-tools text-warning me-1"></i> MAINTENANCE & UPKEEP:</div>
                                <div style="font-size:.78rem;color:#f1f5f9;" id="styleModalMaintenance"></div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 pt-2" style="border-top:1px solid #1e293b;">
                            <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-sm btn-primary flex-grow-1" id="styleModalSelectBtn" onclick="selectStyleForChair()">
                                <i class="bi bi-check2-circle me-1"></i> Select for Client
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ═══════════════════════════════════════════════════════
// ROUTE TOKENS & CSRF
// ═══════════════════════════════════════════════════════
const csrfToken         = '<?php echo e(csrf_token()); ?>';
const chatUrl           = '<?php echo e(route("admin.ai.copilot",           ["salon_slug" => $salon->slug], false)); ?>';
const automationUrl     = '<?php echo e(route("admin.ai.automation",         ["salon_slug" => $salon->slug], false)); ?>';
const marketingUrl      = '<?php echo e(route("admin.ai.marketing.generate", ["salon_slug" => $salon->slug], false)); ?>';
const consultationUrl   = '<?php echo e(route("admin.ai.consultation",       ["salon_slug" => $salon->slug], false)); ?>';
const staffBriefingUrl  = '<?php echo e(route("admin.ai.staff.briefing",     ["salon_slug" => $salon->slug], false)); ?>';

// ═══════════════════════════════════════════════════════
// TAB SWITCHING
// ═══════════════════════════════════════════════════════
document.querySelectorAll('.ai-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.ai-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.ai-pane').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        const pane = document.getElementById(btn.dataset.pane);
        if (pane) pane.classList.add('active');
    });
});

// Channel toggles for Marketing Studio
function toggleChannel(btn) {
    btn.classList.toggle('active');
    const active = getSelectedChannels();
    if (active.length === 0) {
        btn.classList.add('active'); // Keep at least one channel selected
    }
}
function getSelectedChannels() {
    return Array.from(document.querySelectorAll('.channel-btn.active')).map(b => b.dataset.channel);
}

// ═══════════════════════════════════════════════════════
// HELPERS
// ═══════════════════════════════════════════════════════
function escapeHtml(t) {
    return t ? t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;') : '';
}
function formatMarkdown(text) {
    if (!text) return '';
    let f = escapeHtml(text);
    f = f.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    f = f.replace(/\*(.*?)\*/g, '<em>$1</em>');
    f = f.replace(/\n/g, '<br>');
    return f;
}
function scrollChat() {
    const box = document.getElementById('chatMessages');
    if (box) box.scrollTop = box.scrollHeight;
}

// ═══════════════════════════════════════════════════════
// THINKING CHAIN
// ═══════════════════════════════════════════════════════
function toggleThink(id) {
    const el = document.getElementById(id);
    const caret = document.getElementById('caret-' + id);
    if (!el) return;
    const isOpen = el.classList.toggle('show');
    if (caret) caret.classList.toggle('open', isOpen);
    if (isOpen) {
        el.querySelectorAll('.think-step').forEach((step, i) => {
            setTimeout(() => step.classList.add('visible'), i * 80);
        });
    }
}

function buildThinkHtml(steps, msgId) {
    if (!steps || !steps.length) return '';
    const thinkId = 'think-' + msgId;
    let html = `<button class="think-toggle" onclick="toggleThink('${thinkId}')">
        <span><i class="bi bi-cpu me-1"></i> Thinking Process</span>
        <span class="think-badge">${steps.length} steps</span>
        <span class="think-caret" id="caret-${thinkId}">▼</span>
    </button>
    <div class="think-steps" id="${thinkId}">`;
    steps.forEach(s => {
        html += `<div class="think-step">
            <div class="think-step-num">${s.step}</div>
            <div>
                <div class="think-step-phase">${escapeHtml(s.phase)}</div>
                <div class="think-step-detail">${escapeHtml(s.detail)}</div>
            </div>
        </div>`;
    });
    html += `</div>`;
    return html;
}

// ═══════════════════════════════════════════════════════
// COPILOT CHAT
// ═══════════════════════════════════════════════════════
let msgCounter = 0;
let isChatPending = false;

function quickPrompt(text) {
    if (isChatPending) return;
    // Switch to copilot tab
    document.querySelectorAll('.ai-tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.ai-pane').forEach(p => p.classList.remove('active'));
    document.querySelector('[data-pane="pane-copilot"]').classList.add('active');
    document.getElementById('pane-copilot').classList.add('active');

    document.getElementById('copilotInput').value = text;
    sendCopilotMessage();
}

async function sendCopilotMessage() {
    if (isChatPending) return;

    const input = document.getElementById('copilotInput');
    const sendBtn = document.getElementById('chatSendBtn');
    const message = input.value.trim();
    if (!message) return;

    const box = document.getElementById('chatMessages');

    // User bubble
    box.insertAdjacentHTML('beforeend', `<div class="msg-user">${escapeHtml(message)}</div>`);
    input.value = '';
    scrollChat();
    isChatPending = true;
    sendBtn.disabled = true;
    sendBtn.innerHTML = '<i class="bi bi-hourglass-split spin"></i>';

    // Typing indicator — animated dots
    const typingId = 'typing-' + (++msgCounter);
    box.insertAdjacentHTML('beforeend', `
        <div class="msg-ai" id="${typingId}" style="display:flex;align-items:center;gap:8px;">
            <span class="typing-dots"><span></span><span></span><span></span></span>
            <span style="font-size:.78rem;color:#94a3b8;">AI is thinking…</span>
        </div>`);
    scrollChat();

    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 25000);

    try {
        const res = await fetch(chatUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ message }),
            signal: controller.signal
        });
        clearTimeout(timeoutId);

        // Controller returns copilotResponse directly (has 'response', 'thinking_process', 'suggested_actions')
        const data = await res.json();

        document.getElementById(typingId)?.remove();

        // Handle error type response
        if (data.type === 'error') {
            box.insertAdjacentHTML('beforeend', `
                <div class="msg-ai">
                    <i class="bi bi-exclamation-triangle text-danger me-1"></i>
                    <span style="font-size:.82rem;margin-left:6px;">${escapeHtml(data.response || 'AI error occurred.')}</span>
                </div>`);
            scrollChat();
            return;
        }

        const aiMsgId = 'ai-' + (++msgCounter);
        let content = '';

        // Thinking chain (array of {step, phase, detail})
        if (data.thinking_process?.length) {
            content += buildThinkHtml(data.thinking_process, aiMsgId);
        }

        // Response body — controller returns 'response' key
        const responseText = data.response || data.message || 'No response.';
        content += `<div class="ai-response-body" style="font-size:.84rem;line-height:1.65;">${formatMarkdown(responseText)}</div>`;

        // Copy response button
        const copyId = 'copy-' + (++msgCounter);
        content += `<div style="margin-top:7px;">
            <button id="${copyId}" onclick="copyCopilotResponse('${copyId}', ${JSON.stringify(responseText)})" style="background:transparent;border:1px solid rgba(99,102,241,.3);color:#94a3b8;border-radius:6px;padding:2px 9px;font-size:.7rem;cursor:pointer;transition:all .15s;" onmouseover="this.style.borderColor='rgba(99,102,241,.7)';this.style.color='#c7d2fe'" onmouseout="this.style.borderColor='rgba(99,102,241,.3)';this.style.color='#94a3b8'">
                <i class="bi bi-clipboard me-1"></i>Copy
            </button>
        </div>`;

        // Action chips — controller returns 'suggested_actions' array of {label, action_key}
        if (data.suggested_actions?.length) {
            content += '<div class="chat-action-chips" style="margin-top:10px;">';
            data.suggested_actions.forEach(a => {
                const key = a.action_key || '';
                const lbl = escapeHtml(a.label || key || 'Action');
                const isNav = !!navActionUrls[key];
                const icon = isNav
                    ? '<i class="bi bi-box-arrow-up-right me-1" style="font-size:.65rem;"></i>'
                    : '<i class="bi bi-lightning-charge-fill me-1" style="font-size:.65rem;"></i>';
                const chipStyle = isNav
                    ? 'background:rgba(6,182,212,.12);border-color:rgba(6,182,212,.35);color:#67e8f9;'
                    : '';
                content += `<span class="chat-action-chip" style="${chipStyle}" onclick="triggerAutomation('${escapeHtml(key)}')" title="${isNav ? 'Open page' : 'Run automation'}">${icon}${lbl}</span>`;
            });
            content += '</div>';
        }

        box.insertAdjacentHTML('beforeend', `<div class="msg-ai" id="${aiMsgId}">${content}</div>`);
        scrollChat();

        // Auto-open thinking chain after a brief delay
        if (data.thinking_process?.length) {
            setTimeout(() => toggleThink('think-' + aiMsgId), 400);
        }

    } catch (err) {
        clearTimeout(timeoutId);
        document.getElementById(typingId)?.remove();
        const errorText = err.name === 'AbortError' 
            ? 'AI Copilot request timed out. Please try again.'
            : 'Failed to reach AI engine. Check your connection.';
        box.insertAdjacentHTML('beforeend', `
            <div class="msg-ai">
                <i class="bi bi-exclamation-triangle text-danger me-1"></i>
                <span style="font-size:.82rem;margin-left:6px;">${escapeHtml(errorText)}</span>
            </div>`);
        scrollChat();
    } finally {
        isChatPending = false;
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="bi bi-send-fill"></i>';
    }
}

// ═══════════════════════════════════════════════════════
// CLEAR CHAT / COPY RESPONSE / UTILITIES
// ═══════════════════════════════════════════════════════
function clearCopilotChat() {
    const box = document.getElementById('chatMessages');
    box.innerHTML = `<div class="msg-ai" id="welcomeMsg">
        <div style="display:flex;align-items:center;gap:7px;margin-bottom:7px;">
            <i class="bi bi-cpu-fill text-indigo-400 me-1"></i>
            <strong style="font-size:.8rem;"><?php echo e(addslashes($salon->name)); ?> AI Copilot ready</strong>
        </div>
        <div style="font-size:.82rem;line-height:1.6;">
            Chat cleared. I'm still connected to your live salon data. Ask me anything about your business.
        </div>
        <div class="chat-action-chips" style="margin-top:10px;">
            <span class="chat-action-chip" onclick="quickPrompt('Give me a full revenue breakdown for today vs yesterday')"><i class="bi bi-graph-up-arrow text-success me-1"></i> Today vs yesterday</span>
            <span class="chat-action-chip" onclick="quickPrompt('Which clients have not visited in 60 days or more?')"><i class="bi bi-person-x text-danger me-1"></i> Lapsed clients</span>
            <span class="chat-action-chip" onclick="quickPrompt('What is the average ticket size this week?')"><i class="bi bi-receipt text-info me-1"></i> Avg ticket</span>
            <span class="chat-action-chip" onclick="quickPrompt('Show staff utilization and idle time report')"><i class="bi bi-person-badge text-warning me-1"></i> Staff report</span>
        </div>
    </div>`;
}

function copyCopilotResponse(btnId, text) {
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.getElementById(btnId);
        if (btn) { btn.innerHTML = '<i class="bi bi-clipboard-check me-1"></i>Copied!'; setTimeout(() => { btn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copy'; }, 2000); }
    }).catch(() => {
        const ta = document.createElement('textarea');
        ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select(); document.execCommand('copy');
        document.body.removeChild(ta);
    });
}

// ═══════════════════════════════════════════════════════
// AUTOMATION TRIGGER
// ═══════════════════════════════════════════════════════
// Navigation action URLs — derived from current salon slug so no route() needed
const _slug = '<?php echo e($salon->slug); ?>';
const _base = '/' + _slug + '/admin';
const navActionUrls = {
    view_staff_schedule:    _base + '/staff/schedules',
    view_staff:             _base + '/staff',
    view_inventory:         _base + '/inventory',
    view_bookings:          _base + '/bookings',
    view_customers:         _base + '/customers',
    open_pos:               _base + '/pos',
    manage_services:        _base + '/services/categories',
    view_feedback:          _base + '/feedback',
    view_reports:           _base + '/reports/revenue',
};

async function triggerAutomation(action) {
    // ── Navigation actions: just redirect, no automation call ──
    if (navActionUrls[action] && navActionUrls[action] !== '#') {
        window.location.href = navActionUrls[action];
        return;
    }

    const labels = {
        fill_slow_slots: '48-Hour Slow Slot Filler',
        trigger_noshow_confirmations: 'No-Show Shield',
        run_churn_campaign: 'Churn Recovery Campaign',
        generate_po: 'Auto-PO Generator',
        reward_vip_customers: 'VIP Loyalty Points Disbursal',
        run_offpeak_discount: 'Off-Peak Discount',
        recommend_slots: 'Smart Slot Recommender',
        send_milestone_offers: 'Milestone Campaign',
        morning_briefing: 'Morning Shift Briefing',
    };
    const label = labels[action] || (action ? action.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'AI Automation');

    const result = await Swal.fire({
        title: `Run: ${label}?`,
        text: 'This will execute the AI automation for your salon.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        confirmButtonText: 'Run Now',
        cancelButtonText: 'Cancel',
    });
    if (!result.isConfirmed) return;

    Swal.fire({ title: `Running ${label}…`, didOpen: () => Swal.showLoading() });

    try {
        const res = await fetch(automationUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ action })
        });
        const data = await res.json();

        // Controller returns {success: true, result: {...}} or {success: false, error: '...'}
        if (data.success) {
            const r = data.result;
            let bodyHtml = '';

            if (!r || (Array.isArray(r) && r.length === 0)) {
                bodyHtml = `<p style="font-size:.88rem;">Automation ran successfully. No matching records found in the current dataset.</p>`;
            } else if (Array.isArray(r)) {
                bodyHtml = `<p style="font-size:.88rem;">Processed ${r.length} record(s) successfully for ${escapeHtml(label)}.</p>`;
            } else if (r.audio_text_briefing) {
                // Morning Shift Briefing
                bodyHtml = `<div style="text-align:left;font-size:.85rem;line-height:1.6;">
                    <div style="margin-bottom:8px;"><strong>${escapeHtml(r.staff_name || 'Staff')}</strong> · ${escapeHtml(r.date || '')} (${r.capacity_percentage ?? 0}% capacity)</div>
                    <div style="background:#f8fafc;border-radius:8px;padding:10px;border-left:3px solid #4f46e5;">${escapeHtml(r.audio_text_briefing)}</div>
                </div>`;
            } else {
                const summary = r.message || r.summary || r.status_message || `${label} completed successfully.`;
                bodyHtml = `<p style="font-size:.88rem;margin-bottom:8px;">${escapeHtml(summary)}</p>`;

                // Show Auto-PO items if returned
                if (Array.isArray(r.items) && r.items.length > 0) {
                    bodyHtml += `<div style="text-align:left;max-height:180px;overflow-y:auto;font-size:.76rem;background:#f8fafc;border-radius:8px;padding:8px;">`;
                    r.items.slice(0, 6).forEach(it => {
                        bodyHtml += `<div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #e2e8f0;">
                            <strong>${escapeHtml(it.item_name || '')}</strong>
                            <span>Stock: ${it.current_stock} · Order: <strong>+${it.recommended_reorder_qty}</strong> (${it.runway_days}d left)</span>
                        </div>`;
                    });
                    bodyHtml += `</div>`;
                }

                // Show 48-Hr Slow Slots preview if returned
                if (r.campaign_preview) {
                    bodyHtml += `<div style="text-align:left;font-size:.76rem;background:#f8fafc;border-radius:8px;padding:8px;margin-top:8px;">
                        <div style="font-weight:700;color:#4f46e5;margin-bottom:4px;">Promo Code: ${escapeHtml(r.discount_code || 'AI48FLASH15')}</div>
                        <div style="color:#475569;white-space:pre-wrap;">${escapeHtml(r.campaign_preview)}</div>
                    </div>`;
                }
            }

            Swal.fire({
                icon: 'success',
                title: label,
                html: bodyHtml,
                confirmButtonColor: '#4f46e5',
                width: '540px',
            });
        } else {
            Swal.fire('Error', data.error || data.message || 'The automation failed.', 'error');
        }
    } catch (err) {
        Swal.fire('Network Error', 'Could not reach the automation engine.', 'error');
    }
}

// ═══════════════════════════════════════════════════════
// AI MARKETING GENERATOR & MULTI-CHANNEL PREVIEWS
// ═══════════════════════════════════════════════════════
window.lastCampaignData = null;
window.activePreviewTab = 'whatsapp';

function switchPreviewTab(tabKey) {
    window.activePreviewTab = tabKey;
    document.querySelectorAll('.mkt-tab-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.tab === tabKey);
    });
    if (window.lastCampaignData) {
        renderActiveChannelPreview(window.lastCampaignData, tabKey);
    }
}

async function generateAiMarketing() {
    const goal     = document.getElementById('mktGoal').value;
    const audience = document.getElementById('mktAudience').value;
    const channels = getSelectedChannels();

    if (!channels.length) {
        Swal.fire({
            icon: 'warning',
            title: 'Select a Channel',
            text: 'Please select at least one campaign channel (WhatsApp, SMS, Email, or Social).',
            confirmButtonColor: '#4f46e5'
        });
        return;
    }

    const preview = document.getElementById('mktPreviewText');
    const copyBtn = document.getElementById('mktCopyBtn');
    const tabsRow = document.getElementById('mktPreviewTabs');

    preview.style.color = '#94a3b8';
    preview.innerHTML = `
        <div style="text-align:center;padding:36px 20px;">
            <div class="spinner-border spinner-border-sm text-indigo-400 mb-2" role="status"></div>
            <div style="font-size:.85rem;color:#cbd5e1;font-weight:600;">Generating AI Campaign Copy…</div>
            <div style="font-size:.74rem;color:#94a3b8;margin-top:4px;">Crafting domain copy for ${escapeHtml(channels.join(', ').toUpperCase())}</div>
        </div>
    `;
    copyBtn.style.display = 'none';

    try {
        const res = await fetch(marketingUrl, {
            method : 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body   : JSON.stringify({ campaign_type: goal, target_audience: audience, channels })
        });
        const data = await res.json();

        if (data.success && data.data) {
            window.lastCampaignData = data.data;
            if (tabsRow) tabsRow.style.display = 'flex';
            copyBtn.style.display = 'block';

            const firstActive = channels.find(c => ['whatsapp', 'sms', 'email', 'social'].includes(c)) || 'whatsapp';
            window.activePreviewTab = firstActive;
            document.querySelectorAll('.mkt-tab-btn').forEach(b => {
                b.classList.toggle('active', b.dataset.tab === firstActive);
            });

            renderActiveChannelPreview(data.data, firstActive);
        } else {
            preview.style.color = '#f43f5e';
            preview.innerHTML = `<div style="padding:20px;text-align:center;"><i class="bi bi-exclamation-circle text-danger me-2"></i> ${escapeHtml(data.error || 'Failed to generate campaign copy.')}</div>`;
        }
    } catch (err) {
        preview.style.color = '#f43f5e';
        preview.innerHTML = `<div style="padding:20px;text-align:center;"><i class="bi bi-exclamation-triangle text-danger me-2"></i> Network error. Please try again.</div>`;
    }
}

function renderActiveChannelPreview(d, activeChannel) {
    const preview = document.getElementById('mktPreviewText');
    const headerLabel = document.getElementById('mktPreviewHeader');
    const copy = d.copywriting || {};

    const goalLabel = (d.campaign_type || document.getElementById('mktGoal').value || '').replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    const audLabel = (d.target_segment || document.getElementById('mktAudience').value || '').replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    const discount = d.discount || '';

    let headerHtml = `
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,.08);">
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="font-size:.72rem;font-weight:700;letter-spacing:.05em;color:#a5b4fc;text-transform:uppercase;">${escapeHtml(goalLabel)} · ${escapeHtml(audLabel)}</span>
            </div>
            ${discount ? `<span style="font-size:.7rem;background:rgba(245,158,11,.2);color:#fcd34d;border-radius:4px;padding:2px 8px;font-weight:700;"><i class="bi bi-tag-fill me-1"></i> ${escapeHtml(discount)}</span>` : ''}
        </div>
    `;

    let cardHtml = '';
    let copyText = '';

    if (activeChannel === 'whatsapp') {
        const text = copy.whatsapp || copy.sms || 'Special offer from our salon.';
        copyText = text;
        cardHtml = `
            <div style="background:#0b141a;border:1px solid #1f2c34;border-radius:12px;padding:14px;box-shadow:0 4px 14px rgba(0,0,0,.35);">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;padding-bottom:8px;border-bottom:1px solid rgba(255,255,255,.06);">
                    <div style="width:28px;height:28px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;color:#fff;">
                        <i class="bi bi-whatsapp" style="font-size:.9rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:.76rem;font-weight:700;color:#e9edef;"><?php echo e($salon->name); ?></div>
                        <div style="font-size:.65rem;color:#8696a0;">Official WhatsApp Broadcast</div>
                    </div>
                </div>
                <div style="background:#005c4b;color:#e9edef;border-radius:8px 8px 8px 2px;padding:12px 14px;font-size:.82rem;line-height:1.6;white-space:pre-wrap;box-shadow:0 1px 2px rgba(0,0,0,.2);">
                    ${formatMarkdown(text)}
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;font-size:.68rem;color:#8696a0;">
                    <span><i class="bi bi-check2-all text-info me-1"></i> Formatted for WhatsApp Message</span>
                    <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size:.68rem;border-color:rgba(255,255,255,.2);" onclick="copySpecificText('${escapeHtml(text.replace(/'/g, "\\'"))}')">
                        <i class="bi bi-clipboard me-1"></i> Copy WhatsApp Message
                    </button>
                </div>
            </div>
        `;
    } else if (activeChannel === 'sms') {
        const text = copy.sms || copy.whatsapp || 'Exclusive salon offer available today!';
        copyText = text;
        const charCount = text.length;
        const segments = Math.ceil(charCount / 160) || 1;
        cardHtml = `
            <div style="background:#1e293b;border:1px solid #334155;border-radius:12px;padding:14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <div style="font-size:.76rem;font-weight:700;color:#93c5fd;"><i class="bi bi-chat-dots-fill me-1"></i> SMS Mobile Copy</div>
                    <span style="font-size:.68rem;background:rgba(59,130,246,.2);color:#93c5fd;border-radius:4px;padding:2px 8px;">${charCount} chars · ${segments} segment(s)</span>
                </div>
                <div style="background:#0f172a;border:1px solid #334155;border-radius:10px;padding:12px 14px;font-size:.82rem;color:#f1f5f9;line-height:1.6;white-space:pre-wrap;">
                    ${escapeHtml(text)}
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:10px;">
                    <button type="button" class="btn btn-sm btn-outline-info py-0 px-2" style="font-size:.68rem;" onclick="copySpecificText('${escapeHtml(text.replace(/'/g, "\\'"))}')">
                        <i class="bi bi-clipboard me-1"></i> Copy SMS Copy
                    </button>
                </div>
            </div>
        `;
    } else if (activeChannel === 'email') {
        const subject = copy.email_subject || `${goalLabel} — Special Invitation from <?php echo e($salon->name); ?>`;
        const body = copy.email_body || copy.whatsapp || 'Hi there, we have a special promotion waiting for you.';
        copyText = `Subject: ${subject}\n\n${body}`;
        cardHtml = `
            <div style="background:#1e293b;border:1px solid #334155;border-radius:12px;padding:14px;">
                <div style="margin-bottom:10px;padding-bottom:8px;border-bottom:1px solid rgba(255,255,255,.08);">
                    <div style="font-size:.7rem;color:#94a3b8;margin-bottom:3px;">EMAIL SUBJECT:</div>
                    <div style="font-size:.84rem;font-weight:700;color:#f8fafc;background:#0f172a;padding:7px 10px;border-radius:6px;border:1px solid #334155;">
                        ${escapeHtml(subject)}
                    </div>
                </div>
                <div style="font-size:.7rem;color:#94a3b8;margin-bottom:4px;">EMAIL BODY:</div>
                <div style="background:#0f172a;border:1px solid #334155;border-radius:8px;padding:12px 14px;font-size:.81rem;color:#f1f5f9;line-height:1.65;white-space:pre-wrap;max-height:220px;overflow-y:auto;">
                    ${formatMarkdown(body)}
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:10px;">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.68rem;" onclick="copySpecificText('${escapeHtml(copyText.replace(/'/g, "\\'"))}')">
                        <i class="bi bi-clipboard me-1"></i> Copy Email Draft
                    </button>
                </div>
            </div>
        `;
    } else if (activeChannel === 'social') {
        const caption = copy.instagram_caption || copy.whatsapp || 'Fresh style waiting for you!';
        copyText = caption;
        cardHtml = `
            <div style="background:#1e293b;border:1px solid #334155;border-radius:12px;padding:14px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                    <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);display:flex;align-items:center;justify-content:center;color:#fff;">
                        <i class="bi bi-instagram" style="font-size:.85rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:.78rem;font-weight:700;color:#f8fafc;"><?php echo e($salon->name); ?></div>
                        <div style="font-size:.65rem;color:#94a3b8;">Instagram Post / Reel Caption</div>
                    </div>
                </div>
                <div style="background:#0f172a;border:1px solid #334155;border-radius:8px;padding:12px 14px;font-size:.81rem;color:#f1f5f9;line-height:1.65;white-space:pre-wrap;">
                    ${escapeHtml(caption).replace(/(#\w+)/g, '<span style="color:#60a5fa;font-weight:600;">$1</span>')}
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:10px;">
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:.68rem;" onclick="copySpecificText('${escapeHtml(copyText.replace(/'/g, "\\'"))}')">
                        <i class="bi bi-clipboard me-1"></i> Copy Caption
                    </button>
                </div>
            </div>
        `;
    }

    preview.innerHTML = headerHtml + cardHtml;
    preview.dataset.plainText = copyText;
}

function copySpecificText(text) {
    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Copied to clipboard!',
            showConfirmButton: false,
            timer: 1800
        });
    });
}

function copyMktText() {
    const preview = document.getElementById('mktPreviewText');
    const text    = preview.dataset.plainText || preview.textContent;
    copySpecificText(text);
}
// ═══════════════════════════════════════════════════════
// VISUAL CONSULTATION
// ═══════════════════════════════════════════════════════
function toggleConsultFields() {
    const type         = document.getElementById('consultType').value;
    const faceShape    = document.getElementById('faceShapeWrapper');
    const hairType     = document.getElementById('hairTypeWrapper');
    const concern      = document.getElementById('concernWrapper');
    const skinType     = document.getElementById('skinTypeWrapper');
    const colorWrap    = document.getElementById('hairColorWrapper');
    const occasion     = document.getElementById('occasionWrapper');
    const isBarberMode = '<?php echo e($salon->business_type); ?>' === 'barber';

    const show = el => el && (el.style.display = 'block');
    const hide = el => el && (el.style.display = 'none');

    if (type === 'hair') {
        show(faceShape); show(hairType); show(occasion); hide(concern); hide(skinType); hide(colorWrap);
    } else if (type === 'hair_color') {
        hide(faceShape); hide(hairType); hide(occasion); hide(concern); hide(skinType); show(colorWrap);
    } else {
        // For barbers, keep Face Shape visible for beard styling recommendations!
        if (isBarberMode) show(faceShape); else hide(faceShape);
        hide(hairType); hide(occasion); show(concern); show(skinType); hide(colorWrap);
    }
}
document.addEventListener('DOMContentLoaded', toggleConsultFields);

let consultRequestId = 0;
window.currentVisualStyles = [];

async function runAiConsultation(e) {
    e.preventDefault();
    const thisRequestId = ++consultRequestId;
    const type         = document.getElementById('consultType').value;
    const faceShape    = document.getElementById('faceShapeInput')?.value;
    const hairType     = document.getElementById('hairTypeInput')?.value;
    const occasion     = document.getElementById('occasionInput')?.value;
    const skinConcern  = document.getElementById('concernInput')?.value;
    const skinType     = document.getElementById('skinTypeInput')?.value;
    const currentColor = document.getElementById('currentHairColor')?.value;
    const skinTone     = document.getElementById('skinToneInput')?.value;
    const notes        = document.getElementById('consultNotes')?.value;

    const resultBox = document.getElementById('consultResult');
    resultBox.innerHTML = `<div style="text-align:center;padding:32px;">
        <span class="spin" style="font-size:2rem;color:#a855f7;">⟳</span>
        <p style="font-size:.8rem;color:rgba(255,255,255,.5);margin-top:12px;">AI is analysing face morphology & style profile…</p>
    </div>`;

    try {
        const res = await fetch(consultationUrl, {
            method : 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body   : JSON.stringify({
                consultation_type: type,
                face_shape: faceShape,
                hair_type: hairType,
                occasion,
                skin_concern: skinConcern,
                skin_type: skinType,
                current_color: currentColor,
                skin_tone: skinTone,
                notes
            })
        });
        const data = await res.json();
        if (thisRequestId !== consultRequestId) return;

        if (data.success && data.data) {
            const c    = data.data;
            const recs = c.recommendations || {};
            window.currentVisualStyles = c.visual_styles || [];

            let html = `<div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(255,255,255,.45);margin-bottom:10px;">
                <i class="fas fa-sparkles me-1" style="color:#a855f7;"></i>AI Consultation Result
            </div>`;

            // 1. PROFILE / ANALYSIS CHIPS (handles analysis, skin_profile, current_analysis)
            const profileChips = c.analysis || c.skin_profile || c.current_analysis || {};
            if (Object.keys(profileChips).length) {
                html += `<div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px;">`;
                Object.entries(profileChips).forEach(([k, v]) => {
                    if (!v) return;
                    const label = k.replace(/_/g,' ').replace(/\b\w/g,l=>l.toUpperCase());
                    html += `<span style="font-size:.68rem;background:rgba(168,85,247,.18);color:#d8b4fe;border-radius:20px;padding:2px 10px;border:1px solid rgba(168,85,247,.3);">
                        ${escapeHtml(label)}: ${escapeHtml(String(v))}
                    </span>`;
                });
                html += `</div>`;
            }

            // 2. VISUAL STYLE CARDS & PHOTO GALLERY (Requested by user)
            if (window.currentVisualStyles.length) {
                html += `<div style="margin-bottom:12px;">
                    <div style="font-size:.72rem;color:#fbcfe8;font-weight:700;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                        <span><i class="bi bi-camera-fill text-pink-400 me-1"></i> VISUAL STYLE & CUT PREVIEWS</span>
                        <span style="font-size:.65rem;color:#94a3b8;">Click card to enlarge photo</span>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(180px, 1fr));gap:10px;">`;
                window.currentVisualStyles.forEach((vs, idx) => {
                    html += `
                        <div class="visual-style-card" onclick="openStyleLightbox(${idx})" style="background:#1e293b;border:1px solid #334155;border-radius:10px;overflow:hidden;cursor:pointer;transition:transform .15s,border-color .15s;" onmouseover="this.style.borderColor='#818cf8'" onmouseout="this.style.borderColor='#334155'">
                            <div style="height:115px;background:#090d16;position:relative;overflow:hidden;">
                                <img src="${escapeHtml(vs.image_url)}" alt="${escapeHtml(vs.name)}" style="width:100%;height:100%;object-fit:cover;display:block;" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=600&q=80';">
                                <span style="position:absolute;top:6px;left:6px;background:rgba(15,23,42,.85);color:#cbd5e1;font-size:.62rem;font-weight:700;padding:2px 6px;border-radius:4px;border:1px solid rgba(255,255,255,.1);">
                                    ${escapeHtml(vs.category || 'Style')}
                                </span>
                                <div style="position:absolute;bottom:6px;right:6px;background:rgba(99,102,241,.9);color:#fff;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;">
                                    <i class="bi bi-arrows-fullscreen"></i>
                                </div>
                            </div>
                            <div style="padding:8px 10px;">
                                <div style="font-size:.76rem;font-weight:700;color:#f8fafc;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    ${escapeHtml(vs.name)}
                                </div>
                                <div style="font-size:.66rem;color:#94a3b8;margin-top:2px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.35;">
                                    ${escapeHtml(vs.description || '')}
                                </div>
                                <div style="margin-top:6px;display:flex;justify-content:space-between;align-items:center;">
                                    <span style="font-size:.64rem;color:#818cf8;font-weight:600;"><i class="bi bi-eye me-1"></i>View Look</span>
                                    <span style="font-size:.6rem;color:#64748b;">${escapeHtml(vs.best_for ? vs.best_for.substring(0, 16) + '…' : '')}</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += `</div></div>`;
            }

            // 3. HAIR RECOMMENDATIONS
            if (recs.hairstyles?.length) {
                html += `<div style="background:rgba(255,255,255,.06);border-radius:8px;padding:10px 12px;margin-bottom:8px;">
                    <div style="font-size:.7rem;color:#c7d2fe;margin-bottom:7px;font-weight:700;"><i class="bi bi-scissors text-indigo-400 me-1"></i> RECOMMENDED STYLES</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">`;
                recs.hairstyles.forEach(h => {
                    html += `<span style="font-size:.76rem;background:rgba(99,102,241,.22);color:#c7d2fe;border-radius:6px;padding:4px 10px;border:1px solid rgba(99,102,241,.35);">
                        <i class="bi bi-check2 text-success me-1"></i>${escapeHtml(h)}
                    </span>`;
                });
                html += `</div>`;
                if (recs.styling_tip) {
                    html += `<div style="font-size:.77rem;color:#cbd5e1;margin-top:8px;line-height:1.55;padding-top:7px;border-top:1px solid rgba(255,255,255,.08);">
                        <i class="bi bi-lightbulb-fill text-warning me-1"></i> ${escapeHtml(recs.styling_tip)}
                    </div>`;
                }
                html += `</div>`;
            }

            // 4. COLOR RECOMMENDATIONS
            if (recs.recommended_shades?.length) {
                html += `<div style="background:rgba(255,255,255,.06);border-radius:8px;padding:10px 12px;margin-bottom:8px;">
                    <div style="font-size:.7rem;color:#f9a8d4;margin-bottom:7px;font-weight:700;"><i class="bi bi-palette text-pink-400 me-1"></i> RECOMMENDED SHADES</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">`;
                recs.recommended_shades.forEach(s => {
                    html += `<span style="font-size:.75rem;background:rgba(236,72,153,.18);color:#f9a8d4;border-radius:6px;padding:3px 10px;border:1px solid rgba(236,72,153,.3);">
                        ${escapeHtml(s)}
                    </span>`;
                });
                html += `</div>`;
                if (recs.shades_to_avoid?.length) {
                    html += `<div style="font-size:.72rem;color:#fca5a5;margin-top:7px;"><i class="bi bi-exclamation-triangle text-danger me-1"></i> Avoid: ${escapeHtml(recs.shades_to_avoid.join(', '))}</div>`;
                }
                if (recs.undertone_guidance) {
                    html += `<div style="font-size:.76rem;color:#cbd5e1;margin-top:6px;"><i class="bi bi-lightbulb-fill text-warning me-1"></i> ${escapeHtml(recs.undertone_guidance)}</div>`;
                }
                html += `</div>`;
            }

            // 5. BEARD & SKIN RECOMMENDATIONS
            if (c.beard_recommendation) {
                html += `<div style="background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.25);border-radius:8px;padding:10px 12px;margin-bottom:8px;">
                    <div style="font-size:.7rem;color:#fcd34d;margin-bottom:4px;font-weight:700;"><i class="bi bi-person-badge text-warning me-1"></i> BEARD GROOMING RECOMMENDATION</div>
                    <div style="font-size:.8rem;color:#f1f5f9;line-height:1.55;">${formatMarkdown(String(c.beard_recommendation))}</div>
                </div>`;
            }

            // 6. HOME CARE / MAINTENANCE ROUTINE
            const homeCare = c.home_care_routine || c.aftercare || '';
            if (homeCare) {
                html += `<div style="background:rgba(168,85,247,.12);border:1px solid rgba(168,85,247,.25);border-radius:8px;padding:10px 12px;margin-bottom:8px;">
                    <div style="font-size:.7rem;color:#d8b4fe;font-weight:700;margin-bottom:4px;"><i class="bi bi-heart-pulse text-rose-400 me-1"></i> HOME CARE & AFTERCARE ROUTINE</div>
                    <div style="font-size:.79rem;color:#f1f5f9;line-height:1.55;">${formatMarkdown(String(homeCare))}</div>
                </div>`;
            }

            // 7. MAINTENANCE SCHEDULE (Color)
            if (recs.maintenance_schedule && typeof recs.maintenance_schedule === 'object') {
                html += `<div style="background:rgba(255,255,255,.05);border-radius:8px;padding:10px 12px;margin-bottom:8px;">
                    <div style="font-size:.7rem;color:#a5b4fc;font-weight:700;margin-bottom:6px;"><i class="bi bi-calendar3 text-primary me-1"></i> MAINTENANCE SCHEDULE</div>`;
                Object.entries(recs.maintenance_schedule).forEach(([k, v]) => {
                    html += `<div style="font-size:.75rem;color:#cbd5e1;margin-bottom:3px;">
                        <strong style="color:#a5b4fc;">${escapeHtml(k.replace(/_/g,' ').replace(/\b\w/g,l=>l.toUpperCase()))}:</strong> ${escapeHtml(String(v))}
                    </div>`;
                });
                html += `</div>`;
            }

            // 8. MEDICAL DISCLAIMER
            if (c.medical_disclaimer?.is_triggered) {
                html += `<div style="background:rgba(244,63,94,.12);border:1px solid rgba(244,63,94,.3);border-radius:8px;padding:10px 12px;margin-bottom:8px;">
                    <div style="font-size:.7rem;color:#fda4af;font-weight:700;margin-bottom:3px;"><i class="bi bi-shield-exclamation text-danger me-1"></i> ${escapeHtml(c.medical_disclaimer.title || 'Medical Advisory')}</div>
                    <div style="font-size:.74rem;color:#fecdd3;line-height:1.45;">${escapeHtml(c.medical_disclaimer.message || '')}</div>
                </div>`;
            }

            // 9. MATCHED SALON SERVICES / TREATMENTS (handles all keys)
            const services = recs.matched_salon_services || c.matched_salon_treatments || recs.matched_color_services || c.matched_salon_services || [];
            if (services.length) {
                html += `<div style="margin-top:8px;">
                    <div style="font-size:.7rem;color:#a5b4fc;margin-bottom:6px;font-weight:700;"><i class="bi bi-briefcase-fill text-primary me-1"></i> MATCHED SALON SERVICES</div>
                    <div style="display:flex;flex-direction:column;gap:5px;">`;
                services.slice(0, 5).forEach(s => {
                    html += `<div style="display:flex;justify-content:space-between;align-items:center;padding:7px 10px;background:rgba(255,255,255,.06);border-radius:7px;">
                        <span style="font-size:.78rem;color:#f1f5f9;font-weight:600;"><i class="bi bi-check-circle text-success me-1"></i> ${escapeHtml(s.name || '')}</span>
                        <span style="font-size:.72rem;color:#a5b4fc;background:rgba(99,102,241,.15);padding:2px 8px;border-radius:4px;">${escapeHtml(s.price || '')} · ${escapeHtml(s.duration || '')}</span>
                    </div>`;
                });
                html += `</div></div>`;
            } else {
                html += `<div style="font-size:.74rem;color:#94a3b8;margin-top:8px;">No exact matching services found in your service menu for this category.</div>`;
            }

            resultBox.innerHTML = html;

        } else {
            const errMsg = data.error || 'Consultation failed. Please try again.';
            resultBox.innerHTML = `<div style="text-align:center;padding:24px;color:#f43f5e;"><i class="bi bi-exclamation-circle text-danger me-2"></i> ${escapeHtml(errMsg)}</div>`;
        }
    } catch (err) {
        if (thisRequestId !== consultRequestId) return;
        resultBox.innerHTML = `<div style="text-align:center;padding:24px;color:#f43f5e;"><i class="bi bi-exclamation-triangle text-danger me-2"></i> Network error. Please try again.</div>`;
    }
}

// ═══════════════════════════════════════════════════════
// VISUAL STYLE LIGHTBOX MODAL
// ═══════════════════════════════════════════════════════
let selectedModalStyle = null;

function openStyleLightbox(idx) {
    const style = window.currentVisualStyles?.[idx];
    if (!style) return;
    selectedModalStyle = style;

    document.getElementById('styleModalTitle').textContent = style.name || 'Style Preview';
    document.getElementById('styleModalCategory').textContent = style.category || 'Consultation Look';
    document.getElementById('styleModalImage').src = style.image_url || 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=600&q=80';
    document.getElementById('styleModalDescription').textContent = style.description || '';
    document.getElementById('styleModalBestFor').textContent = 'Best Compatibility: ' + (style.best_for || 'All face profiles');
    document.getElementById('styleModalMaintenance').textContent = style.maintenance || 'Consult with your stylist at chairside.';

    const modalEl = document.getElementById('styleLightboxModal');
    if (modalEl && window.bootstrap?.Modal) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
}

function selectStyleForChair() {
    if (!selectedModalStyle) return;
    const modalEl = document.getElementById('styleLightboxModal');
    if (modalEl && window.bootstrap?.Modal) {
        bootstrap.Modal.getInstance(modalEl)?.hide();
    }

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: `Selected: ${selectedModalStyle.name}`,
        text: 'Style profile saved to chairside consultation notes.',
        showConfirmButton: false,
        timer: 2500
    });
}

// ═══════════════════════════════════════════════════════
// AUTOMATION RESULT — smart message extraction
// ═══════════════════════════════════════════════════════
function extractAutomationSummary(result) {
    if (!result) return 'Automation executed successfully.';
    // Array result (some engines return array)
    if (Array.isArray(result)) {
        if (result.length === 0) return 'No matching records found, but automation ran successfully.';
        return `Processed ${result.length} record(s) successfully.`;
    }
    // Object with message/summary fields
    return result.message || result.summary || result.status_message ||
           (result.status && result.status !== 'success' ? result.status : null) ||
           `Processed: ${JSON.stringify(result).substring(0, 120)}…`;
}

// ═══════════════════════════════════════════════════════
// STAFF SHIFT BRIEFING
// ═══════════════════════════════════════════════════════
async function loadStaffBriefing() {
    const staffId = document.getElementById('briefingStaffSelect').value;
    const date    = document.getElementById('briefingDate').value;

    Swal.fire({ title: 'Compiling Shift Briefing…', didOpen: () => Swal.showLoading() });

    try {
        const res = await fetch(`${staffBriefingUrl}?staff_id=${staffId}&date=${date}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        });
        const data = await res.json();
        Swal.close();

        if (data.status === 'success' && data.briefing) {
            const b = data.briefing;
            document.getElementById('briefingEmpty').style.display   = 'none';
            document.getElementById('briefingContent').style.display = 'block';

            document.getElementById('bStaffName').innerText    = (b.staff_name || 'Staff') + ' — Shift Briefing';
            document.getElementById('bShiftDate').innerText    = (b.date || date) + ' (' + (b.appointments_count ?? 0) + ' bookings)';
            document.getElementById('bCapacityPct').innerText  = (b.capacity_percentage ?? 0) + '%';
            document.getElementById('bSpeechText').innerText   = b.audio_text_briefing || b.briefing_text || 'No briefing text available.';

            const vipEl = document.getElementById('bVipList');
            if (b.vip_arrivals?.length) {
                vipEl.innerHTML = b.vip_arrivals.map(v =>
                    `<div style="margin-bottom:4px;font-size:.74rem;">
                        <strong style="color:#fcd34d;">${escapeHtml(v.customer_name || '')}</strong>
                        <span style="color:rgba(255,255,255,.55);"> at ${escapeHtml(v.time || '')}</span>
                        ${v.service ? `<br><span style="color:rgba(255,255,255,.4);">${escapeHtml(v.service)}</span>` : ''}
                    </div>`
                ).join('');
            } else {
                vipEl.innerHTML = '<span style="color:rgba(255,255,255,.35);font-size:.74rem;">No VIP clients scheduled today</span>';
            }

            document.getElementById('bMonthComm').innerText = b.month_commission ?? '—';
            document.getElementById('bTierGap').innerText   = b.commission_gap_to_next_tier ?? '—';
        } else {
            Swal.fire('Error', data.error || data.message || 'Failed to generate briefing.', 'error');
        }
    } catch (err) {
        Swal.fire('Network Error', 'Could not reach the briefing engine.', 'error');
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Ketan\projects\barber\resources\views\admin\ai\hub.blade.php ENDPATH**/ ?>