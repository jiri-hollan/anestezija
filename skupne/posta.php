<?php
Class Posta{
	const ODPOSILJATELJ = 'noreply@anestiz.com';
	const PREJEMNIK = 'jiri.hollan@gmail.com';

	public static function veljavenEmail($email) {
		return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && strpbrk($email, "\r\n") === false;
	}

	// pošlje HTML sporočilo adminu (UTF-8); $replyTo se doda samo, če je veljaven e-poštni naslov
	public static function posljiAdminu($zadeva, $htmlVsebina, $replyTo = '') {
		$subject = '=?UTF-8?B?' . base64_encode($zadeva) . '?=';
		$message = '<!DOCTYPE html><html lang="sl"><head><meta charset="UTF-8"><title>'
			. htmlspecialchars($zadeva, ENT_QUOTES, 'UTF-8') . '</title></head><body>'
			. $htmlVsebina . '</body></html>';
		$headers = array();
		$headers[] = 'From: anestiz <' . self::ODPOSILJATELJ . '>';
		if ($replyTo !== '' && self::veljavenEmail($replyTo)) {
			$headers[] = 'Reply-To: ' . $replyTo;
		}
		$headers[] = 'MIME-Version: 1.0';
		$headers[] = 'Content-Type: text/html; charset=UTF-8';
		$headers[] = 'Content-Transfer-Encoding: 8bit';
		return mail(self::PREJEMNIK, $subject, $message, implode("\r\n", $headers), '-f' . self::ODPOSILJATELJ);
	}

	// obvestilo o novem uporabniku (ob registraciji) - nespremenjeno
	public function __construct($ime, $priimek, $email) {
$to = "<jiri.hollan@gmail.com>";
//$to .= ", <hocimin68@gmail.com>";
$subject = "obvestilo anestiz";
$from = 'noreply@sender.com';
//$from = '<anestiz@sh17.neoserv.si>';
$message = "<br>Nov uporabnik: ".$ime." ". $priimek." ".$email;
$headers[] = "From: " .($from);
//$headers[] = "To: " .($to);
//$headers[] = "CC: somebodyelse@example.com";
$headers[] = "Reply-To: ".($email);
$headers[] = "Return-Path: ".($from);
$headers[] = "MIME-Version: 1.0"; 
$headers[] = "Content-Type: text/html; charset=ISO-8859-1";
$headers[] = "X-Priority: 3";
$headers[] = "X-Mailer: PHP". phpversion();
$retval = mail($to,$subject,$message,implode("\r\n", $headers));
//$retval = mail($to,$subject,$message,$headers);
         
         if( $retval == true ) {
            echo "Obvestilo poslano adminu...";
         }else {
            echo "Nekaj je narobe, obvestilo adminu ni bilo poslano!";
         }
	}//od construct
}//od class posta
?>