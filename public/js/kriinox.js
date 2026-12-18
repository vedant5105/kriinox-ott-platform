document.addEventListener('DOMContentLoaded',()=>{
 const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
 const year=$('#year'); if(year) year.textContent=new Date().getFullYear();
 // Storefront filters
 const search=$('#productSearch'), cards=$$('.service-card'), filters=$$('.filter');
 function filterCards(){if(!search)return;const q=search.value.toLowerCase(), f=$('.filter.active')?.dataset.filter||'All';let n=0;cards.forEach(c=>{const ok=c.dataset.name.toLowerCase().includes(q)&&(f==='All'||c.dataset.category===f);c.hidden=!ok;if(ok)n++});$('#visibleCount').textContent=String(n).padStart(2,'0');$('#emptyState').hidden=n!==0}
 search?.addEventListener('input',filterCards);filters.forEach(b=>b.addEventListener('click',()=>{filters.forEach(x=>x.classList.remove('active'));b.classList.add('active');filterCards()}));
 // Reseller preview data
 const rows=$('#pricingRows'); if(!rows)return;
 const key='kriinox_pricing_preview_v1';
 const defaults=[
  {id:1,name:'Netflix',category:'Entertainment',cost:120,price:169,active:true},
  {id:2,name:'Prime Video',category:'Video',cost:95,price:149,active:true},
  {id:3,name:'JioHotstar',category:'Entertainment',cost:110,price:159,active:true},
  {id:4,name:'Spotify',category:'Music',cost:75,price:119,active:true},
  {id:5,name:'YouTube Premium',category:'Video',cost:130,price:179,active:true},
  {id:6,name:'SonyLIV',category:'Entertainment',cost:80,price:129,active:true},
  {id:7,name:'ZEE5',category:'Entertainment',cost:70,price:119,active:true}
 ];
 let products;try{products=JSON.parse(localStorage.getItem(key))||defaults}catch(e){products=defaults}
 const money=n=>'₹'+Number(n||0).toLocaleString('en-IN',{maximumFractionDigits:2});
 const save=()=>localStorage.setItem(key,JSON.stringify(products));
 function render(){
  const q=($('#adminSearch')?.value||'').toLowerCase();rows.innerHTML='';
  products.filter(p=>p.name.toLowerCase().includes(q)).forEach(p=>{
   const tr=document.createElement('tr');tr.innerHTML=`<td><div class="table-product"><span class="product-mini">${p.name.slice(0,1).toUpperCase()}</span><span><b></b><small></small></span></div></td><td class="muted-money"></td><td class="strong-money"></td><td class="profit-money"></td><td><span class="status ${p.active?'on':'off'}">${p.active?'Active':'Hidden'}</span></td><td><button class="row-edit" aria-label="Edit product">···</button></td>`;
   tr.querySelector('.table-product b').textContent=p.name;tr.querySelector('.table-product small').textContent=p.category;tr.children[1].textContent=money(p.cost);tr.children[2].textContent=money(p.price);tr.children[3].textContent=money(p.price-p.cost);
   tr.querySelector('.row-edit').addEventListener('click',()=>openModal(p));rows.appendChild(tr)
  });
  const count=products.length,active=products.filter(p=>p.active).length,avg=count?products.reduce((a,p)=>a+Number(p.price),0)/count:0,profit=count?products.reduce((a,p)=>a+Number(p.price)-Number(p.cost),0)/count:0;
  $('#statProducts').textContent=String(count).padStart(2,'0');$('#statActive').textContent=String(active).padStart(2,'0');$('#statAverage').textContent=money(avg);$('#statProfit').textContent=money(profit);$('#bottomProfit').textContent=money(profit);$('#rowCount').textContent=`${count} products`
 }
 $('#adminSearch')?.addEventListener('input',render);
 const modal=$('#productModal'),form=$('#productForm');
 function openModal(p){form.reset();$('#editId').value=p?.id||'';$('#editName').value=p?.name||'';$('#editCategory').value=p?.category||'Entertainment';$('#editCost').value=p?.cost??'';$('#editPrice').value=p?.price??'';$('#editActive').checked=p?.active??true;$('#modalTitle').textContent=p?'Edit product':'Add product';profitPreview();modal.hidden=false}
 function profitPreview(){const v=Number($('#editPrice').value||0)-Number($('#editCost').value||0);$('#modalProfit').textContent=money(v)}
 $('#addProduct')?.addEventListener('click',()=>openModal());$('#modalClose')?.addEventListener('click',()=>modal.hidden=true);modal?.addEventListener('click',e=>{if(e.target===modal)modal.hidden=true});
 ['#editCost','#editPrice'].forEach(s=>$(s)?.addEventListener('input',profitPreview));
 form?.addEventListener('submit',e=>{e.preventDefault();const id=$('#editId').value;const p={id:id?Number(id):Date.now(),name:$('#editName').value.trim(),category:$('#editCategory').value,cost:Number($('#editCost').value),price:Number($('#editPrice').value),active:$('#editActive').checked};if(id)products=products.map(x=>x.id===p.id?p:x);else products.push(p);save();render();modal.hidden=true});
 $('.notice-close')?.addEventListener('click',()=>$('.notice').remove());
 $('.mobile-menu')?.addEventListener('click',()=>$('.sidebar')?.classList.toggle('mobile-open'));
 render();
});
