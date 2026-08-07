console.log("Filter JS Loaded");
document.addEventListener('DOMContentLoaded', function () {
    const roleFilter = document.getElementById('roleFilter');
    const dateFilter = document.getElementById('dateFilter');

    const params = new URLSearchParams(window.location.search);

    // Set value jika elemen ada
    if (roleFilter) {
        roleFilter.value = params.get('role') || '';
        roleFilter.addEventListener('change', filterData);
    }

    if (dateFilter) {
        dateFilter.value = params.get('period') || '';
        dateFilter.addEventListener('change', filterData);
    }

    function filterData() {
        const url = new URL(window.location.href);

        if (roleFilter) {
            url.searchParams.set('role', roleFilter.value);
        }

        if (dateFilter) {
            url.searchParams.set('period', dateFilter.value);
        }

        window.location.href = url.toString();
    }
    const dashboardType = document.getElementById("dashboardType");

    const pendapatan = document.getElementById("pendapatanDashboard");
    const pengguna = document.getElementById("penggunaDashboard");
    // Simpan pilihan dashboard
    if (dashboardType) {
        const savedDashboard = localStorage.getItem("dashboardType");

        if (savedDashboard) {
            dashboardType.value = savedDashboard;
        }
    }

    function switchDashboard() {

        if (dashboardType.value === "pendapatan") {

            pendapatan.style.display = "block";
            pengguna.style.display = "none";

        } else {

            pendapatan.style.display = "none";
            pengguna.style.display = "block";

        }

    }

    if (dashboardType) {

        dashboardType.addEventListener("change", function () {
            localStorage.setItem("dashboardType", dashboardType.value);
            switchDashboard();
        });
    
        // Jalankan saat halaman pertama kali dibuka
        switchDashboard();
    }
});