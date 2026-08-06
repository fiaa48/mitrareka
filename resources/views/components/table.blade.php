<style>
.x-table-wrap { overflow-x: auto; width: 100%; border-radius: 12px; background: #fff; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
.x-table { width: 100%; min-width: 800px; border-collapse: collapse; font-size: 0.875rem; text-align: left; }
.x-table th { 
    padding: 16px 24px; 
    background: #FDFBF7; 
    border-bottom: 1px solid rgba(0,0,0,0.04); 
    border-top: 1px solid rgba(0,0,0,0.04); 
    color: #94a3b8; 
    font-weight: 800; 
    text-transform: uppercase; 
    font-size: 0.72rem; 
    letter-spacing: 0.06em; 
}
.dark .x-table th, body.admin-dark .x-table th { background: rgba(255,255,255,0.03); color: #64748b; border-color: rgba(255,255,255,0.05); }
.x-table td { 
    padding: 18px 24px; 
    border-bottom: 1px solid rgba(0,0,0,0.04); 
    vertical-align: middle; 
    color: #1e293b; 
    font-weight: 600;
    transition: background 0.2s; 
}
.dark .x-table td, body.admin-dark .x-table td { border-color: rgba(255,255,255,0.03); color: #cbd5e1; }
.x-table tr:last-child td { border-bottom: 0; }
.x-table tbody tr:hover td { background: #fafafa; }
.dark .x-table tbody tr:hover td, body.admin-dark .x-table tbody tr:hover td { background: rgba(255,255,255,0.02); }

/* Utility styles for mimicking the screenshot action buttons and badges if needed */
.x-table-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    color: #64748b;
    background: transparent;
    transition: 0.2s ease;
    border: 1px solid transparent;
}
.x-table-action-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
    border-color: rgba(0,0,0,0.05);
}
.x-table-badge-active {
    display: inline-flex;
    padding: 4px 12px;
    border-radius: 9999px;
    background: #dcfce7;
    color: #166534;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.x-table-badge-inactive {
    display: inline-flex;
    padding: 4px 12px;
    border-radius: 9999px;
    background: #f1f5f9;
    color: #475569;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
</style>

<div class="relative w-full overflow-auto rounded-xl border border-slate-200 shadow-sm bg-white">
  <table {{ $attributes->merge(['class' => 'w-full caption-bottom text-sm']) }}>
      {{ $slot }}
  </table>
</div>
