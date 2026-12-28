<?php // public_html/admin/layout/footer.php ?>
        </main>
        <footer style="text-align:center;padding:1.25rem 1rem;border-top:1px solid var(--border-glass);font-size:.78rem;color:var(--text-muted)">
            <?= date('Y') ?> &copy; All Rights Reserved. | Designed &amp; Developed By Web-Team, GASCKK
        </footer>
    </div><!-- /page-content-wrapper -->
</div><!-- /wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= ADMIN_URL ?>js/script.js"></script>
<script>
/* ── Sidebar Toggle ── */
(function(){
  const t=document.getElementById('menu-toggle'),w=document.getElementById('wrapper'),o=document.getElementById('sidebar-overlay');
  if(!t||!w)return;
  t.addEventListener('click',()=>w.classList.toggle('toggled'));
  if(o)o.addEventListener('click',()=>w.classList.remove('toggled'));
  document.addEventListener('keydown',e=>{if(e.key==='Escape')w.classList.remove('toggled');});
})();

/* ── Live Clock ── */
(function(){
  const el=document.getElementById('clock-time');
  if(!el)return;
  function tick(){
    const n=new Date();
    el.textContent=n.toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
  }
  tick();setInterval(tick,1000);
})();

/* ── Touch Ripple ── */
document.querySelectorAll('.ripple').forEach(el=>{
  el.addEventListener('pointerdown',function(e){
    const r=this.getBoundingClientRect();
    const d=document.createElement('span');
    const sz=Math.max(r.width,r.height);
    d.className='ripple-effect';
    d.style.cssText=`width:${sz}px;height:${sz}px;left:${e.clientX-r.left-sz/2}px;top:${e.clientY-r.top-sz/2}px`;
    this.appendChild(d);
    d.addEventListener('animationend',()=>d.remove());
  });
});

/* ── Delete Confirm ── */
document.querySelectorAll('a.delete-confirm,button.delete-confirm').forEach(el=>{
  el.addEventListener('click',function(e){
    e.preventDefault();
    const href=this.href||this.dataset.href;
    if(typeof Swal==='undefined'){if(confirm('Delete?'))window.location.href=href;return;}
    Swal.fire({title:'Delete Record?',text:'This cannot be undone.',icon:'warning',
      background:'#0f1729',color:'#f1f5f9',showCancelButton:true,
      confirmButtonColor:'#ef4444',cancelButtonColor:'#374151',
      confirmButtonText:'<i class="fas fa-trash-alt"></i> Yes, Delete',cancelButtonText:'Cancel'
    }).then(r=>{if(r.isConfirmed)window.location.href=href;});
  });
});

/* ── Auto-dismiss Alerts ── */
document.querySelectorAll('.alert').forEach(el=>{
  setTimeout(()=>{el.style.transition='opacity .5s,transform .5s';el.style.opacity='0';el.style.transform='translateY(-8px)';},4500);
  setTimeout(()=>el.remove(),5100);
});

/* ── Live Table Search ── */
const si=document.getElementById('table-search');
if(si)si.addEventListener('input',function(){
  const q=this.value.toLowerCase().trim();
  document.querySelectorAll('.astra-table tbody tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(q)?'':'none';});
});

/* ── Dropdown Close Outside ── */
document.addEventListener('click',e=>{
  document.querySelectorAll('.topbar-dropdown.open').forEach(d=>{if(!d.contains(e.target))d.classList.remove('open');});
});

/* ── Form Submit Loader ── */
document.querySelectorAll('form').forEach(f=>{
  const b=f.querySelector('button[type="submit"]');
  if(!b)return;
  f.addEventListener('submit',()=>{const o=b.innerHTML;b.innerHTML='<i class="fas fa-spinner fa-spin"></i> Saving…';b.disabled=true;setTimeout(()=>{b.disabled=false;b.innerHTML=o;},8000);});
});

/* ── Image Preview ── */
document.querySelectorAll('input[type="file"][accept="image/*"]').forEach(inp=>{
  inp.addEventListener('change',function(){
    if(!this.files||!this.files[0])return;
    const f=this.files[0],w=this.closest('.col-md-6,.col-12');
    if(!w)return;
    let p=w.querySelector('.upload-live-preview');
    if(!p){p=document.createElement('div');p.className='upload-live-preview';p.style.marginTop='.5rem';this.insertAdjacentElement('afterend',p);}
    const rd=new FileReader();
    rd.onload=ev=>{p.innerHTML=`<img src="${ev.target.result}" style="max-width:100%;max-height:120px;border-radius:10px;border:1px solid rgba(255,255,255,.1)"><div style="font-size:.75rem;color:#64748b;margin-top:.3rem">${f.name} (${(f.size/1024/1024).toFixed(2)} MB)</div>`;};
    rd.readAsDataURL(f);
  });
});

/* ── Stagger fade-in cards ── */
document.querySelectorAll('.metric-card,.glass-card,.quick-link').forEach((el,i)=>{
  el.classList.add('fade-in-up');
  el.style.animationDelay=(i*0.06)+'s';
});

/* ── Floating Particles ── */
(function(){
  const c=document.getElementById('particles-canvas');
  if(!c)return;
  const ctx=c.getContext('2d');
  let W,H,pts=[];
  function resize(){W=c.width=window.innerWidth;H=c.height=window.innerHeight;}
  resize();window.addEventListener('resize',resize);
  const colors=['rgba(139,92,246,','rgba(14,165,233,','rgba(236,72,153,'];
  for(let i=0;i<55;i++)pts.push({x:Math.random()*1e4%1,y:Math.random(),vx:(Math.random()-.5)*.0002,vy:(Math.random()-.5)*.0002,r:Math.random()*1.8+.5,c:colors[Math.floor(Math.random()*3)],a:Math.random()*.5+.1});
  function draw(){
    ctx.clearRect(0,0,W,H);
    pts.forEach(p=>{
      p.x+=p.vx;p.y+=p.vy;
      if(p.x<0)p.x=1;if(p.x>1)p.x=0;
      if(p.y<0)p.y=1;if(p.y>1)p.y=0;
      ctx.beginPath();ctx.arc(p.x*W,p.y*H,p.r,0,Math.PI*2);
      ctx.fillStyle=p.c+p.a+')';ctx.fill();
    });
    requestAnimationFrame(draw);
  }
  draw();
})();
</script>
</body>
</html>
