<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Humidity Dashboard</title>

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

body::before{
  content:'';
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:
    radial-gradient(circle at 20% 30%, rgba(54, 209, 220, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 70%, rgba(91, 134, 229, 0.2) 0%, transparent 50%),
    radial-gradient(circle at 50% 50%, rgba(54, 209, 220, 0.1) 0%, transparent 50%);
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

.back-button{
  display:inline-block;
  margin-bottom:20px;
  background:rgba(255,255,255,0.3);
  backdrop-filter:blur(10px);
  color:#fff;
  padding:12px 24px;
  border-radius:12px;
  text-decoration:none;
  border:2px solid rgba(255,255,255,0.5);
  font-weight:600;
  transition:all 0.3s ease;
  text-shadow:0 1px 3px rgba(0,0,0,0.2);
}

.back-button:hover{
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
}

header h1{
  color:#fff;
  text-shadow:0 2px 10px rgba(0,0,0,0.2);
}

.humidity-mini{
  background:linear-gradient(135deg, #36d1dc, #5b86e5);
  color:white;
  width:130px;
  height:130px;
  border-radius:50%;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  box-shadow:0 10px 30px rgba(54, 209, 220, 0.4);
  position:relative;
  overflow:hidden;
}

.humidity-mini::before{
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

@keyframes shine{
  0%{ transform:rotate(45deg) translateX(-100%); }
  100%{ transform:rotate(45deg) translateX(100%); }
}

.humidity-mini span{
  font-size:2.2em;
  font-weight:700;
  position:relative;
  z-index:1;
}

.humidity-mini small{
  position:relative;
  z-index:1;
  margin-top:5px;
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
  background:linear-gradient(135deg, #36d1dc, #5b86e5);
  color:white;
  border-color:transparent;
  box-shadow:0 5px 15px rgba(54, 209, 220, 0.4);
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

.switch input{opacity:0;width:0;height:0;}

.slider{
  position:absolute;
  inset:0;
  background:rgba(255,255,255,0.3);
  border-radius:30px;
  transition:.4s;
  border:2px solid rgba(255,255,255,0.5);
}

.slider:before{
  content:"";
  position:absolute;
  width:20px;
  height:20px;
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
  overflow-x:auto;
  border:2px solid rgba(255,255,255,0.4);
  box-shadow:0 8px 32px rgba(0,0,0,0.1);
}

.chart-container{
  min-width:1400px;
  height:500px;
}

@keyframes fadeIn{
  from{ opacity:0; transform:translateY(20px); }
  to{ opacity:1; transform:translateY(0); }
}

.container > *{
  animation:fadeIn 0.6s ease forwards;
}

header{ animation-delay:0.1s; }
.control-panel{ animation-delay:0.2s; }
.chart-wrapper{ animation-delay:0.3s; }
</style>
</head>

<body>

<div class="container">

<a href="index.php" class="back-button">← Back</a>

<header>
  <h1>💧 Humidity Monitoring</h1>
  <div class="humidity-mini">
    <span id="humidityValue">--%</span>
    <small>Current</small>
  </div>
</header>

<div class="control-panel">

  <div class="range-buttons">
    <button class="control-btn active" onclick="changeRange('live',this)">Live</button>
    <button class="control-btn" onclick="changeRange('1h',this)">1 Hour</button>
    <button class="control-btn" onclick="changeRange('2h',this)">2 Hours</button>
    <button class="control-btn" onclick="changeRange('1d',this)">1 Day</button>
  </div>

  <div class="switch-box">
    <span>Humidifier</span>
    <label class="switch">
      <input type="checkbox" id="humidifierSwitch" onchange="toggleHumidifier(this)">
      <span class="slider"></span>
    </label>
  </div>

</div>

<div class="chart-wrapper">
  <div class="chart-container">
    <canvas id="humidityChart"></canvas>
  </div>
</div>

</div>

<script>
const ctx = document.getElementById("humidityChart").getContext("2d");

const humidityChart = new Chart(ctx,{
  type:"line",
  data:{
    labels:[],
    datasets:[{
      label:"Humidity %",
      data:[],
      borderColor:"#363bdc",
      backgroundColor:"rgba(54,209,220,0.25)",
      fill:true,
      tension:0.4,
      borderWidth:3,
      pointRadius:3
    }]
  },
  options:{
    responsive:true,
    maintainAspectRatio:false,
    scales:{
      x:{ ticks:{ maxTicksLimit:12 }},
      y:{ min:30, max:100 }
    }
  }
});

let liveInterval;

const TOKEN = "TQF27_qCd5VlBh_ksp1UOqVwscy5e7Xh";

// ✅ Humidity v1
const HUM_URL =
`https://blynk.cloud/external/api/get?token=${TOKEN}&v1`;

// ✅ Humidifier status v4
const HUMIDIFIER_STATUS_URL =
`https://blynk.cloud/external/api/get?token=${TOKEN}&v4`;

// ✅ Humidifier control v4
const HUMIDIFIER_SET_URL =
`https://blynk.cloud/external/api/update?token=${TOKEN}&v4=`;

function updateHumidity(){
  console.log("Fetching humidity from:", HUM_URL);
  fetch(HUM_URL)
    .then(res=>res.text())
    .then(val=>{
      console.log("Received humidity value:", val);
      const hum = Number(val);
      if(isNaN(hum)) {
        console.error("Invalid humidity value:", val);
        return;
      }

      console.log("Parsed humidity:", hum);
      document.getElementById("humidityValue").innerText = hum+"%";

      const time = new Date().toLocaleTimeString();
      humidityChart.data.labels.push(time);
      humidityChart.data.datasets[0].data.push(hum);

      if(humidityChart.data.labels.length>30){
        humidityChart.data.labels.shift();
        humidityChart.data.datasets[0].data.shift();
      }
      humidityChart.update();
      console.log("Chart updated successfully");
    })
    .catch(err=>{
      console.error("Error fetching humidity:", err);
    });
}

function loadHumidifierStatus(){
  fetch(HUMIDIFIER_STATUS_URL)
    .then(res=>res.text())
    .then(val=>{
      document.getElementById("humidifierSwitch").checked = (val == "1");
    });
}

function toggleHumidifier(el){
  const value = el.checked ? 1 : 0;
  fetch(HUMIDIFIER_SET_URL + value);
}

function changeRange(range,btn){
  document.querySelectorAll(".control-btn")
    .forEach(b=>b.classList.remove("active"));
  btn.classList.add("active");

  clearInterval(liveInterval);
  humidityChart.data.labels=[];
  humidityChart.data.datasets[0].data=[];

  if(range==="live"){
    updateHumidity();
    liveInterval=setInterval(updateHumidity,5000);
    return;
  }

  let points = range==="1h"?12 : range==="2h"?24 : 72;
  for(let i=points;i>0;i--){
    humidityChart.data.labels.push(i+"m ago");
    humidityChart.data.datasets[0].data.push(
      Math.floor(50+Math.random()*30)
    );
  }
  humidityChart.update();
}

updateHumidity();
loadHumidifierStatus();
liveInterval=setInterval(updateHumidity,5000);
</script>

</body>
</html>