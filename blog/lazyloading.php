<?php 
include '../config/config.php';
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
if(isset($_POST['start'])){
    $start = mysqli_real_escape_string($conn, $_POST['start']);
    // echo $start;
    $result = mysqli_query($conn, "SELECT * FROM `posts` ORDER BY `id` desc LIMIT $start,3");
    if(mysqli_num_rows($result)>0){
    while($row = mysqli_fetch_array($result)){
        if($row['status'] == "active"){
        echo '
        <div class="col">
        <div class="card shadow-sm">
            <img src="'.$row['thumbnail'].'" alt="" width="100%" height="225"><hr>

            <div class="card-body">
                <h4 class="card-text"><a href="../'.$row['url'].'" class="stretched-link"
                        style="text-decoration: none;">'.$row['title'].'</a>
                </h4>
                <span class="card-text">'.$row['author'].'</span><br>
                <small class="" style="font-size: 13px;">'.$row['visits'].'K Views </small>
                <span><b>&#183;</b></span>
                <small class="" style="font-size: 13px;">'.time_elapsed_string($row['created_at']).'</small>
            </div>
        </div>
    </div>
    ';
        }else{}
    }
}
// echo '<!-- Preloader -->
// <div style="width: 100%; class="preloaderarea d-flex" id="preloader">
//         <div class="spinner-border pre-loader text-secondary" role="status">
//             <span class="visually-hidden">Loading...</span>
//         </div>
//     </div>';
}