<?php
class Security {
    
    public static function clean($input) {
        return trim(strip_tags($input ?? ''));
    }
    public static function checkAge($date) {
        if (!$date) return "Data obrigatória.";
        
        $birth = new DateTime($date);
        $today = new DateTime();
        $minAge = new DateTime('-10 years');

        if ($birth > $today) return "Data de nascimento não pode ser no futuro.";
        if ($birth > $minAge) return "É necessário ter no mínimo 10 anos.";
        
        return true;
    }

    public static function checkPassword($pass) {
        if (strlen($pass) < 6) return false;
        if (!preg_match('/[A-Z]/', $pass)) return false;
        if (!preg_match('/[0-9]/', $pass)) return false;
        return true;
    }
}
?>