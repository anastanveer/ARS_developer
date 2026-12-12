const assert = require('node:assert/strict'), fs = require('node:fs'), vm = require('node:vm');
let passed = 0;
const captchaCode = fs.readFileSync('public/assets/js/recaptcha-loader.js','utf8');
const chatCode = fs.readFileSync('public/assets/js/chat-loader.js','utf8');
class El {
 constructor(tag='div') { this.tag=tag;this.children=[];this.attrs={};this.style={};this.listeners={};this.hidden=false;this.className='';this.value=''; }
 get clientWidth() { return this.width??this.parentNode?.clientWidth??320; }
 setAttribute(k,v){this.attrs[k]=String(v);}
 getAttribute(k){return this.attrs[k]??null;}
 removeAttribute(k){delete this.attrs[k];}
 appendChild(x){x.parentNode=this;this.children.push(x);return x;}
 insertBefore(x,b){x.parentNode=this;const i=this.children.indexOf(b);if(i<0)this.children.push(x);else this.children.splice(i,0,x);}
 remove(){if(this.parentNode)this.parentNode.children=this.parentNode.children.filter(x=>x!==this);}
 addEventListener(name,fn,options){(this.listeners[name]??=[]).push({fn,capture:options===true});}
 fire(name){const e={stopped:false,preventDefault(){},stopImmediatePropagation(){this.stopped=true;}};for(const x of [...(this.listeners[name]??[])].sort((a,b)=>Number(b.capture)-Number(a.capture))){x.fn(e);if(e.stopped)break;}return e;}
 click(){this.fire('click');}
 querySelector(selector){
  const match = n => selector.startsWith('.') ? n.className.split(' ').includes(selector.slice(1)) : selector.startsWith('[data-') ? n.getAttribute(selector.slice(1,-1))!==null : selector.startsWith('button[') ? n.tag==='button'&&n.type==='submit' : selector.startsWith('textarea[') ? n.tag==='textarea'&&n.getAttribute('name')==='g-recaptcha-response' : n.tag===selector;
  const walk=n=>{for(const c of n.children){if(match(c))return c;const d=walk(c);if(d)return d;}return null;};return walk(this);
 }
}
const flush=()=>new Promise(resolve=>setImmediate(resolve));
function captcha({count=2,enabled=true,observer=true,width=320}={}){
 const forms=Array.from({length:count},()=>{const form=new El('form');form.width=width;const button=new El('button');button.type='submit';form.appendChild(button);return form;});
 const head=new El('head'),observers=[],timers=new Map();let timerId=0;
 const document={head,readyState:'complete',createElement:t=>new El(t),createTextNode:t=>Object.assign(new El('text'),{textContent:t}),querySelectorAll:()=>forms,addEventListener(){}};
 const window={arsRecaptchaEnabled:enabled,arsRecaptchaSiteKey:'offline-site-key'};
 class Observer{constructor(callback){this.callback=callback;this.targets=[];observers.push(this);}observe(x){this.targets.push(x);}}
 if(observer)window.IntersectionObserver=Observer;
 const ctx={window,document,IntersectionObserver:Observer,WeakMap,WeakSet,Promise,setTimeout:fn=>{timers.set(++timerId,fn);return timerId;},clearTimeout:id=>timers.delete(id),showSubmissionPopup(){}};
 vm.createContext(ctx);vm.runInContext(captchaCode,ctx);
 let renders=0,resets=0;
 return {ctx,window,document,forms,head,timers,observers,get renders(){return renders;},get resets(){return resets;},
  visible(form){for(const o of observers)if(o.targets.includes(form))o.callback([{target:form,isIntersecting:true}]);},
  ready(){window.grecaptcha={render(node,options){renders++;node.options=options;const token=new El('textarea');token.setAttribute('name','g-recaptcha-response');token.value='offline-token';node.appendChild(token);return renders-1;},reset(){resets++;}};window.arsRecaptchaApiReady();},
  validate(form){const source=fs.readFileSync('public/assets/js/script.js','utf8');vm.runInContext(source.slice(source.indexOf('  function getRecaptchaToken('),source.indexOf('  var submittingForms = ')),ctx);return ctx.validateRecaptcha(form);}
 };
}
async function check(label,fn){await fn();passed++;console.log('PASS '+label);}
(async()=>{
 await check('disabled CAPTCHA configuration adds no manager or API',async()=>{const t=captcha({enabled:false});assert.equal(t.window.arsRecaptchaManaged,undefined);assert.equal(t.head.children.length,0);});
 await check('offscreen protected forms reserve widgets without API requests',async()=>{const t=captcha();assert.equal(t.head.children.length,0);assert.equal(t.observers[0].targets.length,2);assert.ok(t.forms.every(f=>f.querySelector('.ars-recaptcha-box')));});
 await check('a page without protected forms never requests CAPTCHA',async()=>{const t=captcha({count:0});assert.equal(t.head.children.length,0);});
 await check('nearby form and repeated focus share one API request',async()=>{const t=captcha();t.visible(t.forms[0]);t.forms[0].fire('focusin');t.forms[1].fire('focusin');assert.equal(t.head.children.length,1);assert.equal(t.head.children[0].src,'https://www.google.com/recaptcha/api.js?onload=arsRecaptchaApiReady&render=explicit');t.ready();await flush();assert.equal(t.renders,2);});
 await check('API readiness renders only forms requested so far',async()=>{const t=captcha();t.visible(t.forms[0]);t.ready();await flush();assert.equal(t.renders,1);assert.equal(t.forms[1].querySelector('.ars-recaptcha-box').getAttribute('data-widget-rendered'),null);});
 await check('another form reuses the ready API and widgets are rendered once',async()=>{const t=captcha();t.visible(t.forms[0]);t.ready();await flush();t.visible(t.forms[0]);t.forms[0].fire('focusin');t.visible(t.forms[1]);await flush();assert.equal(t.renders,2);assert.equal(t.head.children.length,1);});
 await check('CAPTCHA tokens stay inside the owning form and widget zero remains valid',async()=>{const t=captcha({count:1});t.visible(t.forms[0]);t.ready();await flush();assert.equal(t.forms[0].querySelector('textarea[name="g-recaptcha-response"]').value,'offline-token');assert.equal(t.forms[0].querySelector('.ars-recaptcha-box').getAttribute('data-widget-id'),'0');});
 await check('narrow forms request compact widgets; normal forms keep normal size',async()=>{for(const width of [280,320]){const t=captcha({count:1,width});t.visible(t.forms[0]);t.ready();await flush();assert.equal(t.forms[0].querySelector('.g-recaptcha').options.size,width<304?'compact':'normal');}});
 await check('absence of IntersectionObserver retains eager working fallback',async()=>{const t=captcha({observer:false});assert.equal(t.head.children.length,1);t.ready();await flush();assert.equal(t.renders,2);});
 await check('API network failure shows a retry and keeps verification required',async()=>{const t=captcha({count:1});t.visible(t.forms[0]);t.head.children[0].onerror();await flush();assert.equal(t.window.arsRecaptchaEnabled,true);assert.equal(t.forms[0].querySelector('.ars-recaptcha-box__error').getAttribute('role'),'alert');assert.equal(t.validate(t.forms[0]),false);});
 await check('retry after network failure can load, render and validate',async()=>{const t=captcha({count:1});t.visible(t.forms[0]);t.head.children[0].onerror();await flush();t.forms[0].querySelector('.ars-recaptcha-box__error').querySelector('button').click();assert.equal(t.head.children.length,1);t.ready();await flush();assert.equal(t.validate(t.forms[0]),true);assert.equal(t.forms[0].querySelector('.ars-recaptcha-box__error'),null);});
 await check('a stalled API produces recoverable failure instead of a verified token',async()=>{const t=captcha({count:1});t.visible(t.forms[0]);[...t.timers.values()][0]();await flush();assert.equal(t.validate(t.forms[0]),false);assert.ok(t.forms[0].querySelector('.ars-recaptcha-box__error'));});
 await check('unloaded verification cannot pass existing form validation',async()=>{const t=captcha({count:1});assert.equal(t.validate(t.forms[0]),false);});
 await check('render errors are recoverable without disabling CAPTCHA',async()=>{const t=captcha({count:1});t.visible(t.forms[0]);t.window.grecaptcha={render(){throw Error('render failed');}};t.window.arsRecaptchaApiReady();await flush();assert.ok(t.forms[0].querySelector('.ars-recaptcha-box__error'));assert.equal(t.window.arsRecaptchaEnabled,true);});

 function chat(){
  const root=new El(),toggle=new El('button'),notice=new El(),retry=new El('button'),body=new El('body'),current=new El('script');
  toggle.setAttribute('data-chat-toggle','');notice.setAttribute('data-chat-load-error','');notice.hidden=true;retry.setAttribute('data-chat-load-retry','');notice.appendChild(retry);root.appendChild(toggle);root.appendChild(notice);current.setAttribute('data-chat-src','/assets/js/chat-widget.js?v=offline');
  let opens=0;const document={currentScript:current,querySelector:()=>root,createElement:t=>new El(t),body};vm.runInNewContext(chatCode,{document});
  return{root,toggle,notice,retry,body,get opens(){return opens;},ready(){toggle.addEventListener('click',()=>opens++);body.children.at(-1).onload();}};
 }
 await check('chat stays unloaded until its own launcher receives intent',async()=>{const t=chat();assert.equal(t.body.children.length,0);t.toggle.fire('pointerenter');assert.equal(t.body.children.length,1);});
 await check('first chat click opens once after the real widget is ready',async()=>{const t=chat();t.toggle.click();t.toggle.click();assert.equal(t.body.children.length,1);assert.equal(t.opens,0);t.ready();assert.equal(t.opens,1);assert.equal(t.toggle.getAttribute('aria-busy'),null);});
 await check('keyboard focus prefetches without unexpectedly opening chat',async()=>{const t=chat();t.toggle.fire('focus');t.ready();assert.equal(t.opens,0);t.toggle.click();assert.equal(t.opens,1);});
 await check('chat load failure exposes contact/retry and retry opens once',async()=>{const t=chat();t.toggle.click();t.body.children[0].onerror();assert.equal(t.notice.hidden,false);t.retry.click();assert.equal(t.notice.hidden,true);assert.equal(t.body.children.length,1);t.ready();assert.equal(t.opens,1);});
 await check('loaded chat activations flow directly to the unchanged widget',async()=>{const t=chat();t.toggle.click();t.ready();t.toggle.click();assert.equal(t.opens,2);assert.equal(t.body.children.length,1);});
 console.log(`${passed} delivery regression checks passed; all APIs/transports mocked.`);
})().catch(e=>{console.error(e);process.exitCode=1;});
