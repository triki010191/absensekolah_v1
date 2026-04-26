'use strict';

$(".datepicker").datepicker({
    format: "dd-mm-yyyy",
    "autoclose": true
});


/* ------------------ LOAD DATA ------------------*/
loadData();
function loadData() {
    var from    = $('.from').val();
    var to      = $('.to').val();
    $.ajax({
        url: './module/history/sw-proses.php?action=load-data',
        type: 'POST',
        data:{from:from,to:to},
        dataType:"text",
        cache: false,
        async: false,
        success: function(data) {
          $('.load-data').html(data);
        }
    });
}


$(".from").change(function(){
    loadData();
});
  
  
$(".to").change(function(){
    loadData();
});

/** Loadmore Data Absensi */
$(document).on('click','.load-more',function(){
    var id = $(this).attr("data-id");
    var from    = $('.from').val();
    var to      = $('.to').val();
    $('.show_more').hide();
    $.ajax({
        type:'POST',
        url:'./module/history/sw-proses.php?action=readmore',
        data:{id:id,from:from,to:to},
        beforeSend:function(){
            $(".load-more").text("Loading...");
        },
        success:function(data){
            $('.show_more_main'+id).remove();
            $('.postList').append(data);
            $(".load-more").text("Show more");
        }
    });
});

$('.btn-print').click(function (e) {
        var from        = $('.from').val();
        var to          = $('.to').val();
        if(from==''){    
            var url = "../print-absensi-2";
        }else{
            var url = "../print-absensi-2?from="+from+"&to="+to+"";
        }
        window.open(url, '_blank');
});