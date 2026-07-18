
document.addEventListener('DOMContentLoaded',()=>{
const c=document.getElementById('wheelCanvas');
const x=c.getContext('2d');
const p=['100K','Zonk','iPhone','50K','Voucher','10K','Headset','Grand Prize'];
const col=['#FFD54A','#FF7043','#42A5F5','#66BB6A','#AB47BC','#26C6DA','#EC407A','#8D6E63'];
const a=Math.PI*2/p.length;
for(let i=0;i<p.length;i++){
x.beginPath();x.moveTo(250,250);x.arc(250,250,240,i*a,(i+1)*a);x.closePath();
x.fillStyle=col[i];x.fill();
}
document.getElementById('btnSpin').onclick=()=>{
document.getElementById('result').innerHTML='🎉 '+p[Math.floor(Math.random()*p.length)];
};
});
