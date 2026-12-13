/* Optional, per-user editor views. No template data, access rights or content are changed. */
(() => {
    'use strict';
    const config = window.ddwPeComfort;
    if (!config || window.ddwPeComfortStarted) return;
    window.ddwPeComfortStarted = true;
    const status = {templateFilter: 'unavailable', compact: false};
    const compact = config.compact === true || config.compact === '1';
    const freeTemplates = config.freeTemplates === true || config.freeTemplates === '1';
    const pausedUntil = Number(config.pausedUntil) || 0;
    let onlyFree = freeTemplates;
    const paid = model => {
        if (!model || typeof model.get !== 'function' || model.get('source') !== 'remote') return false;
        const tier = model.get('accessTier');
        if (tier === 'free') return false;
        if (model.get('isPro') === true) return true;
        const plans = window.elementor?.config?.library_connect?.subscription_plans;
        return typeof tier === 'string' && !!plans && Object.prototype.hasOwnProperty.call(plans, tier);
    };
    const start = () => {
        const editor = window.elementor;
        if (freeTemplates && editor?.hooks?.addFilter) {
            editor.hooks.addFilter('elementor/editor/template-library/template/classes', (classes, view) => {
                return typeof classes === 'string' && paid(view?.model) ? classes + ' ddw-pe-paid-template' : classes;
            });
            status.templateFilter = 'registered';
        }
        const panel = document.getElementById('elementor-panel');
        if (compact && panel) {
            panel.classList.add('ddw-pe-compact');
            status.compact = true;
            const labelWidgets = () => panel.querySelectorAll('.elementor-element .title').forEach(el => {
                const label = el.textContent.trim();
                if (label && !el.hasAttribute('title')) el.title = label;
            });
            labelWidgets();
            new MutationObserver(labelWidgets).observe(panel, {childList: true, subtree: true});
        }
        if (pausedUntil && panel) {
            const box = document.createElement('div'); box.id = 'ddw-pe-editor-pause'; box.setAttribute('role', 'status');
            const label = document.createElement('p'); label.textContent = config.labels.pause;
            const form = document.createElement('form'); form.method = 'post'; form.action = config.action;
            for (const [name, value] of Object.entries({mode:'resume',ddw_pe_personal_nonce:config.nonce})) {
                const input=document.createElement('input'); input.type='hidden'; input.name=name; input.value=value; form.append(input);
            }
            const button=document.createElement('button'); button.type='submit'; button.textContent=config.labels.resume;
            form.append(button); box.append(label,form);
            const mountPause = () => { if (!box.isConnected) panel.prepend(box); };
            mountPause();
            // Marionette initially replaces panel children; keep the comparison notice after that render.
            new MutationObserver(mountPause).observe(panel, {childList:true});
            const delay=Math.max(0,pausedUntil*1000-Date.now());
            window.setTimeout(()=>{label.textContent=config.labels.ended;}, Math.min(delay,2147483647));
        }
        if (!freeTemplates) return;
        const sync = () => {
            const root = document.getElementById('elementor-template-library-templates');
            if (!root) return;
            const remote = root.dataset.templateSource === 'remote';
            let control=root.querySelector('#ddw-pe-free-filter');
            if (!control && remote && status.templateFilter === 'registered') {
                control=document.createElement('div');control.id='ddw-pe-free-filter';
                const label=document.createElement('label'),input=document.createElement('input'); input.type='checkbox';input.checked=onlyFree;
                input.addEventListener('change',()=>{onlyFree=input.checked;sync();});
                label.append(input,document.createTextNode(' '+config.labels.free));
                const hint=document.createElement('p');hint.textContent=config.labels.hint;
                const empty=document.createElement('p');empty.className='ddw-pe-template-empty';empty.setAttribute('role','status');empty.textContent=config.labels.empty;
                control.append(label,hint,empty);root.prepend(control);
            }
            root.classList.toggle('ddw-pe-free-templates',remote && onlyFree);
            if(control){
                control.hidden=!remote;
                const cards=[...root.querySelectorAll('.elementor-template-library-template-remote')];
                const allPaid=cards.length>0&&cards.every(e=>e.classList.contains('ddw-pe-paid-template'));
                const empty=control.querySelector('.ddw-pe-template-empty');
                if(empty)empty.hidden=!(remote&&onlyFree&&allPaid);
            }
        };
        // Observe structural editor/library changes only. Never observe style/attribute changes or the canvas iframe.
        let pending=false;
        const schedule=()=>{if(pending)return;pending=true;requestAnimationFrame(()=>{pending=false;sync();});};
        new MutationObserver(records=>{if(records.some(r=>[...r.addedNodes,...r.removedNodes].some(n=>n.nodeType===1&&n.id!=='ddw-pe-free-filter')))schedule();}).observe(document.body,{childList:true,subtree:true});
        sync();
    };
    // Exposed read-only evidence is local to this editor tab; no reporting endpoint or persistence.
    window.ddwPeComfortStatus = Object.freeze({get templateFilter(){return status.templateFilter;},get compact(){return status.compact;}});
    const ready = () => {
        if (document.getElementById('elementor-panel')) { start(); return; }
        const observer = new MutationObserver(() => {
            if (document.getElementById('elementor-panel')) { observer.disconnect(); start(); }
        });
        observer.observe(document.body, {childList:true,subtree:true});
        window.setTimeout(() => observer.disconnect(), 20000);
    };
    if (window.elementor?.hooks) ready();
    else if (window.jQuery) window.jQuery(window).one('elementor:init', ready);
})();
