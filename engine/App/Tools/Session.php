<?php

class Session
{

    private $cookieTime;

    public function __construct()
    {
        $this->cookieTime = strtotime('+30 days');
    }

    /**
     * @param $name
     * @param $value
     */
    public function set($name, $value)
    {
        $_SESSION[$name] = $value;
        return $this;
    }

    /**
     * @param $base
     * @param $key
     * @param $value
     */
    public function setMulti($base, $key, $value)
    {
        $_SESSION[$base][$key] = $value;
        return $this;
    }

    /**
     * @param $name
     * @return mixed
     */
    public function get($name)
    {
        if (isset($_SESSION[$name])) {
            return $_SESSION[$name];
        }
        return null;
    }

    /**
     * @param $base
     * @param $key
     * @return mixed
     */
    public function getMulti($base, $key)
    {
        if (isset($_SESSION[$base][$key])) {
            return $_SESSION[$base][$key];
        }
        return $_SESSION[$base][$key];
    }

    /**
     * @param $name
     */
    public function kill($name)
    {
        unset($_SESSION[$name]);
        return $this;
    }

    /**
     * Destroy session
     */
    public function killAll()
    {
        session_destroy();
        return $this;
    }

    /**
     * @param $name
     * @param $value
     */
    public function setCookie($name, $value, $expire = 0, $path = "", $domain = "", $httponly = false)
    {
        setcookie($name, $value, $this->cookieTime, $expire, $path, $domain, $httponly);
        return $this;
    }

    /**
     * @param $name
     * @return mixed
     */
    public function getCookie($name)
    {
        return $_COOKIE[$name] ?? false;
    }

    /**
     * @param $name
     */
    public function killCookie($name, $path = "", $domain = "")
    {

        unset($_COOKIE[$name]);
        $this->setCookie($name, '', $path, $domain);
        return $this;
    }
}
