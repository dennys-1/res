<?php 

// CONFIGURAR AQUI EL NOMBRE DEL NEGOCIO
define('NAME_NEGOCIO', 'Sistemas // Vargas');

define('MENSAJE_WHATSAPP', 'Su comprobante de pago electrónico ha sido generado correctamente, puede revisarlo en el siguiente enlace: ');

//configuracion del logo print 
define('L_DIMENSION','30'); // dimenciona en largo como alto 
define('L_CENTER', '20'); // DE IZQUIERDA A DERECHA PARA PODER CENTRARL LA IMAGEN 
define('L_ESPACIO', '25'); // DARA EL ESPACIO ENTRE EL LOGO Y EL NOMBRE COMERCIAL 
define('L_FORMATO' , 'png'); // png, jpg, gif
// define();


//constants
define('HASH_GENERAL_KEY', 'MixitUp200');
define('HASH_PASSWORD_KEY', 'catsFLYhigh2000miles');

//database
define('DB_TYPE', 'mysql');
define('DB_HOST', 'localhost');
//define('DB_HOST', 'php56_web_ci_mysql:3306');
// NOMBRE DE LA BASE DE DATOS
define('DB_NAME', 'sistema6_demorestaurante');
// NOMBRE DEL  USUARIO DE LA  BASE DE DATOS
define('DB_USER', 'sistema6_vargas');
define('DB_PASS', 'soyexitoso1986');
define('DB_CHARSET', 'utf8');

////Pide Tu token de Consulta DNI - RUC What'sApp -> +51948907640
define('API_TOKEN', 'c117fd8845533b448864d22c209b5b306808736ba18fba755ad6b80e76c36511');

//Parametros para enviar el correo
define('ASUNTO', 'Estimado cliente adjuntamos los comprobante electrónicos');
define('EMISOR', 'Restaurant System V3 - Sistemas // Vargas');
define('DE', 'mail@scriptperu.pe');
define('MAIL_SERVER', 'smtp.hostinger.com');
define('MAIL_USER', 'demorestaurante.sistemasvargas.com');
define('MAIL_PASSWORD', 'siempreexitoso');
define('MAIL_PORT', 465);
define('MAIL_SECURE', 'ssl');

//path
define('URL', 'https://demorestaurante.sistemasvargas.com/');
//define('URL', 'http://localhost/SistemarestauranteV4/');
define('LIBS', 'libs/');