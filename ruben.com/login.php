<?php

session_start();

/* Connexió LDAP */
$ldapconn = ldap_connect("ldap://127.0.0.1");

/* Protocol LDAP */
ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);

$username = $_POST['username'];
$password = $_POST['password'];

/* DN alumnes */
$dn1 = "uid=$username,ou=alumnes,dc=ruben,dc=com";

/* DN professors */
$dn2 = "uid=$username,ou=professors,dc=ruben,dc=com";

/* Intent autenticació */
$login1 = @ldap_bind($ldapconn, $dn1, $password);

$login2 = @ldap_bind($ldapconn, $dn2, $password);

/* Si login correcte */
if($login1 || $login2){

    $_SESSION['user'] = $username;

    header("Location: success.php");

}else{

    header("Location: error.php");
}

?>
