<?php header("Cache-Control: no-cache, must-revalidate"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gas Monitoring Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

body{
  font-family:'Poppins', sans-serif;
  background:linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  min-height:100vh;
  padding:20px;
  position:relative;
  overflow-x:hidden;
}

/* Animated background */
body::before{
  content:'';
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:
    radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.2) 0%, transparent 50%),
    radial-gradient(circle at 80% 70%, rgba(240, 147, 251, 0.3) 0%, transparent 50%),
    radial-gradient(circle at 50% 50%, rgba(102, 126, 234, 0.2) 0%, transparent 50%);
  animation: bgShift 15s ease infinite;
  z-index:0;
}

@keyframes bgShift{
  0%, 100%{ transform:scale(1) rotate(0deg); }
  50%{ transform:scale(1.1) rotate(5deg); }
}

.container{
  max-width:1200px;
  margin:auto;
  position:relative;
  z-index:1;
}

.back-btn{
  display:inline-flex;
  align-items:center;
  gap:8px;
  margin-bottom:20px;
  background:rgba(255,255,255,0.3);
  backdrop-filter:blur(10px);
  color:#fff;
  padding:12px 24px;
  border-radius:15px;
  text-decoration:none;
  font-weight:600;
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
  border-radius:30px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:25px;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 8px 32px rgba(0,0,0,0.1);
}

header h1{
  color:#fff;
  font-size:2em;
  display:flex;
  align-items:center;
  gap:15px;
  text-shadow:0 2px 10px rgba(0,0,0,0.2);
}

.value-card{
  background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color:white;
  width:220px;
  height:220px;
  border-radius:30px;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  box-shadow:0 15px 40px rgba(102, 126, 234, 0.4);
  position:relative;
  overflow:hidden;
  transition:transform 0.3s ease;
}

.value-card:hover{
  transform:translateY(-5px);
}

.value-card::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
  transform:rotate(45deg);
  animation:shine 3s infinite;
}

@keyframes shine{
  0%{ transform:rotate(45deg) translateX(-100%); }
  100%{ transform:rotate(45deg) translateX(100%); }
}

.value-card h2{
  font-size:2.8em;
  font-weight:700;
  text-shadow:0 4px 15px rgba(0,0,0,0.3);
}

.value-card span{
  margin-top:12px;
  font-weight:700;
  font-size:1.3em;
  padding:8px 20px;
  border-radius:20px;
  background:rgba(255,255,255,0.2);
  backdrop-filter:blur(10px);
}

/* CONTROL PANEL */
.control-panel{
  margin-top:25px;
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  padding:25px;
  border-radius:25px;
  display:flex;
  gap:15px;
  flex-wrap:wrap;
  align-items:center;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 8px 32px rgba(0,0,0,0.1);
}

.control-panel button{
  padding:12px 28px;
  border:2px solid rgba(255,255,255,0.5);
  border-radius:20px;
  cursor:pointer;
  font-weight:600;
  background:rgba(255,255,255,0.3);
  color:#fff;
  transition:all 0.3s ease;
  font-size:0.95em;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.control-panel button:hover{
  background:rgba(255,255,255,0.4);
  transform:translateY(-2px);
}

.control-panel button.active{
  background:linear-gradient(135deg, #667eea, #764ba2);
  color:white;
  border-color:transparent;
  box-shadow:0 8px 20px rgba(102, 126, 234, 0.5);
}

.switch-box{
  margin-left:auto;
  display:flex;
  align-items:center;
  gap:12px;
  font-weight:600;
  color:#fff;
}

.switch-box input[type="checkbox"]{
  width:50px;
  height:26px;
  appearance:none;
  background:rgba(255,255,255,0.2);
  border-radius:20px;
  position:relative;
  cursor:pointer;
  transition:all 0.3s ease;
  border:2px solid rgba(255,255,255,0.3);
}

.switch-box input[type="checkbox"]:checked{
  background:linear-gradient(135deg, #667eea, #764ba2);
  border-color:transparent;
}

.switch-box input[type="checkbox"]::before{
  content:'';
  position:absolute;
  width:18px;
  height:18px;
  border-radius:50%;
  background:#fff;
  top:2px;
  left:2px;
  transition:all 0.3s ease;
  box-shadow:0 2px 5px rgba(0,0,0,0.3);
}

.switch-box input[type="checkbox"]:checked::before{
  left:24px;
}

/* ===== COLOR PALETTE BOX ===== */
.palette-box{
  margin-top:30px;
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  padding:40px;
  border-radius:30px;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 8px 32px rgba(0,0,0,0.1);
}

.palette-title{
  font-size:1.6em;
  font-weight:700;
  margin-bottom:30px;
  color:#fff;
  display:flex;
  align-items:center;
  gap:10px;
  text-shadow:0 2px 10px rgba(0,0,0,0.2);
}

.palette-title::before{
  content:'📊';
  font-size:1.2em;
}

/* GRID FOR Y-AXIS + PALETTE */
.palette-wrapper{
  display:grid;
  grid-template-columns: 80px 1fr;
  gap:25px;
  align-items:center;
}

/* Y AXIS */
.y-axis{
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  height:350px;
  font-weight:600;
  color:#fff;
  text-align:right;
  font-size:1.05em;
}

.y-axis div{
  padding:5px 10px;
  background:rgba(255,255,255,0.3);
  border-radius:8px;
  backdrop-filter:blur(10px);
  border:1px solid rgba(255,255,255,0.4);
}

/* SQUARE PALETTE */
.palette-square{
  position:relative;
  width:350px;
  height:350px;
  border-radius:25px;
  background:linear-gradient(
    to top,
    #10b981 0%,
    #22c55e 20%,
    #84cc16 40%,
    #eab308 60%,
    #f97316 80%,
    #ef4444 100%
  );
  box-shadow:
    0 15px 40px rgba(0,0,0,0.4),
    inset 0 0 30px rgba(255,255,255,0.1);
  border:3px solid rgba(255,255,255,0.15);
}

/* INDICATOR */
.indicator{
  position:absolute;
  left:-15px;
  width:380px;
  height:6px;
  background:#fff;
  transition:bottom 0.6s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow:0 0 20px rgba(255,255,255,0.6);
  border-radius:3px;
}

.indicator::before{
  content:'';
  position:absolute;
  left:0;
  top:50%;
  transform:translateY(-50%);
  width:20px;
  height:20px;
  background:#fff;
  border-radius:50%;
  box-shadow:0 0 15px rgba(255,255,255,0.8);
  animation:pulse 2s ease infinite;
}

@keyframes pulse{
  0%, 100%{ transform:translateY(-50%) scale(1); }
  50%{ transform:translateY(-50%) scale(1.2); }
}

.ppm-label{
  margin-top:25px;
  font-size:1.5em;
  font-weight:700;
  color:#fff;
  text-align:center;
  padding:15px;
  background:rgba(255,255,255,0.3);
  border-radius:15px;
  backdrop-filter:blur(10px);
  border:2px solid rgba(255,255,255,0.4);
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

/* RESPONSIVE */
@media(max-width:768px){
  header h1{ font-size:1.5em; }
  .value-card{ width:180px; height:180px; }
  .value-card h2{ font-size:2.2em; }
  .palette-square{ width:280px; height:280px; }
  .y-axis{ height:280px; }
  .indicator{ width:310px; }
  .palette-wrapper{ grid-template-columns:60px 1fr; }
}

/* Loading animation */
@keyframes fadeIn{
  from{ opacity:0; transform:translateY(20px); }
  to{ opacity:1; transform:translateY(0); }
}

.container > *{
  animation:fadeIn 0.6s ease forwards;
}

header{ animation-delay:0.1s; }
.control-panel{ animation-delay:0.2s; }
.palette-box{ animation-delay:0.3s; }
</style>
</head>

<body>

<div class="container">

<a href="index.php" class="back-btn">
  ← Back to Dashboard
</a>

<header>
  <h1>🧪 Gas Level Monitoring</h1>
  <div class="value-card">
    <h2 id="gasValue">-- PPM</h2>
    <span id="gasStatus">--</span>
  </div>
</header>

<!-- CONTROL PANEL -->
<div class="control-panel">
  <button class="active" onclick="setMode('live',this)">Live</button>
  <button onclick="setMode('1h',this)">1 Hour</button>
  <button onclick="setMode('2h',this)">2 Hours</button>
  <button onclick="setMode('1d',this)">1 Day</button>

  <div class="switch-box">
    <label>Gas Monitor</label>
    <input type="checkbox" id="gasSwitch" onchange="toggleGas(this)">
  </div>
</div>

<!-- COLOR PALETTE -->
<div class="palette-box">
  <div class="palette-title">Gas Concentration Level</div>

  <div class="palette-wrapper">

    <!-- Y AXIS -->
    <div class="y-axis">
      <div>2000</div>
      <div>1500</div>
      <div>1000</div>
      <div>500</div>
      <div>0</div>
    </div>

    <!-- SQUARE PALETTE -->
    <div class="palette-square">
      <div class="indicator" id="indicator" style="bottom:0;"></div>
    </div>

  </div>

  <div class="ppm-label" id="ppmText">Current: -- PPM</div>
</div>

</div>

<script>
/* ===== BLYNK URLS ===== */
const GAS_LEVEL_URL =
"https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v2";

const GAS_SWITCH_URL =
"https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v5";

const GAS_SWITCH_UPDATE_URL =
"https://blynk.cloud/external/api/update?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v5=";

function setMode(m,btn){
  document.querySelectorAll(".control-panel button")
    .forEach(b=>b.classList.remove("active"));
  btn.classList.add("active");
}

/* ===== UPDATE GAS ===== */
function updateGas(){
  fetch(GAS_LEVEL_URL)
    .then(r=>r.text())
    .then(v=>{
      const gas = parseFloat(v);
      if(isNaN(gas)) return;

      gasValue.innerText = gas+" PPM";
      ppmText.innerText = "Current: "+gas+" PPM";

      if(gas > 1000){
        gasStatus.innerText = "DANGER";
        gasStatus.style.background = "rgba(239, 68, 68, 0.3)";
        gasStatus.style.color = "#ff4d4d";
      }else{
        gasStatus.innerText = "SAFE";
        gasStatus.style.background = "rgba(34, 197, 94, 0.3)";
        gasStatus.style.color = "#22c55e";
      }

      // Map gas (0–2000) to square height (0–350px)
      let height = Math.min((gas/2000)*350,350);
      indicator.style.bottom = height + "px";
    });

  fetch(GAS_SWITCH_URL)
    .then(r=>r.text())
    .then(v=>{
      gasSwitch.checked = Number(v) === 1;
    });
}

function toggleGas(el){
  const state = el.checked ? 1 : 0;
  fetch(GAS_SWITCH_UPDATE_URL + state);
}

updateGas();
setInterval(updateGas,5000);
</script>

</body>
</html>