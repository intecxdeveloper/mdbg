@push('scripts')
<script>
const chartColors = ['#0F4C81', '#1D70B8', '#4F9CF9', '#8EC5FF', '#D6E9FF', '#F59E0B', '#10B981', '#EF4444', '#8B5CF6', '#64748B'];

function createBarChart(id, labels, values, label = 'Jumlah') {
    const canvas = document.getElementById(id);
    if (!canvas || !labels || !labels.length) return;
    new Chart(canvas, {
        type: 'bar',
        data: { labels, datasets: [{ label, data: values, backgroundColor: '#0F4C81' }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
    });
}

function createPieChart(id, labels, values, legendPosition = 'bottom') {
    const canvas = document.getElementById(id);
    if (!canvas || !labels || !labels.length) return;
    new Chart(canvas, {
        type: 'pie',
        data: { labels, datasets: [{ data: values, backgroundColor: chartColors }] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: legendPosition,
                    align: legendPosition === 'right' ? 'start' : 'center',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: { size: 11 },
                    },
                },
            },
        },
    });
}

function createDoughnutChart(id, labels, values) {
    const canvas = document.getElementById(id);
    if (!canvas || !labels || !labels.length) return;
    new Chart(canvas, {
        type: 'doughnut',
        data: { labels, datasets: [{ data: values, backgroundColor: chartColors }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } },
    });
}
</script>
@endpush
