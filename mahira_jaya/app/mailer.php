<?php
declare(strict_types=1);

function mail_settings(): array {
 $settings=require dirname(__DIR__).'/config/mail.php';
 $host=$settings['host'];$port=$settings['port'];$security=$settings['security'];$from=$settings['from_email'];
 if($host===''||!preg_match('/\A[a-zA-Z0-9.-]+\z/',$host)||$port<1||$port>65535||!in_array($security,['tls','ssl','none'],true)||!filter_var($from,FILTER_VALIDATE_EMAIL)||strlen($from)>190||strpbrk($settings['from_name'],"\r\n")!==false||$settings['from_name']===''){
  throw new RuntimeException('Pengaturan SMTP belum lengkap atau tidak valid.');
 }
 if(($settings['username']==='')!==($settings['password']===''))throw new RuntimeException('Username dan kata sandi SMTP harus diatur bersamaan.');
 return $settings;
}

function smtp_read_response($socket,array $expected): string {
 $response='';
 do{
  $line=fgets($socket,2048);
  if($line===false)throw new RuntimeException('Sambungan SMTP terputus saat membaca respons.');
  $response.=$line;
  if(strlen($line)<4||!ctype_digit(substr($line,0,3)))throw new RuntimeException('Server SMTP mengirim respons yang tidak valid.');
  $code=(int)substr($line,0,3);
 }while($line[3]==='-');
 if(!in_array($code,$expected,true))throw new RuntimeException('Server SMTP menolak perintah: '.trim($response));
 return $response;
}

function smtp_command($socket,string $command,array $expected): string {
 if(fwrite($socket,$command."\r\n")===false)throw new RuntimeException('Gagal mengirim perintah SMTP.');
 return smtp_read_response($socket,$expected);
}

function send_smtp_email(string $recipient,string $subject,string $body): void {
 $settings=mail_settings();
 if(!filter_var($recipient,FILTER_VALIDATE_EMAIL)||strpbrk($recipient,"\r\n")!==false||strpbrk($subject,"\r\n")!==false)throw new RuntimeException('Alamat email tujuan tidak valid.');
 $transport=$settings['security']==='ssl'?'ssl://':'tcp://';
 $context=stream_context_create(['ssl'=>['verify_peer'=>true,'verify_peer_name'=>true,'peer_name'=>$settings['host'],'SNI_enabled'=>true]]);
 $socket=@stream_socket_client($transport.$settings['host'].':'.$settings['port'],$errno,$error,15,STREAM_CLIENT_CONNECT,$context);
 if(!is_resource($socket))throw new RuntimeException('Sambungan SMTP gagal: '.$error.' ('.$errno.').');
 stream_set_timeout($socket,15);
 try{
  smtp_read_response($socket,[220]);smtp_command($socket,'EHLO mahira-jaya.local',[250]);
  if($settings['security']==='tls'){
   smtp_command($socket,'STARTTLS',[220]);
   if(!stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT))throw new RuntimeException('Negosiasi TLS SMTP gagal.');
   smtp_command($socket,'EHLO mahira-jaya.local',[250]);
  }
  if($settings['username']!==''){
   smtp_command($socket,'AUTH LOGIN',[334]);smtp_command($socket,base64_encode($settings['username']),[334]);smtp_command($socket,base64_encode($settings['password']),[235]);
  }
  smtp_command($socket,'MAIL FROM:<'.$settings['from_email'].'>',[250]);smtp_command($socket,'RCPT TO:<'.$recipient.'>',[250,251]);smtp_command($socket,'DATA',[354]);
  $encodedSubject='=?UTF-8?B?'.base64_encode($subject).'?=';
  $message="From: ".mb_encode_mimeheader($settings['from_name'],'UTF-8')." <".$settings['from_email'].">\r\n";
  $message.="To: <".$recipient.">\r\nSubject: ".$encodedSubject."\r\nMIME-Version: 1.0\r\n";
  $message.="Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n";
  $message.=chunk_split(base64_encode($body),76,"\r\n").".\r\n";
  if(fwrite($socket,$message)===false)throw new RuntimeException('Gagal mengirim isi email reset.');
  smtp_read_response($socket,[250]);smtp_command($socket,'QUIT',[221]);
 }finally{
  fclose($socket);
 }
}
