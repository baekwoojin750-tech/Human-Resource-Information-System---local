{{--
╔══════════════════════════════════════════════════════════════════╗
║  GLOBAL MODAL — <x-global-modal />                               ║
║  Drop once inside your layout's <body>. No external CSS or JS.  ║
║  Requires: Alpine.js v3  (zero Tailwind dependency)             ║
║                                                                  ║
║  Design: Frosted Glass / Glassmorphism                          ║
║                                                                  ║
║  JS API (available globally):                                    ║
║    Modal.success({ title, message })                             ║
║    Modal.error({ title, message })                               ║
║    Modal.warning({ title, message })                             ║
║    Modal.info({ title, message })                                ║
║    Modal.confirm({ title, message, onConfirm, onCancel })        ║
║    Modal.delete({ title, message, onConfirm })                   ║
║    Modal.alert({ title, message, type })                         ║
║    Modal.open({ ...options })                                    ║
║    Modal.close()                                                 ║
║                                                                  ║
║  Livewire: $this->dispatch('open-modal', [...options])           ║
║  Delete:   onclick="ModalDelete('{{ route(...) }}')"             ║
╚══════════════════════════════════════════════════════════════════╝
--}}

{{-- Prevent flash of un-cloaked content --}}
<style>[x-cloak]{display:none!important}</style>

<style>
@keyframes gm-in{from{opacity:0;transform:scale(0.95) translateY(-8px)}to{opacity:1;transform:scale(1) translateY(0)}}
@keyframes gm-slide{0%{transform:translateX(-100%)}50%{transform:translateX(0)}100%{transform:translateX(100%)}}

.gm-backdrop{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(0,0,0,0.70);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);}

.gm-panel{position:relative;width:100%;max-width:448px;border-radius:18px;overflow:hidden;background:rgba(10,16,40,0.72);backdrop-filter:blur(28px) saturate(1.5);-webkit-backdrop-filter:blur(28px) saturate(1.5);border:1px solid rgba(255,255,255,0.13);box-shadow:0 24px 64px rgba(0,0,0,0.55),0 4px 16px rgba(0,0,0,0.30),inset 0 1px 0 rgba(255,255,255,0.10);color:rgba(255,255,255,0.93);animation:gm-in 0.22s cubic-bezier(0.34,1.3,0.64,1) both;}
.gm-panel.size-sm{max-width:360px}.gm-panel.size-md{max-width:448px}.gm-panel.size-lg{max-width:560px}.gm-panel.size-xl{max-width:768px}.gm-panel.size-full{max-width:96vw}

.gm-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:18px 20px 16px;border-bottom:1px solid rgba(255,255,255,0.10);}
.gm-header-inner{display:flex;align-items:center;gap:12px;flex:1;min-width:0;}

.gm-type-success .gm-header{background:rgba(74,222,128,0.09);border-color:rgba(74,222,128,0.20);}
.gm-type-error   .gm-header{background:rgba(248,113,113,0.09);border-color:rgba(248,113,113,0.20);}
.gm-type-warning .gm-header{background:rgba(251,191,36,0.09);border-color:rgba(251,191,36,0.20);}
.gm-type-info    .gm-header{background:rgba(96,165,250,0.09);border-color:rgba(96,165,250,0.20);}
.gm-type-confirm .gm-header{background:rgba(167,139,250,0.09);border-color:rgba(167,139,250,0.20);}
.gm-type-default .gm-header,.gm-type-custom .gm-header{background:rgba(255,255,255,0.04);border-color:rgba(255,255,255,0.10);}

.gm-icon{flex-shrink:0;width:38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.12);}
.gm-icon svg{width:18px;height:18px;stroke-width:2.3;display:block;}
.gm-type-success .gm-icon{background:rgba(74,222,128,0.18);color:#4ade80;border-color:rgba(74,222,128,0.28);}
.gm-type-error   .gm-icon{background:rgba(248,113,113,0.18);color:#f87171;border-color:rgba(248,113,113,0.28);}
.gm-type-warning .gm-icon{background:rgba(251,191,36,0.18);color:#fbbf24;border-color:rgba(251,191,36,0.28);}
.gm-type-info    .gm-icon{background:rgba(96,165,250,0.18);color:#60a5fa;border-color:rgba(96,165,250,0.28);}
.gm-type-confirm .gm-icon{background:rgba(167,139,250,0.18);color:#a78bfa;border-color:rgba(167,139,250,0.28);}
.gm-type-default .gm-icon,.gm-type-custom .gm-icon{background:rgba(255,255,255,0.10);color:rgba(255,255,255,0.70);}

.gm-title-wrap{flex:1;min-width:0;}
.gm-title{font-size:15px;font-weight:600;color:rgba(255,255,255,0.95);line-height:1.3;letter-spacing:-0.01em;margin:0;}
.gm-subtitle{font-size:12.5px;color:rgba(255,255,255,0.48);margin:3px 0 0;}

.gm-close{flex-shrink:0;width:30px;height:30px;border-radius:8px;border:1px solid rgba(255,255,255,0.12);background:transparent;color:rgba(255,255,255,0.45);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .13s,color .13s;padding:0;}
.gm-close svg{width:14px;height:14px;stroke-width:2;display:block;}
.gm-close:hover{background:rgba(255,255,255,0.10);color:rgba(255,255,255,0.90);}

.gm-body{padding:16px 20px;font-size:13.5px;color:rgba(255,255,255,0.65);line-height:1.6;border-bottom:1px solid rgba(255,255,255,0.08);}

.gm-footer{display:flex;align-items:center;justify-content:flex-end;gap:8px;padding:14px 20px;}

.gm-btn-cancel{display:inline-flex;align-items:center;justify-content:center;padding:8px 18px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:transparent;color:rgba(255,255,255,0.58);font-size:13px;font-weight:500;cursor:pointer;transition:background .13s,color .13s;}
.gm-btn-cancel:hover{background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.90);}

.gm-btn-ok{display:inline-flex;align-items:center;justify-content:center;padding:8px 20px;border-radius:10px;border:none;color:#fff;font-size:13px;font-weight:600;letter-spacing:0.01em;cursor:pointer;transition:opacity .13s,transform .10s;}
.gm-btn-ok:hover{opacity:.87}.gm-btn-ok:active{transform:scale(0.97)}.gm-btn-ok:disabled{opacity:.50;cursor:not-allowed;}

.gm-type-success .gm-btn-ok{background:linear-gradient(135deg,#22c55e,#16a34a);box-shadow:0 2px 12px rgba(34,197,94,0.35);}
.gm-type-error   .gm-btn-ok{background:linear-gradient(135deg,#ef4444,#dc2626);box-shadow:0 2px 12px rgba(239,68,68,0.35);}
.gm-type-warning .gm-btn-ok{background:linear-gradient(135deg,#f59e0b,#d97706);box-shadow:0 2px 12px rgba(245,158,11,0.35);}
.gm-type-info    .gm-btn-ok{background:linear-gradient(135deg,#3b82f6,#2563eb);box-shadow:0 2px 12px rgba(59,130,246,0.35);}
.gm-type-confirm .gm-btn-ok{background:linear-gradient(135deg,#8b5cf6,#7c3aed);box-shadow:0 2px 12px rgba(139,92,246,0.35);}
.gm-type-default .gm-btn-ok,.gm-type-custom .gm-btn-ok{background:linear-gradient(135deg,#475569,#334155);box-shadow:0 2px 12px rgba(71,85,105,0.35);}

.gm-loading-track{position:absolute;bottom:0;left:0;right:0;height:2px;background:rgba(255,255,255,0.08);overflow:hidden;}
.gm-loading-bar{height:100%;background:rgba(167,139,250,0.80);width:100%;animation:gm-slide 1.4s ease-in-out infinite;}
</style>

<div
    x-data="globalModal()"
    x-cloak
    x-show="isOpen"
    @open-modal.window="open($event.detail)"
    @keydown.escape.window="close()"
    role="dialog"
    aria-modal="true"
    :aria-labelledby="modalId + '-title'"
    class="gm-backdrop"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    <div style="position:absolute;inset:0;" @click="closeOnBackdrop()" aria-hidden="true"></div>

    <div
        class="gm-panel"
        :class="'gm-type-' + type + ' size-' + size"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
    >
        <div class="gm-header">
            <div class="gm-header-inner">
                <div x-show="showIcon" class="gm-icon">
                    <svg x-show="type==='success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                    <svg x-show="type==='error'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    <svg x-show="type==='warning'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <svg x-show="type==='info'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <svg x-show="type==='confirm'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <svg x-show="type==='default'||type==='custom'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <div class="gm-title-wrap">
                    <h3 class="gm-title" :id="modalId+'-title'" x-text="title"></h3>
                    <p class="gm-subtitle" x-show="subtitle" x-text="subtitle"></p>
                </div>
            </div>
            <button x-show="showClose" @click="close()" type="button" aria-label="Close" class="gm-close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div x-show="message || html" class="gm-body">
            <p x-show="message && !html" x-html="message" style="margin:0;"></p>
            <div x-show="html" x-html="html"></div>
        </div>

        <div x-show="showFooter" class="gm-footer">
            <button x-show="showCancel" @click="cancel()" x-text="cancelText" type="button" class="gm-btn-cancel"></button>
            <button @click="confirm()" x-text="confirmText" type="button" :disabled="loading" class="gm-btn-ok"></button>
        </div>

        <div x-show="loading" class="gm-loading-track">
            <div class="gm-loading-bar"></div>
        </div>
    </div>
</div>


<script>
function globalModal() {
    return {
        isOpen:false,modalId:'gm-'+Math.random().toString(36).slice(2,8),
        title:'',subtitle:'',message:'',html:'',type:'default',
        confirmText:'OK',cancelText:'Cancel',showCancel:false,showClose:true,
        showFooter:true,showIcon:true,size:'md',loading:false,persistent:false,
        _onConfirm:null,_onCancel:null,_onClose:null,

        open(options={}) {
            const labels={success:'Great!',error:'Got it',warning:'Understood',info:'OK',confirm:'Confirm',default:'OK'};
            this.title       = options.title       ?? 'Notice';
            this.subtitle    = options.subtitle     ?? '';
            this.message     = options.message      ?? '';
            this.html        = options.html         ?? '';
            this.type        = options.type         ?? 'default';
            this.confirmText = options.confirmText  ?? (labels[options.type] ?? 'OK');
            this.cancelText  = options.cancelText   ?? 'Cancel';
            this.showCancel  = options.showCancel   ?? (options.type === 'confirm');
            this.showClose   = options.showClose    ?? true;
            this.showFooter  = options.showFooter   ?? true;
            this.showIcon    = options.showIcon     ?? true;
            this.size        = options.size         ?? 'md';
            this.loading     = false;
            this.persistent  = options.persistent   ?? false;
            this._onConfirm  = options.onConfirm    ?? null;
            this._onCancel   = options.onCancel     ?? null;
            this._onClose    = options.onClose      ?? null;
            this.isOpen      = true;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => { const b=this.$el.querySelector('.gm-btn-ok'); if(b) b.focus(); });
        },
        close() {
            this.isOpen=false; document.body.style.overflow='';
            if(typeof this._onClose==='function') this._onClose();
        },
        closeOnBackdrop() { if(!this.persistent) this.close(); },
        async confirm() {
            if(typeof this._onConfirm==='function'){
                const r=this._onConfirm();
                if(r instanceof Promise){ this.loading=true; try{await r;}finally{this.loading=false;this.close();} return; }
            }
            this.close();
        },
        cancel() { if(typeof this._onCancel==='function') this._onCancel(); this.close(); },
    };
}

typeof Alpine!=='undefined'
    ? Alpine.data('globalModal',globalModal)
    : document.addEventListener('alpine:init',()=>Alpine.data('globalModal',globalModal));

const Modal=(()=>{
    const d=(o)=>window.dispatchEvent(new CustomEvent('open-modal',{detail:o}));
    return {
        open   (o={})  { d(o); },
        close  ()      { window.dispatchEvent(new CustomEvent('close-modal')); },
        alert  ({title='Notice',message='',type='default',...r}={})          { d({title,message,type,showCancel:false,...r}); },
        confirm({title='Are you sure?',message='',type='confirm',confirmText='Confirm',cancelText='Cancel',onConfirm=null,onCancel=null,...r}={}) { d({title,message,type,confirmText,cancelText,showCancel:true,onConfirm,onCancel,...r}); },
        success({title='Success!',            message='',...r}={}) { d({title,message,type:'success',showCancel:false,...r}); },
        error  ({title='Something went wrong',message='',...r}={}) { d({title,message,type:'error',  showCancel:false,...r}); },
        warning({title='Warning',             message='',...r}={}) { d({title,message,type:'warning',showCancel:false,...r}); },
        info   ({title='Information',         message='',...r}={}) { d({title,message,type:'info',   showCancel:false,...r}); },
        delete ({title='Delete this item?',message='This action cannot be undone.',confirmText='Delete',onConfirm=null,onCancel=null,...r}={}) {
            d({title,message,type:'error',confirmText,cancelText:'Cancel',showCancel:true,onConfirm,onCancel,...r});
        },
    };
})();

window.addEventListener('close-modal',()=>{
    const el=document.querySelector('[x-data="globalModal()"]');
    if(el?._x_dataStack) el._x_dataStack[0].close();
});

(function(){
    if(document.getElementById('gm-toast-container')) return;
    const style=document.createElement('style');
    style.textContent=`
        #gm-toast-container{position:fixed;bottom:28px;left:50%;transform:translateX(-50%);z-index:99999;display:flex;flex-direction:column-reverse;align-items:center;gap:10px;pointer-events:none;width:max-content;max-width:calc(100vw - 40px);}
        .gm-toast{pointer-events:auto;display:flex;align-items:center;gap:12px;padding:12px 18px;border-radius:14px;border:1px solid rgba(255,255,255,0.12);background:rgba(10,18,50,0.82);backdrop-filter:blur(24px) saturate(1.4);-webkit-backdrop-filter:blur(24px) saturate(1.4);box-shadow:0 8px 32px rgba(0,0,0,0.45),inset 0 1px 0 rgba(255,255,255,0.07);color:rgba(255,255,255,0.92);font-size:13.5px;font-weight:500;line-height:1.4;min-width:280px;max-width:460px;cursor:pointer;position:relative;overflow:hidden;animation:gm-t-in .28s cubic-bezier(.34,1.56,.64,1) forwards;}
        .gm-toast.leaving{animation:gm-t-out .22s ease forwards;}
        @keyframes gm-t-in{from{opacity:0;transform:translateY(16px) scale(.96)}to{opacity:1;transform:translateY(0) scale(1)}}
        @keyframes gm-t-out{from{opacity:1;transform:translateY(0) scale(1)}to{opacity:0;transform:translateY(8px) scale(.97)}}
        .gm-toast-icon{flex-shrink:0;width:20px;height:20px;display:flex;align-items:center;justify-content:center;}
        .gm-toast-icon svg{width:18px;height:18px;stroke-width:2.5;}
        .gm-toast--success .gm-toast-icon{color:#4ade80;}.gm-toast--error .gm-toast-icon{color:#f87171;}
        .gm-toast--warning .gm-toast-icon{color:#fbbf24;}.gm-toast--info .gm-toast-icon{color:#60a5fa;}
        .gm-toast--success{border-color:rgba(74,222,128,.22);}.gm-toast--error{border-color:rgba(248,113,113,.22);}
        .gm-toast--warning{border-color:rgba(251,191,36,.22);}.gm-toast--info{border-color:rgba(96,165,250,.22);}
        .gm-toast-progress{position:absolute;bottom:0;left:0;height:2px;border-radius:0 0 14px 14px;background:currentColor;opacity:.40;animation:gm-t-prog linear forwards;}
        .gm-toast--success .gm-toast-progress{color:#4ade80;}.gm-toast--error .gm-toast-progress{color:#f87171;}
        .gm-toast--warning .gm-toast-progress{color:#fbbf24;}.gm-toast--info .gm-toast-progress{color:#60a5fa;}
        @keyframes gm-t-prog{from{width:100%}to{width:0%}}
    `;
    document.head.appendChild(style);
    const container=document.createElement('div');
    container.id='gm-toast-container';
    document.body.appendChild(container);
    const icons={
        success:`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>`,
        error:`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6M6 6l12 12"/></svg>`,
        warning:`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>`,
        info:`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
    };
    function show(message,{type='success',duration=4000}={}){
        const t=document.createElement('div');
        t.className=`gm-toast gm-toast--${type}`;
        t.innerHTML=`<span class="gm-toast-icon">${icons[type]??icons.info}</span><span>${message}</span><span class="gm-toast-progress" style="animation-duration:${duration}ms"></span>`;
        t.addEventListener('click',()=>dismiss(t));
        container.appendChild(t);
        t._timer=setTimeout(()=>dismiss(t),duration);
        return t;
    }
    function dismiss(t){
        if(t._dismissed) return; t._dismissed=true;
        clearTimeout(t._timer); t.classList.add('leaving');
        t.addEventListener('animationend',()=>t.remove(),{once:true});
    }
    window.Toast=Object.assign((msg,opts={})=>show(msg,opts),{
        success:(msg,opts={})=>show(msg,{...opts,type:'success'}),
        error:  (msg,opts={})=>show(msg,{...opts,type:'error'}),
        warning:(msg,opts={})=>show(msg,{...opts,type:'warning'}),
        info:   (msg,opts={})=>show(msg,{...opts,type:'info'}),
    });
    window.addEventListener('toast',e=>{
        const{message,type='success',duration=4000}=e.detail??{};
        if(message) show(message,{type,duration});
    });
}());

function ModalDelete(url,title,message){
    Modal.delete({
        title:  title  ??"Delete this record?",
        message:message??"This action is permanent and cannot be undone.",
        onConfirm(){
            const form=document.createElement('form');
            form.method='POST';form.action=url;form.style.display='none';
            const csrf=document.createElement('input');
            csrf.type='hidden';csrf.name='_token';
            csrf.value=document.querySelector('meta[name="csrf-token"]')?.content??'';
            const method=document.createElement('input');
            method.type='hidden';method.name='_method';method.value='DELETE';
            form.appendChild(csrf);form.appendChild(method);
            document.body.appendChild(form);form.submit();
        },
    });
}
</script>