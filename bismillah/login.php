<?php
	@ob_start();
	session_start();
	if(isset($_POST['proses'])){
		require 'config.php';
			
		$user = strip_tags($_POST['user']);
		$pass = strip_tags($_POST['pass']);

		$sql = 'select member.*, login.user, login.pass
				from member inner join login on member.id_member = login.id_member
				where user =? and pass = md5(?)';
		$row = $config->prepare($sql);
		$row -> execute(array($user,$pass));
		$jum = $row -> rowCount();
		if($jum > 0){
			$hasil = $row -> fetch();
			$_SESSION['admin'] = $hasil;
			echo '<script>alert("Login Sukses");window.location="index.php"</script>';
		}else{
			echo '<script>alert("Login Gagal");history.go(-1);</script>';
		}
	}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Login - D'Furniture</title>
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="sb-admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body style="height:100vh; margin:0; font-family: 'Nunito', sans-serif;
             background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
             display:flex; justify-content:center; align-items:center;">

    <div style="
        backdrop-filter: blur(15px);
        background: rgba(255,255,255,0.1);
        border-radius: 20px;
        padding: 50px 40px;
        width: 350px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        border: 1px solid rgba(255,255,255,0.2);
        text-align: center;
        color: #fff;
    ">
        <h2 style="margin-bottom:30px; font-weight:700;">Login D'Furniture</h2>
        <form method="POST">
            <div style="margin-bottom:20px;">
                <input type="text" name="user" placeholder="User ID" autofocus
                    style="width:100%; padding:12px 15px; border:none; border-radius:10px;
                           background: rgba(255,255,255,0.2); color:#fff; font-size:1rem;">
            </div>
            <div style="margin-bottom:30px;">
                <input type="password" name="pass" placeholder="Password"
                    style="width:100%; padding:12px 15px; border:none; border-radius:10px;
                           background: rgba(255,255,255,0.2); color:#fff; font-size:1rem;">
            </div>
            <button type="submit" name="proses"
                style="width:100%; padding:12px; border:none; border-radius:50px;
                       background: rgba(255,255,255,0.3); color:#fff; font-weight:bold;
                       font-size:1rem; cursor:pointer; transition:0.3s;">
                <i class="fa fa-lock"></i> SIGN IN
            </button>
        </form>
        <p style="margin-top:20px; font-size:0.85rem; color:rgba(255,255,255,0.7);">
            © 2026 D'Furniture
        </p>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

    </div>
    <!-- Bootstrap core JavaScript-->
    <script src="sb-admin/vendor/jquery/jquery.min.js"></script>
    <script src="sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="sb-admin/vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="sb-admin/js/sb-admin-2.min.js"></script>
</body>
</html>