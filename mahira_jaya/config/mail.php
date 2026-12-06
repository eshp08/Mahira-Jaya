<?php
declare(strict_types=1);
return [
 'host'=>(string)(getenv('MAHIRA_SMTP_HOST')?:''),
 'port'=>(int)(getenv('MAHIRA_SMTP_PORT')?:587),
 'security'=>(string)(getenv('MAHIRA_SMTP_SECURITY')?:'tls'),
 'username'=>(string)(getenv('MAHIRA_SMTP_USERNAME')?:''),
 'password'=>(string)(getenv('MAHIRA_SMTP_PASSWORD')?:''),
 'from_email'=>(string)(getenv('MAHIRA_SMTP_FROM_EMAIL')?:''),
 'from_name'=>(string)(getenv('MAHIRA_SMTP_FROM_NAME')?:'Mahira Jaya'),
 'app_url'=>(string)(getenv('MAHIRA_APP_URL')?:''),
];
