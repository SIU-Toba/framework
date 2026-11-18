<?php

use SIUToba\rest\rest;
use SIUToba\rest\seguridad\autenticacion\usuarios_api_key;
use SIUToba\rest\seguridad\autenticacion\usuarios_password;
use SIUToba\rest\seguridad\autenticacion\usuarios_usuario_password;

class toba_usuarios_rest_conf implements
    usuarios_password, //devuelve password planos para usar en digest
    usuarios_api_key,  //devuleve api_keys para usar en api_key
    usuarios_usuario_password //devuelve si user/pass es valido para usar en basic
{
    protected $modelo_proyecto;

    private static $env_config = 'API_BASIC_CLIENTES';
    private static $env_config_ak = 'API_KEYS_CLIENTES';

    private static $passwd_index = 'password';
    private static $apk_index = 'api_key';

    public function __construct(\toba_modelo_proyecto $proyecto)
    {
        $this->modelo_proyecto = $proyecto;
    }


    /**
     * Retorna si el usuario password es valido
     */
    public function es_valido(string $usuario, string $password)
    { //se usa para basic
        $usuarios_ini = $this->get_config_usuarios($this->modelo_proyecto, self::$env_config, self::$passwd_index);

        foreach ($usuarios_ini->get_entradas() as $key => $u) {
            if (hash_equals($key, $usuario)) {
                if (isset($u[self::$passwd_index])) {
                    return hash_equals($u[self::$passwd_index], $password);
                } else {
                    rest::app()->logger->info('Se encontro al usuario "' . $usuario . '", pero no tiene una entrada password en rest_usuario.ini');
                }
            }
        }
    }

    /**
     * Dado el username, retorna el password para ser comparado.
     * @param $usuario
     * @return mixed string\null. El password o NULL si el usuario no existe
     */
    public function get_password(string $usuario): ?string
    { //se usa para digest, ya que se requiere el password plano
        $usuarios_ini = $this->get_config_usuarios($this->modelo_proyecto, self::$env_config, self::$passwd_index);

        foreach ($usuarios_ini->get_entradas() as $key => $u) {
            if (hash_equals($key, $usuario)) {
                if (isset($u[self::$passwd_index])) {
                    return $u[self::$passwd_index];
                } else {
                    rest::app()->logger->info('Se encontro al usuario "' . $usuario . '", pero no tiene una entrada password en rest_usuario.ini');
                }
            }
        }
        return null;
    }

    /**
     * Dado el username, retorna el api_key.
     * @param $api_key
     * @return mixed string\null. El api_key o NULL si el usuario no existe
     */
    public function get_usuario_api_key(string $api_key): ?string
    {
        $usuarios_ini = $this->get_config_usuarios($this->modelo_proyecto, self::$env_config_ak, self::$apk_index);

        foreach ($usuarios_ini->get_entradas() as $username => $u) {
            if (isset($u[self::$apk_index]) && hash_equals($u[self::$apk_index], $api_key)) {
                return $username;
            }
        }
        rest::app()->logger->info("No se encontro 'api_key = $api_key' para ningún usuario de rest_usuarios.ini");
        return null;
    }

    /**
     * Recupera valores desde entorno o archivo ini
     * @param toba_modelo_proyecto $modelo_proyecto
     * @param string $env_var
     * @param sting $indice
     * @return \toba_ini
     */
    private function get_config_usuarios($modelo_proyecto, $env_var, $indice)
    {
        $env_value = \getenv($env_var);
        if (false === $env_value) {
            $usuarios = toba_modelo_rest::get_ini_usuarios($modelo_proyecto);
        } else {
            //Parse the damn thing && genera un archivo ini
            $datos = parse_rest_config_str($env_value);
            $usuarios = new toba_ini();
            foreach ($datos as $dato) {
                $usuarios->agregar_entrada($dato[0], [$indice => $dato[1]]);
            }
        }
        return $usuarios;
    }
}
