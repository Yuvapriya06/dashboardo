<?php
session_start();
if(!isset($_SESSION['loggedin'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Onion Storage</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:Poppins;
  background:linear-gradient(135deg, #1f3c88 0%, #2b5876 50%, #4e4376 100%);
  min-height:100vh;
  padding:30px;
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
    radial-gradient(circle at 20% 30%, rgba(54, 209, 220, 0.12) 0%, transparent 50%),
    radial-gradient(circle at 80% 70%, rgba(91, 134, 229, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 50% 50%, rgba(54, 209, 220, 0.1) 0%, transparent 50%);
  animation: bgShift 15s ease infinite;
  z-index:0;
  pointer-events:none;
}

@keyframes bgShift{
  0%, 100%{ transform:scale(1) rotate(0deg); }
  50%{ transform:scale(1.1) rotate(5deg); }
}

.logout{
  position:fixed;
  top:20px;
  right:20px;
  z-index:10;
}

.logout button{
  padding:12px 22px;
  border:2px solid rgba(255,255,255,0.5);
  border-radius:12px;
  background:rgba(255, 107, 107, 0.9);
  backdrop-filter:blur(10px);
  color:white;
  font-weight:600;
  cursor:pointer;
  transition:all 0.3s ease;
  box-shadow:0 5px 15px rgba(255, 107, 107, 0.3);
}

.logout button:hover{
  background:rgba(255, 107, 107, 1);
  transform:translateY(-2px);
  box-shadow:0 8px 20px rgba(255, 107, 107, 0.4);
}

.container{
  max-width:1500px;
  margin:auto;
  position:relative;
  z-index:1;
}

header{
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  border-radius:30px;
  padding:35px;
  display:flex;
  align-items:center;
  gap:30px;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 20px 50px rgba(0,0,0,0.15);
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
  animation:shine 5s infinite;
}

@keyframes shine{
  0%{ transform:rotate(45deg) translateX(-100%); }
  100%{ transform:rotate(45deg) translateX(100%); }
}

.logo{
  width:110px;
  height:110px;
  border-radius:50%;
  background:linear-gradient(135deg,#36d1dc,#5b86e5);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:55px;
  color:white;
  box-shadow:0 10px 30px rgba(54, 209, 220, 0.4);
  position:relative;
  overflow:hidden;
  z-index:1;
}

.logo::before{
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

header div h1{
  color:#fff;
  text-shadow:0 2px 10px rgba(0,0,0,0.2);
  position:relative;
  z-index:1;
}

header div p{
  color:#fff;
  opacity:0.9;
  margin-top:5px;
  position:relative;
  z-index:1;
}

.cards{
  margin-top:50px;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:35px;
}

.card{
  padding:35px;
  border-radius:25px;
  color:white;
  text-decoration:none;
  box-shadow:0 15px 40px rgba(0,0,0,0.2);
  transition:all 0.3s ease;
  position:relative;
  overflow:hidden;
}

.card::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,255,255,0.15), transparent);
  transform:rotate(45deg);
  animation:cardShine 4s infinite;
  animation-delay:calc(var(--delay) * 1s);
}

.card:nth-child(1){ --delay:0; }
.card:nth-child(2){ --delay:1; }
.card:nth-child(3){ --delay:2; }
.card:nth-child(4){ --delay:3; }

@keyframes cardShine{
  0%{ transform:rotate(45deg) translateX(-100%); }
  100%{ transform:rotate(45deg) translateX(100%); }
}

.card:hover{
  transform:translateY(-10px);
  box-shadow:0 20px 50px rgba(0,0,0,0.3);
}

.card.store:hover{
  transform:none;
  box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

.card h3,
.card p,
.card .value,
.card small{
  position:relative;
  z-index:1;
}

.temp{background:linear-gradient(135deg,#ff512f,#dd2476);}
.hum{background:linear-gradient(135deg,#2193b0,#6dd5ed);}
.store{background:linear-gradient(135deg,#11998e,#38ef7d);}
.gas{background:linear-gradient(135deg,#8360c3,#2ebf91);}

.value{
  margin-top:10px;
  font-size:2.5em;
  font-weight:700;
  text-shadow:0 3px 10px rgba(0,0,0,0.3);
}

small{
  display:block;
  margin-top:8px;
  font-weight:600;
  opacity:.9;
}

.chart-box{
  margin-top:50px;
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  padding:35px;
  border-radius:30px;
  height:450px;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 20px 50px rgba(0,0,0,0.15);
}

.vendor-row{
  display:flex;
  gap:25px;
  flex-wrap:wrap;
  margin-top:40px;
}

.vendor-card{
  flex:1;
  min-width:280px;
  background:rgba(255,255,255,0.25);
  backdrop-filter:blur(20px);
  padding:25px;
  border-radius:20px;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 10px 30px rgba(0,0,0,0.15);
  transition:all 0.3s ease;
  position:relative;
  overflow:hidden;
}

.vendor-card::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
  transform:rotate(45deg);
  animation:shine 6s infinite;
  animation-delay:calc(var(--vendor-delay) * 2s);
}

.vendor-card:nth-child(1){ --vendor-delay:0; }
.vendor-card:nth-child(2){ --vendor-delay:1; }
.vendor-card:nth-child(3){ --vendor-delay:2; }

.vendor-card:hover{
  transform:translateY(-5px);
  box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

.vendor-card h3,
.vendor-card p{
  position:relative;
  z-index:1;
  color:#fff;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.vendor-card h3{
  margin-bottom:10px;
  font-size:1.2em;
}

.vendor-card p{
  margin:5px 0;
  opacity:0.95;
}
.camera-btn{
  margin-top:15px;
  padding:10px 18px;
  border:none;
  border-radius:18px;
  background:rgba(255,255,255,0.9);
  color:#333;
  font-weight:600;
  cursor:pointer;
  transition:all 0.3s ease;
  position: relative;
  z-index: 2;
}

.camera-btn:hover{
  background:#fff;
  transform:translateY(-2px);
}


/* Fade in animation */
@keyframes fadeIn{
  from{ opacity:0; transform:translateY(20px); }
  to{ opacity:1; transform:translateY(0); }
}

header{ animation:fadeIn 0.6s ease forwards; }
.cards{ animation:fadeIn 0.6s ease 0.2s forwards; opacity:0; }
.chart-box{ animation:fadeIn 0.6s ease 0.4s forwards; opacity:0; }
.vendor-row{ animation:fadeIn 0.6s ease 0.6s forwards; opacity:0; }
</style>
</head>

<body>

<div class="logout">
  <a href="logout.php"><button>Logout</button></a>
</div>

<div class="container">

<header>
  <div class="logo">🧅</div>
  <div>
    <h1>Onion Storage Dashboard</h1>
    <p>Smart real-time monitoring & control system</p>
  </div>
</header>

<div class="cards">

  <a href="temperature.php" class="card temp">
    <h3>🌡 Temperature</h3>
    <p>Storage temperature</p>
    <div class="value" id="tempCard">--°C</div>
    <small id="fanStatus">Cooling Fan: --</small>
  </a>

  <a href="humidity.php" class="card hum">
    <h3>💧 Humidity</h3>
    <p>Moisture level</p>
    <div class="value" id="humCard">--%</div>
    <small id="humidifierStatus">Humidifier: --</small>
  </a>

  <a href="gas.php" class="card gas">
    <h3>🧪 Gas Level</h3>
    <p>Air quality status</p>
    <div class="value" id="gasCard">--</div>
    <small id="gasStatus">Sensor: --</small>
  </a>

  <div class="card store" style="cursor: default;">
    <h3>📦 Storage</h3>
    <p>Capacity usage</p>
    <div class="value">150 kg</div>
    <button class="camera-btn" onclick="openCamera(); event.stopPropagation();">
      📷 View Onion Damage
    </button>
  </div>

</div>

<div class="vendor-row">
  <div class="vendor-card">
    <h3>Southern Agro Suppliers</h3>
    <p>📍 Madurai</p>
    <p>📞 90123 45678</p>
    <p>🚚 1000 kg/day</p>
  </div>

  <div class="vendor-card">
    <h3>Green Farm Traders</h3>
    <p>📍 Salem</p>
    <p>📞 98765 43210</p>
    <p>🚚 850 kg/day</p>
  </div>

  <div class="vendor-card">
    <h3>Fresh Onion Co.</h3>
    <p>📍 Coimbatore</p>
    <p>📞 93456 78901</p>
    <p>🚚 650 kg/day</p>
  </div>
</div>

</div>

<script>
/* ===== BLYNK URLS ===== */
const TEMP_URL = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v0";
const HUM_URL  = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v1";
const GAS_URL  = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v2";

const FAN_URL  = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v3";
const GAS_CTRL_URL = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v4";
const HUMI_CTRL_URL = "https://blynk.cloud/external/api/get?token=TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh&v5";

/* ===== UPDATE ===== */
function updateAll(){

  fetch(TEMP_URL).then(r=>r.text()).then(v=>{
    const t=Number(v); 
    if(!isNaN(t)) tempCard.innerText=t+"°C";
  }).catch(err => console.error('Temperature fetch error:', err));

  fetch(HUM_URL).then(r=>r.text()).then(v=>{
    const h=Number(v); 
    if(!isNaN(h)) humCard.innerText=h+"%";
  }).catch(err => console.error('Humidity fetch error:', err));

  fetch(GAS_URL).then(r=>r.text()).then(v=>{
    const g = Number(v);
    if(!isNaN(g)) {
      gasCard.innerText = g + " ppm";
      // Update status based on gas level threshold
      if(g > 1500){
        gasStatus.innerText = "Sensor: DANGER";
      } else {
        gasStatus.innerText = "Sensor: SAFE";
      }
    }
  }).catch(err => console.error('Gas fetch error:', err));

  fetch(FAN_URL).then(r=>r.text()).then(v=>{
    fanStatus.innerText=Number(v)?"Cooling Fan: ON":"Cooling Fan: OFF";
  }).catch(err => console.error('Fan status fetch error:', err));

  fetch(HUMI_CTRL_URL).then(r=>r.text()).then(v=>{
    humidifierStatus.innerText=Number(v)?"Humidifier: ON":"Humidifier: OFF";
  }).catch(err => console.error('Humidifier status fetch error:', err));

  // Removed duplicate gas status update that was overwriting the threshold-based status
}

function openCamera(){
  window.location.href = "camera.php";
}

updateAll();
setInterval(updateAll,5000);
</script>

</body>
</html>