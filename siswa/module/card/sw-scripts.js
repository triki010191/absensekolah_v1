'use strict';
$(".datepicker").datepicker({
    format: "dd-mm-yyyy",
    "autoclose": true
});

var element = $("#divToPrint"); // global variable
var getCanvas; // global variable
html2canvas(element, {
onrendered: function (canvas) {
    $("#previewImage").append(canvas);
    getCanvas = canvas;
    }
});

$(".btn-Convert-Html2Image").on('click', function () {
    var imgageData = getCanvas.toDataURL("image/png");
    // Now browser starts downloading it instead of just showing it
    var newData = imgageData.replace(/^data:image\/png/, "data:application/octet-stream");
    $(".btn-Convert-Html2Image").attr("download", "ID-CARD.jpg").attr("href", newData);
});