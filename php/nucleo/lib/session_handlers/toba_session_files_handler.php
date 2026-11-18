<?php
class toba_session_files_handler extends toba_session_handler
{
    public function __construct()
    {
        parent::__construct();
        $this->default_settings['session.save_path'] = \session_save_path();
        $this->default_settings['session.save_handler'] = 'files';
        $this->default_settings['session.save_path'] = '/var/lib/php/sessions/';
    }
}
?>

