<?php

/**
 * Authentication handler
 * @author laulau
 *
 */

class Auth
{
	
	public static function register (string $name) : void
	{
		Session::set_var("user", $name);
	}
	
	
	public static function unregister () : void
	{
		Session::unset_var("user");
	}
	
	
	public static function is_auth () : bool
	{
		return !empty(Session::get_var("user"));
	}
	
	
	public static function get_user () : string
	{
		return Session::get_var("user");
	}
	
}
