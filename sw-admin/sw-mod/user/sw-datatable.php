<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
    require_once'../../../sw-library/sw-config.php';
    include('../../../sw-library/sw-function.php');
    require_once'../../../sw-library/phpqrcode/qrlib.php'; 

    $aColumns = ['user_id', 'nisn', 'nama_lengkap', 'tanggal_lahir', 'jenis_kelamin', 'kelas', 'avatar','status','active'];
    $sIndexColumn = "user_id";
    $sTable = "user";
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

    $sOrder = "ORDER BY user_id DESC";
    if (isset($_GET['iSortCol_0']))
    {
        $sOrder = "ORDER BY user_id DESC";
        for ($i=0; $i<intval($_GET['iSortingCols']) ; $i++)
        {
            if ($_GET['bSortable_'.intval($_GET['iSortCol_'.$i])] == "true")
            {
                $sOrder .= $aColumns[ intval($_GET['iSortCol_'.$i])]."
                    ".mysqli_real_escape_string($gaSql['link'], $_GET['sSortDir_'.$i]) .", ";
            }
        }

        $sOrder = substr_replace($sOrder, "", -2);
        if ($sOrder == "ORDER BY user_id DESC")
        {
            $sOrder = "ORDER BY user_id DESC";
        }
    }

    $sWhere = "WHERE active='Y'";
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

        $query_kelas ="SELECT nama_kelas FROM kelas WHERE kelas_id='$aRow[kelas]'";
        $result_kelas = $connection->query($query_kelas);
        if($result_kelas->num_rows > 0){
            $data_kelas = $result_kelas->fetch_assoc();
            $kelas = strip_tags($data_kelas['nama_kelas']);
        }else{
            $kelas = '-';
        }

        if($aRow['avatar'] == NULL OR $aRow['avatar']=='avatar.jpg'){
            $avatar ='<img src="../sw-content/avatar/avatar.jpg" class="imaged w100 rounded" height="50">';
            }else{
            $avatar ='
            <a class="open-popup-link" href="../sw-content/avatar/'.strip_tags($aRow['avatar']).'">
                <img src="../sw-content/avatar/'.strip_tags($aRow['avatar']).'" class="imaged w100 rounded" height="50">
            </a>';
        }


        if($aRow['active'] =='Y'){
            $active = '<label class="custom-toggle" style="display:inline-block">
            <input type="checkbox" class="btn-active active'.$aRow['user_id'].'" data-id="'.$aRow['user_id'].'" data-active="Y" checked>
                <span class="custom-toggle-slider rounded-circle" data-label-off="No" data-label-on="Yes"></span>
          </label>';
        }else{
             $active = '<label class="custom-toggle" style="display:inline-block">
            <input type="checkbox" class="btn-active active'.$aRow['user_id'].'"  data-id="'.$aRow['user_id'].'"  data-active="N">
            <span class="custom-toggle-slider rounded-circle" data-label-off="No" data-label-on="Yes"></span>
          </label>';
        }

        if($aRow['status'] =='Online'){
            $status ='<small class="badge badge-dot" style="font-size:13px;"><i class="bg-success"></i>Online</small>';
        }else{
            $status ='<small class="badge badge-dot" style="font-size:13px;"><i class="bg-danger"></i>Offline</small>';
        }

        if($aRow['active'] =='Y'){
            $active ='<span class="badge badge-info">Aktif</span>';
        }else{
            $active ='<span class="badge badge-info">Tidak Aktif</span>';
        }

        /** Buat Qrcode Otomatis */
        if(file_exists('../../../sw-content/qrcode/'.strip_tags($aRow['nisn']).'.jpg')){
            //echo 'QR code ada';
        }else{
            /* --  End Random Karakter ---- */
            $codeContents = ''.strip_tags($aRow['nisn']).'';
            $tempdir    = '../../../sw-content/qrcode/';
            $namafile   = ''.strip_tags($aRow['nisn']).'.jpg';
            $quality    = 'QR_ECLEVEL_Q'; //ada 4 pilihan, L (Low), M(Medium), Q(Good), H(High)
            $ukuran     = 10; //batasan 1 paling kecil, 10 paling besar
            $padding    = 1;
            QRCode::png($codeContents,$tempdir.$namafile,$quality,$ukuran,$padding);
        }

        for ($i=1 ; $i<count($aColumns) ; $i++){
            $onlick = "','";
            $onlick = explode(",",$onlick);
            $row[] = '<div class="text-center">
                        <input name="id[]" value="'.$aRow['user_id'].'" type="checkbox">   
                    </div>';
            $row[] = '<div class="text-center">'.$no.'</div>';
            $row[] = '<div class="text-center">
                        '.$avatar.' 
                      </div>';
            $row[] = '<div class="text-center">
                      <a class="open-popup-link" href="../sw-content/qrcode/'.strip_tags($aRow['nisn']).'.jpg" title="'.strip_tags($aRow['nama_lengkap']).'">
                        <img src="../sw-content/qrcode/'.strip_tags($aRow['nisn']).'.jpg" class="imaged w100 rounded" height="50">
                      </a>
                  </div>';
            $row[] = ''.strip_tags($aRow['nisn']).'';
            $row[] = '<b>'.strip_tags($aRow['nama_lengkap']).'</b>';
            $row[] = strip_tags($aRow['jenis_kelamin']);
            $row[] = tanggal_ind($aRow['tanggal_lahir']);
            $row[] = $kelas;
            $row[] = '<div class="text-left">'.$active.'<br>'.$status.'</div>';
            $row[] = '<div class="text-center">
                        <a href="javascript:void(0)" onClick="location.href='.$onlick[0].'user&op=profile&id='.epm_encode($aRow['user_id']).''.$onlick[1].';" class="table-action table-action-warning btn-tooltip" data-toggle="tooltip" title="Profil Lengkap">
                            <i class="fas fa-user-check"></i>
                        </a>

                        <a href="javascript:void(0)" class="table-action table-action-info btn-tooltip btn-forgot" data-name="'.strip_tags($aRow['nama_lengkap']).'" data-id="'.strip_tags(epm_encode($aRow['user_id'])).'" data-toggle="tooltip" title="Resset Password">
                            <i class="fas fa-key"></i>
                        </a>
                        
                        <a href="javascript:void(0)" onClick="location.href='.$onlick[0].'user&op=update&id='.epm_encode($aRow['user_id']).''.$onlick[1].';" class="table-action table-action-primary btn-tooltip" data-toggle="tooltip" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="javascript:void(0)" class="table-action table-action-delete btn-tooltip btn-delete" data-toggle="tooltip" data-name="'.strip_tags($aRow['nama_lengkap']).'" data-id="'.strip_tags(epm_encode($aRow['user_id'])).'" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                  </div>';
        }
        $output['aaData'][] = $row;
   
    }
    echo json_encode($output);
  
}