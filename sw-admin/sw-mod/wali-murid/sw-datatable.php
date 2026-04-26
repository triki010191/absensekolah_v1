<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
    require_once'../../../sw-library/sw-config.php';
    include('../../../sw-library/sw-function.php');

    $aColumns = ['orangtua_id', 'user_id', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'avatar','tanggal_registrasi','status'];
    $sIndexColumn = "orangtua_id";
    $sTable = "orangtua";
    $gaSql['user'] = DB_USER;
    $gaSql['password'] = DB_PASSWD;
    $gaSql['db'] = DB_NAME;
    $gaSql['server'] = DB_HOST;

    $gaSql['link'] =  new mysqli($gaSql['server'], $gaSql['user'], $gaSql['password'], $gaSql['db']);

    $sLimit = "";
    if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1')
    {
        $sLimit = "LIMIT ".mysqli_real_escape_string($gaSql['link'], $_GET['iDisplayStart']).", ".
            mysqli_real_escape_string($gaSql['link'], $_GET['iDisplayLength']);
    }

    $sOrder = "ORDER BY orangtua_id DESC";
    if (isset($_GET['iSortCol_0']))
    {
        $sOrder = "ORDER BY orangtua_id DESC";
        for ($i=0; $i<intval($_GET['iSortingCols']) ; $i++)
        {
            if ($_GET['bSortable_'.intval($_GET['iSortCol_'.$i])] == "true")
            {
                $sOrder .= $aColumns[ intval($_GET['iSortCol_'.$i])]."
                    ".mysqli_real_escape_string($gaSql['link'], $_GET['sSortDir_'.$i]) .", ";
            }
        }

        $sOrder = substr_replace($sOrder, "", -2);
        if ($sOrder == "ORDER BY orangtua_id DESC")
        {
            $sOrder = "ORDER BY orangtua_id DESC";
        }
    }

    $sWhere = "";
    if (isset($_GET['sSearch']) && $_GET['sSearch'] != "")
    {
        $sWhere = "WHERE (";
        for ($i=0; $i<count($aColumns); $i++)
        {
            $sWhere .= $aColumns[$i]." LIKE '%".mysqli_real_escape_string($gaSql['link'], $_GET['sSearch'])."%' OR ";
        }
        $sWhere = substr_replace($sWhere, "", -3);
        $sWhere .= ')';
    }

    for ($i=0 ; $i<count($aColumns); $i++)
    {
        if (isset($_GET['bSearchable_'.$i]) && $_GET['bSearchable_'.$i] == "true" && $_GET['sSearch_'.$i] != '')
        {
            if ($sWhere == "")
            {
                $sWhere = "WHERE ";
            }
            else
            {
                $sWhere .= " AND ";
            }
            $sWhere .= $aColumns[$i]." LIKE '%".mysqli_real_escape_string($gaSql['link'], $_GET['sSearch_'.$i])."%' ";
        }
    }

    $sQuery = " SELECT SQL_CALC_FOUND_ROWS ".str_replace(" , ", " ", implode(", ", $aColumns))."
        FROM $sTable
        $sWhere
        $sOrder
        $sLimit ";
    $rResult = mysqli_query($gaSql['link'], $sQuery);

    $sQuery = "SELECT FOUND_ROWS()";
    $rResultFilterTotal = mysqli_query($gaSql['link'], $sQuery);
    $aResultFilterTotal = mysqli_fetch_array($rResultFilterTotal);
    $iFilteredTotal = $aResultFilterTotal[0];

    $sQuery = "SELECT COUNT(".$sIndexColumn.") FROM   $sTable";
    $rResultTotal = mysqli_query($gaSql['link'], $sQuery);
    $aResultTotal = mysqli_fetch_array($rResultTotal);
    $iTotal = $aResultTotal[0];

    $output = array( 
       // "sEcho" => intval($_GET['sEcho']),
        "iTotalRecords" => $iTotal,
        "iTotalDisplayRecords" => $iFilteredTotal,
        "aaData" => array()
    );

    $no = 0;
    while ($aRow = mysqli_fetch_array($rResult)){$no++;
      extract($aRow);
        $row = array();
        $onlick = "','";
        $onlick = explode(",",$onlick);

        if($aRow['avatar'] == NULL OR $aRow['avatar']=='avatar.jpg'){
            $avatar ='<img src="../sw-content/avatar/avatar.jpg" class="imaged w100 rounded" height="50">';
            }else{
            $avatar ='
            <a class="open-popup-link" href="../sw-content/avatar/'.strip_tags($aRow['avatar']).'">
                <img src="../sw-content/avatar/'.strip_tags($aRow['avatar']).'" class="imaged w100 rounded" height="50">
            </a>';
        }


        if($aRow['status'] =='Online'){
            $status ='<small class="badge badge-dot" style="font-size:13px;"><i class="bg-success"></i>Online</small>';
        }else{
            $status ='<small class="badge badge-dot" style="font-size:13px;"><i class="bg-danger"></i>Offline</small>';
        }

        $query_siswa ="SELECT user_id,nama_lengkap FROM user WHERE user_id='$aRow[user_id]'";
        $result_siswa = $connection->query($query_siswa);
        if($result_siswa->num_rows > 0){
            $data_siswa = $result_siswa->fetch_assoc();
            $nama_siswa = strip_tags($aRow['nama_lengkap']);
        }else{
            $nama_siswa ='-';
        }
        


        for ($i=1 ; $i<count($aColumns) ; $i++){
            

            $row[] = '<div class="text-center">'.$no.'</div>';
            $row[] = '<div class="text-center">'.$avatar.'</div>';
            $row[] = '<b>'.strip_tags($nama_siswa).'</b>';
            $row[] = '<b>'.strip_tags($data_siswa['nama_lengkap']??'-').'</b>';
            $row[] = strip_tags($aRow['jenis_kelamin']);
            $row[] = tanggal_ind($aRow['tanggal_lahir']);
            $row[] = tanggal_ind($aRow['tanggal_registrasi']);
            $row[] = '<div class="text-center">'.$status.'</div>';
            $row[] = '<div class="text-center">

                        <a href="javascript:void(0)" onClick="location.href='.$onlick[0].'wali-murid&op=profile&id='.epm_encode($aRow['orangtua_id']).''.$onlick[1].';" class="table-action table-action-warning btn-tooltip" data-toggle="tooltip" title="Profil Lengkap">
                            <i class="fas fa-user-check"></i>
                        </a>
                
                        <a href="javascript:void(0)" class="table-action table-action-info btn-tooltip btn-forgot" data-name="'.strip_tags($aRow['nama_lengkap']).'" data-id="'.strip_tags(epm_encode($aRow['orangtua_id'])).'" data-toggle="tooltip" title="Resset Password">
                            <i class="fas fa-key"></i>
                        </a>
                        
                        <a href="javascript:void(0)" onClick="location.href='.$onlick[0].'wali-murid&op=update&id='.epm_encode($aRow['orangtua_id']).''.$onlick[1].';" class="table-action table-action-primary btn-tooltip" data-toggle="tooltip" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="javascript:void(0)" class="table-action table-action-delete btn-tooltip btn-delete" data-toggle="tooltip" data-name="'.strip_tags($aRow['nama_lengkap']).'" data-id="'.strip_tags(epm_encode($aRow['orangtua_id'])).'" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                  </div>';
        }
        $output['aaData'][] = $row;
   
    }
    echo json_encode($output);
  
}