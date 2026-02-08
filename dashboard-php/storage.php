<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Storage Dashboard - Endura Onion Storage</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:'Poppins',sans-serif;
  background:linear-gradient(135deg, #4a5bb8 0%, #5a3d7a 50%, #c466d8 100%);
  min-height:100vh;
  padding:20px;
  overflow-x:hidden;
  position:relative;
}

/* Animated shiny background */
body::before{
  content:'';
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:
    radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 70%, rgba(196, 102, 216, 0.2) 0%, transparent 50%),
    radial-gradient(circle at 50% 50%, rgba(74, 91, 184, 0.15) 0%, transparent 50%);
  animation: bgShift 15s ease infinite;
  z-index:0;
  pointer-events:none;
}

@keyframes bgShift{
  0%, 100%{ transform:scale(1) rotate(0deg); }
  50%{ transform:scale(1.1) rotate(5deg); }
}

.animated-bg{
  position:fixed;
  width:100%;
  height:100%;
  top:0;
  left:0;
  z-index:0;
}

.floating-onion{
  position:absolute;
  font-size:60px;
  opacity:0.15;
  animation:float 20s infinite ease-in-out;
  filter:drop-shadow(0 0 10px rgba(255,255,255,0.3));
}

.floating-onion:nth-child(1){
  top:10%;
  left:15%;
  animation-delay:0s;
}

.floating-onion:nth-child(2){
  top:60%;
  right:20%;
  animation-delay:5s;
}

@keyframes float{
  0%, 100%{transform:translateY(0) rotate(0deg);}
  50%{transform:translateY(-30px) rotate(10deg);}
}

.container{
  max-width:1400px;
  margin:auto;
  position:relative;
  z-index:1;
}

/* Back Button */
.back-button{
  background:rgba(255,255,255,0.3);
  backdrop-filter:blur(10px);
  color:white;
  padding:14px 28px;
  border-radius:15px;
  font-size:1em;
  text-decoration:none;
  display:inline-flex;
  align-items:center;
  gap:10px;
  margin-bottom:30px;
  border:2px solid rgba(255,255,255,0.5);
  box-shadow:0 10px 25px rgba(0,0,0,0.15);
  transition:0.3s;
  font-weight:600;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.back-button:hover{
  transform:translateX(-5px);
  background:rgba(255,255,255,0.4);
  box-shadow:0 15px 35px rgba(0,0,0,0.25);
}

/* Header */
header{
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  border-radius:30px;
  padding:40px;
  margin-bottom:40px;
  box-shadow:0 20px 50px rgba(0,0,0,0.15);
  border:2px solid rgba(255,255,255,0.4);
  position:relative;
  overflow:hidden;
}

header::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
  transform:rotate(45deg);
  animation:shine 4s infinite;
}

@keyframes shine{
  0%{ transform:rotate(45deg) translateX(-100%); }
  100%{ transform:rotate(45deg) translateX(100%); }
}

header h1{
  font-size:2.5em;
  font-weight:700;
  color:#fff;
  display:flex;
  align-items:center;
  gap:15px;
  text-shadow:0 2px 10px rgba(0,0,0,0.2);
  position:relative;
  z-index:1;
}

/* Metric Cards */
.metric-display{
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  border-radius:25px;
  padding:40px;
  margin-bottom:40px;
  display:flex;
  justify-content:space-around;
  flex-wrap:wrap;
  box-shadow:0 20px 50px rgba(0,0,0,0.15);
  border:2px solid rgba(255,255,255,0.4);
  gap:20px;
}

.metric-card{
  background:rgba(255,255,255,0.3);
  backdrop-filter:blur(10px);
  border-radius:20px;
  padding:25px 40px;
  text-align:center;
  font-size:1.4em;
  font-weight:600;
  color:#fff;
  min-width:220px;
  margin:10px;
  box-shadow:0 10px 30px rgba(0,0,0,0.1);
  border:2px solid rgba(255,255,255,0.4);
  position:relative;
  overflow:hidden;
  transition:transform 0.3s ease;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.metric-card:hover{
  transform:translateY(-5px);
}

.metric-card::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,255,255,0.15), transparent);
  transform:rotate(45deg);
  animation:cardShine 3s infinite;
  animation-delay:calc(var(--delay) * 1s);
}

.metric-card:nth-child(1){ --delay:0; }
.metric-card:nth-child(2){ --delay:1; }
.metric-card:nth-child(3){ --delay:2; }

@keyframes cardShine{
  0%{ transform:rotate(45deg) translateX(-100%); }
  100%{ transform:rotate(45deg) translateX(100%); }
}

/* Chart */
.chart-container{
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  border-radius:25px;
  padding:40px;
  box-shadow:0 20px 50px rgba(0,0,0,0.15);
  border:2px solid rgba(255,255,255,0.4);
}

canvas{
  max-width:100%;
  filter:drop-shadow(0 5px 15px rgba(0,0,0,0.1));
}

/* Fade in animation */
@keyframes fadeIn{
  from{ opacity:0; transform:translateY(20px); }
  to{ opacity:1; transform:translateY(0); }
}

.container > *{
  animation:fadeIn 0.6s ease forwards;
}

.back-button{ animation-delay:0s; }
header{ animation-delay:0.1s; }
.metric-display{ animation-delay:0.2s; }
.chart-container{ animation-delay:0.3s; }

@media(max-width:768px){
  header h1{font-size:1.8em;flex-direction:column;}
  .metric-display{flex-direction:column;}
  .metric-card{width:100%;}
}
</style>
</head>

<body>

<div class="animated-bg">
  <div class="floating-onion">🧅</div>
  <div class="floating-onion">🧅</div>
</div>

<div class="container">

<a href="index.php" class="back-button">← Back </a>

<header>
  <h1>📦 Storage Monitoring</h1>
</header>

<div class="metric-display">
  <div class="metric-card" id="currentStorage">Current Storage: --</div>
  <div class="metric-card" id="soldOut">Sold Out: --</div>
  <div class="metric-card" id="totalStorage">Total Storage: --</div>
</div>

<div class="chart-container">
  <canvas id="storageChart"></canvas>
</div>

</div>

<script>
function showStorage(){
  const currentStorage=120;
  const soldOut=30;
  const totalStorage=150;
  const storageHistory=[100,110,115,120,125,130,120];

  document.getElementById('currentStorage').textContent="Current Storage: "+currentStorage;
  document.getElementById('soldOut').textContent="Sold Out: "+soldOut;
  document.getElementById('totalStorage').textContent="Total Storage: "+totalStorage;

  const ctx=document.getElementById('storageChart').getContext('2d');
  const gradient=ctx.createLinearGradient(0,0,0,400);
  gradient.addColorStop(0,'rgba(91,134,229,0.6)');
  gradient.addColorStop(1,'rgba(91,134,229,0.15)');

  new Chart(ctx,{
    type:'line',
    data:{
      labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
      datasets:[{
        label:'Storage',
        data:storageHistory,
        borderColor:'#5b86e5',
        backgroundColor:gradient,
        tension:0.4,
        fill:true,
        borderWidth:3,
        pointRadius:6,
        pointBackgroundColor:'#5b86e5',
        pointBorderColor:'#fff',
        pointBorderWidth:2
      }]
    },
    options:{
      plugins:{
        legend:{
          labels:{color:'#fff', font:{size:14, weight:'600'}}
        }
      },
      scales:{
        x:{ticks:{color:'#fff'},grid:{color:'rgba(255,255,255,0.1)'}},
        y:{ticks:{color:'#fff'},grid:{color:'rgba(255,255,255,0.1)'}}
      }
    }
  });
}

showStorage();
</script>

</body>
</html>