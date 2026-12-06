<?php
require_once '../includes/ALL.inc.php';

Session::start();
$user = Session::get_var ("user");

if (!empty ($user)) {
	Auth::unregister();
	redirect(); // redirect with the use of referrer
}
else {
	die("NOT AUTHENTICATED");
}
