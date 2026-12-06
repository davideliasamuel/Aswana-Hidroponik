<style>
.inv { padding: 4px 0 24px; color: #14301f; }
.inv *, .inv *::before, .inv *::after { box-sizing: border-box; }
.inv a { text-decoration: none; }

.inv-bar { display: flex; gap: 8px; margin-bottom: 14px; }
.inv-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 14px; border-radius: 12px; border: 1px solid #0F4D33; background: #fff; color: #0F4D33; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; line-height: 1.2; }
.inv-btn.primary { background: #0F4D33; color: #fff; }
.inv-btn.warn { border-color: #D9A441; color: #8a5a00; background: #FFF6E0; }
.inv-btn.danger { border-color: #E0A39B; color: #B3261E; background: #FDECEA; }
.inv-btn.block { width: 100%; padding: 13px; font-size: 14px; }
.inv-bar .inv-btn { flex: 1; }

.inv-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px; }
.inv-stat { background: #fff; border: 1px solid #D5E5DB; border-radius: 14px; padding: 12px; }
.inv-stat small { display: block; font-size: 11px; color: #5b7566; margin-bottom: 4px; }
.inv-stat b { font-size: 22px; font-weight: 800; }
.inv-stat.low b { color: #B3261E; }
.inv-stat.in b { color: #0F7A4A; }
.inv-stat.out b { color: #B7791F; }

.inv-warn { background: #FDECEA; border: 1px solid #F1B8B2; color: #7a1c15; border-radius: 14px; padding: 12px; margin-bottom: 14px; font-size: 13px; }
.inv-warn strong { display: block; margin-bottom: 6px; }
.inv-chip { display: inline-block; background: #fff; border: 1px solid #F1B8B2; border-radius: 999px; padding: 3px 10px; margin: 2px 4px 2px 0; font-size: 12px; font-weight: 600; }

.inv-card { background: #fff; border: 1px solid #D5E5DB; border-radius: 16px; padding: 14px; margin-bottom: 10px; }
.inv-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
.inv-name { font-size: 15px; font-weight: 800; margin: 0; }
.inv-sku { font-size: 11px; color: #5b7566; margin-top: 2px; }
.inv-stock { text-align: right; }
.inv-stock b { font-size: 20px; font-weight: 800; display: block; line-height: 1.1; }
.inv-stock small { font-size: 11px; color: #5b7566; }
.inv-meta { display: flex; align-items: center; justify-content: space-between; margin-top: 10px; font-size: 12px; color: #5b7566; }
.inv-actions { display: flex; gap: 8px; margin-top: 12px; }
.inv-actions form { flex: 1; margin: 0; }
.inv-actions .inv-btn { width: 100%; padding: 8px 10px; }

.inv-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
.inv-badge.ok { background: #E3F4EA; color: #0F7A4A; }
.inv-badge.low { background: #FDECEA; color: #B3261E; }
.inv-badge.in { background: #E3F4EA; color: #0F7A4A; }
.inv-badge.out { background: #FFF1D6; color: #8a5a00; }

.inv-empty { text-align: center; color: #5b7566; padding: 28px 10px; font-size: 13px; }

.inv-pager { display: flex; justify-content: space-between; gap: 8px; margin-top: 8px; }
.inv-pager .inv-btn { flex: 0 0 auto; padding: 8px 14px; }
.inv-pager span { align-self: center; font-size: 12px; color: #5b7566; }

.inv-form { background: #fff; border: 1px solid #D5E5DB; border-radius: 16px; padding: 14px; margin-bottom: 14px; }
.inv-form h2 { font-size: 15px; font-weight: 800; margin: 0 0 12px; }
.inv-field { margin-bottom: 12px; }
.inv-field label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; }
.inv-field input, .inv-field select, .inv-field textarea { width: 100%; padding: 11px 12px; border: 1px solid #C5D8CC; border-radius: 12px; background: #fff; font: inherit; font-size: 14px; color: #14301f; }
.inv-field input:focus, .inv-field select:focus, .inv-field textarea:focus { outline: 2px solid #0F4D33; outline-offset: 0; border-color: #0F4D33; }
.inv-field .is-bad { border-color: #B3261E; }
.inv-err { color: #B3261E; font-size: 12px; margin-top: 4px; }
.inv-two { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.inv-note { font-size: 12px; color: #5b7566; margin: 0 0 12px; }
</style>