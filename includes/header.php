<?php require_once("config.php") ?>
<!DOCTYPE html>
<html>
	<head>
		<title><?php echo $pageTitle; ?></title>
		<meta charset="UTF-8">
                <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="<?php echo ROOT_PATH; ?>stylesheets/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo ROOT_PATH; ?>stylesheets/main.css">
        <link rel="icon" type="image/png" href="<?php echo ROOT_PATH; ?>images/favicon.ico">
        <!--Start of tawk.to clickable text Script-->
		<script type="text/javascript">
			function toggleChat() {
				Tawk_API.toggle(); return false;
			}
			Tawk_API.onStatusChange = function (status){if(status === 'online'){document.getElementById('status').innerHTML = '<a href="#" onclick="toggleChat()">Online - Click to chat</a>';}else if(status === 'away'){document.getElementById('status').innerHTML = 'We are currently away';}else if(status === 'offline'){document.getElementById('status').innerHTML = 'Live chat is Offline';}};
			var chat  = $("#chat");
       		setInterval(function(){
        		chat.toggleClass("blink");
       		},1000);
      		chat.on( "click", function() {
        	toggleChat();
     	});
		</script>
		<!--Start of Tawk.to Status Code-->
<script type="text/javascript">
</script>
<!--End of Tawk.to Status Code -->

<!--End of tawk.to clickable text Script-->
	<body>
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
							<a class="navbar-brand" href="#featured"><img src="<?php echo ROOT_PATH; ?>images/Logo-White.png"></a>
						</div><!-- navbar-header --><!--this id -->
						<div class="collapse navbar-collapse" id="collapse">
							<ul class="nav navbar-nav navbar-right">
								<li class="<?php if ($navigation === 'Home') echo 'active'; else echo ''; ?>"><a href="<?php echo ROOT_PATH; ?>">Home</a></li>
								<li class="<?php if ($navigation === 'Services') echo 'active'; else echo ''; ?>"><a href="<?php echo ROOT_PATH; ?>services">Services</a></li>
								<li class="<?php if ($navigation === 'Projects') echo 'active'; else echo ''; ?>"><a href="<?php echo ROOT_PATH; ?>projects">Projects</a></li>
								<li class="<?php if ($navigation === 'Team') echo 'active'; else echo ''; ?>"><a href="<?php echo ROOT_PATH; ?>team">Team</a></li>
								<li class="<?php if ($navigation === 'Contact') echo 'active'; else echo ''; ?>"><a href="<?php echo ROOT_PATH; ?>contact">Contact</a></li>
								<li ><button id="chat">LIVE CHAT!</button</li>
							</ul>
						</div><!-- collapse navbar-collapse -->
					</div><!-- container -->
				</nav>
			<!-- <div class="row" -->
