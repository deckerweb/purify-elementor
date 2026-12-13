/* A stale pause indicator disappears without reloading the page or changing saved state. */
(() => {
    'use strict';
    const init=()=>{
        const node=document.getElementById('wp-admin-bar-ddw-pe-comfort');
        const until=Number(node?.querySelector('[data-ddw-pe-pause-until]')?.dataset.ddwPePauseUntil);
        if(!node||!Number.isFinite(until))return;
        window.setTimeout(()=>{
            const focused=node.contains(document.activeElement),parent=node.parentElement;
            node.remove();
            if(focused)parent?.querySelector('a.ab-item,button')?.focus();
        },Math.max(0,Math.min(until*1000-Date.now(),900000)));
    };
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});
    else init();
})();
