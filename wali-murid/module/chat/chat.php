<?php if(empty($connection)){
  header('location:./404');
} else {
echo'
<div class="chatbox">
    <!-- frend list-->
   <div class="friendslist">
        <div class="topmenu">
            <ul>
                <li class="active"><i class="fa-solid fa-user"></i></li>
            </ul>
            <i class="fa-solid fa-xmark close btn-close-chat"></i>
        </div>

        <div class="friend">
            <ul class="load-data-frendlist">
                
            </ul>
        </div>
        <div class="search">
	         <input type="text" class="searchfield search-frendlist" placeholder="Cari pengajar/guru.." value="">
         </div>
   </div>
   <!-- End Frend List -->

   <!-- Mesage -->
   <div class="chatview" style="display:none">
        <div class="top-meu-profile">
            <div class="avatar">
                <img class="avatar-chat" src="" height="40">
            </div>
            <p><strong class="nama-lengkap"></strong>
            <span class="status-time"></span></p>
            <i class="fa-solid fa-xmark close close-live-chat"></i>
        </div>
            

        <div class="chat-messages">
            <div class="load-data-message"></div>
            <div class="loading-pesan text-center"></div>
        </div>

        <div class="sendmessage">
            <form class="form-add-chat" role="form" action="javascript:void(0);" autocomplete="off">
                <input type="hidden" class="parent-user" name="parent_id" readonly required>
                <input type="text" class="emojioneArea send pesan" name="pesan" placeholder="Kirim pesan...">
                <button type="submit" class="button btn-send"><ion-icon name="send-outline"></ion-icon></button>
            </form>
        </div>
    </div>

</div>';
}?>