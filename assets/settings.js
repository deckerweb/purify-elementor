/* Scoped compatibility for the native WordPress settings form. */
(() => {
    'use strict';
    /* Keep the native Settings API fields; relocate only the routing value that
     * shadows form.action in Elementor dashboard tracking. No-JS
     * submissions retain the unmodified WordPress fields and target. */
    const prepareSettingsForm = () => {
        const form = document.getElementById('ddw-pe-settings-form');
        if (!form || form.dataset.ddwPeTrackingWorkaround !== '1' || form.method !== 'post') return;
        const fields = form.querySelectorAll('input[type="hidden"][name="action"]');
        if (fields.length !== 1 || fields[0].value !== 'update') return;
        const target = new URL(form.getAttribute('action'), window.location.href);
        const nativeTarget = new URL('options.php', window.location.href);
        if (target.origin !== window.location.origin || target.pathname !== nativeTarget.pathname) return;
        target.searchParams.set('action', 'update');
        form.setAttribute('action', target.href);
        fields[0].remove();
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', prepareSettingsForm);
    else prepareSettingsForm();
})();

/* Explicit profiles affect only unsaved website checkboxes; copy is a user-initiated local action. */
(() => {
    'use strict';
    document.addEventListener('DOMContentLoaded', () => {
        const form=document.getElementById('ddw-pe-settings-form');
        document.getElementById('ddw-pe-apply-preset')?.addEventListener('click',()=>{
            const key=document.getElementById('ddw-pe-preset')?.value;
            if(!form || !['gentle','focused'].includes(key))return;
            const focused=key==='focused';
            const values={cleanup:true,hide_locked_widgets:focused,hide_ai:focused,hide_news:focused,show_home:false,hide_dashboard_widget:focused,show_account:!focused,show_mcp:!focused};
            for(const [name,value]of Object.entries(values)){
                const input=form.querySelector('input[type="checkbox"][name="ddw_purify_elementor['+name+']"]');
                if(input){input.checked=value;input.dispatchEvent(new Event('change',{bubbles:true}));}
            }
        });
        const details=document.getElementById('ddw-pe-diagnostic');
        const report=document.getElementById('ddw-pe-diagnostic-text');
        details?.addEventListener('toggle',()=>{if(details.open&&report&&!report.value)report.value=report.dataset.report||'';});
        document.getElementById('ddw-pe-copy-diagnostic')?.addEventListener('click',async()=>{
            if(!report)return;
            if(!report.value)report.value=report.dataset.report||'';
            const status=document.getElementById('ddw-pe-copy-status');
            try{if(!navigator.clipboard?.writeText)throw Error('clipboard');await navigator.clipboard.writeText(report.value);if(status)status.textContent=window.ddwPeSettings?.copied||'Copied.';}
            catch{report.focus();report.select();if(status)status.textContent=window.ddwPeSettings?.select||'Select and copy the information manually.';}
        });
    });
})();
