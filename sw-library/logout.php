<?PHP session_start(); 
    require_once'../sw-library/sw-config.php';
    require_once'../sw-library/sw-function.php';
    $expired_cookie = time()+60*60*24*3;

    if(isset($_COOKIE['user'])){
        $user='';
        if(!empty($_COOKIE['user'])){ $user	=  convert("decrypt", $_COOKIE['user']);}
        $query_user = "SELECT * FROM user WHERE active='Y' AND user_id='$user'";
        $result_user = $connection->query($query_user);
        if($result_user->num_rows > 0){
            $data_user     = $result_user->fetch_assoc();
            /* ---------- Update Status Online --------- */
            $update_user = "UPDATE user SET  status='Offline' WHERE user_id='$data_user[user_id]'";
            $connection->query($update_user);
          /* ---------- Update Status Online --------- */
    
            header("location:./");
            setcookie('user', '', 0, '/');
            setcookie("user", "", time()-$expired_cookie);
            exit();
        }else{
            echo'Login Siswa tidak ditemukan';
        }


    }elseif(isset($_COOKIE['wali'])){
        $wali='';
        if(!empty($_COOKIE['wali'])){ $wali	=  convert("decrypt", $_COOKIE['wali']);}
        $query_user = "SELECT orangtua_id FROM orangtua WHERE orangtua_id='$wali'";
        $result_user = $connection->query($query_user);
        if($result_user->num_rows > 0){
            $data_user     = $result_user->fetch_assoc();
            /* ---------- Update Status Online --------- */
            $update_user = "UPDATE  orangtua SET status='Offline' WHERE  orangtua_id='$data_user[orangtua_id]'";
            $connection->query($update_user);
        /* ---------- Update Status Online --------- */

            header("location:./");
            setcookie('wali', '', 0, '/');
            setcookie("wali", "", time()-$expired_cookie);
            exit();
        }else{
            echo'Login wali murid tidak ditemukan';
        }
    }else{
        echo'404';
    }
?>

		
