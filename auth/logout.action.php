<?php
require_once '../includes/ALL.inc.php';

Session::start();


if(!empty($_SESSION["user"])) {
	Session::unset_var("user");
	// redirect with the use of referrer
	redirect();
}
else {
	// not authenticated
}
