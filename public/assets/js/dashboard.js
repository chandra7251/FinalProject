// Sidebar Toggle (Mobile)
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("-translate-x-full");
}

// Chart Loader
function loadChart(elementId, label, rawData) {
    if (!rawData || rawData.length === 0) return;

    const ctx = document.getElementById(elementId);
    if (!ctx) return;

    const labels = rawData.map(row => row.tgl);
    const values = rawData.map(row => row.total);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label,
                data: values,
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
        }
    });
}
