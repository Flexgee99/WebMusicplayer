<?php require_once('lib/config.php');

$all_mc_stmt = $db->prepare('SELECT * FROM songs');
$all_mc_stmt ->execute(); 

$ustatus='';
if(isset($_SESSION['login_user'])) { 
  
  $stmt = $db->prepare("SELECT * FROM users WHERE user_username = :username ");
  $stmt  -> bindParam(':username',$_SESSION['login_user']); 
  $stmt->execute();
  
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  
  $username =  $row['user_username'];
  $ustatus   =   $row['user_status'];// admin  or not
}

?>
<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Music Player | CodingNepal</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/style.css">
  
  <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
  
  <script src="js/bootstrapJs/bootstrap.min.js"></script>
  <script src="js/jquery.js"></script>
</head>
<body>
  <div class="head">
    <ul>
      <?php if(isset($_SESSION['login_user'])) { ?>  <li> <a href='auth.php?logout=1'>Logout </a></li> <?php } ?>
      <?php if(!isset($_SESSION['login_user'])) { ?>   <li><a href='auth.php'>Login </a></li><?php } ?>
      <?php if($ustatus == '1') { ?><li><a href="admin.php">Back-end</a> </li><?php } ?>
      <?php if(isset($_SESSION['login_user'])) { ?>     <li><?php echo  $username;?> </li><?php } ?>
      <?php if(isset($_SESSION['login_user'])) { ?>   <li><img class="avatar" src="images/avatar/avatar.jpg" alt="<?php echo  $username;?> photo"> </li><?php } ?>
    </ul>
  </div>
  <div class="wrapper">
    <div class="add-area" style="display:none" >
      <div class="top-bar">
        <i class="material-icons addbtn pull-right" title="Cancel">close</i>      
      </div>
      <form name='addmusic' method="post" action='lib/add_music.php' enctype='Multipart/Form-Data'>
        <h4>Add new music</h4>
        <div class="form-group"><label>Name
          <input type="text" name="music_name" class="form-control">
          <label> </div>
            <div class="form-group"><label>Composer
              <input type="text" name="music_composer" class="form-control">
              <label>
              </div>
              <div class="form-group">
                  <label>Description
                    <input type="text" name="music_desc" class="form-control">
                  <label> 
                </div>
                  <div class="form-group">
                    <label>Select Music
                     <input type="file" name='music_file' class="form-control">
                    <label>
                    </div>
                    <div class="form-group">
                      <label>Select music poster
                       <input type="file" name="music_poster" class="form-control">
                      <label>
                        <center> 
                          <button type="submit" class="btn btn-md btn-block btn-success" style="margin:30px 15px; width:100%;">Upload</button>
                        </center>
                      </div>
                    </form>
                  </div>
                  <span id="music_view">
                    <div class="top-bar">
                      <?php if($ustatus == '1'){ ?> <i class="material-icons addbtn" title="Add music">add</i> <?php } ?>
                      <span>Now Playing</span>
                      <?php if(isset($_SESSION['login_user'])) { ?>  <i class="material-icons" id="ratepop">star</i> <?php } ?>
                      <span id="rate_holder">0.0</span>
                    </div>
                    
                    <div class="img-area">
                      <img src="" alt="">
                    </div>
                    
                    <div class="rate-area" style="display:none">
                      <div id='rate_list'>
                        <h5>Rate this music</h5>
                        <span class="rateopt" style="display:none"></span>
                        <span class="rateWrap">
                          <div><label><input type="radio" class="rate" name="rate" value="1"><span>1</span></label></div>
                          <div><label><input type="radio" class="rate" name="rate" value="2"><span>2</span></label></div>
                          <div><label><input type="radio" class="rate" name="rate" value="3"><span>3</span></label></div>
                          <div><label><input type="radio" class="rate" name="rate" value="4"><span>4</span></label></div>
                          <div><label><input type="radio" class="rate" name="rate" value="5"><span>5</span></label></div>
                        </span>
                      </div>
                    </div>
                    <div class="song-details">
                      <p class="name"></p>
                      <p class="artist"></p>
                      <p class="song_id" style="opacity: 0;"></p>
                    </div>
                    <div class="progress-area">
                      <div class="progress-bar">
                        <audio id="main-audio" src=""></audio>
                      </div>
                      <div class="song-timer">
                        <span class="current-time">0:00</span>
                        <span class="max-duration">0:00</span>
                      </div>
                    </div>
                    <div class="controls">
                      <i id="repeat-plist" class="material-icons" title="Playlist looped">repeat</i>
                      <i id="prev" class="material-icons">skip_previous</i>
                      <div class="play-pause">
                        <i class="material-icons play">play_arrow</i>
                      </div>
                      <i id="next" class="material-icons">skip_next</i>
                      <i id="more-music" class="material-icons">queue_music</i>
                    </div>
                    <div class="music-list">
                      <div class="header">
                        <div class="row">
                          <i class= "list material-icons">queue_music</i>
                          <span>Music list</span>
                        </div>
                        <i id="close" class="material-icons">close</i>
                      </div>
                      <ul style="padding-left:5px;">
                        
                        <!-- here li list are coming from js -->
                      </ul>
                    </div>
                  </span>
                </div>
                
                
                
                
                
                
                <?php  include 'lib/music-list.php' ?>
                <script src="js/script.js"></script>
                <script src="js/custom_js.js"></script>
                
                
                
                
              </body>
              </html>
              