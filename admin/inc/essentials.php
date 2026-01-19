<?php 
        define('SITE_URL','http://127.0.0.1/Alokprogram/');
        define('ABOUT_IMG_PATH',SITE_URL.'images/about/');
        define('CAROUSEL_IMG_PATH',SITE_URL.'images/carousel/');
        define('FACILITIES_IMG_PATH',SITE_URL.'images/facilities/');
        define('ROOMS_IMG_PATH',SITE_URL.'images/rooms/');
        define('USERS_IMG_PATH',SITE_URL.'images/users/');



        
      if (!defined('UPLOAD_IMAGE_PATH')) {
  define('UPLOAD_IMAGE_PATH', $_SERVER['DOCUMENT_ROOT'].'/Alokprogram/images/');
}

if (!defined('ABOUT_FOLDER')) {
  define('ABOUT_FOLDER', 'about/');
}
 if (!defined('CAROUSEL_FOLDER')) {
  define('CAROUSEL_FOLDER', 'carousel/');
}

if (!defined('FACILITIES_FOLDER')) {
  define('FACILITIES_FOLDER', 'facilities/');
}
if (!defined('ROOMS_FOLDER')) {
  define('ROOMS_FOLDER', 'rooms/');
}
if (!defined('USERS_FOLDER')) {
  define('USERS_FOLDER', 'users/');
}
 

define('SENDGRID_EMAIL',"alokpandit11@gmail.com");
define('SENDGRID_NAME',"AP HOTEL");
 
    function adminlogin(){
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!(isset($_SESSION['adminlogin']) && $_SESSION['adminlogin'] === true)) {
        header("Location: index.php");
        exit;
    }
}
      
       function redirect($url){
       echo"<script>
       window.location.href='$url';
      </script>";
       exit;
     }

 
        function alert($type,$msg){
         $bs_class = ($type == "success") ? "alert-success" : "alert-danger";


    echo <<<alert
            <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
             <strong class="me-3">$msg</strong>
             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
             </div>
            alert;
 }

function filteration($data){
  foreach($data as $key => $value){
    $data[$key] = trim($value);
    $data[$key] = stripslashes($value);
    $data[$key] = htmlspecialchars($value);
    $data[$key] = strip_tags($value);
  }
  return $data;
}

      function uploadImage($image,$folder)
  {
    $valid_mime = ['image/jpeg','image/png','image/webp'];
    $img_mime = $image['type'];

    if(!in_array($img_mime,$valid_mime)){
      return 'inv_img'; //invalid image mime or format
    }
    else if(($image['size']/(1024*1024))>2){
      return 'inv_size'; //invalid size greater than 2mb
    }
    else{
      $ext = pathinfo($image['name'],PATHINFO_EXTENSION);
      $rname = 'IMG_'.random_int(11111,99999).".$ext";

      $img_path = UPLOAD_IMAGE_PATH.$folder.$rname;
      if(move_uploaded_file($image['tmp_name'],$img_path)){
        return $rname;
      }
      else{
        return 'upd_failed';
      }
    }
  }
   function deleteImage($image, $folder)
  {
    if(unlink(UPLOAD_IMAGE_PATH.$folder.$image)){
      return true;
    }
    else{
      return false;
    }
  }
    function uploadSVGImage($image,$folder)
  {
    $valid_mime = ['image/svg+xml'];
    $img_mime = $image['type'];

    if(!in_array($img_mime,$valid_mime)){
      return 'inv_img'; //invalid image mime or format
    }
    else if(($image['size']/(1024*1024))>1){
      return 'inv_size'; //invalid size greater than 1mb
    }
    else{
      $ext = pathinfo($image['name'],PATHINFO_EXTENSION);
      $rname = 'IMG_'.random_int(11111,99999).".$ext";

      $img_path = UPLOAD_IMAGE_PATH.$folder.$rname;
      if(move_uploaded_file($image['tmp_name'],$img_path)){
        return $rname;
      }
      else{
        return 'upd_failed';
      }
    }
  }
function uploadUserImage($imageFile) {
    // Allowed MIME types and extensions
    $valid_mime = ['image/jpeg', 'image/png'];
    $valid_ext = ['jpg', 'jpeg', 'png'];

    // Extract MIME type and extension
    $img_mime = mime_content_type($imageFile['tmp_name']);
    $img_ext = strtolower(pathinfo($imageFile['name'], PATHINFO_EXTENSION));

    // Validate image type
    if (!in_array($img_mime, $valid_mime) || !in_array($img_ext, $valid_ext)) {
        return 'inv_img'; // Invalid image
    }

    // Ensure uploads folder exists
    $upload_dir = __DIR__ . '/../../uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true); // Create folder if missing
    }

    // Generate unique filename
    $new_name = 'IMG_' . uniqid() . '.' . $img_ext;
    $upload_path = $upload_dir . $new_name;

    // Move uploaded file
    if (move_uploaded_file($imageFile['tmp_name'], $upload_path)) {
        return $new_name; // Success
    } else {
        return 'upd_failed'; // Upload failed
    }
}


  

?>
