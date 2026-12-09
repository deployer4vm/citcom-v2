<style>
.election,.election-directory{--ballot-accent:#713382;--ballot-soft:#f4eef6;--ballot-surface:#fff;--ballot-ink:#263247;--ballot-muted:#526077;--ballot-line:#dbe2eb;line-height:1.65}
.election{max-width:1180px;margin:0 auto;padding:calc(var(--space-header,100px) + 40px) 24px 64px}
.election.election--details{padding-top:0}
.election.election--account,.election-directory{--ballot-accent:#0068c9;--ballot-soft:#edf5ff;color:var(--ballot-ink)}
.election.election--account{padding:12px 0 48px}.election-directory{max-width:1180px;margin:0 auto;padding:12px 0 48px}
.election ::selection,.election-directory ::selection{background:var(--ballot-accent);color:#fff}
.election h1,.election-directory h1{font-size:clamp(1.75rem,3vw,2.5rem);font-weight:600;line-height:1.25;letter-spacing:-.025em;margin:0;overflow-wrap:anywhere}
.election--account h1,.election-directory h1{font-size:clamp(1.6rem,2.4vw,2rem)}
.election-dashboard{max-width:1180px;margin-inline:auto}
.election-dashboard .election-title{font-size:clamp(1.35rem,2vw,1.75rem);font-weight:600;line-height:1.25;margin:0;overflow-wrap:anywhere}
.election h2{font-size:1.25rem;font-weight:600;margin:0 0 20px}
.election .election-candidate h3{color:var(--ballot-ink)!important;font-size:1.2rem;line-height:1.4;font-weight:600;margin:0;overflow-wrap:anywhere}
.election-header{margin-bottom:32px}.election-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:24px;margin-bottom:18px}
.election-description{white-space:pre-line;overflow-wrap:anywhere;max-width:72ch;margin:12px 0 0}.election-description:empty{display:none}
.election-state{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:6px;font-size:.8125rem;line-height:1.5;font-weight:600;white-space:nowrap;background:#eef1f5;color:#435269}
.election-state--open{background:#e7f4ed;color:#206345}.election-state--open::before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor}
.election-schedule{display:flex;flex-wrap:wrap;gap:16px 40px;margin:0;padding:18px 0;border-top:1px solid var(--ballot-line);border-bottom:1px solid var(--ballot-line);font-variant-numeric:tabular-nums}
.election-schedule dt{font-size:.75rem;font-weight:400;margin-bottom:3px}.election-schedule dd{font-size:.875rem;font-weight:600;margin:0}
.election-rule{font-size:.8125rem;margin:12px 0 0}.election-notice{border:1px solid var(--ballot-line);border-radius:10px;padding:16px 20px;margin:24px 0}
.election a,.election summary{text-underline-offset:4px}.election-back{display:inline-flex;align-items:center;gap:8px;min-height:44px;margin-bottom:20px;font-size:.8125rem;color:var(--ballot-accent)}
.election fieldset{border:0;padding:0;margin:0;min-width:0}.election legend{width:100%}
.election-candidates{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:start;gap:24px}
.election-candidate{border:1px solid var(--ballot-line);border-radius:12px;overflow:hidden;display:flex;flex-direction:column;background:var(--ballot-surface);color:var(--ballot-ink);transition:border-color .15s ease}
.election-photo{display:block;width:100%;aspect-ratio:4 / 3;height:auto;object-fit:cover;object-position:center 28%;background:#e8edf4}
.election-photo-empty{display:flex;align-items:center;justify-content:center;color:var(--ballot-muted)}
.election-candidate-body{display:flex;flex-direction:column;padding:22px;gap:14px;flex:1}
.election-candidate-body .election-description{font-size:.875rem;color:var(--ballot-muted);margin:0}
.election--account .election-candidates{align-items:stretch}
.election--account .election-candidate{position:relative}
.election--account .election-candidate-heading{padding:18px 44px;text-align:center}
.election--account .election-photo{width:calc(100% - 16px);margin-inline:8px;aspect-ratio:3/3.5;flex:none;overflow:hidden;border-radius:6px;background:var(--ballot-soft)}
.election--account .election-photo img{display:block;width:100%;height:100%;object-fit:cover;object-position:center}
.election-profile-photo{width:100%;aspect-ratio:3/4;object-fit:contain;object-position:center;background:var(--ballot-soft);border-radius:6px}
.election--account .election-candidate-body{padding:16px}
.election-card-hit-area{position:absolute;inset:0;z-index:1;margin:0;cursor:pointer}
.election-card-profile{position:relative;z-index:2;align-self:center;margin-top:auto}
.election-card-indicator{position:absolute;top:14px;right:14px;display:grid;place-items:center;width:24px;height:24px;border:1px solid var(--ballot-muted);border-radius:50%;background:var(--ballot-surface)}
.election-card-indicator i{display:none;line-height:1;font-size:12px}
.election-card-radio:checked + .election-card-hit-area .election-card-indicator{border-color:var(--ballot-accent);background:var(--ballot-accent);color:var(--ballot-surface)}
.election-card-radio:checked + .election-card-hit-area .election-card-indicator i{display:block}
.election-candidate:has(.election-card-radio:focus-visible){outline:2px solid var(--ballot-accent);outline-offset:3px}
.election-candidate:has(.election-card-hit-area:hover){border-color:var(--ballot-accent)}
.election-card-tagline{text-align:center;text-transform:uppercase;font-size:.75rem;font-weight:600;letter-spacing:.025em;color:var(--ballot-muted);margin:0}
.election-candidate-body details{border-top:1px solid var(--ballot-line)}.election-profile{white-space:pre-line;overflow-wrap:anywhere;font-size:.875rem;padding:0 0 8px}
.election summary{cursor:pointer;min-height:44px;padding:12px 0;color:var(--ballot-accent);font-size:.8125rem;font-weight:600}
.election-choice{display:flex;align-items:flex-start;gap:12px;min-height:44px;padding:12px 0;cursor:pointer;font-size:.875rem}
.election-choice input{width:18px;height:18px;flex-shrink:0;margin-top:3px;accent-color:var(--ballot-accent)}
.election-candidate:has(input:checked){border-color:var(--ballot-accent);outline:1px solid var(--ballot-accent)}
.election-confirm{margin-top:32px;padding:24px;border:1px solid var(--ballot-line);border-radius:12px;background:var(--ballot-surface);color:var(--ballot-ink)}
.election-confirm h2{color:var(--ballot-ink)!important;margin-bottom:8px}.election-confirm p{margin-bottom:8px}.election-confirm .election-choice{max-width:75ch;margin-bottom:0}
.election-submit,.election-directory-action{display:inline-flex;min-height:44px;align-items:center;justify-content:center;gap:10px;padding:10px 20px;background:var(--ballot-accent);color:#fff;border:1px solid transparent;border-radius:6px;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none!important}
.election-submit{margin-top:12px}.election-submit:hover,.election-directory-action:hover{filter:brightness(.9);color:#fff}.election-submit:disabled{opacity:.65;cursor:wait}
.election-directory .election-directory-item a.election-directory-action,.election-directory .election-directory-item a.election-directory-action:hover{color:#fff!important}
.election.election--account a.election-back,.election.election--account a.election-back:hover{color:var(--ballot-accent)!important}
.active-dark-mode .election-directory .election-directory-item a.election-directory-action,.active-dark-mode .election-directory .election-directory-item a.election-directory-action:hover{color:#172638!important}
.election :focus-visible,.election-directory :focus-visible{outline:3px solid var(--ballot-accent);outline-offset:4px}
.election-footnote{margin-top:24px;font-size:.8125rem}.election-results{margin-top:32px}.election-result{display:flex;justify-content:space-between;gap:24px;padding:20px 0;border-bottom:1px solid var(--ballot-line)}
.election-result dt{font-weight:600;overflow-wrap:anywhere}.election-result dd{flex-shrink:0;text-align:right;font-variant-numeric:tabular-nums}
.election-directory-header{margin-bottom:28px}.election-directory-header p{color:var(--ballot-muted);max-width:70ch;margin:10px 0 0}
.election-directory-list{background:var(--ballot-surface);border-radius:12px;padding:0 28px}
.election-directory-item{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:24px;padding:28px 0}.election-directory-item + .election-directory-item{border-top:1px solid var(--ballot-line)}
.election-directory-item h2{font-size:1.125rem;line-height:1.45;margin:10px 0;overflow-wrap:anywhere}
.election-directory-item p{color:var(--ballot-muted);font-size:.875rem;max-width:68ch;margin:8px 0}
.election-directory-dates{display:flex;flex-wrap:wrap;gap:6px 24px;font-size:.8125rem;color:var(--ballot-muted);font-variant-numeric:tabular-nums}
.election-directory-receipt{display:flex;align-items:center;gap:7px;font-size:.8125rem;font-weight:600;margin-top:10px;color:#206345}
.election-directory-empty{padding:32px 0}.election-directory-empty h2{font-size:1.125rem;margin-bottom:8px}.election-directory-empty p{color:var(--ballot-muted);margin:0}.election-directory nav{margin-top:24px}
.active-dark-mode .election--account,.active-dark-mode .election-directory{--ballot-accent:#86bfff;--ballot-soft:#203750;--ballot-surface:#1d2735;--ballot-ink:#eff3fa;--ballot-muted:#bcc9da;--ballot-line:#46556b}
.active-dark-mode .election-submit,.active-dark-mode .election-directory-action{color:#172638}.active-dark-mode .election-directory-receipt{color:#9bd7b8}
@media(max-width:1000px){.election-candidates{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.election{padding-right:20px;padding-left:20px}.election-candidates{grid-template-columns:1fr;gap:20px}.election-heading{flex-direction:column-reverse;gap:12px}.election-schedule{gap:12px 24px}.election-result{flex-direction:column;gap:8px}.election-result dd{text-align:left}.election-submit,.election-directory-action{width:100%}.election-confirm{padding:20px}.election-directory-list{padding:0 20px}.election-directory-item{grid-template-columns:1fr;gap:20px;padding:24px 0}}
@media(prefers-reduced-motion:reduce){.election-candidate{transition:none}}
</style>
