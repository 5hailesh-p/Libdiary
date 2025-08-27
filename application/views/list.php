<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from themewagon.github.io/able_pro/auth-signup.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 17 May 2024 04:44:57 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>

	<title>Ablepro v8.0 bootstrap admin template by Phoenixcoded</title>
	<!-- HTML5 Shim and Respond.js IE11 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 11]>
		<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
		<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
	<!-- Meta -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="description" content="" />
	<meta name="keywords" content="">
	<meta name="author" content="Phoenixcoded" />
	<!-- Favicon icon -->
	<link rel="icon" href="<?php echo asset_url(); ?>images/favicon.ico" type="image/x-icon">

	<!-- vendor css -->
	<link rel="stylesheet" href="<?php echo asset_url(); ?>css/style.css">




</head>

<!-- [ auth-signup ] start
<div class="auth-wrapper">
	<div class="auth-content">
		<div class="card">
			<div class="row align-items-center text-center">
				<div class="col-md-12">
					<form action="" class="card-body" method="post">
						<img src="<?php echo asset_url(); ?>images/logo-dark.png" alt="" class="img-fluid mb-4">
						<h4 class="mb-3 f-w-400">Sign up</h4>
						<div class="form-group mb-3">
							<label class="floating-label" for="Username">Username</label>
							<input type="text" class="form-control" id="Username" placeholder="" name="name">
						</div>
						<div class="form-group mb-3">
							<label class="floating-label" for="Email">Email address</label>
							<input type="text" class="form-control" id="Email" placeholder="" name="email">
						</div>
						<div class="form-group mb-4">
							<label class="floating-label" for="Password">Password</label>
							<input type="password" class="form-control" id="Password" placeholder="" name="password">
						</div>
						<div class="custom-control custom-checkbox  text-left mb-4 mt-2">
							<input type="checkbox" class="custom-control-input" id="customCheck1">
							<label class="custom-control-label" for="customCheck1">Send me the <a href="#!">
									Newsletter</a> weekly.</label>
						</div>
						<button type="submit" name="submit" class="btn btn-primary btn-block mb-4">Sign up</button>
						<p class="mb-2">Already have an account? <a href="auth-signin.html" class="f-w-400">Signin</a>
						</p>
					</form>
				</div>
			</div>
		</div>
	</div>
</div> -->
<!-- [ auth-signup ] end -->
<div class="row">
	<div class="col-md-6">
		<div class="card">
			<div class="card-header">
				<h5>Basic Table</h5>
				<span class="d-block m-t-5">use class <code>table</code> inside table element</span>
			</div>
			<div class="card-body table-border-style">
				<div class="table-responsive">
					<table class="table">
						<thead>
							<tr>
								<th>#</th>
								<th>First Name</th>
								<th>Last Name</th>
								<th>Username</th>
							</tr>
						</thead>
						<tbody>
                            <?php foreach($allData as $data) { ?>
							<tr>
								<td><?php echo $data->uid; ?></td>
								<td><?php echo $data->uname; ?></td>
								<td><?php echo $data->uemail; ?></td>
								<td><?php echo $data->upass; ?></td>
							</tr>
                                <?php } ?>

							<!-- <tr>
								<td>2</td>
								<td>Jacob</td>
								<td>Thornton</td>
								<td>@fat</td>
							</tr>
							<tr>
								<td>3</td>
								<td>Larry</td>
								<td>the Bird</td>
								<td>@twitter</td>
							</tr> -->
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- Required Js -->
<script src="<?php echo asset_url(); ?>js/vendor-all.min.js"></script>
<script src="<?php echo asset_url(); ?>js/plugins/bootstrap.min.js"></script>
<script src="<?php echo asset_url(); ?>js/ripple.js"></script>
<script src="<?php echo asset_url(); ?>js/pcoded.min.js"></script>



</body>


<!-- Mirrored from themewagon.github.io/able_pro/auth-signup.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 17 May 2024 04:44:58 GMT -->

</html>