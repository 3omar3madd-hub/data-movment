<?php
session_start();

if($_SERVER["REQUEST_METHOD"]!="POST"){
die("post mehtod not allowed");
}

    $errors =[];

    $id=$_GET['id']??"";
    $old['id']=$id;
if(empty($id)){
    $errors['id'] ="id is requard";
    }
$name=$_POST['name']??"";
$old['name']=$name;
if(empty($name)){
    $errors['name'] ="name is requard";
    }
    $email=$_POST['email']??"";
$old['email']=$email;
if(empty($email)){
    $errors['email'] ="email is requard";

    }
    $password=$_POST['password']??"";
    $old['password']=$password;
if(empty($password)){
    $errors['password'] ="password is requard";

    }

    $lang=$_POST['lang']??"";
$old['lang']=$lang;
if(empty($lang)){
    $errors['lang'] ="language is requard ";
    
    }
    $newfilename="";
    if(isset($_FILES['image'])&& $_FILES['image']['error']=== UPLOAD_ERR_OK){
        $_file=$_FILES['image'];
        $filename =$_file ['name'];
        $originalname= pathinfo($filename, PATHINFO_FILENAME);
        $originalEXTENSION= pathinfo($filename, PATHINFO_EXTENSION);
        $tempath =$_file['tmp_name'];
        $allawedextensions =['png','jpg','jpeg'];
        if(!in_array($originalEXTENSION, $allawedextensions)){
            $errors['image'] ="type not allawed";
            }

        else{
            $currenttime=time();
            $newfilename="{$originalname}-{$currenttime}.{$originalEXTENSION}";
            $uploaddir = __DIR__ . "/uploads";
            if(!is_dir($uploaddir)){
                mkdir($uploaddir);
            }
        $uploadpath = $uploaddir."/{$newfilename}";    
        move_uploaded_file($tempath,$uploadpath);
        }}
        else{
            $errors['image']= "profile image requard";

            }

  
    if(!empty($errors)){
        $_SESSION['errors'] =$errors;
        $_SESSION['old'] =$old;
        header("Location: index.php");
        exit();}  
        $hashedpassword=password_hash($password,PASSWORD_DEFAULT);  
       
    $_SESSION['user']= [
    'id'=>$id,
        'name'=>$name,
        'email'=>$email,
        'password'=>$hashedpassword,
        'lang'=>$lang,
        'image'=>$newfilename,
    ];
    
    header("Location:profile.php");
   

exit;
?>