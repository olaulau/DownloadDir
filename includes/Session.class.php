<?php

/**
 * PHP session wrapper to avoid write lock on concurent script for the same session (ajax, tabs ...)
 * @author laulau
 *
 */

class Session
{
	
	static function start () : void
	{
		// $app_base_path = app_base_path ();
		// session_set_cookie_params (0, $app_base_path); //TODO : très très buggé
		
		session_start ();
		session_write_close ();
	}
	
	public static function get_var (string $name) : string
	{
		session_start ();
		$res = $_SESSION [$name] ?? "";
		session_write_close ();
		return $res;
	}
	
	static function set_var ($variable, $value) : void
	{
		session_start ();
		$_SESSION [$variable] = $value;
		session_write_close();
	}
	
	static function unset_var ($variable) : void
	{
		session_start ();
		unset ($_SESSION [$variable]);
		session_write_close ();
	}
	
}
