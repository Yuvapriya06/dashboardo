<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Temperature Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:Poppins;
  background:linear-gradient(135deg, #1f3c88 0%, #2b5876 50%, #4e4376 100%);
  min-height:100vh;
  padding:20px;
  position:relative;
  overflow-x:hidden;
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
    radial-gradient(circle at 20% 30%, rgba(91, 134, 229, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 70%, rgba(31, 60, 136, 0.2) 0%, transparent 50%),
    radial-gradient(circle at 50% 50%, rgba(91, 134, 229, 0.1) 0%, transparent 50%);
  animation: bgShift 15s ease infinite;
  z-index:0;
  pointer-events:none;
}

@keyframes bgShift{
  0%, 100%{ transform:scale(1) rotate(0deg); }
  50%{ transform:scale(1.1) rotate(5deg); }
}

.container{
  max-width:1300px;
  margin:auto;
  position:relative;
  z-index:1;
}

.back-btn{
  display:inline-block;
  margin-bottom:20px;
  padding:12px 24px;
  background:rgba(255,255,255,0.3);
  backdrop-filter:blur(10px);
  color:#fff;
  border-radius:12px;
  font-weight:600;
  text-decoration:none;
  border:2px solid rgba(255,255,255,0.5);
  transition:all 0.3s ease;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.back-btn:hover{
  background:rgba(255,255,255,0.4);
  transform:translateX(-5px);
}

header{
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  padding:35px;
  border-radius:25px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 8px 32px rgba(0,0,0,0.1);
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
  color:#fff;
  text-shadow:0 2px 10px rgba(0,0,0,0.2);
  position:relative;
  z-index:1;
}

.temp-mini{
  background:linear-gradient(135deg, #5b86e5, #1f3c88);
  color:white;
  width:130px;
  height:130px;
  border-radius:50%;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  box-shadow:0 10px 30px rgba(91, 134, 229, 0.4);
  position:relative;
  overflow:hidden;
  z-index:1;
}

.temp-mini::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
  transform:rotate(45deg);
  animation:shine 3s infinite;
}

.temp-mini span,
.temp-mini small{
  position:relative;
  z-index:1;
}

.temp-mini span{
  font-size:1.8em;
  font-weight:700;
}

.control-panel{
  margin-top:25px;
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  padding:20px 25px;
  border-radius:25px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 8px 32px rgba(0,0,0,0.1);
  flex-wrap:wrap;
  gap:15px;
}

.range-buttons{
  display:flex;
  gap:15px;
  flex-wrap:wrap;
}

.control-btn{
  padding:10px 22px;
  border:2px solid rgba(255,255,255,0.5);
  border-radius:12px;
  background:rgba(255,255,255,0.3);
  font-weight:600;
  cursor:pointer;
  color:#fff;
  transition:all 0.3s ease;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.control-btn:hover{
  background:rgba(255,255,255,0.4);
  transform:translateY(-2px);
}

.control-btn.active{
  background:linear-gradient(135deg, #5b86e5, #1f3c88);
  color:white;
  border-color:transparent;
  box-shadow:0 5px 15px rgba(91, 134, 229, 0.4);
}

.switch-box{
  display:flex;
  align-items:center;
  gap:12px;
  font-weight:600;
  color:#fff;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.switch{
  position:relative;
  width:55px;
  height:28px;
}

.switch input{
  opacity:0;
  width:0;
  height:0;
}

.slider{
  position:absolute;
  top:0;
  left:0;
  right:0;
  bottom:0;
  background:rgba(255,255,255,0.3);
  border-radius:30px;
  transition:.4s;
  border:2px solid rgba(255,255,255,0.5);
}

.slider:before{
  content:"";
  position:absolute;
  height:20px;
  width:20px;
  left:2px;
  bottom:2px;
  background:white;
  border-radius:50%;
  transition:.4s;
  box-shadow:0 2px 5px rgba(0,0,0,0.2);
}

input:checked + .slider{
  background:linear-gradient(135deg, #2ecc71, #27ae60);
  border-color:transparent;
}

input:checked + .slider:before{
  transform:translateX(26px);
}

.chart-wrapper{
  margin-top:25px;
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  padding:25px;
  border-radius:25px;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 8px 32px rgba(0,0,0,0.1);
}

.chart-container{
  height:500px;
}

canvas{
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

.back-btn{ animation-delay:0s; }
header{ animation-delay:0.1s; }
.control-panel{ animation-delay:0.2s; }
.chart-wrapper{ animation-delay:0.3s; }
</style>
</head>

<body>
<div class="container">

<a href="index.php" class="back-btn">← Back</a>

<header>
  <h1>🌡 Temperature Monitoring</h1>
  <div class="temp-mini">
    <span id="tempValue">--°C</span>
    <small id="fanText">Fan: --</small>
  </div>
</header>

<!-- CONTROL PANEL -->
<div class="control-panel">

  <div class="range-buttons">
    <button class="control-btn active" onclick="setRange('live',this)">Live</button>
    <button class="control-btn" onclick="setRange('1h',this)">1 Hour</button>
    <button class="control-btn" onclick="setRange('2h',this)">2 Hours</button>
    <button class="control-btn" onclick="setRange('1d',this)">1 Day</button>
    <button class="control-btn" onclick="setRange('1m',this)">1 Month</button>
  </div>

  <div class="switch-box">
    <span>Cooling</span>
    <label class="switch">
      <input type="checkbox" id="fanSwitch" onchange="toggleFan(this)">
      <span class="slider"></span>
    </label>
  </div>

</div>

<div class="chart-wrapper">
  <div class="chart-container">
    <canvas id="tempChart"></canvas>
  </div>
</div>

</div>

<script>
/* ===== BLYNK URLS ===== */
const TEMP_URL = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v0";
const FAN_GET  = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v3";
const FAN_SET  = "https://blynk.cloud/external/api/update?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v3=";

/* ===== CHART ===== */
const ctx = document.getElementById("tempChart").getContext("2d");
const tempChart = new Chart(ctx,{
  type:"line",
  data:{labels:[],datasets:[{
    label:"Temperature (°C)",
    data:[],
    borderColor:"#18387e",
    backgroundColor:"rgba(91,134,229,0.25)",
    fill:true,tension:0.4,
    borderWidth:3,
    pointRadius:4,
    pointBackgroundColor:'#5b86e5',
    pointBorderColor:'#fff',
    pointBorderWidth:2
  }]},
  options:{
    responsive:true,
    maintainAspectRatio:false,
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

let liveInterval = null;
let maxPoints = 20;

/* ===== RANGE SWITCH ===== */
function setRange(range,btn){
  document.querySelectorAll(".control-btn")
    .forEach(b=>b.classList.remove("active"));
  btn.classList.add("active");

  clearInterval(liveInterval);
  tempChart.data.labels=[];
  tempChart.data.datasets[0].data=[];
  tempChart.update();

  if(range === "live"){
    maxPoints = 20;
    updateTemp();
    liveInterval = setInterval(updateTemp,5000);
    return;
  }

  if(range === "1h") maxPoints = 12;
  if(range === "2h") maxPoints = 24;
  if(range === "1d") maxPoints = 48;
  if(range === "1m") maxPoints = 120;

  // Simulated historical view (no real history from Blynk)
  for(let i=maxPoints;i>0;i--){
    tempChart.data.labels.push(i + " pts ago");
    tempChart.data.datasets[0].data.push(
      Math.floor(22 + Math.random()*8)
    );
  }
  tempChart.update();
}

/* ===== FAN CONTROL ===== */
function toggleFan(el){
  fetch(FAN_SET + (el.checked ? 1 : 0));
  document.getElementById("fanText").innerText =
    el.checked ? "Fan: ON" : "Fan: OFF";
}

/* ===== LIVE UPDATE ===== */
function updateTemp(){
  fetch(TEMP_URL)
    .then(r=>r.text())
    .then(v=>{
      const t = Number(v);
      if(isNaN(t)) return;

      document.getElementById("tempValue").innerText = t+"°C";
      const time = new Date().toLocaleTimeString();

      tempChart.data.labels.push(time);
      tempChart.data.datasets[0].data.push(t);

      if(tempChart.data.labels.length > maxPoints){
        tempChart.data.labels.shift();
        tempChart.data.datasets[0].data.shift();
      }
      tempChart.update();
    });

  fetch(FAN_GET)
    .then(r=>r.text())
    .then(v=>{
      const on = Number(v);
      document.getElementById("fanSwitch").checked = on;
      document.getElementById("fanText").innerText =
        on ? "Fan: ON" : "Fan: OFF";
    });
}

/* DEFAULT → LIVE */
updateTemp();
liveInterval = setInterval(updateTemp,5000);
</script>

</body>
</html>