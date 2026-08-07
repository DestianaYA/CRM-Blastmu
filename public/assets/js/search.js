document.getElementById('searchInput').addEventListener('keyup', function () {

    const searchValue = this.value.toLowerCase();

    const tableRows = document.querySelectorAll('#userTable tbody tr');

    tableRows.forEach(function (row) {

        const nameCell = row.querySelector('td:first-child');

        if (nameCell) {

            const text = nameCell.textContent.toLowerCase();

            if (text.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }

        }

    });

});