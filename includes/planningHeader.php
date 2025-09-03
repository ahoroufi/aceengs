<?php  $navigation = "projects";
	   $slideShow = FALSE;
	   require_once("config.php");
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Ace Engineering/Projects</title>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../stylesheets/bootstrap.min.css">
        <link rel="stylesheet" href="../stylesheets/main.css?v=0.1">
        <link rel="stylesheet" href='../stylesheets/slideshow.css'></link>
        <link rel="icon" type="image/png" href="../images/favicon.ico">

        <script type="text/javascript">
        	function imgLoaded(img){
        		if(img.parentNode.className === "box"){
        			var box = img.parentNode;
        			box.style.backgroundImage = "url('../images/bgimg.jpg')";
        			img.style.opacity = 1;
        		}
        		else{
        			var bigBox = img.parentNode;
        			bigBox.style.background = "url('../images/bigimg.jpg')";
        			img.style.opacity = 1;
        		}
        	}
        </script>
	</head>
	<body >
		<header>
			<nav class="navbar navbar-default navbar-fixed-top" role="navigation">
				<div class="container">
					<div class="navbar-header"><!--the target has to match with -->
						<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#collapse">
					        <span class="sr-only">Toggle navigation</span>
					        <span class="icon-bar"></span>
					        <span class="icon-bar"></span>
					        <span class="icon-bar"></span>
					     </button>
						<a class="navbar-brand" href="#featured"><img src="../images/Logo-White.png"></a>
					</div><!-- navbar-header --><!--this id -->
					<div class="collapse navbar-collapse" id="collapse">
						<ul class="nav navbar-nav navbar-right">
							<li><a href="../index.php">Home</a></li>
							<li><a href="../services/index.php">Services</a></li>
							<li class="active"><a href="index.php">Projects</a></li>
							<li><a href="../team/index.php">Team</a></li>
							<li><a href="../contact/index.php">Contact</a></li>
							<li ><button id="chat">LIVE CHAT!</button</li>
						</ul>
					</div><!-- collapse navbar-collapse -->
				</div><!-- container -->
			</nav><!-- nav -->
			<div class="fullheight">
				<img class="img-responsive" src="../images/plan.jpg" alt="">
				<div id="map" style="height:377px "></div>
			</div>
		</header>
		<div class="container">
			<div class="row">
				<section class="col-lg-10 col-lg-offset-1 col-md-12 col-sm-12 col-xs-12 right">