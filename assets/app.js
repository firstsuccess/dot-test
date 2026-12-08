document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.querySelector('#show-password'); if(toggle) toggle.addEventListener('change',()=>{document.querySelector('#password').type=toggle.checked?'text':'password'});
 const all=document.querySelector('#select-all'); if(all) all.addEventListener('change',()=>document.querySelectorAll('input[name="files[]"]').forEach(x=>x.checked=all.checked));
});
