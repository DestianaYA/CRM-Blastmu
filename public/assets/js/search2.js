document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchInput");
    const searchButton = document.getElementById("searchButton");

    if (!searchInput || !searchButton) {
        console.log("Element tidak ditemukan");
        return;
    }

    function searchTable() {
        let value = searchInput.value.toLowerCase();
        let rows = document.querySelectorAll("#userTable tbody tr");

        rows.forEach(function (row) {
            let nama = row.cells[0].textContent.toLowerCase();
            let role = row.cells[1].textContent.toLowerCase();

            row.style.display =
                nama.includes(value) || role.includes(value)
                    ? ""
                    : "none";
        });
    }

    searchInput.addEventListener("keyup", searchTable);
    searchButton.addEventListener("click", searchTable);

});