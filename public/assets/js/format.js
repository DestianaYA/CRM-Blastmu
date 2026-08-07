function updateFileUploadAccept() {
    var format = document.getElementById("format").value;
    var fileUpload = document.getElementById("fileUpload");
    var otherFormatInput = document.getElementById("otherFormatInput");
    var otherFormat = document.getElementById("otherFormat");

    switch (format) {
        case 'csv':
            fileUpload.style.display = "block";
            fileUpload.accept = ".csv";
            fileUpload.required = true;

            otherFormatInput.style.display = "none";
            otherFormat.required = false;
            break;

        case 'xls':
            fileUpload.style.display = "block";
            fileUpload.accept = ".xls";
            fileUpload.required = true;

            otherFormatInput.style.display = "none";
            otherFormat.required = false;
            break;

        case 'xlsx':
            fileUpload.style.display = "block";
            fileUpload.accept = ".xlsx";
            fileUpload.required = true;

            otherFormatInput.style.display = "none";
            otherFormat.required = false;
            break;

        case 'txt':
            fileUpload.style.display = "block";
            fileUpload.accept = ".txt";
            fileUpload.required = true;

            otherFormatInput.style.display = "none";
            otherFormat.required = false;
            break;

        case 'other':
            // tidak perlu upload file
            fileUpload.value = "";
            fileUpload.style.display = "none";
            fileUpload.required = false;

            // tetap tampilkan input keterangan
            otherFormatInput.style.display = "block";
            otherFormat.required = true;
            break;

        default:
            fileUpload.style.display = "block";
            fileUpload.accept = "";
            fileUpload.required = false;

            otherFormatInput.style.display = "none";
            otherFormat.required = false;
    }
}

window.onload = function() {
    updateFileUploadAccept();
};