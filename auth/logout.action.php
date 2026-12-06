<?php
require_once '../includes/ALL.inc.php';

Session::start();


if (Auth::is_auth()) {
	Auth::unregister();
	redirect(); // redirect with the use of referrer
}
else {
	die("NOT AUTHENTICATED");
}
