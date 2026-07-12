document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('.theme-toggle');
    const savedTheme = localStorage.getItem('transitops-theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            document.body.classList.toggle('dark-theme');
            const isDark = document.body.classList.contains('dark-theme');
            localStorage.setItem('transitops-theme', isDark ? 'dark' : 'light');
        });
    }

    fetch('api/dashboard.php')
        .then(response => response.json())
        .then(data => {
            const cards = document.querySelectorAll('[data-dashboard-stat]');
            if (!cards.length) return;

            const mapping = {
                vehicles: cards[0],
                drivers: cards[1],
                activeTrips: cards[2],
                fuelCost: cards[3]
            };

            Object.entries(mapping).forEach(([key, el]) => {
                if (el) {
                    const value = key === 'fuelCost' ? '$' + data[key].toFixed(2) : data[key];
                    el.textContent = value;
                }
            });
        })
        .catch(() => { });
});
