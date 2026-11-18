<?php

class toba_session_handler
{
    protected $default_settings = array(
        'session.cookie_httponly' => 'On',
        'session.cookie_secure' => 'On',
        'session.cookie_samesite' => 'Strict',
        'session.use_strict_mode' => 'On',
    );
    protected $settings = array();

    public function __construct()
    {
    }

    /**
     * Lee valores de los seteos desde env
     */
    public function read_env_settings()
    {
        $env_vars = \array_keys($this->default_settings);
        foreach ($env_vars as $clave) {
            $usable_env_name = \str_replace('.', '_', $clave);
            $search_key = \strtoupper('toba_'. $usable_env_name);
            $value = \getenv($search_key);
            if (false !== $value) {            //Esperemos que no haya booleans
                $this->settings[$clave] = $value;
            }
        }
    }

    /**
     * Fija los valores indicados por el handler en php.ini
     */
    public function configure_settings()
    {
        $confs = \array_merge($this->default_settings, $this->settings);
        foreach ($confs as $key => $value) {
            \ini_set($key, $value);
        }
    }

    /**
     * Retorna un arreglo con los parametros configurados
     * @return array
     */
    public function get_options()
    {
        $confs = \array_merge($this->default_settings, $this->settings);
        return $confs;
    }
}
