const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
addEventListener('scroll',()=>$('#nav').classList.toggle('solid',scrollY>60));
$('#burger').onclick=()=>$('#links').classList.toggle('open');
$$('#links a').forEach(a=>a.onclick=()=>$('#links').classList.remove('open'));
$$('.tab').forEach(t=>t.onclick=()=>{
  $$('.tab').forEach(x=>x.classList.toggle('on',x===t));
  $$('.panel').forEach(p=>p.classList.toggle('on',p.id==='p-'+t.dataset.t));
});
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.15});
$$('.rv').forEach((el,i)=>{el.style.transitionDelay=(i%4)*90+'ms';io.observe(el)});
const co=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;co.unobserve(e.target);
  const n=+e.target.dataset.n;let c=0;const t=setInterval(()=>{c++;e.target.textContent=c+'+';if(c>=n)clearInterval(t)},1400/n)}),{threshold:.6});
$$('[data-n]').forEach(el=>co.observe(el));
$$('.g').forEach(g=>g.onclick=()=>{$('#lbi').src=g.dataset.src;$('#lb').classList.add('on')});
$('#lb').onclick=()=>$('#lb').classList.remove('on');
addEventListener('keydown',e=>e.key==='Escape'&&$('#lb').classList.remove('on'));
