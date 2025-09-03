<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);


    if ($name == "" OR $email == "" OR $message == "") {
        $error_message = "You must specify a value for name, email address, and message.";
    }

    if(!isset($error_message)){
        foreach( $_POST as $value ){
            if( stripos($value,'Content-Type:') !== FALSE ){
                $error_message = "There was a problem with the information you entered.";    
            }
        }
    }

    if (!isset($error_message) && $_POST["address"] != "") {
        $error_message = "Your form submission has an error.";
    }

     require("../includes/phpmailer/PHPMailerAutoload.php");


     $mail = new PHPMailer();
     $mail->IsSMTP();

    $mail->SMTPAuth = true;
	$mail->Host = "smtp.postmarkapp.com";
	$mail->Port = 25;
	$mail->Username = "2a32e773-88a8-48ad-a729-217098a7e113";
	$mail->Password = "2a32e773-88a8-48ad-a729-217098a7e113";

     if(!isset($error_message) && 
     	!$mail->ValidateAddress($email)){
     	$error_message = "You must specify a valid email address.";
     }

     if(!isset($error_message)){
     	$email_body = "";
     	$email_body = $email_body . "Name: " . $name . "<br>";
        $email_body = $email_body . "Email: " . $email . "<br>";
        $email_body = $email_body . "Message: " . $message;

        $mail->SetFrom('info@aceengs.co.uk', $name);
        $address = "info@aceengs.co.uk";
        $mail->AddAddress($address, $name);
        $mail->Subject = "Ace Engineering Form Submission | " . $name;
        $mail->MsgHTML($email_body);

        if($mail->Send()) {
           $success_message ="Message has been sent!";
        } else {
            $error_message = "There was a problem sending the email: " . $mail->ErrorInfo;
        }
     }
}
?>
<?php $navigation = "Contact";
	  $pageTitle = "Ace Engineering/Contact";
 include("../includes/header.php");
 ?>
 




			<div class="fullheight">
				<img class="img-responsive" src="../images/services.jpg" alt="">
			</div>
		</header>
		<div class="container">
			<div class="row">
				<section class="col-lg-2 col-md-3 col-sm-3 col-xs-12 left">
					<address class="row">
						<div class="">
							<h4 class="">+44(0)782 748 1095</h4>
							<h4 class="">+44(0)208 965 2045</h4>
						</div>
						<div class="">
							<p>E-MAIL: INFO@ACEENGS.CO.UK</p>
							<p>AQUA HOUSE,<br/>
							   TWYFORD ABBEY ROAD,<br/>
							   LONDON,<br/>
							   NW10 7FF,<br/>
							   UK
							</p>
						</div>
					</address>
				</section>
				<section class="col-lg-10 col-md-10 col-sm-10 col-xs-12 right">
					<form method="post" action="index.php" class="row">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<?php   if(!isset($error_message) && !isset($success_message)){
                        				echo '<p>We&rsquo;d love to hear from you! Complete the form to send us an email.</p>';
                   				    } else if(isset($error_message)) {
                        				echo "<p class='errMessage'>" . $error_message . "</p>"; 
                    			    } else {
                    			    	echo "<p class='sucMess'>". $success_message . "</p>";
                    			    }
                			?>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<input type="text" class="form-control" name="name" id="name" placeholder="Enter Your Name"
							 	value="<?php (isset($error_message) && isset($name)) ? htmlspecialchars($name) : ''; ?>">
							<input type="text" class="form-control upSpace" name="email" id="email" placeholder="Enter Your Email"
								value="<?php (isset($error_message) && isset($email)) ? htmlspecialchars($email) : ''; ?>">
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<textarea class="form-control" rows="3" name ="message" id="message" placeholder="Type Your Message"><?php if (isset($error_message) && isset($message)) {echo htmlspecialchars($message);}?></textarea>
							<div style="display: none;">
								<input type="text" name="address" id="address">
                                <p>please leave this field blank.</p>
                            </div>
							<input type="submit" class="btn btn-default" value="Send">
						</div>
					</form>
				</section>
			</div>
		</div>
		<footer>
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
						<p>Call us at <span class="phone">+44(0)782 748 1095</span></p>
						<p>All contents &copy; 2015<a href="http://aceengineering.co.uk"> AceEngineering</a>. All rights reserved.</p>
						<p>Powerd by Arash & Associates
					</div>
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
						<nav class="navbar navbar-default" role="navigation">
							<ul class="nav navbar-nav navbar-right">
								<li><a href="/services/index.php">Services</a></li>
								<li><a href="/projects/index.php">Projects</a></li>
								<li><a href="/team/index.php">Team</a></li>
								<li><a href="/contact/index.php">Contact</a></li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
		</footer>		
	</body>
		<script src="../javascripts/jquery-1.11.2.min.js"></script>
		<script src="../javascripts/jquery.easing.js"></script>
		<script src="../javascripts/bootstrap.min.js"></script>
		<script src="../javascripts/services.js"></script>
	</body>
</html>
			