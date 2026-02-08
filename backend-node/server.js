const express = require("express");
const fs = require("fs");

const app = express();
app.use(express.json());

// Simulate sensor changes
function simulateData() {
  let data = JSON.parse(fs.readFileSync("data.json"));

  data.temperature = (Math.random() * 2 + 2).toFixed(1);
  data.humidity = (Math.random() * 10 + 65).toFixed(1);

  fs.writeFileSync("data.json", JSON.stringify(data, null, 2));
}

setInterval(simulateData, 5000);

// API to send data
app.get("/api/data", (req, res) => {
  const data = JSON.parse(fs.readFileSync("data.json"));

  let alert = "NORMAL";
  if (data.temperature > 4) alert = "HIGH TEMPERATURE";
  if (data.humidity > 75) alert = "HIGH HUMIDITY";

  res.json({ ...data, alert });
});

app.listen(3000, () => {
  console.log("Backend running on http://localhost:3000");
});
