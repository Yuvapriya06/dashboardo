let chart; // Global chart variable

async function showMetric(metric) {
  const res = await fetch("fetchData.php");
  const data = await res.json();

  // Get current value
  let currentValue, history;
  if (metric === "temperature") {
    currentValue = data.temperature;
    history = data.temperatureHistory;
  } else if (metric === "humidity") {
    currentValue = data.humidity;
    history = data.humidityHistory;
  } else if (metric === "storage") {
    currentValue = data.storage;
    history = data.storageHistory;
  }

  // Display current value
  document.getElementById("metricValue").innerText = metric.toUpperCase() + ": " + currentValue;

  // Display chart
  const ctx = document.getElementById("metricChart").getContext("2d");

  if (chart) chart.destroy(); // Destroy previous chart

  chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: history.map((_, i) => i + 1), // simple x-axis
      datasets: [{
        label: metric.toUpperCase(),
        data: history,
        borderColor: 'rgba(75, 192, 192, 1)',
        backgroundColor: 'rgba(75, 192, 192, 0.2)',
        fill: true
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
}
