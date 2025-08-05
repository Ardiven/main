<?php 
	phpinfo();
	// include "../connect.php";

	// use PHPMailer\PHPMailer\PHPMailer;
	// use PHPMailer\PHPMailer\Exception;

	// //require 'PHPMailer-master/PHPMailer-master/src/PHPMailerAutoload.php';
	// require 'PHPMailer-master/PHPMailer-master/src/Exception.php';
	// require 'PHPMailer-master/PHPMailer-master/src/PHPMailer.php';
	// require 'PHPMailer-master/PHPMailer-master/src/SMTP.php';
	// //require "class.phpmailer.php";


	// $astor = mysqli_query($con,"SELECT nrp, extension FROM komitmen_ee13_dummy WHERE extension='jpg' or extension='jpeg' or extension='png'");	

	// while($row_astor = mysqli_fetch_assoc($astor))
	// {
	// 	// send email to them
	// 	$mail = new PHPMailer(TRUE);                              // Passing `true` enables exceptions
	// 		try {
	// 		    //Server settings
	// 		    $mail->SMTPDebug = 3;                                 // Enable verbose debug output
	// 		    $mail->isSMTP();                                      // Set mailer to use SMTP
	// 		    $mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
	// 		    $mail->SMTPAuth = true;                                   // Enable SMTP authentication
	// 		    $mail->Username = 'billysusanto.bs@gmail.com';                  // SMTP username
	// 		    $mail->Password = '7realmadrid7';                            // SMTP password
	// 		    $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
	// 		    $mail->Port = 587;                                    // TCP port to connect to			
			    
	// 		    //Recipients
	// 		    $mail->setFrom('billysusanto.bs@gmail.com', 'Billy Faith Susanto');
	// 		    $mail->addAddress($row_astor['nrp'].'@john.petra.ac.id');      // Add a recipient
	// 		    // $mail->addAddress('ellen@example.com');               // Name is optional
	// 		    $mail->addReplyTo('billysusanto.bs@gmail.com', 'Billy Faith Susanto');
	// 		    $mail->SMTPOptions = array(
	// 			    'tls' => array(
	// 			        'verify_peer' => false,
	// 			        'verify_peer_name' => false,
	// 			        'allow_self_signed' => true
	// 			    )
	// 			);
	// 		    // $mail->addCC('cc@example.com');
	// 		    // $mail->addBCC('bcc@example.com');

	// 		    //Attachments
	// 		    // $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
	// 		    $mail->addAttachment('../komitmen_ee13/'.$row_astor['nrp'].$row_astor['extension'], 'Merry Christmas');    // Optional name
	// 		    // $image = "http://bem.petra.ac.id/pcc2019/main_21/register/qrgenerator.php?kode=".$kode_pendaftaran;
	// 		    // $image = file_get_contents($image);


	// 		    //Content
	// 		    $mail->isHTML(true);                                  // Set email format to HTML
	// 		    $mail->Subject = 'Merry Christmas';
	// 		    $mail->Body    = 'Selamat natallssss';
	// 			// $mail->AddEmbeddedImage(QRcode::png($kode_pendaftaran),'testImage',QRcode::png($kode_pendaftaran));
	// 		    // $mail->addStringAttachment($image, 'qr.png');

	// 		    // $mail->AddEmbeddedImage($astor['nrp'].$astor['extension'], $astor['nrp'], $astor['nrp'].$astor['extension']); // attach file logo.jpg, and later link to it using identfier logoimg
	// 			// $mail->Body = "<h1>Test 1 of PHPMailer</h1>
	// 			    // <p>This is a test picture: <img src=\"cid:$astor['nrp'].$astor['extension']\" /></p>";
	// 			// $mail->AltBody="This is text only alternative body.";

	// 			// if(!$mail->Send())
	// 			// {
	// 			//    echo "Error sending: " . $mail->ErrorInfo;;
	// 			// }
	// 			// else
	// 			// {
	// 			//    echo "Letter is sent";
	// 			// }


	// 		    $mail->send();
	// 		    // $q = mysqli_query($con, "UPDATE list_pertanyaan SET jawab='".$_POST['jawab']."', status = 3, pengirim = '".$_SESSION['username']."', tanggal_kirim = now() WHERE id LIKE ".$_POST['id']);
	// 		} catch (Exception $e) {
	// 			echo "GAGAL";
	// 		    echo 'Gagal mengirim pesan. Error: ', $mail->ErrorInfo;
	// 		}

	// 	}

 ?>