<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<title>Login | Inventaris Barang</title>

		<meta name="description" content="User login page" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

		<!-- bootstrap & fontawesome -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
		<link rel="stylesheet" href="assets/font-awesome/4.5.0/css/font-awesome.min.css" />

		<!-- text fonts -->
		<link rel="stylesheet" href="assets/css/fonts.googleapis.com.css" />

		<!-- ace styles -->
		<link rel="stylesheet" href="assets/css/ace.min.css" />
		<link rel="stylesheet" href="assets/css/ace-rtl.min.css" />
	</head>
	<body class="login-layout light-login">
		<div class="main-container">
			<div class="main-content">
				<!-- row -->
				<div class="row">
					<div class="col-sm-10 col-sm-offset-1">
						<div class="login-container">
							<div class="center">
								<h1>
									<span class="grey" id="id-text2"><i class="fa fa-sw fa-cubes"></i> 
									Sarana Prasarana</span>
								</h1>
								<h2 class="black" id="id-company-text">SMK Multi Studi HighSchool</h2>
							</div>

							<div class="space-6"></div>

							<div class="position-relative">
								<!-- login box -->
								<div id="login-box" class="login-box visible widget-box no-border">
									<div class="widget-body">
										<div class="widget-main">
											<?php
											if(isset($_GET['Alert'])){
											}
											?>

											<h4 class="header black darker bigger">
												<i class="ace-icon fa fa-edit"></i>
												Silahkan login
											</h4>

											<div class="space-6"></div>

											<form action="login/proses_login.php" method="post" class="formid">
												<fieldset>
													<label class="block clearfix">
														<span class="block input-icon input-icon-right">
															<input type="text" name="username" class="form-control" placeholder="Username" required oninvalid="this.setCustomValidity('Textbox ini tidak boleh kosong')" oninput="setCustomValidity('')" />
															<i class="ace-icon fa fa-user"></i>
														</span>
													</label>

													<label class="block clearfix">
														<span class="block input-icon input-icon-right">
															<input type="password" name="password" class="form-control" placeholder="Password" required oninvalid="this.setCustomValidity('Textbox ini tidak boleh kosong')" oninput="setCustomValidity('')"/>
															<i class="ace-icon fa fa-lock"></i>
															  <div class="capslockdiv" style="display: none; color: red;">Caps Lock Aktif!</div>
														</span>
													</label>

													<div class="space"></div>

													<div class="clearfix">
														<button type="submit" value="submit" class="width-35 pull-right btn btn-sm btn-danger">
															<i class="ace-icon fa fa-key"></i>
															<span class="bigger-110">Login</span>
														</button>
													</div>

													<div class="space-4"></div>
												</fieldset>
											</form>
										</div><!-- /.widget-main -->

										<div style="background-color: red;" class="toolbar clearfix">
											<div>
											</div>

											<div>
												<a style="color:white;" href="#" data-target="#signup-box" class="user-signup-link">
													Daftar
													<i class="ace-icon fa fa-arrow-right"></i>
												</a>
											</div>
										</div>
									</div><!-- /.widget-body -->
								
								</div><!-- /.login-box -->

								<!-- pendaftaran member baru -->
								<div id="signup-box" class="signup-box widget-box no-border">
									<!-- widget body -->
									<div class="widget-body">
										<!-- widget main -->
										<div class="widget-main">
											<h4 class="header black lighter bigger">
												<i class="ace-icon fa fa-users blue"></i>
												Pendaftaran member baru
											</h4>

											<div class="space-6"></div>
											<p> Masukan Form Dibawah ini: </p>

											<form action="login/proses_signup.php" method="post" class="formid">
												<!-- nama lengkap -->
												<label class="block clearfix">
													<span class="block input-icon input-icon-right">
														<input type="text" name="nama_petugas" class="form-control" placeholder="Nama Lengkap" required />
														<i class="ace-icon fa fa-user"></i>
													</span>
												</label>

												<!-- username -->
												<label class="block clearfix">
													<span class="block input-icon input-icon-right">
														<input type="text" name="username"  class="form-control" placeholder="Username" required />
														<i class="ace-icon fa fa-user"></i>
													</span>
												</label>

                                                	<!-- username -->
												<label class="block clearfix">
													<span class="block input-icon input-icon-right">
														<input type="text" name="level" class="form-control" placeholder="username" value="peminjam" required disabled/>
														<i class="ace-icon fa fa-user"></i>
													</span>
												</label>

												<!-- password -->
												<label class="block clearfix">
													<span class="block input-icon input-icon-right">
														<input type="password" name="password" class="form-control" placeholder="Password" required />
														<i class="ace-icon fa fa-lock"></i>
													</span>
												</label>

												<div class="space-24"></div>

												<div class="clearfix">

                                                <button type="submit" class="btn btn-danger btn-block">
														<span class="bigger-110">Daftar</span>
														<i class="ace-icon fa fa-arrow-right icon-on-right"></i>
													</button>

                                                </div>
											</form>
										</div>

										<div style="background-color:red;" class="toolbar center">
											<a style="color:white;" href="#" data-target="#login-box" class="back-to-login-link">
												<i class="ace-icon fa fa-arrow-left"></i>
												Kembali ke login
											</a>
										</div>
									</div><!-- /.widget-body -->
								</div><!-- /.signup-box -->
							</div><!-- /.position-relative -->
						</div>
					</div><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /.main-content -->
		</div><!-- /.main-container -->

	<script src="assets/js/jquery-3.3.1.min.js"></script>
	<script>
		$(".close").click(function(){
			$(".alert").remove();
		});

		$(document).on('click', '.toolbar a[data-target]', function(e) {
			e.preventDefault();
			var target = $(this).data('target');
			$('.widget-box.visible').removeClass('visible');//menyembunyikan yang lainnya
			$(target).addClass('visible');
			// menampilkan target
		});

		$(document).ready(
		function () {
			check_capslock_form($('.formid')); //menerapkan proses cek capslock
		}
		);

		document.onkeydown = function (e) { //mengecek tombol Capslock ketika ditekan di seluruh window
		e = e || event;
		if (typeof (window.lastpress) === 'undefined') { window.lastpress = e.timeStamp; }
		if (typeof (window.capsLockEnabled) !== 'undefined') {
			if (e.keyCode == 20 && e.timeStamp > window.lastpress + 50) {
			window.capsLockEnabled = !window.capsLockEnabled;
			$('.capslockdiv').toggle();
			}
			window.lastpress = e.timeStamp;
		}
		};

		function check_capslock(e) { //untuk mengecek tombol yang barusan di tekan
		kc = e.which ? e.which : e.keyCode;
		sk = e.shiftKey ? e.shiftKey : ((kc == 16) ? true : false);
		if (((kc >= 65 && kc <= 90) && !sk) || ((kc >= 97 && kc <= 122) && sk)) {
			window.capsLockEnabled = true;
			$('.capslockdiv').show();
		}
		else {
			window.capsLockEnabled = false;
			$('.capslockdiv').hide();
		}
		}

		function check_capslock_form(element) { //mengecek tombol yang sedang di ketik pada form input
		element.find("input[type=password]").keypress(function (e) { check_capslock(e); });
		element.find("input[type=password]").blur(function () { $('.capslockdiv').hide(); });
		}
	</script>
	</body>
</html>
