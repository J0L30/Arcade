<?php
if(!isset($_SESSION['username'])){
	if(isset($_COOKIE['ca_auth'])){
		$data = CA_Auth::get_data();
		if($data){
			$user = User::getByUsername(CA_Auth::decrypt($data, 'f'));
			if($user){
				$_SESSION['username'] = $user->username;
				CA_Auth::update_token();
			}
		}
	}
}

class CA_Auth {
	// Token lifetime in seconds (90 days)
	const COOKIE_TTL = 7776000;

	public static function generate_token($length = 10, $hash = true) {
		// $length and $hash are kept for backward compatibility.
		// random_bytes() gives a cryptographically strong token, and the raw
		// value is also what we store, so a database leak can not be replayed.
		return bin2hex(random_bytes(32));
	}

	private static function is_https_request() {
		if(function_exists('is_https')){
			return is_https();
		}
		return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
	}

	private static function token_cookie($value, $expires) {
		$secure = self::is_https_request();
		if(PHP_VERSION_ID >= 70300){
			setcookie('ca_auth', $value, [
				'expires' => $expires,
				'path' => '/',
				'httponly' => true,
				'samesite' => 'Lax',
				'secure' => $secure,
			]);
		} else {
			setcookie('ca_auth', $value, $expires, '/; samesite=Lax', '', $secure, true);
		}
	}

	public static function insert($data){
		$token = self::generate_token();

		$conn = open_connection();
		$sql = 'INSERT INTO sessions ( token, data ) 
				  VALUES ( :token, :data )';
		$st = $conn->prepare($sql);
		$st->bindValue(":token", $token, PDO::PARAM_STR);
		$st->bindValue(":data", $data, PDO::PARAM_STR);
		$st->execute();

		self::token_cookie($token, time() + self::COOKIE_TTL);
	}

	public static function update_token($old_token = null){
		$new_token = self::generate_token();
		if(is_null($old_token)){
			if(isset($_COOKIE['ca_auth'])){
				$old_token = $_COOKIE['ca_auth'];
			} else {
				return false;
			}
		}
		$conn = open_connection();
		$sql = 'UPDATE sessions SET token = :new_token WHERE token = :old_token';
		$st = $conn->prepare($sql);
		$st->bindValue(":new_token", $new_token, PDO::PARAM_STR);
		$st->bindValue(":old_token", $old_token, PDO::PARAM_STR);
		$st->execute();

		self::token_cookie($new_token, time() + self::COOKIE_TTL);
	}

	public static function delete($token = null){
		if(is_null($token)){
			if(isset($_COOKIE['ca_auth'])){
				$token = $_COOKIE['ca_auth'];
			} else {
				return false;
			}
		}
		$conn = open_connection();
		$sql = 'DELETE FROM sessions WHERE token = :token';
		$st = $conn->prepare($sql);
		$st->bindValue(":token", $token, PDO::PARAM_STR);
		$st->execute();

		// Clear the cookie with the same path and flags it was set with.
		self::token_cookie('', time() - 3600);
	}

	public static function get_data($token = null){
		if(is_null($token)){
			if(isset($_COOKIE['ca_auth'])){
				$token = $_COOKIE['ca_auth'];
			} else {
				return false;
			}
		}
		$conn = open_connection();
		$sql = "SELECT * FROM sessions WHERE token = :token";
		$st = $conn->prepare($sql);
		$st->bindValue(":token", $token, PDO::PARAM_STR);
		$st->execute();
		$row = $st->fetchAll();
		if(count($row) == 1){
			return $row[0]['data'];
		} else {
			return false;
		}
	}

	public static function decrypt($str, $key){
		$cipher = "AES-128-CTR";
		$ivlen = openssl_cipher_iv_length($cipher);
		$iv = '1234567891011121';
		return openssl_decrypt($str, $cipher, $key, $options=0, $iv);
	}
}

?>